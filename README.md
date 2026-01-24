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


# Fitur Edit Submit Tugas

# Halaman SPK

# Attendance Management