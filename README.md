# Halaman Vote

1. Buat M







## Blade
Lokasi dashboard\vote
### halaman daftar kategori
index

### daftar nominasi dari setiap kategori
show

### halaman report
report

###  hasil voting dari setiap kategori
reult

## Migration

votes
categories

## Pada DashboardController
Menambahkan beberapa public function seperti

### Menampilkan halaman daftar kategori
indexvote

### Menampilkan daftar nominasi dari setiap kategori
showvote

### Menyimpan voting
storevote

### Menampilkan halaman report
reportvote

### Menampilkan hasil voting dari setiap kategori
reportresult

## Pada Web
Menambahkan beberapa route
### Menampilkan halaman daftar kategori
Route::get('/vote', [DashboardController::class, 'indexvote'])->name('vote.index');

### Menampilkan daftar nominasi dari setiap kategori
Route::get('/vote/{category}', [DashboardController::class, 'showvote'])->name('vote.show');

### Menyimpan voting
Route::post('/vote', [DashboardController::class, 'storevote'])->name('vote.store');

### Menampilkan halaman report
Route::get('/reportvoting', [DashboardController::class, 'reportvote'])->name('vote.report');

### Menampilkan hasil voting dari setiap kategori
Route::get('/reportvoting/{category}', [DashboardController::class, 'reportresult'])->name('vote.result');

## Relasi Model
Model Vote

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

Model Category

    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = json_encode($value);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

Model User

    public function votes()
    {
        return $this->hasMany(Vote::class, 'employee_id', 'id');
    }

    public function selectedUser()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

Model Employee

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
