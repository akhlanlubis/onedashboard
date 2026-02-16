<?php

namespace App\Http\Controllers;

use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function index(Request $request) {
        // $request->path() = Mengambil path url yang di request
        $table = $request->segment(2);  

        // Pastikan segment kedua ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, 'Not Found');
        }

        // ambil semua kolom yang ada di tabel
        $columns = Schema::getColumnListing($table);

        // ambil semua parameter query (misal ?status=active&user_id=5)
        $filters = $request->query();

        // mulai query builder
        // if ($table == 'job_applications') {
        //     $query = \App\Models\EmployeeRequest::query();

        //     return $query->get();
        // } else {
        //     $query = DB::table($table);
        // }
        $query = DB::table($table);

        // filter dinamis
        foreach ($filters as $key => $value) {
            if (in_array($key, $columns)) { 
                $query->where($key, $value);
            }
        }

        $data = $query->get();

        // return response()->json($data);

        // mapping tabel ke view
        $views = [
            'companies' => 'dashboard.company.index',
            'employees' => 'dashboard.hrd.employee_management.index',
            'roles' => 'dashboard.roles.index',
            'employee_requests' => 'dashboard.employee_requests.index',
            'families' => 'dashboard.employee.families.index',
            'evaluations' => 'dashboard.hrd.performance_management.evaluations',
            'job_applications' => 'dashboard.hrd.job_vacancies.index',
            // 'companies' => 'dashboard.company.index'
        ];

        $viewsAjax = [
            'employees' => 'dashboard.hrd.employee_management.partials.data',
            'companies' => 'dashboard.company.partials.data',
            'divisions' => 'dashboard.division.partials.data',
            // 'companies' => 'dashboard.company.partials.data'
        ];

        // ambil view berdasarkan tabel
        $view = $views[$table] ?? 'dashboard.default.index'; // fallback

        $viewAjax = $viewsAjax[$table] ?? 'dashboard.default.index';

        if ($request->ajax() && $viewAjax) {
            return view($viewAjax, [
                $table => $data
            ]);
        }

        LogHelper::add(
        "Index $table",
        "Mengakses halaman index $table",
        );

        // kirim variabel dengan nama dinamis
        return view($view, [
            $table => $data, // contoh: ['employees' => $data]
        ]);
    }

    public function create(Request $request) {
        $table = $request->segment(2);

        // Pastikan segment kedua ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, 'Not Found');
        }

        $views = [
            'roles' => 'dashboard.roles.create',
            'employee_requests' => 'dashboard.employee_requests.create',
            'evaluations' => 'dashboard.hrd.performance_management.create',
            'job_applications' => 'dashboard.hrd.job_vacancies.create'
        ];

        // ambil view berdasarkan tabel
        $view = $views[$table] ?? 'dashboard.default.index';

        LogHelper::add(
        "Halaman create $table",
        "Menampilkan halaman create $table",
        );

        return view($view);
    }

    public function store(Request $request) {
        $table = $request->segment(2);

        // Pastikan segment kedua ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, 'Not Found');
        }

        // Ambil semua kolom di tabel
        $columns = Schema::getColumnListing($table);

        // Hapus kolom yang tidak boleh diisi manual
        $excluded = ['id', 'created_at', 'updated_at', 'deleted_at'];
        $fillable = array_diff($columns, $excluded);

        // Ambil hanya field yang cocok dari request
        $data = $request->only($fillable);

        // 🔥 Handle file upload otomatis
        foreach ($fillable as $column) {
            if ($request->hasFile($column)) {
                $file = $request->file($column);
                if ($file->isValid()) {
                    // Simpan file di storage/app/public/uploads/{nama_tabel}
                    $path = $file->store("uploads/{$table}", 'public');
                    $data[$column] = $path;
                }
            }
        }

        // Cek apakah ada data yang dikirim
        if (empty($data)) {
            // return response()->json(['error' => 'No valid data provided.'], 400);
            return abort(403, 'Bad Request');
        }

        // Insert ke database dengan ORM
        // $modelClass = '\\App\\Models\\' . ucfirst(\Illuminate\Support\Str::singular($table));
        $modelClass = 'App\\Models\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', rtrim($table, 's'))));

        if (class_exists($modelClass)) {
            $record = $modelClass::create($data);

            if ($table == 'indicators') {
                return redirect('/dashboard/performance')->with('success', 'Data has been created');
            } else if ($table == 'wla_tasks') {
                return back()->with('success', 'Data has been created');
            }

            LogHelper::add(
            "Melakukan create $table",
            "Melakukan create $table dengan ORM",
            new $modelClass
            );

            return redirect('/dashboard' . '/' . $table)->with('success', 'Data has been created');
        }

        $data['created_at'] = now();
        $data['updated_at'] = now();

        // Fallback ke Query Builder kalau model tidak ada
        $record = DB::table($table)->insert($data);

        if (!$record) {
            // return response()->json(['error' => "Record not found in $table"], 404);
            return abort(404, 'Not Found');
        }

        if ($table == 'indicators') {
            return response()->json(['success' => true, 'message' => 'Data berhasil ditambahkan']);
        }

            LogHelper::add(
            "Melakukan create $table",
            "Melakukan create $table dengan Query Builder",
            );

        return redirect('/dashboard' . '/' . $table)->with('success', 'Data has been created');
    }

    public function show(Request $request)
    {
        $table = $request->segment(2);

        // Pastikan segment kedua (nama tabel) ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, "Table $table not found");
        }

        // Cari model
        $modelClass = 'App\\Models\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', rtrim($table, 's'))));

        // get data via ORM
        if (class_exists($modelClass)) {
            $record = $modelClass::find($request->segment(3));

            if (!$record) {
                // return response()->json(['error' => "Record not found in $table"], 404);
            return abort(404, "Record not found in $table");

            }

            // Mapping ke view detail
            $views = [
                'employees' => 'dashboard.hrd.employee_management.show',
                'roles' => 'dashboard.roles.show',
                // 'employee_requests' => 'dashboard.employee_requests.show',
                'employee_requests' => 'dashboard.example4',
                'evaluations' => 'dashboard.hrd.performance_management.show',
                'wla_tasks' => 'dashboard.employee.wla.show',
                'wla_task_templates' => 'dashboard.employee.wla.detail'
            ];

            $view = $views[$table] ?? 'dashboard.default.show';

            LogHelper::add(
            "Detail $table",
            "Menampilkan halaman detail $table dengan ORM",
            new $modelClass
            );

            return view($view, [
                strtolower(\Illuminate\Support\Str::singular($table)) => $record
            ]);
        }

        // Fallback ke Query Builder kalau model tidak ada
        $record = DB::table($table)->where('id', $request->segment(3))->first();

        if (!$record) {
            // return response()->json(['error' => "Record not found in $table"], 404);
            return abort(404, "Record not found in $table");

        }
        
        // mapping view fallback
        $views = [
                'employees' => 'dashboard.hrd.employee_management.show',
                'roles' => 'dashboard.roles.show',
                // 'employee_requests' => 'dashboard.employee_requests.show',
                'employee_requests' => 'dashboard.example4',
                'evaluations' => 'dashboard.hrd.performance_management.show',
                'job_applications' => 'dashboard.hrd.job_vacancies.show',
                'wla_tasks' => 'dashboard.employee.wla.show',
            ];

        $view = $views[$table] ?? 'dashboard.default.show';

            LogHelper::add(
            "Detail $table",
            "Menampilkan halaman detail $table dengan Query Builder",
            );

        return view($view, [
            strtolower(\Illuminate\Support\Str::singular($table)) => $record
        ]);
    }

    public function edit (Request $request) {
        $table = $request->segment(2);

        // Pastikan segment kedua (nama tabel) ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, "Table $table not found");
        }

        // Cari model
        $modelClass = '\\App\\Models\\' . ucfirst(\Illuminate\Support\Str::singular($table));

        // get data via ORM

        if (class_exists($modelClass)) {
            $record = $modelClass::find($request->segment(3));

            if (!$record) {
                // return response()->json(['error' => "Record not found in $table"], 404);
                return abort(404, "Record not found in $table");
            }

            // Mapping ke view detail
            $views = [
                'roles' => 'dashboard.roles.edit',
                'employee_requests' => 'dashboard.employee_requests.edit',
                'evaluations' => 'dashboard.hrd.performance_management.edit'
            ];

            $view = $views[$table] ?? 'dashboard.default.edit';

            LogHelper::add(
                "Edit $table",
                "Menampilkan halaman Edit $table melalui ORM",
                new $modelClass
                );

            return view($view, [
                strtolower(\Illuminate\Support\Str::singular($table)) => $record
            ]);
        }

        // Fallback ke Query Builder kalau model tidak ada
        $record = DB::table($table)->where('id', $request->segment(3))->first();

        if (!$record) {
            // return response()->json(['error' => "Record not found in $table"], 404);
            return abort(404, "Record not found in $table");
        }

        // mapping view fallback
        $views = [
                'employee_requests' => 'dashboard.employee_requests.edit',
                'evaluations' => 'dashboard.hrd.performance_management.edit',
                'job_applications' => 'dashboard.hrd.job_vacancies.edit'
            ];

        $view = $views[$table] ?? 'dashboard.default.edit';

            LogHelper::add(
                "Edit $table",
                "Menampilkan halaman Edit $table melalui Query Builder",
                );

        return view($view, [
            strtolower(\Illuminate\Support\Str::singular($table)) => $record
        ]);
    }

    public function update (Request $request) {
        $table = $request->segment(2); 
        $id = $request->segment(3);  

        // Pastikan segment kedua (nama tabel) ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, "Table $table not found");
        }

        // Pastikan ID ada
        if (!$id) {
            // return response()->json(['error' => 'No record ID provided.'], 400);
            return abort(403, 'No record ID provided.');
        }

        // Ambil semua kolom dari tabel
        $columns = Schema::getColumnListing($table);

        // Kolom yang tidak boleh diubah manual
        $excluded = ['id', 'created_at', 'updated_at', 'deleted_at'];
        $fillable = array_diff($columns, $excluded);

        // Ambil data valid dari request
        $data = $request->only($fillable);

        if (empty($data)) {
            return response()->json(['error' => 'No valid data provided.'], 400);
        }

        // Tentukan model berdasarkan nama tabel
        $modelClass = 'App\\Models\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', rtrim($table, 's'))));

        if (!class_exists($modelClass)) {
            // Cek apakah record ada dulu
            $exists = DB::table($table)->where('id', $request->segment(3))->exists();
            $record = DB::table($table)->where('id', $request->segment(3))->first();

            if (!$exists) {
                return response()->json(['error' => "Record with ID $id not found."], 404);
            }

            // 🔥 Handle file upload (hapus lama + upload baru)
            foreach ($fillable as $column) {
                if ($request->hasFile($column)) {
                    $file = $request->file($column);
                    if ($file->isValid()) {
                        // Hapus file lama (kalau ada)
                        if (!empty($record->$column) && Storage::disk('public')->exists($record->$column)) {
                            Storage::disk('public')->delete($record->$column);
                        }

                        // Upload file baru
                        $path = $file->store("uploads/{$table}", 'public');
                        $data[$column] = $path;
                    }
                }
            }

            // Tambahkan timestamp update
            $data['updated_at'] = now();

            // Update data langsung
            DB::table($table)->where('id', $id)->update($data);

            LogHelper::add(
                "Update $table",
                "Melakukan update $table melalui ORM",
                new $modelClass
                );

            return redirect("/dashboard/$table")->with('success', 'Data has been updated successfully.');
        }

        \Illuminate\Support\Facades\Log::info('MODEL CLASS DIPAKAI', ['model' => $modelClass]);

        // Cari record berdasarkan ID
        $record = $modelClass::find($id);

        if (!$record) {
            // return response()->json(['error' => "Record with ID $id not found."], 404);
            return abort(404, "Record with ID $id not found");
        }

        // 🔥 Handle file upload (hapus lama + upload baru)
        foreach ($fillable as $column) {
            if ($request->hasFile($column)) {
                $file = $request->file($column);
                if ($file->isValid()) {
                    // Hapus file lama
                    if (!empty($record->$column) && Storage::disk('public')->exists($record->$column)) {
                        Storage::disk('public')->delete($record->$column);
                    }

                    // Upload file baru
                    $path = $file->store("uploads/{$table}", 'public');
                    $data[$column] = $path;
                }
            }
        }

        // Update data
        $record->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $record->status
            ]);
        }

        // Redirect atau response
        if ($table == 'wla_tasks' || $table == 'users' || $table == 'evaluations' || $table == 'employees' || $table == 'wla_task_templates') {
            return back()->with('success', 'Data has been updated successfully.');
        } 
        else if ($table == 'employees') {
            return redirect()->route('employee_management.index')->with('success', 'Data has been updated successfully.');
        }

        LogHelper::add(
            "Update $table",
            "Melakukan update $table melalui Query Builder",
            );

        return redirect("/dashboard/$table")->with('success', 'Data has been updated successfully.');
    }

    public function destroy (Request $request) {
        $table = $request->segment(2);
        $id = $request->segment(3);  

        // Pastikan segment kedua (nama tabel) ada
        if (!$table) {
            // return response()->json(['error' => 'No table specified.'], 400);
            return abort(403, 'Bad Request');
        }

        // Cek apakah tabel ada
        if (!Schema::hasTable($table)) {
            // return response()->json([
            //     'error' => "Table '$table' not found."
            // ], 404);
            return abort(404, "Table $table not found");
        }

        // Pastikan ID ada
        if (!$id) {
            // return response()->json(['error' => 'No record ID provided.'], 400);
            return abort(403, 'No record ID provided.');
        }

        // Tentukan model berdasarkan nama tabel
        $modelClass = 'App\\Models\\' . str_replace(' ', '', ucwords(str_replace('_', ' ', rtrim($table, 's'))));

        if (!class_exists($modelClass)) {
            $exists = DB::table($table)->where('id', $request->segment(3))->exists();

            if (!$exists) {
                return response()->json(['error' => "Record with ID $request->segment(3) not found."], 404);
            }

            DB::table($table)->where('id', $request->segment(3))->delete();

            if ($request->expectsJson()) {
                return response()->json(['success' => "Record with ID $request->segment(3) deleted successfully."]);
            }

            LogHelper::add(
                "Delete $table",
                "Melakukan Delete $table melalui ORM",
                new $modelClass
                );

            return redirect("/dashboard/$table")->with('success', 'Data has been deleted successfully.');
        }

        // Cari record berdasarkan ID
        $record = $modelClass::find($id);

        if (!$record) {
            return response()->json(['error' => "Record with ID $id not found."], 404);
        }

        // Hapus data
        $record->delete();

        // Redirect atau response JSON
        if ($request->expectsJson()) {
            return response()->json(['success' => "Record with ID $id deleted successfully."]);
        }

        if ($table == 'wla_tasks' || $table == 'wla_task_templates') {
            return redirect()->back()->with('success', 'Data has been deleted successfully.');
        }

        LogHelper::add(
            "Delete $table",
            "Melakukan Delete $table melalui Query Builder",
            );

        return redirect("/dashboard/$table")->with('success', 'Data has been deleted successfully.');
    }
}
