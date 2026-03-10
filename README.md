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

======================================================================================================================================================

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

======================================================================================================================================================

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

======================================================================================================================================================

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

======================================================================================================================================================

# Report Tes Wajib Bulanan lewat API dari CI

## Test Math

### Blade

Tambahkan blade :
1. Halaman Report Hasil Tes

        dashboard\hrd\reports\result_test.blade.php

2. Tambahan js, lokasi public\assets\js\table\datatable.init.js untuk fitur search dan export(line 118-143)

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table1', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table2', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table3', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

### Controller -> DashboardHrdController (Line 792-924)

1. Tambahkan pada public function reportIndex untuk return ke halaman result_test.blade.php melalui public function result

        elseif ($path == 'hasil_tes') {
            return $this->result();
        }

2. public function result

        public function result()
        {
            $disc = $this->reportDiscResult();
            $math = $this->reportMathResult();
            return view('dashboard.hrd.reports.result_test', [
                'disc'      => $disc,
                'karyawan'  => $math['karyawan'],
                'operasional'  => $math['operasional'],
            ]);
        }

3. Report DISC

        private function reportDiscResult()
        {
            $response = Http::get('http://localhost/hrd_farika/index.php/api/resultdisc');
            if (!$response->successful()) {
                abort(502);
            }
            $data = collect($response->json()['data']);
            $fromDate = request('from_date');
            $toDate   = request('to_date');
            $data = $data->filter(function ($item) use ($fromDate, $toDate) {
                if (empty($item['created_at'])) {
                    return false;
                }
                $date = Carbon::parse($item['created_at'])->startOfDay();
                if ($fromDate && $date->lt(Carbon::parse($fromDate)->startOfDay())) {
                    return false;
                }
                if ($toDate && $date->gt(Carbon::parse($toDate)->endOfDay())) {
                    return false;
                }
                return true;
            });
            $data = $data->map(function ($item) {
                $item['created_at'] = Carbon::parse($item['created_at'])->format('d-m-Y');
                return $item;
            });
            return $data->values();
        }

4. Detail Report DISC

        public function discDetail($user_id)
        {
            $response = Http::get(
                'http://localhost/hrd_farika/index.php/api/disc',
                ['user_id' => $user_id]
            );
            if (!$response->successful()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengambil data DISC'
                ], 502);
            }
            return response()->json([
                'status' => true,
                'data'   => $response->json('data')
            ]);
        }

5. Report Hitung Cepat

        private function reportMathResult()
        {
            $response = Http::get('http://localhost/hrd_farika/index.php/api/indexmath');
            if (!$response->successful()) {
                abort(502);
            }
            $data = collect($response->json()['data']);
            $fromDate = request('from_date');
            $toDate   = request('to_date');
            $data = $data->filter(function ($item) use ($fromDate, $toDate) {
                $date = Carbon::parse($item['created_at'])->startOfDay();
                if ($fromDate && $date->lt(Carbon::parse($fromDate)->startOfDay())) {
                    return false;
                }
                if ($toDate && $date->gt(Carbon::parse($toDate)->endOfDay())) {
                    return false;
                }
                return true;
            });
            $karyawan = $data
                ->where('role', 'karyawan')
                ->groupBy('user_id')
                ->map(function ($items, $userId) {
                    return [
                        'user_id'      => $userId,
                        'jumlah_benar' => $items->sum('isCorrect'),
                        'created_at'   => Carbon::parse($items->first()['created_at'])->format('d-m-Y'),
                    ];
                })->values();
            $operasional = $data
                ->where('role', 'operasional')
                ->map(function ($item) {
                    return [
                        'user_id'         => $item['user_id'],
                        'correct_answers' => $item['correct_answers'],
                        'score'           => $item['score'],
                        'total_questions' => $item['total_questions'],
                        'created_at'      => Carbon::parse($item['created_at'])->format('d-m-Y'),
                    ];
                })->values();
            return [
                'karyawan'    => $karyawan,
                'operasional' => $operasional,
            ];
        }

6. Detail Hitung Cepat

        public function mathDetail($userId)
        {
            $response = Http::get(
                'http://localhost/hrd_farika/index.php/api/indexdetailmath',
                ['user_id' => $userId]
            );
            if (!$response->successful()) {
                return response()->json(['data' => []], 502);
            }
            $data = collect($response->json()['data'] ?? []);
            $karyawan = $data->where('role', 'karyawan')->values();
            return response()->json([
                'data' => $karyawan
            ]);
        }

## Pada web.php
Menambahkan beberapa route, seperti: (Line 136-137)

1. Detail Report Test DISC 

        Route::get('/hrd/reports/result_test/{user_id}',[DashboardHrdController::class, 'discDetail']);

2. Detail Report Test Hitung Cepat

        Route::get('/hrd/reports/math-detail/{user_id}',[DashboardHrdController::class, 'mathDetail']);

======================================================================================================================================================

# Tambah Tab Daftar P1 $ P3 pada Peformance Management

## Blade
Lokasi code pada:

        views\dashboard\hrd\attendance\index.blade.php

Tambahan pada untuk Datatables
Lokasi code:

        public\assets\js\table\datatable.init.js

Line 118-143

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table1', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table2', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            let table = new DataTable('#table3', {
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'print'
                ]
            });
        });

## Controller
Lokasi code pada:

        Controllers\DashboardHrdController.php

Rincian:
Pada public function performance
1. Line 451-484
        
        // Total yg harus dinilai P1
        ->selectSub(function ($q) {
            $q->from('employees as e')
                ->selectRaw('COUNT(*)')
                ->whereColumn('e.PENILAI_1', 'users.nik');
        }, 'total_dinilai')

        // Total yg sudah dinilai P1
        ->selectSub(function ($q) use ($month, $year) {
            $q->from('evaluations as ev')
                ->selectRaw('COUNT(DISTINCT ev.NIK)')
                ->whereColumn('ev.NIKPENILAI', 'users.nik')
                ->where('ev.TIPEPENILAI', 'P1')
                ->whereMonth('ev.BULAN', $month)
                ->whereYear('ev.BULAN', $year);
        }, 'sudah_dinilai')

        // Total yg harus dinilai P3
        ->selectSub(function ($q) {
            $q->from('employees as e')
                ->selectRaw('COUNT(*)')
                ->whereColumn('e.PENILAI_3', 'users.nik');
        }, 'total_dinilai_p3')

        // Total yg sudah dinilai P3
        ->selectSub(function ($q) use ($month, $year) {
            $q->from('evaluations as ev')
                ->join('employees as e', 'e.nik', '=', 'ev.NIK')
                ->selectRaw('COUNT(DISTINCT ev.NIK)')
                ->whereColumn('ev.NIKPENILAI', 'users.nik')
                ->where('ev.TIPEPENILAI', 'P3')
                ->whereMonth('ev.BULAN', $month)
                ->whereYear('ev.BULAN', $year);
        }, 'sudah_dinilai_p3')

2. Edit Code Line 559-592

                ->map(function ($row) {
                    return [
                        'NIK' => $row->user->nik ?? '-',
                        'NAMA' => $row->user->name ?? '-',
                        'JABATAN' => $row->position->name ?? '-',
                        'LOKASI' => $row->LOKASI,
                        'P1' => $row->P1,
                        'P2' => $row->P2,
                        'P3' => $row->P3,
                        'ABSENSI' => $row->ABSENSI,
                        'CATATANP1' => $row->CATATANP1,
                        'CATATANP2' => $row->CATATANP2,
                        'CATATANP3' => $row->CATATANP3,
                        'total_dinilai' => $row->total_dinilai,
                        'sudah_dinilai' => $row->sudah_dinilai,
                        'total_dinilai_p3' => $row->total_dinilai_p3,
                        'sudah_dinilai_p3' => $row->sudah_dinilai_p3
                    ];
                });

            $penilai_1 = $data->where('total_dinilai', '>', 0)->values();
            $penilai_3 = $data->where('total_dinilai_p3', '>', 0)->values();

            return view('dashboard.hrd.attendance.index', [
                'performance_indicators' => $data,
                'penilai_1' => $penilai_1,
                'penilai_3' => $penilai_3,
                // 'indicator_individuals' => Indicator::where('type', 'individu')->get(),
                'indicator_teams' => DivisionIndicator::with('indicator', 'position')->whereHas('indicator')->get(),
                'divisions' => Division::all(),
                'positions' => Position::all(),
                'evaluations' => Evaluation::whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))->get(),
            ]);
        }

3. public function detailP1 -> Line 594 - 617

        public function detailP1($nik)
        {
            $bawahan = Employee::with('user')
                ->where('PENILAI_1', $nik)
                ->get();

            $evaluasi = DB::table('evaluations')
                ->where('TIPEPENILAI', 'P1')
                ->where('NIKPENILAI', $nik)
                ->pluck('NIK')
                ->unique()
                ->map(fn($v) => trim($v))
                ->toArray();
            $result = $bawahan->map(function ($item) use ($evaluasi) {
                $nikUser = $item->user->nik ?? null;
                $status = in_array($nikUser, $evaluasi);
                return [
                    'nik'    => $nikUser,
                    'name'   => $item->user->name ?? '-',
                    'status' => $status ? 'Sudah Dinilai' : 'Belum Dinilai'
                ];
            });
            return response()->json($result->values());
        }

4. public function detailP3 -> Line 619-642

        public function detailP3($nik)
        {
            $bawahan = Employee::with('user')
                ->where('PENILAI_3', $nik)
                ->get();

            $evaluasi = DB::table('evaluations')
                ->where('TIPEPENILAI', 'P3')
                ->where('NIKPENILAI', $nik)
                ->pluck('NIK')
                ->unique()
                ->map(fn($v) => trim($v))
                ->toArray();
            $result = $bawahan->map(function ($item) use ($evaluasi) {
                $nikUser = $item->user->nik ?? null;
                $status = in_array($nikUser, $evaluasi);
                return [
                    'nik'    => $nikUser,
                    'name'   => $item->user->name ?? '-',
                    'status' => $status ? 'Sudah Dinilai' : 'Belum Dinilai'
                ];
            });
            return response()->json($result->values());
        }

======================================================================================================================================================

# Halaman Lokasi Absen Android

## Blade
Tambahkan blade berikut.

        dashboard\absensi\index.blade.php

## Controller (Line 1445-1511)
Lokasi Controller:

        Controllers\DashboardController.php

Detail:
1. Menampilkan halaman absensi

        public function indexabsensi()
        {
            $lokasiabsensi = DB::connection('firebird')
                ->table('MASTERLOKASIABSENANDROID')
                ->select('KODELOKASI', 'NAMALOKASI', 'LATLANG', 'STATUS', 'STATUSDINASLUAR', 'AKTIFDINASLUAR', 'AKUNLKPM')
                ->orderBy('NAMALOKASI', 'asc')
                ->get();

            return view('dashboard.absensi.index', [
                'lokasiabsensi' => $lokasiabsensi
            ]);
        }

2. Melakukan create lokasi baru

        public function storeabsensi(Request $request)
            {
                $request->validate([
                    'NAMALOKASI' => 'required|string',
                    'KODELOKASI' => 'required|string',
                    'LATLANG' => 'required|string',
                    'STATUS' => 'required|in:Y,N',
                    'STATUSDINASLUAR' => 'required|in:Y,N',
                    'AKTIFDINASLUAR' => 'required|in:0,1',
                    'AKUNLKPM' => 'nullable|string',
                ]);

                DB::connection('firebird')->table('MASTERLOKASIABSENANDROID')->insert([
                    'NAMALOKASI' => $request->NAMALOKASI,
                    'KODELOKASI' => $request->KODELOKASI,
                    'LATLANG' => $request->LATLANG,
                    'STATUS' => $request->STATUS,
                    'STATUSDINASLUAR' => $request->STATUSDINASLUAR,
                    'AKTIFDINASLUAR' => $request->AKTIFDINASLUAR,
                    'AKUNLKPM' => $request->AKUNLKPM,
                ]);

                return redirect()->back()->with('success', 'Data berhasil disimpan');
            }

3. Melakukan update lokasi

        public function updateabsensi(Request $request, $kode)
        {
            $request->validate([
                'NAMALOKASI' => 'required|string',
                'KODELOKASI' => 'required|string',
                'LATLANG' => 'required|string',
                'STATUS' => 'required|in:Y,N',
                'STATUSDINASLUAR' => 'required|in:Y,N',
                'AKTIFDINASLUAR' => 'required|in:0,1',
                'AKUNLKPM' => 'nullable|string',
            ]);

            DB::connection('firebird')
                ->table('MASTERLOKASIABSENANDROID')
                ->where('KODELOKASI', $request->OLD_KODELOKASI)
                ->update([
                    'KODELOKASI' => $request->KODELOKASI,
                    'NAMALOKASI' => $request->NAMALOKASI,
                    'LATLANG' => $request->LATLANG,
                    'STATUS' => $request->STATUS,
                    'STATUSDINASLUAR' => $request->STATUSDINASLUAR,
                    'AKTIFDINASLUAR' => $request->AKTIFDINASLUAR,
                    'AKUNLKPM' => $request->AKUNLKPM,
                ]);

            return redirect()->route('absensi.index')->with('success', 'Data berhasil diupdate');
        }

## Route ->web.php
Tambahkan route berikut(Line 221-223)

1. Menampilkan halaman tes beton

        Route::get('/absensi', [DashboardController::class, 'indexabsensi'])->name('absensi.index');

2. Melakukan create lokasi
        Route::post('/absensi/store', [DashboardController::class, 'storeabsensi'])->name('absensi.store');

3. Melakukan update Lokasi
        Route::put('/absensi/update/{kode}', [DashboardController::class, 'updateabsensi'])->name('absensi.update');


======================================================================================================================================================

# Menghubungkan Ke FireBird

## Providers
Lokasi Code:

        app\Providers\AppServiceProvider.php

Detail -> Line 29-40

        public function boot(): void
        {
            DB::extend('firebird', function ($config, $name) {
                $dsn = "firebird:dbname={$config['database']};charset={$config['charset']}";
                $pdo = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password']
                );
                return new Connection($pdo, $config['database'], $config['prefix'] ?? '', $config);
            });
        }

## Config
Lokasi code: 

        config\database.php

Detail -> 116-123

        'firebird' => [
            'driver'   => 'firebird',
            'host'     => env('FIREBIRD_HOST'),
            'database' => env('FIREBIRD_HOST') . ':' . env('FIREBIRD_DATABASE'),
            'username' => env('FIREBIRD_USERNAME'),
            'password' => env('FIREBIRD_PASSWORD'),
            'charset'  => 'UTF8',
        ],


## Env
Lokasi code:

        one_dashboard\.env

Detail -> Line 31-34

        FIREBIRD_HOST=10.10.1.146
        FIREBIRD_DATABASE=D:/didiriwanda/database/04012026/FARIKA2020.TCS
        FIREBIRD_USERNAME=SYSDBA
        FIREBIRD_PASSWORD=mixer_center

======================================================================================================================================================

# Tes Beton (CI->Laravel)

## Blade
Tambahkan blade berikut:

        dashboard\tesbeton\index.blade.php
        dashboard\tesbeton\detail.blade.php

Tambahan code pada dashboard
Lokasi:

        dashboard\index.blade.php

Detail -> Line 448-522

        <div class="row">
            <div class="col-xl-12">
                <div class="card courses-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Test Beton</h5>
                        <a href="{{ route('tesbeton.index') }}"
                            class="link link-primary fs-13 text-muted text-decoration-underline">See All<i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                    <div class="card-body">
                        <div class="table-box table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="text-center">
                                        <th width="5%">No</th>
                                        <th>TANGGAL</th>
                                        <th>KODE JADWAL</th>
                                        <th>PELANGGAN</th>
                                        <th>CABANG</th>
                                        <th>MUTU</th>
                                        <th>PRINT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tesbeton as $ts)
                                        @php
                                            $mutubeton1 = $ts->MUTUBETON1;
                                            if ($ts->MUTUBETON1 == 'BP') {
                                                $mutubeton1 = 'BATU PECAH';
                                            } elseif ($ts->MUTUBETON1 == 'BK') {
                                                $mutubeton1 = 'BATU KERIKIL';
                                            } elseif ($ts->MUTUBETON1 == 'BSCREANING') {
                                                $mutubeton1 = 'BATU SCREANING';
                                            } elseif ($ts->MUTUBETON1 == 'MORTAR') {
                                                $mutubeton1 = 'MORTAR';
                                            }
                                        @endphp
                                        <tr class="text-center">
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                <p class="text-muted mb-0 font-size-12">
                                                    Jadwal :
                                                    {{ \Carbon\Carbon::parse($ts->TANGGALJADWAL)->format('d M, Y') }}
                                                </p>
                                                <p class="text-muted mb-0 font-size-12">
                                                    Tiket :
                                                    {{ \Carbon\Carbon::parse($ts->TANGGALTIKET)->format('d M, Y') }}
                                                </p>
                                            </td>
                                            <td>{{ $ts->KODEJADWAL }}</td>
                                            <td>{{ $ts->PELANGGAN }}</td>
                                            <td>{{ $ts->CABANG }}</td>
                                            <td class="text-center">
                                                <p class="text-muted mb-0 font-size-12">
                                                    {{ $ts->KELAS }} / {{ $ts->MUTUBETON2 }} / SLUMP
                                                    {{ intval($ts->SLUMP) }}
                                                </p>
                                                <p class="text-muted mb-0 font-size-12">
                                                    {{ $mutubeton1 }}
                                                </p>
                                            </td>
                                            <td>
                                                <a href="{{ route('tesbeton.detail', encrypt($ts->KODEJADWAL)) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

## Controller -> DashboardController.php
1. Untuk Dashboard -> Line 284-280 -> tepatnya di dalam public function index

        public function index(Request $request)
        {

        // code lain

        // Card Tes Beton
        $nikLogin = auth()->user()->nik;
        $tesbeton = DB::connection('firebird')
            ->table('TIKET as TK')
            ->join('JADWAL as JD', 'JD.KODEJADWAL', '=', 'TK.KODEJADWAL')
            ->select(
                'TK.KODEJADWAL',
                'TK.PELANGGAN',
                'TK.CABANG',
                'TK.KELAS',
                'TK.MUTUBETON1',
                'TK.MUTUBETON2',
                'TK.SLUMP',
                'JD.TANGGAL as TANGGALJADWAL',
                'TK.TANGGAL as TANGGALTIKET',
                'JD.CHECKEDBY',
                'JD.PREPAREDBY',
                'JD.TTD_CHECKEDBY',
                'JD.TTD_PREPAREDBY'
            )
            ->whereNotNull('JD.STATUSREQUEST')
            ->where(function ($query) use ($nikLogin) {
                $query->where(function ($q) use ($nikLogin) {
                    $q->where('JD.CHECKEDBY', $nikLogin)
                        ->whereNull('JD.TTD_CHECKEDBY');
                })
                    ->orWhere(function ($q) use ($nikLogin) {
                        $q->where('JD.PREPAREDBY', $nikLogin)
                            ->whereNull('JD.TTD_PREPAREDBY');
                    });
            })
            ->distinct()
            ->get();

        return view('dashboard.index', [
            'tesbeton' => $tesbeton,

            // code lain

            ]);
        }

2. Menampilkan halaman Tes Beton (Line 1515-1578)

        public function indextesbeton(Request $request)
        {
            $nikLogin = auth()->user()->nik;
            $tesbeton = DB::connection('firebird')
                ->table('TIKET as TK')
                ->join('JADWAL as JD', 'JD.KODEJADWAL', '=', 'TK.KODEJADWAL')
                ->select(
                    'TK.KODEJADWAL',
                    'TK.PELANGGAN',
                    'TK.CABANG',
                    'TK.KELAS',
                    'TK.MUTUBETON1',
                    'TK.MUTUBETON2',
                    'TK.SLUMP',
                    'JD.TANGGAL as TANGGALJADWAL',
                    'TK.TANGGAL as TANGGALTIKET'
                )
                ->where('JD.STATUSREQUEST', 1)
                ->where(function ($query) {
                    $query->whereNotNull('JD.CHECKEDBY')
                        ->orWhereNotNull('JD.PREPAREDBY');
                })
                ->when($request->startDate, function ($query) use ($request) {
                    $query->where('TK.TANGGAL', $request->startDate);
                })
                ->when(
                    $request->listCabang && $request->listCabang !== 'SEMUA CABANG',
                    function ($query) use ($request) {
                        $query->where('TK.CABANG', $request->listCabang);
                    }
                )
                // Filter Login
                ->when(
                    !$request->startDate &&
                        (!$request->listCabang || $request->listCabang === 'SEMUA CABANG'),
                    function ($query) use ($nikLogin) {
                        $query->where(function ($q) use ($nikLogin) {
                            $q->where(function ($sub) use ($nikLogin) {
                                $sub->where('JD.CHECKEDBY', $nikLogin)
                                    ->whereNull('JD.TTD_CHECKEDBY');
                            })
                                ->orWhere(function ($sub) use ($nikLogin) {
                                    $sub->where('JD.PREPAREDBY', $nikLogin)
                                        ->whereNull('JD.TTD_PREPAREDBY');
                                });
                        });
                    }
                )
                ->distinct()
                ->get();

            // List Cabang
            $cabang = DB::connection('firebird')
                ->table('TIKET')
                ->select('CABANG')
                ->distinct()
                ->orderBy('CABANG')
                ->get();

            return view('dashboard.tesbeton.index', [
                'tesbeton' => $tesbeton,
                'cabang' => $cabang,
            ]);
        }

3. Menampilkan Halaman Detail Tes Beton (Line 1580-1738)

        public function detailtesbeton($KODEJADWAL)
        {
            $KODEJADWAL = decrypt($KODEJADWAL);

            // Base Query
            $baseQuery = DB::connection('firebird')
                ->table('TESTBETON as TB')
                ->join('JADWAL as JD', 'TB.KODEJADWAL', '=', 'JD.KODEJADWAL')
                ->join('MASTERPROYEK as MP', 'JD.KODEPROYEK', '=', 'MP.KODE')
                ->where('JD.KODEJADWAL', $KODEJADWAL);

            // Master Data
            $masterTes = (clone $baseQuery)
                ->select(
                    'JD.KODEJADWAL',
                    'JD.NAMAPELANGGAN',
                    'MP.NAMAPROYEK',
                    'JD.LOKASI as LOKASIPROYEK',
                    'TB.BATCH',
                    'JD.TANGGAL',
                    'TB.TANGGALTEST',
                    'TB.UMUR',
                    'JD.MUTUBETON',
                    'JD.MUTUBETON1',
                    'JD.MUTUBETON2',
                    'JD.SLUMP',
                    'TB.KN',
                    'TB.KG',
                    'TB.PREDIKSI',
                    'TB.KET',
                    'TB.BERAT',
                    'TB.NAMA',
                    'TB.LEBIHKURANG',
                    'JD.CHECKEDBY',
                    'JD.PREPAREDBY',
                    'JD.TTD_CHECKEDBY',
                    'JD.TTD_PREPAREDBY',
                    'JD.TANGGAL_ACC'
                )
                ->orderBy('TB.UMUR')
                ->orderBy('TB.BATCH')
                ->orderBy('JD.MUTUBETON')
                ->orderBy('JD.TANGGAL')
                ->get();

            $beton = $masterTes->first();
            if (!$beton) {
                abort(404);
            }

            // Jenis Test
            $jenis = DB::connection('firebird')
                ->table('TESTBETON')
                ->where('KODEJADWAL', $KODEJADWAL)
                ->select('JENISTEST')
                ->get();
            $jenis = $jenis->first();

            // Nama User
            $namaCheckedBy  = User::where('nik', $beton->CHECKEDBY)->first();
            $namaPreparedBy = User::where('nik', $beton->PREPAREDBY)->first();

            // Detail Umur 7 Hari
            $detailTes7 = (clone $baseQuery)
                ->where('TB.UMUR', '7.00')
                ->select(
                    'JD.NAMAPELANGGAN',
                    'MP.NAMAPROYEK',
                    'JD.LOKASI as LOKASIPROYEK',
                    'TB.BATCH',
                    'JD.TANGGAL',
                    'TB.TANGGALTEST',
                    'TB.UMUR',
                    'JD.MUTUBETON',
                    'JD.MUTUBETON2',
                    'TB.SLUMP',
                    'TB.KN',
                    'TB.KG',
                    'TB.PREDIKSI',
                    'TB.KET',
                    'TB.BERAT',
                    'TB.NAMA',
                    'TB.LEBIHKURANG',
                )
                ->orderBy('TB.UMUR')
                ->orderBy('TB.BATCH')
                ->orderBy('JD.MUTUBETON')
                ->orderBy('JD.TANGGAL')
                ->get();

            // Detail Umur 14 Hari
            $detailTes14 = (clone $baseQuery)
                ->where('TB.UMUR', '14.00')
                ->select(
                    'JD.NAMAPELANGGAN',
                    'MP.NAMAPROYEK',
                    'JD.LOKASI as LOKASIPROYEK',
                    'TB.BATCH',
                    'JD.TANGGAL',
                    'TB.TANGGALTEST',
                    'TB.UMUR',
                    'JD.MUTUBETON',
                    'JD.MUTUBETON2',
                    'TB.SLUMP',
                    'TB.KN',
                    'TB.KG',
                    'TB.PREDIKSI',
                    'TB.KET',
                    'TB.BERAT',
                    'TB.NAMA',
                    'TB.LEBIHKURANG'
                )
                ->orderBy('TB.UMUR')
                ->orderBy('TB.BATCH')
                ->orderBy('JD.MUTUBETON')
                ->orderBy('JD.TANGGAL')
                ->get();

            // Detail Umur 28 Hari
            $detailTes28 = (clone $baseQuery)
                ->where('TB.UMUR', '28.00')
                ->select(
                    'JD.NAMAPELANGGAN',
                    'MP.NAMAPROYEK',
                    'JD.LOKASI as LOKASIPROYEK',
                    'TB.BATCH',
                    'JD.TANGGAL',
                    'TB.TANGGALTEST',
                    'TB.UMUR',
                    'JD.MUTUBETON',
                    'JD.MUTUBETON2',
                    'TB.SLUMP',
                    'TB.KN',
                    'TB.KG',
                    'TB.PREDIKSI',
                    'TB.KET',
                    'TB.BERAT',
                    'TB.NAMA',
                    'TB.LEBIHKURANG',
                )
                ->orderBy('TB.UMUR')
                ->orderBy('TB.BATCH')
                ->orderBy('JD.MUTUBETON')
                ->orderBy('JD.TANGGAL')
                ->get();

            return view('dashboard.tesbeton.detail', [
                'beton'           => $beton,
                'jenis'           => $jenis,
                'detailTes7'      => $detailTes7,
                'detailTes14'     => $detailTes14,
                'detailTes28'     => $detailTes28,
                'namaCheckedBy'   => $namaCheckedBy,
                'namaPreparedBy'  => $namaPreparedBy,
            ]);
        }

4. Untuk melakukan approve dan menggenerate QR (Line 1737-1827)

        public function concrete_approval(Request $request, $KODEJADWAL)
        {
            $KODEJADWAL = decrypt($KODEJADWAL);
            $request->validate([
                'field' => 'required|string|in:TTD_CHECKEDBY,TTD_PREPAREDBY',
            ]);

            $jadwal = DB::connection('firebird')
                ->table('JADWAL')
                ->where('KODEJADWAL', $KODEJADWAL)
                ->get();
            $jadwal = $jadwal->first();
            if (!$jadwal) {
                abort(404);
            }

            $nikLogin = auth()->user()->nik;
            $field = $request->field;
            if ($field === 'TTD_CHECKEDBY' && $nikLogin !== $jadwal->CHECKEDBY) {
                abort(403, 'Anda tidak berhak melakukan approve sebagai Checked By.');
            }
            if ($field === 'TTD_PREPAREDBY' && $nikLogin !== $jadwal->PREPAREDBY) {
                abort(403, 'Anda tidak berhak melakukan approve sebagai Prepared By.');
            }

            // Ambil Data Detail Beton
            $data = DB::connection('firebird')
                ->table('TESTBETON as TB')
                ->join('JADWAL as JD', 'TB.KODEJADWAL', '=', 'JD.KODEJADWAL')
                ->join('MASTERPROYEK as MP', 'JD.KODEPROYEK', '=', 'MP.KODE')
                ->where('JD.KODEJADWAL', $KODEJADWAL)
                ->select(
                    'JD.NAMAPELANGGAN',
                    'JD.TANGGAL',
                    'JD.MUTUBETON',
                    'JD.MUTUBETON1',
                    'JD.MUTUBETON2',
                    'JD.CHECKEDBY',
                    'JD.PREPAREDBY',
                    'TB.JENISTEST',
                    'TB.TANGGALTEST',
                    'TB.SLUMP'
                )
                ->get();
            $data = $data->first();
            if (!$data) {
                abort(404, 'Data tidak ditemukan');
            }

            // Ambil Nama Approver
            $namaCheckedBy  = User::where('nik', $data->CHECKEDBY)->first();
            $namaPreparedBy = User::where('nik', $data->PREPAREDBY)->first();
            $approverName = $field === 'TTD_CHECKEDBY'
                ? ($namaCheckedBy->name ?? '-')
                : ($namaPreparedBy->name ?? '-');

            // Format Mutu Beton
            $mutuBeton = trim("{$data->MUTUBETON} {$data->MUTUBETON1} {$data->MUTUBETON2}");
            $slump = intval($data->SLUMP);
            $mutuAngka = intval(substr($data->MUTUBETON, 2));
            $nilaiFc   = ($mutuAngka * 0.83) / 10.197;
            if ($data->JENISTEST === 'Silinder') {
                $mutuBeton .= " SLUMP {$slump} (fc " . number_format($nilaiFc, 2) . ")";
                $jenisTes  = "{$data->JENISTEST} (Luas Bidang Tekan : 176,625 cm2)";
            } else {
                $mutuBeton .= " SLUMP {$slump}";
                $jenisTes  = "{$data->JENISTEST} (Luas Bidang Tekan : 225 cm2)";
            }

            // Generate QR Content
            $qrContent =
                "Nama Pelanggan : {$data->NAMAPELANGGAN}\n" .
                "Mutu Beton : {$mutuBeton}\n" .
                "Jenis Tes : {$jenisTes}\n" .
                "Approver : {$approverName}\n" .
                "Tanggal Cor : " . date('d-m-Y', strtotime($data->TANGGAL)) . "\n" .
                "Tanggal ACC : " . now()->format('d-m-Y');

            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='. urlencode($qrContent);

            // Update Database
            DB::connection('firebird')
                ->table('JADWAL')
                ->where('KODEJADWAL', $KODEJADWAL)
                ->update([
                    $field => $qrUrl,
                    'TANGGAL_ACC' => now()->format('Y-m-d H:i:s')
                ]);

            return back()->with('success', 'Approval berhasil disimpan');
        }

5. Untuk melakukan cancel approvel

        public function cancel_approval(Request $request, $KODEJADWAL)
        {
            $KODEJADWAL = decrypt($KODEJADWAL);
            $request->validate([
                'field' => 'required|string|in:TTD_CHECKEDBY,TTD_PREPAREDBY',
            ]);

            $jadwal = DB::connection('firebird')
                ->table('JADWAL')
                ->where('KODEJADWAL', $KODEJADWAL)
                ->get();
            $jadwal = $jadwal->first();
            if (!$jadwal) {
                abort(404);
            }

            $nikLogin = auth()->user()->nik;
            $field = $request->field;
            if ($field === 'TTD_CHECKEDBY' && $nikLogin !== $jadwal->CHECKEDBY) {
                abort(403, 'Anda tidak berhak membatalkan approve Checked By.');
            }
            if ($field === 'TTD_PREPAREDBY' && $nikLogin !== $jadwal->PREPAREDBY) {
                abort(403, 'Anda tidak berhak membatalkan approve Prepared By.');
            }

            DB::connection('firebird')
                ->table('JADWAL')
                ->where('KODEJADWAL', $KODEJADWAL)
                ->update([
                    $field => null
                ]);

            return back()->with('cancel', 'Approval berhasil dibatalkan');
        }

## Route -> web.php
Tambahkan route berikut. (Line 226-228)

1. Menampilkan halaman tes beton

        Route::get('/tes_beton', [DashboardController::class, 'indextesbeton'])->name('tesbeton.index');

2. Menampilkan halaman detail tes beton

        Route::get('/tesbeton/detail/{KODEJADWAL}', [DashboardController::class, 'detailtesbeton'])->name('tesbeton.detail');

3. Melakukan Approve dan generate QR

        Route::post('/concrete-approval/{KODEJADWAL}',[DashboardController::class, 'concrete_approval'])->name('concrete.approval');

4. Melakukan Cancel Approvel

        Route::post('/tesbeton/{KODEJADWAL}/cancel-approval', [DashboardController::class, 'cancel_approval'])->name('cancel.approval');

## Tambahan Code JS / Sweet Alert
Lokasi code:

        public\assets\js\ui\sweetalert.init.js

Detail -> line 16-66

        $(document).on('click', '[data-alert="approveConfirm"]', function () {
            let button = this;
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Approve",
                ...commonAlertOptions
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest("form").submit();
                }
            });
        });

        $(document).on('click', '[data-alert="approveCancel"]', function () {
            let button = this;
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                ...commonAlertOptions
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest("form").submit();
                }
            });
        });

        function SuccessAlert() {
            Swal.fire({
                position: "center",
                icon: "success",
                title: "You have approved",
                showConfirmButton: false,
                timer: 1500,
            });
        }

        function SuccessCancelAlert() {
            Swal.fire({
                position: "center",
                icon: "success",
                title: "You have cancelled",
                showConfirmButton: false,
                timer: 1500,
            });
        }


## Pada CI -> Marketing

1. File PHP
Lokasi code

        farika_gps\application\views\marketing\test_beton.php

Detail code yg di tambah (line 309-342):

        // Button Request
        pageBody.on('click', '.doRequest', function(e){
            e.preventDefault();
            const dataId = $(this).data('id');
            if (!confirm('Apakah Anda yakin ingin melakukan request ini?')) {
                return;
            }
            $.ajax({
                url: '<?= base_url('marketing/button_request') ?>',
                type: 'POST',
                data: { dataId: dataId },
                dataType: 'json',
                success: function(res){
                    if(res.status){
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                },
                error: function(){
                    alert('Terjadi kesalahan');
                }
            });
        });

2. Controller
Lokasi code

        farika_gps\application\controllers\Marketing.php

Detail code yg ditambah (line 10472-10528)-> tepatnya pada public function list_testbeton()

        // Button Request
        $btnReq = '';
        $masterTes1   = $this->farika->get_where('TESTBETON', ['KODEJADWAL' => $row->KODEJADWAL]);
        $masterJadwal = $this->farika->get_where('JADWAL', ['KODEJADWAL' => $row->KODEJADWAL]);
        if ($masterTes1->num_rows() > 0) {
            $jadwal = $masterJadwal->row();
            $statusRequest = $jadwal->STATUSREQUEST ?? null;
            $ttdCheckedBy  = $jadwal->TTD_CHECKEDBY ?? null;
            $ttdPreparedBy = $jadwal->TTD_PREPAREDBY ?? null;
            $CheckedBy  = $jadwal->CHECKEDBY ?? null;
            $PreparedBy = $jadwal->PREPAREDBY ?? null;
            if (empty($CheckedBy) || empty($PreparedBy)) {
                $btnReq = '
                <td class="text-center">
                    <button class="btn btn-light btn-sm" disabled>
                        <i class="bx bx-file me-1"></i> BELUM ADA DATA
                    </button>
                </td>';
            }
            elseif (
                $statusRequest == 1 &&
                !empty($ttdCheckedBy) &&
                !empty($ttdPreparedBy)
            ) {
                $btnReq = '
                <td class="text-center">
                    <button class="btn btn-success btn-sm" disabled>
                        <i class="bx bx-check me-1"></i> SUDAH ACC
                    </button>
                </td>';
            }
            elseif (!is_null($statusRequest)) {
                $btnReq = '
                <td class="text-center">
                    <button class="btn btn-warning btn-sm" disabled>
                        <i class="bx bx-time me-1"></i> MENUNGGU ACC
                    </button>
                </td>';
            }
            else {
                $btnReq = '
                <td class="text-center">
                    <button data-id="' . $row->KODEJADWAL . '" 
                        type="button" 
                        class="btn btn-primary btn-sm doRequest">
                        <i class="bx bx-file me-1"></i> REQUEST
                    </button>
                </td>';
            }
        } else {
            $btnReq = '
            <td class="text-center">
                <button class="btn btn-light btn-sm" disabled>
                    <i class="bx bx-file me-1"></i> BELUM ADA DATA
                </button>
            </td>';
        }

======================================================================================================================================================

# Middlewere

1. Membuat Middlewere

        php artisan make:Middleware RoleModdlewere

2. Code pada RoleModdlewere
Lokasi code:

        one_dashboard\app\Http\Middleware\RoleMiddleware.php

Code lengkap:

        class RoleMiddleware
        {
            public function handle(Request $request, Closure $next): Response
            {
                if (!Auth::check()) {
                    abort(403);
                }

                $user = Auth::user();
                $positionName = $user->employee?->position?->name;

                $allowed =
                    $user->role_id === 1 ||
                    $user->role_id === 6 ||
                    (
                        in_array($user->role_id, [3, 4]) &&
                        Str::contains($positionName, 'HRD')
                    );

                if (!$allowed) {
                    abort(403);
                }

                return $next($request);
            }
        }

3. Daftar middlewere
Lokasi code

        one_dashboard\bootstrap\app.php

Detail code:

        return Application::configure(basePath: dirname(__DIR__))
            ->withRouting(
                web: __DIR__ . '/../routes/web.php',
                api: __DIR__ . '/../routes/api.php',
                commands: __DIR__ . '/../routes/console.php',
                health: '/up',
            )
            ->withMiddleware(function (Middleware $middleware): void {
                $middleware->append(HandleCors::class);

                $middleware->alias([
                    'auth:sanctum' => EnsureFrontendRequestsAreStateful::class,
                    'jwt.verify' => Authenticate::class,
                    'auth' => \App\Http\Middleware\Authenticate::class,
                    'roleHRD' => RoleMiddleware::class,                                             //code yg di tambah
                ]);
            })
            ->withExceptions(function (Exceptions $exceptions): void {
                //
            })->create();

4. Penerapan pada web.php

        // untuk banyak route
        Route::middleware('roleHRD')->group(function () {
            // Route  
        });

        // untuk satu route, contoh:
        Route::resource('employee_management', EmployeeManagementController::class)->middleware('roleHRD');

======================================================================================================================================================


# API FONNTE (Login dengan OTP) -> Marketing -> CI3

## file PHP
Lokasi Code:

        farika_gps\application\views\auth\login.php

Code yg di ubah/ditambah:
1. Otp Box (Line 137-149)

        <form id="otpForm">
            <div class="d-flex justify-content-center gap-3">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <input type="tel"
                        class="form-control form-control-lg text-center two-step otp-input"
                        maxlength="1"
                        id="digit<?= $i ?>"
                        onkeyup="moveToNext(this, <?= $i + 1 ?>)">
                <?php endfor; ?>
            </div>
            <span id="otpErr" class="text-danger d-block text-center mt-2"></span>
            <input type="hidden" id="user_id" name="user_id">
        </form>

2. Script (Line 430-543)

        btnReqOTP.on('click', function(e) {
            e.preventDefault();
            let personCode = $('#akunUser').val();
            let phoneNo = $('#phoneUser').val();
            if (phoneNo === '') {
                $('#phoneErr').text('Please insert your phone number');
                return;
            }
            $('#phoneErr').text('');
            $.ajax({
                url: '<?= base_url('auth/otp_req') ?>',
                method: 'POST',
                data: {
                    phoneNo: phoneNo,
                    personCode: personCode
                },
                dataType: 'JSON',
                beforeSend: function() {
                    $('#btnReqOTP').prepend(iconLoad);
                    $('#btnReqOTP').attr('disabled', true);
                },
            }).done(function(res) {
                $('#btnReqOTP').empty().text('Masuk').removeAttr('disabled');
                if (res.error) {
                    $('#akunUserErr').text(res.message);
                    return;
                }
                if (res.success) {
                    if (res.skip_otp) {
                        window.location.href = res.redirect;
                        return;
                    }
                    $('#user_id').val(res.user_id);
                    pageLogin.hide();
                    pageChoose.hide();
                    pageOTP.show();
                }
            });
        });

        btnConfirm.on('click', function(e) {
            e.preventDefault();
            let otp = '';
            for (let i = 1; i <= 4; i++) {
                otp += $('#digit' + i).val();
            }
            if (otp.length !== 4) {
                $('#otpErr').text('OTP harus 4 digit');
                return;
            }
            $('#otpErr').text('');
            $.ajax({
                url: '<?= base_url('auth/verify_otp') ?>',
                method: 'POST',
                data: {
                    user_id: $('#user_id').val(),
                    otp: otp
                },
                dataType: 'JSON',
                beforeSend: function() {
                    $('#btnConfirm').prepend(iconLoad);
                    $('#btnConfirm').attr('disabled', true);
                },
            }).done(function(res) {
                $('#btnConfirm').empty().text('Confirm').removeAttr('disabled');
                if (res.error) {
                    $('#otpErr').text(res.message);
                    $('.otp-input').val('');
                    $('#digit1').focus();
                    return;
                }
                if (res.success) {
                    $('#otpForm')[0].reset();
                    location.href = res.redirect;
                    $('#btnConfirm').empty();
                    $('#btnConfirm').removeAttr('disabled');
                    $('#btnConfirm').text('Confirm');
                }
            });
        });
        const totalDigits = 4;

        // Auto focus ke digit pertama saat OTP muncul
        $('#digit1').focus();

        // Hanya angka + auto pindah
        $(document).on('input', '.otp-input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            let id = parseInt(this.id.replace('digit', ''));
            if (this.value.length === 1 && id < totalDigits) {
                $('#digit' + (id + 1)).focus();
            }
        });

        // Backspace kembali
        $(document).on('keydown', '.otp-input', function(e) {
            let id = parseInt(this.id.replace('digit', ''));
            if (e.key === "Backspace" && this.value === '' && id > 1) {
                $('#digit' + (id - 1)).focus();
            }
        });

        // Support paste 4 digit langsung isi semua
        $(document).on('paste', '.otp-input', function(e) {
            let pasteData = e.originalEvent.clipboardData.getData('text');
            pasteData = pasteData.replace(/[^0-9]/g, '');
            if (pasteData.length === totalDigits) {
                for (let i = 0; i < totalDigits; i++) {
                    $('#digit' + (i + 1)).val(pasteData[i]);
                }
                $('#digit' + totalDigits).focus();
            }
            e.preventDefault();
        });

## Controller
Lokasi code:

        farika_gps\application\controllers\Auth.php

Code yang diubah/ditambah:

1. otp_req (Line 745-856)

        public function otp_req()
        {
            if ($this->input->is_ajax_request()) {
                $this->load->helper('string');
                $personCode = $this->input->post('personCode');
                $phoneNo = $this->input->post('phoneNo');
                if (
                    $phoneNo == "082283893575" ||
                    $phoneNo == "08117534578" 
                    // ||$phoneNo == "6285668733336"
                ) {
                    $qUser = $this->db->get_where('users', ['personcode' => $personCode]);
                    if ($qUser->num_rows() > 0) {
                        $userData = $qUser->row();
                        if ($userData->is_active == 1) {
                            $data = array(
                                'personcode' => $userData->personcode,
                                'username' => $userData->username,
                                'person_address' => $userData->person_address,
                                'company' => $userData->company,
                                'job_title' => $userData->job_title,
                                'person_number' => $userData->person_number,
                                'valid_date' => date('d-m-Y', strtotime($userData->valid_date)),
                                'note' => $userData->note,
                                'ticketing_order' => $userData->ticketing_order,
                                'compressive_test' => $userData->compressive_test,
                                'accounts_receivable' => $userData->accounts_receivable,
                                'phone' => $userData->phone,
                                'email'     => $userData->email,
                                'role_id'   => $userData->role_id,
                                'images' => $userData->images
                            );
                            $this->session->set_userdata($data);
                            if ($userData->role_id == 1) {
                                $redirect = base_url('admin');
                            } elseif ($userData->role_id == 2) {
                                $redirect = base_url('user');
                            } elseif ($userData->role_id == 4) {
                                $redirect = base_url('marketing');
                            } elseif ($userData->role_id == 5) {
                                $redirect = base_url('direktur');
                            } elseif ($userData->role_id == 6) {
                                $redirect = base_url('survey');
                            } elseif ($userData->role_id == 7) {
                                $redirect = base_url('kaqc');
                            } elseif ($userData->role_id == 9) {
                                $redirect = base_url('accounting');
                            }
                            echo json_encode([
                                'success' => true,
                                'skip_otp' => true,
                                'redirect' => $redirect
                            ]);
                            return;
                        }
                    }
                } else {
                    $phoneData = $this->db->get_where('users', [
                        'phone' => $phoneNo,
                        'personcode' => $personCode
                    ]);
                    if ($phoneData->num_rows() > 0) {
                        $user = $phoneData->row();
                        $userId = $user->user_id;
                        $generateToken = mt_rand(1000, 9999); // 4 digit OTP
                        $otpExpired = $this->config->item('otp_expired_minutes');
                        $now = new DateTime();
                        $now->modify("+{$otpExpired} minutes");
                        $expiredAt = $now->format('Y-m-d H:i:s');
                        if ($this->send_message_gateway($phoneNo, $generateToken) == TRUE) {
                            $cek = $this->db->get_where('user_login_logs', [
                                'user_id' => $userId
                            ]);
                            if ($cek->num_rows() > 0) {
                                $this->db->where('user_id', $userId);
                                $this->db->update('user_login_logs', [
                                    'token' => password_hash($generateToken, PASSWORD_DEFAULT),
                                    'expired_at' => $expiredAt,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            } else {
                                $this->db->insert('user_login_logs', [
                                    'user_id' => $userId,
                                    'token' => password_hash($generateToken, PASSWORD_DEFAULT),
                                    'expired_at' => $expiredAt,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                            $output = array(
                                'success' => true,
                                'message' => 'Successfully request an OTP number',
                                'user_id' => $userId
                            );
                        } else {
                            $output = array(
                                'error' => true,
                                'message' => 'Failed to send OTP via WhatsApp'
                            );
                        }
                    } else {
                        $output = array(
                            'error' => true,
                            'message' => 'Your phone number is not registered'
                        );
                    }
                }
                echo json_encode($output);
            } else {
                echo 'No direct script access allowed';
                exit();
            }
        }

2. send_message_gateway (Line 1173-1200)

        private function send_message_gateway($phone, $otp)
        {
            $token = $this->config->item('fonnte_token');
            $otpExpired = $this->config->item('otp_expired_minutes');
            $message = "PT. FARIKA RIAU PERKASA\nGunakan OTP ini untuk Login\nKode OTP Anda Adalah: $otp\nNode: Kode ini hanya berlaku selama $otpExpired menit.";
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://api.fonnte.com/send",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => array(
                    "Authorization: $token",
                    "Content-Type: application/json"
                ),
                CURLOPT_POSTFIELDS => json_encode([
                    "target" => $phone,
                    "message" => $message
                ])
            ));
            $response = curl_exec($curl);
            curl_close($curl);
            $result = json_decode($response, true);
            if (isset($result['status']) && $result['status'] == true) {
                return TRUE;
            } else {
                return FALSE;
            }
        }

3. verify_otp (Line 1203-1310)

        public function verify_otp()
        {
            if (!$this->input->is_ajax_request()) {
                show_404();
            }
            $userId  = $this->input->post('user_id');
            $otpInput = $this->input->post('otp');
            $tokenData = $this->db->get_where('user_login_logs', [
                'user_id' => $userId
            ])->row();
            if (!$tokenData) {
                echo json_encode([
                    'error' => true,
                    'message' => 'OTP not found'
                ]);
                return;
            }
            if (strtotime($tokenData->expired_at) < time()) {
                echo json_encode([
                    'error' => true,
                    'message' => 'OTP expired'
                ]);
                return;
            }
            if (!password_verify($otpInput, $tokenData->token)) {
                echo json_encode([
                    'error' => true,
                    'message' => 'Wrong OTP number'
                ]);
                return;
            }
            // Hapus OTP setelah sukses
            // $this->db->where('user_id', $userId);
            // $this->db->delete('user_login_logs');

            // Ambil data user
            $qUser = $this->db->get_where('users', [
                'user_id' => $userId
            ]);
            if ($qUser->num_rows() == 0) {
                echo json_encode([
                    'error' => true,
                    'message' => 'User not found'
                ]);
                return;
            }

            $userData = $qUser->row();
            if ($userData->is_active != 1) {
                echo json_encode([
                    'error' => true,
                    'message' => 'Users is not active, please contact administrator'
                ]);
                return;
            }

            // Set session
            $data = [
                'personcode' => $userData->personcode,
                'username' => $userData->username,
                'person_address' => $userData->person_address,
                'company' => $userData->company,
                'job_title' => $userData->job_title,
                'person_number' => $userData->person_number,
                'valid_date' => date('d-m-Y', strtotime($userData->valid_date)),
                'note' => $userData->note,
                'ticketing_order' => $userData->ticketing_order,
                'compressive_test' => $userData->compressive_test,
                'accounts_receivable' => $userData->accounts_receivable,
                'phone' => $userData->phone,
                'email' => $userData->email,
                'role_id' => $userData->role_id,
                'images' => $userData->images
            ];
            $this->session->set_userdata($data);

            // Redirect berdasarkan role
            if ($userData->role_id == 1) {
                $redirect = base_url('admin');
            } elseif ($userData->role_id == 2) {
                $dateNow = date('Y-m-d');
                if (strtotime($userData->valid_date) < strtotime($dateNow)) {
                    echo json_encode([
                        'error' => true,
                        'message' => 'Masa berlaku anda habis, harap hubungi administrator'
                    ]);
                    return;
                }
                $redirect = base_url('user');
            } elseif ($userData->role_id == 4) {
                $redirect = base_url('marketing');
            } elseif ($userData->role_id == 5) {
                $redirect = base_url('direktur');
            } elseif ($userData->role_id == 6) {
                $redirect = base_url('survey');
            } elseif ($userData->role_id == 7) {
                $redirect = base_url('kaqc');
            } elseif ($userData->role_id == 9) {
                $redirect = base_url('accounting');
            } else {
                $redirect = base_url('dashboard');
            }
            echo json_encode([
                'success' => true,
                'message' => 'Login successfully',
                'redirect' => $redirect
            ]);
        }

## Config
Lokasi code:

        farika_gps\application\config\config.php

Code yg di tambah:

1.  Token API=

        $config['fonnte_token'] = 'nrGAkT1UggpcjYaGbnpP';

2. Waktu Expired kode OTP (Menit)

        $config['otp_expired_minutes'] = 5;


======================================================================================================================================================


# Penilaian Kepala Produksi - Faiz

## Migration
Dibuat 3 Migrasi, yaitu:
1. ms_pic

    Schema::create('ms_pics', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
        $table->timestamps();
    });

2. ms_indikator

    Schema::create('ms_indikators', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->enum('type', ['a', 'b']);
        $table->timestamps();
    });

3. ms_pic_indikator

    Schema::create('ms_pic_indikators', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(MsPic::class)->nullable()->constrained()->cascadeOnDelete();
        $table->foreignIdFor(MsIndikator::class)->constrained()->cascadeOnDelete();
        $table->date('bulan');
        $table->integer('target')->default('25');
        $table->timestamps();
    });

## Seeder
Dibuat 1 seeder untuk ms_indikator, yaitu:

1. MsIndikatorSeeder

        MsIndikator::create(['nama' => 'Jumlah Hari Masuk', 'type' => 'b']);

## Controller

### 1. Modifikasi pada Controller : DashboardHrdController.php
Modifikasi penambahan halaman penilaian kepala produksi

Rincian:
1. line 5 - 8 {
    use App\Models\MsIndikator;
    use App\Models\MsPic;
    use App\Models\MsPicIndikator;
    use App\Models\User;
}

2. line 925 - 957 {
    } elseif ($path == 'penilaian_kepala_produksi') {
        $startDate = request('start_date');
        $endDate = request('end_date');

        // default bulan ini
        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $ms_pic_indiks = MsPicIndikator::query()
            ->with(['ms_pic', 'ms_indikator'])
            ->when($startDate, function ($q) use ($startDate) {
                $q->whereDate('bulan', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                $q->whereDate('bulan', '<=', $endDate);
            })
            ->get();

        $ms_indikator = MsIndikator::query()->get();
        $ms_pic = MsPic::query()->with(['user:id,name'])->get();
        $users = User::query()->select('id', 'name')->get();

        return view('dashboard.hrd.reports.nilai_kepala_produksi', [
            'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
            'ms_pic_indiks' => $ms_pic_indiks,
            'ms_indikator' => $ms_indikator,
            'ms_pic' => $ms_pic,
            'users' => $users,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
}

### 2. Dibuat Controller Baru : PenilaianKepalaController.php
Pembuatan Controller baru yang berisikan fungsi Create, Update, Export

Rincian:

class PenilaianKepalaController extends Controller
{

    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:a,b',
                'target' => 'required|numeric|min:0',
                'bulan' => 'required|date_format:Y-m',
                'nama' => 'nullable|string|max:255',

                'user_id' => 'nullable|exists:users,id',

                'ms_pic_id' => 'nullable|exists:ms_pics,id',

                'ms_indikator_id' => 'nullable|exists:ms_indikators,id',
            ]);

            if ($validated['type'] === 'b') {
                $validated['ms_indikator_id'] = '1';

                DB::transaction(function () use ($validated) {
                    // Jika Tambah PIC
                    if ($validated['user_id'] || !$validated['ms_pic_id']) {
                        $pic = MsPic::firstOrCreate(['user_id' => $validated['user_id']]);

                        $validated['ms_pic_id'] = $pic->id;
                    }

                    MsPicIndikator::create([
                        'ms_indikator_id' => $validated['ms_indikator_id'],
                        'ms_pic_id' => $validated['ms_pic_id'],
                        'target' => $validated['target'],
                        'bulan' => $validated['bulan'] . '-01',
                    ]);
                });

                return redirect()->back()->with('success', 'Data indikator PIC berhasil disimpan.');
            } else {
                // Validasi data kosong
                if (!$validated['ms_pic_id'] && !$validated['user_id']) {
                    return redirect()->back()->with('error', 'Data PIC tidak boleh kosong.');
                }

                if (!$validated['ms_indikator_id'] && !$validated['nama']) {
                    return redirect()->back()->with('error', 'Data indikator tidak boleh kosong.');
                }

                DB::transaction(function () use ($validated) {
                    // Jika Tambah Indikator
                    if (!$validated['ms_indikator_id'] || $validated['nama']) {
                        $indik = MsIndikator::firstOrCreate(['nama' => $validated['nama'], 'type' => 'a']);

                        $validated['ms_indikator_id'] = $indik->id;
                    } else {
                        $indik = MsIndikator::findOrFail($validated['ms_indikator_id']);

                    }

                    if ($indik->type != 'a') {
                        abort(403, 'Indikator tidak valid.');
                    }

                    // Jika Tambah PIC
                    if ($validated['user_id'] || !$validated['ms_pic_id']) {
                        $pic = MsPic::firstOrCreate(['user_id' => $validated['user_id']]);

                        $validated['ms_pic_id'] = $pic->id;
                    }

                    MsPicIndikator::create([
                        'ms_indikator_id' => $validated['ms_indikator_id'],
                        'ms_pic_id' => $validated['ms_pic_id'],
                        'target' => $validated['target'],
                        'bulan' => $validated['bulan'] . '-01',
                    ]);
                });
                return redirect()->back()->with('success', 'Data indikator PIC berhasil disimpan.');
            }
        } catch (\throwable $e) {
            // Default pesan
            $message = 'Terjadi kesalahan pada sistem. Silakan coba lagi.';

            if ($e instanceof \Illuminate\Database\QueryException) {
                $message = 'Terjadi kesalahan saat menyimpan data ke database.';
            }

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                $message = 'Data yang dipilih tidak ditemukan.';
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                $message = $e->getMessage();
            }

            return redirect()->back()
                ->withInput()
                ->with('error', $message);
        }

    }

    public function update(Request $request, MsPicIndikator $ms_pic_indiks)
    {
        $validated = $request->validate([
            'type_edit' => 'required|in:a,b',
            'target' => 'required|numeric|min:0',
            'bulan' => 'required|date_format:Y-m',
            'nama' => 'nullable|string|max:255',

            'user_id' => 'nullable|exists:users,id',

            'ms_pic_id' => 'nullable|exists:ms_pics,id',

            'ms_indikator_id' => 'nullable|exists:ms_indikators,id',
        ]);

        if ($validated['type_edit'] === 'b') {
            $validated['ms_indikator_id'] = '1';

            DB::transaction(function () use ($validated, $ms_pic_indiks) {
                // Jika Tambah PIC
                if ($validated['user_id'] || !$validated['ms_pic_id']) {
                    $pic = MsPic::firstOrCreate(['user_id' => $validated['user_id']]);

                    $validated['ms_pic_id'] = $pic->id;
                }

                $ms_pic_indiks->update([
                    'ms_indikator_id' => $validated['ms_indikator_id'],
                    'ms_pic_id' => $validated['ms_pic_id'],
                    'target' => $validated['target'],
                    'bulan' => $validated['bulan'] . '-01',
                ]);
            });

            return redirect()->back()->with('success', 'Data indikator PIC berhasil diperbarui.');
        } else {

            // Validasi data kosong
            if (!$validated['ms_pic_id'] && !$validated['user_id']) {
                return redirect()->back()->with('error', 'Data PIC tidak boleh kosong.');
            }

            if (!$validated['ms_indikator_id'] && !$validated['nama']) {
                return redirect()->back()->with('error', 'Data indikator tidak boleh kosong.');
            }

            DB::transaction(function () use ($validated, $ms_pic_indiks) {
                // Jika Tambah Indikator
                if (!$validated['ms_indikator_id'] || $validated['nama']) {
                    $indik = MsIndikator::firstOrCreate(['nama' => $validated['nama'], 'type_edit' => 'a']);

                    $validated['ms_indikator_id'] = $indik->id;
                } else {
                    $indik = MsIndikator::findOrFail($validated['ms_indikator_id']);

                }

                if ($indik->type != 'a') {
                    abort(403, 'Indikator tidak valid.');
                }

                // Jika Tambah PIC
                if ($validated['user_id'] || !$validated['ms_pic_id']) {
                    $pic = MsPic::firstOrCreate(['user_id' => $validated['user_id']]);

                    $validated['ms_pic_id'] = $pic->id;
                }

                $ms_pic_indiks->update([
                    'ms_indikator_id' => $validated['ms_indikator_id'],
                    'ms_pic_id' => $validated['ms_pic_id'],
                    'target' => $validated['target'],
                    'bulan' => $validated['bulan'] . '-01',
                ]);
            });
            return redirect()->back()->with('success', 'Data indikator PIC berhasil diperbarui.');
        }
    }

    public function export()
    {
        dd("Halaman exports");
    }
}

## Model

### 1. Modifikasi pada Model User.php
Penambahan relasi User.php dengan MsPic.php -> relasi 1 to 1

Rincian:
Line 118 - 122 {
    public function ms_pic()
    {
        return $this->hasOne(MsPic::class);
    }
}

### 2. Penambahan Model

1. Model MsPic.php
model berelasi dengan model User.php -> relasi 1 to 1
dan berelasi dengan model MsPicIndikator.php -> relasi 1 to n

Rincian: 
    class MsPic extends Model
        {
            protected $guarded = ['id'];

            protected $fillable = [
                'user_id',
            ];

            public function user()
            {
                return $this->belongsTo(User::class);
            }

            public function ms_pic_indikator()
            {
                return $this->hasMany(MsPicIndikator::class);
            }
        }

2. Model MsIndikator.php
model berelasi dengan model MsPicIndikator.php -> relasi 1 to n

Rincian:
    class MsIndikator extends Model
        {
            protected $guarded = ['id'];

            protected $fillable = [
                'nama',
                'type',
            ];

            public function ms_pic_indikator()
            {
                return $this->hasMany(MsPicIndikator::class);
            }
        }

3. Model MsPicIndikator.php
model berelasi dengan model MsIndikator.php -> relasi 1 to n
dan berelasi dengan model MsPic -> relasi 1 to n

Rincian:
    class MsPicIndikator extends Model
        {
            protected $guarded = ['id'];

            protected $fillable = [
                'ms_pic_id',
                'ms_indikator_id',
                'target',        
                'bulan'
            ];

            public function ms_pic()
            {
                return $this->belongsTo(MsPic::class);
            }

            public function ms_indikator()
            {
                return $this->belongsTo(MsIndikator::class);
            }
        }


## Web.php
Penambahan Route beberapa route, yaitu:
Line 264 - 270 {
    // Penilaian Kepala Produksi Management
        // --Create
        Route::post('/penilaian/kepala-produksi/indikator', [PenilaianKepalaController::class, 'create'])->name('indikator.store');
        // --Edit
        Route::put('/penilaian/kepala-produksi/indikator/edit/{ms_pic_indiks}', [PenilaianKepalaController::class, 'update'])->name('indikator.update');
        // --Export
        Route::get('/penilaian/kepala-produksi/indikator/export', [PenilaianKepalaController::class, 'export'])->name('indikator.export');
}

## View

### Modifikasi pada view hrd/reports/index.blade.php
Penambahan beberapa link baru, dengan rincian sebagai berikut:
Line 69 - 84 {
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian Kepala Produksi</div>
    </div>
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian Quality Control</div>
    </div>
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian Truck Mixer</div>
    </div>
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian DT & KT</div>
    </div>
}

### Penambahan View baru nilai_kepala_produksi.blade.php

Lokasi berada pada:
    views/dashboard/reports/nilai_kepala_produksi.blade.php


======================================================================================================================================================

# Penilaian Kepala Produksi - Faiz

## Composer

Penambahan package library baru : "barryvdh/laravel-dompdf"

Rincian:
composer require barryvdh/laravel-dompdf

## Controller

### Modifikasi pada Controller : DashboardHrdController.php
1. Penambahan halaman penilaian DT dan Penilaian KT
Rincian:
Line 961 - 1136 {
        elseif ($path == 'penilaian_dt') {

            $startDate = request('start_date');
            $endDate = request('end_date');

            if (!$startDate && !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            }

            $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
            $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

            $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird
            ]);

            return view('dashboard.hrd.reports.laporandtkt', [
                'title' => "Daftar Penilaian Dump Truck Karyawan",
                'pageTitle' => "Penilaian Dump Truck",
                'kategori' => "DT",
                'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
                // 'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
                'datas' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        } elseif ($path == 'penilaian_kt') {

            $startDate = request('start_date');
            $endDate = request('end_date');

            if (!$startDate && !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            }

            $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
            $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

            $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird
            ]);

            return view('dashboard.hrd.reports.laporandtkt', [
                'title' => "Daftar Penilaian Truk Mixer Karyawan",
                'pageTitle' => "Penilaian Truk Mixer",
                'kategori' => "KT",
                'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
                // 'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
                'datas' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        }
}

2. Penambahan function baru: reportExcelPenilaianDT, reportPdfPenilaianDT, reportExcelPenilaianKt, reportPdfPenilaianKT

Rincian:
Line 1275 - 1616 {
    // Penilaian DT KT
    public function reportExcelPenilaianDT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        return Excel::download(
            new PenilaianDtktExportExcel($data),
            'penilaian-dt.xlsx'
        );
    }

    public function reportExcelPenilaianKT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        return Excel::download(
            new PenilaianDtktExportExcel($data),
            'penilaian-kt.xlsx'
        );
    }

    public function reportPdfPenilaianDT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        $pdf = Pdf::loadView('exports.penilaiandtktpdf', [
            'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
            'datas' => $data
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-penilaian-dt.pdf');
    }
    
    public function reportPdfPenilaianKT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        $pdf = Pdf::loadView('exports.penilaiandtktpdf', [
            'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
            'datas' => $data
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-penilaian-kt.pdf');
    }
}

## Exports
### Penambahan Konfigurasi untuk export Excel Dengan menggunakan MaatWebsite

Lokasi File : /app/Exports/PenilaianDtKtExportExcel.php

## Web.php
### Penambahan route untuk ekspor pdf dan excel untuk Penilaian DT dan Penilaian KT

Rincian:
Line 273 - 280 {
    // Penilaian DT
        Route::get('/penilaian/dt/laporan/excel', [DashboardHrdController::class, 'reportExcelPenilaianDT'])->name('dt.export.excel');
        Route::get('/penilaian/dt/laporan/pdf', [DashboardHrdController::class, 'reportPdfPenilaianDT'])->name('dt.export.pdf');


        // Penilaian KT
        Route::get('/penilaian/kt/laporan/excel', [DashboardHrdController::class, 'reportExcelPenilaianKT'])->name('kt.export.excel');
        Route::get('/penilaian/kt/laporan/pdf', [DashboardHrdController::class, 'reportPdfPenilaianKT'])->name('kt.export.pdf');
}

## Views

### 1. Modfikasi penambahan link baru pada tampilan hrd/reports/index.blade.php

Rincian:
Line 81 - 87 {
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian DT</div>
    </div>
    <div class="folder-item">
        <div class="folder-icon"></div>
        <div class="folder-name">Penilaian KT</div>
    </div>
}

### 2. Penambahan file views baru untuk tampilan laporan DT dan KT

Lokasi file : /views/dashboard/hrd/reports/laporandtkt.blade.php

### 3. Penambahan file views baru untuk tampilan export Excel dan PDF untuk laporan DT KT

1. Lokasi file : /views/exports/penilaiandtkt.blade.php

2. Lokasi file : /views/exports/penilaiandtktpdf.blade.php

======================================================================================================================================================