<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Exception;

class DynamicContentController extends Controller
{
    // daftar tabel yang diizinkan untuk diakses
    protected array $allowedTables = [
        'companies',
        'employees',
        'roles',
        'employee_requests',
        'families',
        'evaluations',
    ];

    /**
     * Validasi dan ambil nama tabel dari URL
     */
    protected function getTableFromRequest(Request $request): string
    {
        $table = $request->segment(2);

        if (!$table) {
            abort(400, 'No table specified.');
        }

        if (!in_array($table, $this->allowedTables)) {
            abort(403, "Access to table '$table' is not allowed.");
        }

        if (!Schema::hasTable($table)) {
            abort(404, "Table '$table' not found in database.");
        }

        return $table;
    }

    /**
     * Ambil model class berdasarkan nama tabel (kalau ada)
     */
    protected function getModelClass(string $table): ?string
    {
        $modelClass = '\\App\\Models\\' . ucfirst(Str::singular($table));
        return class_exists($modelClass) ? $modelClass : null;
    }

    /**
     * Ambil daftar kolom valid dari tabel
     */
    protected function getFillableColumns(string $table): array
    {
        $columns = Schema::getColumnListing($table);
        $excluded = ['id', 'created_at', 'updated_at', 'deleted_at'];
        return array_diff($columns, $excluded);
    }

    /**
     * Tampilkan data (index)
     */
    public function index(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $columns = Schema::getColumnListing($table);
        $filters = $request->query();

        $query = DB::table($table);

        foreach ($filters as $key => $value) {
            if (in_array($key, $columns)) {
                $query->where($key, $value);
            }
        }

        $data = $query->paginate(15);

        $views = [
            'companies' => 'dashboard.company.index',
            'employees' => 'dashboard.hrd.employee_management.index',
            'roles' => 'dashboard.roles.index',
            'employee_requests' => 'dashboard.employee_requests.index',
            'families' => 'dashboard.employee.families.index',
            'evaluations' => 'dashboard.hrd.performance_management.evaluations',
        ];

        $view = $views[$table] ?? 'dashboard.default.index';

        return view($view, [$table => $data]);
    }

    /**
     * Tampilkan form create
     */
    public function create(Request $request)
    {
        $table = $this->getTableFromRequest($request);

        $views = [
            'roles' => 'dashboard.roles.create',
            'employee_requests' => 'dashboard.employee_requests.create',
            'evaluations' => 'dashboard.hrd.performance_management.create',
        ];

        $view = $views[$table] ?? 'dashboard.default.create';

        return view($view);
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $fillable = $this->getFillableColumns($table);
        $data = $request->only($fillable);

        if (empty($data)) {
            return back()->withErrors(['msg' => 'No valid data provided.']);
        }

        try {
            $modelClass = $this->getModelClass($table);

            if ($modelClass) {
                $modelClass::create($data);
            } else {
                $data['created_at'] = now();
                $data['updated_at'] = now();
                DB::table($table)->insert($data);
            }

            return redirect("/dashboard/$table")->with('success', 'Data has been created.');
        } catch (Exception $e) {
            return back()->withErrors(['msg' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan detail data
     */
    public function show(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $id = $request->segment(3);
        $modelClass = $this->getModelClass($table);

        $record = $modelClass
            ? $modelClass::find($id)
            : DB::table($table)->where('id', $id)->first();

        if (!$record) abort(404, "Record not found in $table.");

        $views = [
            'employees' => 'dashboard.hrd.employee_management.show',
            'roles' => 'dashboard.roles.show',
            'employee_requests' => 'dashboard.employee_requests.show',
        ];

        $view = $views[$table] ?? 'dashboard.default.show';

        return view($view, [Str::singular($table) => $record]);
    }

    /**
     * Edit data
     */
    public function edit(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $id = $request->segment(3);

        $modelClass = $this->getModelClass($table);

        $record = $modelClass
            ? $modelClass::find($id)
            : DB::table($table)->where('id', $id)->first();

        if (!$record) abort(404, "Record not found in $table.");

        $views = [
            'roles' => 'dashboard.roles.edit',
            'employee_requests' => 'dashboard.employee_requests.edit',
        ];

        $view = $views[$table] ?? 'dashboard.default.edit';

        return view($view, [Str::singular($table) => $record]);
    }

    /**
     * Update data
     */
    public function update(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $id = $request->segment(3);
        $fillable = $this->getFillableColumns($table);
        $data = $request->only($fillable);

        $modelClass = $this->getModelClass($table);

        try {
            if ($modelClass) {
                $record = $modelClass::findOrFail($id);
                $record->update($data);
            } else {
                DB::table($table)->where('id', $id)->update($data);
            }

            return redirect("/dashboard/$table")->with('success', 'Data updated successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['msg' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus data
     */
    public function destroy(Request $request)
    {
        $table = $this->getTableFromRequest($request);
        $id = $request->segment(3);
        $modelClass = $this->getModelClass($table);

        try {
            if ($modelClass) {
                $record = $modelClass::findOrFail($id);
                $record->delete();
            } else {
                DB::table($table)->where('id', $id)->delete();
            }

            return redirect("/dashboard/$table")->with('success', 'Data deleted successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['msg' => 'Delete failed: ' . $e->getMessage()]);
        }
    }
}
