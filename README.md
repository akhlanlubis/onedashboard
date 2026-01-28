# Halaman Voting Karayawan Terfavorit


## Blade
Tambahkan blade dilokasi : dashboard\vote
1. Halaman daftar kategori

    dashboard\vote\index.blade.php

2. Halaman daftar nominasi dari setiap kategori

    dashboard\vote\show.blade.php

3. Halaman report

    dashboard\vote\report.blade.php

4. Halaman hasil voting dari setiap kategori

    dashboard\vote\result.blade.php

## Migration
Buat 2 Migrasi, yaitu:
1. categories

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('nik');
            $table->timestamps();
        });

2. votes

        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignIdFor('category_id')->constrained('categories')->cascadeOnDelete();
            $table->unique(['user_id', 'category_id']);
            $table->timestamps();
        });

## Pada Controller -> DashboardController
Menambahkan beberapa public function seperti: (Line 1454 - 1576)

1. Menampilkan halaman daftar kategori


        public function indexvote()
        {
            $categories = Category::all();
            return view('dashboard.vote.index', compact('categories'));
        }


2. Menampilkan daftar nominasi dari setiap kategori


        public function showvote(Category $category)
        {
            $nikList = $category->nik ?? [];
            $users = User::with('employee')
                ->whereIn('nik', $nikList)
                ->get();
            $hasVoted = Vote::where('user_id', Auth::id())
                ->where('category_id', $category->id)
                ->exists();
            $selectedEmployeeId = Vote::where('user_id', Auth::id())
                ->where('category_id', $category->id)
                ->value('employee_id');
            $selectedVote = Vote::query()
                ->with('selectedUser')
                ->where('user_id', Auth::id())
                ->where('category_id', $category->id)
                ->first();

            return view('dashboard.vote.show', [
                'category' => $category,
                'users' => $users,
                'hasVoted' => $hasVoted,
                'selectedEmployeeId' => $selectedEmployeeId,
                'selectedVote' => $selectedVote
            ]);
        }


3. Menyimpan voting


        public function storevote(Request $request)
        {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'employee_id' => 'required|exists:users,id',
            ]);
            $userId = Auth::id();
            $vote = Vote::where('user_id', $userId)
                ->where('category_id', $request->category_id)
                ->first();
            $employee = User::find($request->employee_id);
            if (!$employee) {
                return back()->with('error', 'Kandidat tidak valid.');
            }

            DB::transaction(function () use ($vote, $userId, $request, $employee) {
                if ($vote) {
                    $vote->update([
                        'employee_id' => $employee->id,
                    ]);
                } else {
                    Vote::create([
                        'user_id' => $userId,
                        'employee_id' => $employee->id,
                        'category_id' => $request->category_id,
                    ]);
                }
            });

            return redirect()
                ->route('vote.show', $request->category_id)
                ->with('success', 'Vote berhasil disimpan.');
        }


4. Menampilkan halaman report


        public function reportvote()
        {
            $categories = Category::all();
            $totalKategori = $categories->count();
            $report = User::join('employees', 'employees.user_id', '=', 'users.id')
                ->leftJoin('votes', 'users.id', '=', 'votes.user_id')
                ->where('employees.AKTIF', 'Y')
                ->where('employees.BKNKARYAWAN', 'N')
                ->select(
                    'users.id',
                    'users.name',
                    'users.nik',
                    DB::raw('COUNT(votes.id) as total_vote')
                )
                ->groupBy('users.id', 'users.name', 'users.nik')
                ->orderByDesc('total_vote')
                ->get();
            $votesByUser = Vote::select('user_id', 'category_id')
                ->get()
                ->groupBy('user_id');

            return view('dashboard.vote.report', [
                'categories' => $categories,
                'totalKategori' => $totalKategori,
                'report' => $report,
                'votesByUser' => $votesByUser,
            ]);
        }


5. Menampilkan hasil voting dari setiap kategori


        public function reportresult(Category $category)
        {
            $nikList = $category->nik ?? [];
            $users = User::with('employee')
                ->whereIn('nik', $nikList)
                ->select('*')
                ->selectSub(function ($q) use ($category) {
                    $q->from('votes')
                        ->selectRaw('count(*)')
                        ->whereColumn('votes.employee_id', 'users.id')
                        ->where('category_id', $category->id);
                }, 'total_vote')
                ->orderByDesc('total_vote')
                ->get();
            $topWinner = User::with('employee')
                ->whereIn('nik', $nikList)
                ->select('*')
                ->selectSub(function ($q) use ($category) {
                    $q->from('votes')
                        ->selectRaw('count(*)')
                        ->whereColumn('votes.employee_id', 'users.id')
                        ->where('category_id', $category->id);
                }, 'total_vote')
                ->orderByDesc('total_vote')
                ->first(); 

            return view('dashboard.vote.result', [
                'category' => $category,
                'users' => $users,
                'topWinner' => $topWinner
            ]);
        }


## Pada web.php
Menambahkan beberapa route, seperti: (Line 159-167)
1. Menampilkan halaman daftar kategori

        Route::get('/vote', [DashboardController::class, 'indexvote'])->name('vote.index'); 

2. Menampilkan daftar nominasi dari setiap kategori

        Route::get('/vote/{category}', [DashboardController::class, 'showvote'])->name('vote.show');

3. Menyimpan voting

        Route::post('/vote', [DashboardController::class, 'storevote'])->name('vote.store');

4. Menampilkan halaman report

        Route::get('/reportvoting', [DashboardController::class, 'reportvote'])->name('vote.report');

5. Menampilkan hasil voting dari setiap kategori

        Route::get('/reportvoting/{category}', [DashboardController::class, 'reportresult'])->name('vote.result');

## Relasi Model
Buat relasi antara model

1. Model Vote

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function employee()
        {
            return $this->belongsTo(Employee::class, 'employee_id', 'ID');
        }

        public function category()
        {
            return $this->belongsTo(Category::class);
        }

        public function voter()
        {
            return $this->belongsTo(User::class, 'user_id');
        }

        public function selectedUser()
        {
            return $this->belongsTo(User::class, 'employee_id');
        }

2. Model Category

        public function setNikAttribute($value)
        {
            $this->attributes['nik'] = json_encode($value);
        }

        public function votes()
        {
            return $this->hasMany(Vote::class);
        }

3. Model User

        public function votes()
        {
            return $this->hasMany(Vote::class, 'employee_id', 'id');
        }

        public function selectedUser()
        {
            return $this->belongsTo(User::class, 'employee_id');
        }

4. Model Employee

        public function votes()
        {
            return $this->hasMany(Vote::class);
        }


# Halaman Ticketing

## Blade
Tambahkan blade :
1. Halaman Ticketing

    dashboard\ticketing\index.blade.php

2. Halaman Inbox Ticketing

    dashboard\ticketing\inbox.blade.php


## Migration
Buat Migrasinya, yaitu:
1. ticketings

        Schema::create('ticketings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('division_id')->constrained('divisions')->cascadeOnDelete();
            $table->string('name');
            $table->string('description');
            $table->enum('category', [
                'absensi',
                'android',
                'website',
                'desktop_app',
                'it_support'
            ])->nullable();

            $table->enum('status', [
                'OPEN',
                'IN_PROGRESS',
                'DONE'
            ])->default('OPEN');

            $table->string('document');
            $table->string('note')->nullable();
            $table->timestamps();
        });


## Pada Controller -> DashboardController
Menambahkan beberapa public function seperti: (Line 1331 - 1453)

1. Menampilkan halaman ticketing


        public function indexticketing()
        {
            $userId = Auth::id();
            return view('dashboard.ticketing.index', [
                "ticketings" => Ticketing::with('division')
                    ->where('user_id', $userId)
                    ->get(),
                "divisions" => Division::all(),
            ]);
        }


2. Menyimpan Ticketing


    public function storeticketing(Request $request)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'note' => 'nullable|string',
            'category' => 'nullable|in:absensi,android,website,desktop_app,it_support',
            'document.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $documents = [];
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $extension = $file->getClientOriginalExtension();
                $nameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = Str::slug($nameWithoutExt);
                $filename = time() . '_' . $safeName . '.' . $extension;
                $file->move(public_path('assets/images/ticketing'), $filename);
                $documents[] = $filename;
            }
        }

        Ticketing::create([
            'user_id' => Auth::id(),
            'division_id' => $request->division_id,
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'note' => $request->note,
            'document' => json_encode($documents),
        ]);

        return redirect()
            ->route('ticketing.index')
            ->with('success', 'Ticket berhasil dibuat');
    }


3. Detail ticketing


        public function showticketing($id)
        {
            $ticket = Ticketing::with('division')->findOrFail($id);
            $documents = json_decode($ticket->document, true) ?: [];
            return response()->json([
                'name' => $ticket->name,
                'division' => $ticket->division,
                'category' => $ticket->category,
                'description' => $ticket->description,
                'note' => $ticket->note,
                'documents' => $documents,
                'created_at' => $ticket->created_at,
            ]);
        }


4. Hapus ticketing


        public function destroyticketing(Ticketing $ticketing)
        {
            if ($ticketing->document) {
                $documents = json_decode($ticketing->document, true);
                if (is_array($documents)) {
                    foreach ($documents as $file) {
                        $filePath = public_path('assets/images/ticketing/' . $file);
                        if (file_exists($filePath)) {
                            unlink($filePath);
                        }
                    }
                }
            }

            $ticketing->delete();
            return redirect()->route('ticketing.index')
                ->with('success', 'Data has been deleted!!');
        }


5. Menampilkan Inbox ticketing


        public function inboxticketing()
        {
            $divisionId = Auth::user()->employee->division_id;

            return view("dashboard.ticketing.inbox", [
                "ticketings" => Ticketing::with('user.employee.division')
                    ->where('division_id', $divisionId)
                    ->get(),

                "divisions" => Division::all(),
                "users" => User::all(),
            ]);
        }


6. Edit Ticketing -> Fitur untuk ubah status ticketing


        public function inboxedit(Ticketing $ticketing)
        {
            return view('ticketing.inbox', compact('ticketing'));
        }


        public function inboxupdate(Request $request, Ticketing $ticketing)
        {
            $request->validate([
                'status' => 'required|in:OPEN,IN_PROGRESS,DONE',
                'note' => 'required|string|min:1', //note wajib diisi admin
            ], [
                'note.required' => 'catatan wajib diisi!',
            ]);

            $ticketing->status = $request->status;
            $ticketing->note = $request->note;
            $ticketing->save();
            return redirect()
                ->route('ticketing.inbox')
                ->with('success', 'Status ticket berhasil diperbarui');
        }


## Pada web.php
Menambahkan beberapa route, seperti: (Line 150-157)
1. Menampilkan halaman ticketing

        Route::get('/ticketing', [DashboardController::class, 'indexticketing'])->name('ticketing.index');

2. Menyimpan ticketing

        Route::post('/ticketing', [DashboardController::class, 'storeticketing'])->name('ticketing.store');

3. Menampilkan detail ticketing

        Route::get('/ticketing/{id}', [DashboardController::class, 'showticketing'])->name('ticketing.show');

4. Menghapus ticketing

        Route::delete('/ticketing/{ticketing}', [DashboardController::class, 'destroyticketing'])->name('ticketing.destroy');

5. Menampilkan inbox ticketing

        Route::get('/inbox', [DashboardController::class, 'inboxticketing'])->name('ticketing.inbox');

6. Melakukan update status ticketing

        Route::get('/inbox/{ticketing}/edit', [DashboardController::class, 'inboxedit'])->name('ticketing.inbox.edit');
        Route::put('/inbox/{ticketing}', [DashboardController::class, 'inboxupdate'])->name('ticketing.inbox.update');


## Relasi Model
Buat relasi antara model

1. Model Ticketing

        public function division()
        {
            return $this->belongsTo(Division::class, 'division_id');
        }


        public function user()
        {
            return $this->belongsTo(User::class, 'user_id');
        }

2. Model User

        public function ticketings()
        {
            return $this->hasMany(Ticketing::class);
        }

        public function division()
        {
            return $this->belongsTo(Division::class);
        }

3. Model Devision

        public function ticketing()
        {
            return $this->hasMany(Ticketing::class);
        }

        public function users()
        {
            return $this->hasMany(User::class);
        }


## API

### app/Http/Controller/ApiController (line -> 361-470)

1. POST

        public function storeTicketing(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'nik' => 'required|exists:users,nik',
                'name' => 'required|string|max:255',
                'division_id' => 'required|exists:divisions,id',
                'description' => 'required|string',
                'category' => 'nullable|in:absensi,android,website,desktop_app,it_support',
                'document' => 'nullable|array',
                'document.*' => 'file|mimes:jpg,jpeg,png,pdf|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $documents = [];
            if ($request->hasFile('document')) {
                foreach ($request->file('document') as $file) {
                    $filename = time() . '_' . Str::slug(
                        pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                    ) . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs('', $filename, 'public');
                    $documents[] = $path;
                }
            }

            $user = User::where('nik', $request->nik)->first();
            $ticketing = Ticketing::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'division_id' => $request->division_id,
                'description' => $request->description,
                'category' => $request->category,
                'document' => json_encode($documents),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Successfully created New Task',
                'data' => $ticketing
            ], 201);
        }

2. GET

        // Get All Ticketing
        public function indexTicketing()
        {
            $ticketings = Ticketing::with(['user', 'division'])
                ->latest()
                ->get()
                ->map(function ($ticket) {
                    return [
                        'id' => $ticket->id,
                        'name' => $ticket->name,
                        'nik' => $ticket->user->nik ?? null,
                        'division' => $ticket->division->name ?? null,
                        'description' => $ticket->description,
                        'category' => $ticket->category,
                        'documents' => collect($ticket->document)->map(function ($doc) {
                            return asset('storage/' . $doc);
                        }),
                        'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                    ];
                });

            return response()->json([
                'status' => true,
                'data' => $ticketings
            ]);
        }

        //Get Ticketing By Id
        public function indexTicketingById($id)
        {
            $ticket = Ticketing::with(['user', 'division'])->find($id);

            if (!$ticket) {
                return response()->json([
                    'status' => false,
                    'message' => 'Ticketing not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => [
                    'id' => $ticket->id,
                    'nik' => $ticket->user->nik ?? null,
                    'sender' => $ticket->user->name ?? null,
                    'from division' => $ticket->user->employee->division->name ?? null,
                    'name' => $ticket->name,
                    'division' => $ticket->division->name ?? null,
                    'description' => $ticket->description,
                    'category' => $ticket->category,
                    'documents' => collect($ticket->document)->map(
                        fn($doc) =>
                        asset('storage/' . $doc)
                    ),
                    'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                ]
            ]);
        }

### api.php

1. POST

        Route::post('/ticketing', [ApiController::class, 'storeTicketing']);

2. GET

        Route::get('/ticketing', [ApiController::class, 'indexTicketing']);
        Route::get('/ticketing/{id}', [ApiController::class, 'indexTicketingById']);


# Fitur Edit Submit Tugas

## Blade
Lokasi Code pada blade: dashboard\hrd\performance_management\task\show.blade.php -> (line 341-404)

## Controller -> DashboardController
Menambahkan beberapa public function: (line 2332-2377)
1. Edit File

        public function updateSubmissionFile(Request $request, $wlaTask, $submission)
        {
            $request->validate([
                'file' => 'required|file|max:10240',
            ]);
            $submission = WlaTaskSubmission::findOrFail($submission);
            if ($submission->file && Storage::disk('public')->exists($submission->file)) {
                Storage::disk('public')->delete($submission->file);
            }
            $path = $request->file('file')->store('submissions', 'public');
            $submission->update([
                'file' => $path,
                'filename' => $request->file('file')->getClientOriginalName(),
            ]);
            return back()->with('success', 'File berhasil diperbarui');
        }


2. Delete File

        public function deleteSubmissionFile($wlaTask, $submission)
        {
            $submission = WlaTaskSubmission::findOrFail($submission);
            if ($submission->file && Storage::disk('public')->exists($submission->file)) {
                Storage::disk('public')->delete($submission->file);
            }
            $submission->delete();
            return back()->with('success', 'File berhasil dihapus');
        }


3. Add File

        public function storeSubmissionFile(Request $request, $wlaTask)
        {
            $request->validate([
                'file' => 'required|file|max:10240',
            ]);
            $path = $request->file('file')->store('submissions', 'public');
            WlaTaskSubmission::create([
                'wla_task_id' => $wlaTask,
                'user_id' => Auth::id(),
                'file' => $path,
                'filename' => $request->file('file')->getClientOriginalName(),
            ]);
            return back()->with('success', 'File berhasil ditambahkan');
        }

## Pada web.php
Menambahkan beberapa route: (Line 98-113)

1. Edit File

        Route::put('/performance_management/task/{wlaTask}/submission/{submission}/file',[DashboardController::class, 'updateSubmissionFile']
        )->name('performance_management.task.submission.updateFile');

2. Delete File

        Route::delete('/performance_management/task/{wlaTask}/submission/{submission}/file',[DashboardController::class, 'deleteSubmissionFile']
        )->name('performance_management.task.submission.deleteFile');

3. Add File

        Route::post('/performance_management/task/{wlaTask}/submission',[DashboardController::class, 'storeSubmissionFile']
        )->name('performance_management.task.submission.store');


# Halaman SPK

## Blade
Tambahkan blade :
1. Halaman SPK

        dashboard\workorder\index.blade.php

2. Halaman Inbox HRD (Approver)

        dashboard\workorder\inboxhrd.blade.php

3. Halaman Penerima

        dashboard\workorder\inbox.blade.php


## Migration
Buat Migrasinya, yaitu:
1. work_orders

        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approver_id')->constrained('users')->cascadeOnDelete();
            $table->string('number')->unique();
            $table->string('subject');
            $table->string('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['draft', 'approved', 'rejected'])->default('draft');
            $table->timestamps();
        });


## Pada Controller -> DashboardController
Menambahkan beberapa public function seperti: (Line 1590 - 1770)

1. Menampilkan halaman spk


        public function indexspk()
        {
            $userId = Auth::id();
            $workorders = WorkOrder::with(['sender.division', 'approver', 'receivers.user'])
                ->where('sender_id', $userId)
                ->latest()
                ->get();

            return view('dashboard.workorder.index', [
                'workorders' => $workorders,
                'divisions' => Division::all(),
                'users' => User::all(),
            ]);
        }


2. Menyimpan spk

        public function storespk(Request $request)
        {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'receiver_ids' => 'required|array',
                'receiver_ids.*' => 'exists:users,id',
                'subject' => 'required|string|max:255',
                'description' => 'required|string',
            ]);

            // Ambil approver berdasarkan NIK
            $approver = User::where('nik', 'FRP - 4632')->first();
            if (!$approver) {
                return back()->withErrors([
                    'receiver_ids' => "Approver dengan NIK FRP - 4632 tidak ditemukan.",
                ]);
            }

            // Buat SPK
            $workorder = WorkOrder::create([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'sender_id' => Auth::id(),
                'approver_id' => $approver->id,
                'subject' => $request->subject,
                'description' => $request->description,
                'number' => SpkNumberService::generate(),
            ]);

            // Simpan semua receiver
            foreach ($request->receiver_ids as $receiverId) {
                Receiver::create([
                    'spk_id' => $workorder->id,
                    'receiver_id' => $receiverId,
                ]);
            }

            return redirect()->route('workorder.index')->with('success', 'Ticket berhasil dibuat');
        }


3. Detail spk


        public function showspk($id, Request $request)
        {
            $allReceivers = $request->query('all_receivers');
            $receiverRowId = $request->query('receiver_id'); // receivers.id

            $workorder = WorkOrder::with([
                'sender.employee.division',
                'receivers.user.employee.division'
            ])
                ->findOrFail($id);

            if ($allReceivers) {
                return response()->json([
                    'workorder' => $workorder,
                    'receivers' => $workorder->receivers
                ]);
            }

            if (!$receiverRowId) {
                return response()->json([
                    'message' => 'receiver_id wajib dikirim'
                ], 400);
            }

            $receiver = $workorder->receivers
                ->where('id', $receiverRowId)
                ->first();

            if (!$receiver) {
                return response()->json([
                    'message' => 'Receiver tidak ditemukan untuk SPK ini'
                ], 404);
            }

            return response()->json([
                'workorder' => $workorder,
                'receiver' => $receiver,
            ]);
        }


4. Update spk


        public function updatespk(Request $request, WorkOrder $workorder)
        {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'receiver_row_id' => 'required|exists:receivers,id',
                'receiver_id' => 'required|exists:users,id',
                'subject' => 'required|string|max:255',
                'description' => 'required|string',
                'number' => 'required|string',
            ]);

            // update SPK (TANPA receiver_id)
            $workorder->update([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'subject' => $request->subject,
                'description' => $request->description,
                'number' => $request->number,
            ]);

            // update RECEIVER (1 baris saja)
            Receiver::where('id', $request->receiver_row_id)
                ->update([
                    'receiver_id' => $request->receiver_id,
                ]);

            return redirect()
                ->route('workorder.index')
                ->with('success', 'SPK berhasil diupdate');
        }


5. Delete spk


        public function destroyspk(WorkOrder $workorder)
        {
            $userId = Auth::id();
            if ($workorder->sender_id !== $userId) {
                abort(403, 'Kamu tidak memiliki akses untuk menghapus SPK ini.');
            }
            $workorder->delete();
            return redirect()->route('workorder.index')
                ->with('success', 'SPK berhasil dihapus');
        }


6. Menampilkan halaman inbox hrd (approver)


        public function inboxhrd()
        {
            $user = Auth::user();

            $spks = WorkOrder::with(['sender.division', 'approver', 'receivers.user'])
                ->when($user->nik !== 'FRP - 4632', function ($query) use ($user) {
                    // Jika bukan FRP-001, filter hanya SPK yang user login sebagai receiver
                    $query->whereHas('receivers', function ($q) use ($user) {
                        $q->where('receiver_id', $user->id);
                    });
                })
                ->latest()
                ->get();

            return view('dashboard.workorder.inboxhrd', [
                'spks' => $spks,
                'divisions' => Division::all(),
                'users' => User::all(),
            ]);
        }


7. Melakukan update status spk (approver/reject)


        public function approve($id)
        {
            $spk = WorkOrder::findOrFail($id);
            $spk->status = 'approved';
            $spk->save();

            return redirect()->back()->with('success', 'SPK berhasil disetujui.');
        }

        public function reject($id)
        {
            $spk = WorkOrder::findOrFail($id);
            $spk->status = 'rejected';
            $spk->save();

            return redirect()->back()->with('success', 'SPK berhasil ditolak.');
        }

## Pada web.php
Menambahkan beberapa route, seperti: (Line 170-180)
1. Menampilkan halaman spk

        Route::get('/spk', [DashboardController::class, 'indexspk'])->name('workorder.index');

2. Menyimpan spk

        Route::post('/spk', [DashboardController::class, 'storespk'])->name('workorder.store');

3. Menampilkan detail spk

        Route::get('/spk/{id}', [DashboardController::class, 'showspk'])->name('workorder.show');

4. Menghapus spk

        Route::delete('/spk/{workorder}', [DashboardController::class, 'destroyspk'])->name('workorder.destroy');

5. Edit spk

        Route::put('/spk/{workorder}', [DashboardController::class, 'updatespk'])->name('workorder.update');

6. Menampilkan halaman inbox untuk hrd (approver)

        Route::get('/iboxhrd', [DashboardController::class, 'inboxhrd'])->name('workorder.inboxhrd');

7. Melakukan update status spk Approve/Reject
        Route::put('/spk/{id}/approve', [DashboardController::class, 'approve'])
            ->name('workorder.approve');

        Route::put('/spk/{id}/reject', [DashboardController::class, 'reject'])
            ->name('workorder.reject');

8. Menampilkan halaman inbox penerima

        Route::get('/dashboard', [DashboardController::class, 'inboxspk'])->name('dashboard.inboxspk');


## Relasi Model
Buat relasi antara model

1. Model WorkOrder

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function division()
        {
            return $this->belongsTo(Division::class, 'division_id');
        }

        public function receivers()
        {
            return $this->hasMany(Receiver::class, 'spk_id');
        }

        public function sender()
        {
            return $this->belongsTo(User::class, 'sender_id');
        }

        public function approver()
        {
            return $this->belongsTo(User::class, 'approver_id');
        }

        public function kepala()
        {
            return $this->hasOne(User::class)->where('role', 'kepala');
        }

2. Model Devision

        public function workorder()
        {
            return $this->belongsTo(WorkOrder::class, 'spk_id');
        }


# Redesign Attendance Management

## Blade

Tambahkan blade :
1. Halaman Attendance Management

        dashboard\employee\attendance\index.blade.php (redesign)

2. Halaman daftar karyawan yg hadir dan yg tidak

        dashboard\employee\detailattendance\index.blade.php

## Controller -> DashboardController
Menambahkan beberapa public function: (line 2154-2279)
1. Menampilkan halaman Attendance Management

        public function indexAttendance(Request $request)
        {
            $query = DailyAttendance::query();

            if ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereBetween('tanggal', [
                    $request->from_date,
                    $request->to_date,
                ]);
            } elseif ($request->filled('from_date')) {
                $query->whereDate('tanggal', '>=', $request->from_date);
            } elseif ($request->filled('to_date')) {
                $query->whereDate('tanggal', '<=', $request->to_date);
            } else {
                $query->whereDate('tanggal', Carbon::today());
            }

            // hadir
            $jumlahHadir = (clone $query)
                ->whereNotNull('jammasuk')
                ->count();

            // total karyawan aktif
            $totalKaryawanAktif = Employee::where('AKTIF', 'Y')
                ->where('BKNKARYAWAN', 'N')
                ->count();

            // tidak hadir
            $jumlahTidakHadir = max(
                $totalKaryawanAktif - $jumlahHadir,
                0
            );

            $attendances = $query
                ->orderBy('tanggal', 'desc')
                ->get();

            return view('dashboard.employee.attendance.index', [
                'attendances' => $attendances,
                'jumlahHadir' => $jumlahHadir,
                'totalKaryawanAktif' => $totalKaryawanAktif,
                'jumlahTidakHadir' => $jumlahTidakHadir,
                'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
            ]);
        }


2. Menampilkan halaman daftar karyawan hadir dan tidak

        public function detailAttendance(Request $request)
        {
            if ($request->filled('from_date') && $request->filled('to_date')) {
                $tanggalFilter = $request->from_date;
                $query = DailyAttendance::whereBetween('tanggal', [
                    $request->from_date,
                    $request->to_date
                ]);
            } elseif ($request->filled('from_date')) {
                $tanggalFilter = $request->from_date;
                $query = DailyAttendance::whereDate('tanggal', '>=', $request->from_date);
            } elseif ($request->filled('to_date')) {
                $tanggalFilter = $request->to_date;
                $query = DailyAttendance::whereDate('tanggal', '<=', $request->to_date);
            } else {
                $tanggalFilter = Carbon::today()->toDateString();
                $query = DailyAttendance::whereDate('tanggal', Carbon::today());
            }

            $attendances = (clone $query)
                ->with(['employee', 'user'])
                ->whereNotNull('jammasuk')
                ->orderBy('tanggal', 'desc')
                ->get();

            $jumlahHadir = (clone $query)
                ->whereNotNull('jammasuk')
                ->distinct('nik')
                ->count('nik');

            $totalKaryawanAktif = Employee::where('AKTIF', 'Y')
                ->where('BKNKARYAWAN', 'N')
                ->count();

            $jumlahTidakHadir = max(
                $totalKaryawanAktif - $jumlahHadir,
                0
            );

            $tidakHadir = Employee::query()
                ->select(
                    'employees.id',
                    'employees.JABATAN',
                    'users.nik',
                    'users.name'
                )
                ->join('users', 'users.id', '=', 'employees.user_id')
                ->leftJoin('daily_attendances as da', function ($join) use ($tanggalFilter) {
                    $join->on('da.nik', '=', 'users.nik')
                        ->where('da.tanggal', $tanggalFilter)
                        ->whereNotNull('da.jammasuk');
                })
                ->where('employees.AKTIF', 'Y')
                ->where('employees.BKNKARYAWAN', 'N')
                ->whereNull('da.id')
                ->get();

            $activeTab = $request->get('tab', 'hadir');

            return view('dashboard.employee.attendance.detailattendance', [
                'activeTab' => $activeTab,
                'attendances' => $attendances,
                'tidakHadir' => $tidakHadir,
                'jumlahHadir' => $jumlahHadir,
                'jumlahTidakHadir' => $jumlahTidakHadir,
                'totalKaryawanAktif' => $totalKaryawanAktif,
                'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
            ]);
        }
