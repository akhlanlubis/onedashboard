<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function index()
    {
        $employeeRequests = DB::table('employee_requests')->where('overall_status', 'approved')->get();

        return view('dashboard.hrd.job_vacancies.index', [
            'employeeRequests' => $employeeRequests,
        ]);
    }

    public function create(Request $request)
    {
        $employee_request_id = decrypt($request->employee_request_id);

        return view('dashboard.hrd.job_vacancies.create', [
            'data' => DB::table('employee_requests')->where('id', $employee_request_id)->first(),
        ]);
    }

    public function store(Request $request)
    {
        // 
    }

    public function show($id)
    {
        $employeeRequest = DB::table('employee_requests')->where('id', decrypt($id))->first();

        return view('dashboard.hrd.job_vacancies.show', [
            'employeeRequest' => $employeeRequest,
        ]);
    }

    public function detail($id)
    {
        $employeeRequest = DB::table('job_applications')->where('employee_requests', decrypt($id))->first();

        return view('dashboard.hrd.job_vacancies.detail_postingan', [
            'employeeRequest' => $employeeRequest,
        ]);
    }

    public function update(Request $request, $id)
    {
        DB::table('job_applications')
            ->where('id', decrypt($id))
            ->update([
                'vacancy_status' => $request->vacancy_status,
            ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }

    public function generatePoster($id)
    {
        $id = decrypt($id);

        $data = DB::table('employee_requests')->where('id', $id)->first();
        if (! $data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        // Decode jurusan
        $jurusan = json_decode($data->jurusan, true);
        if (! is_array($jurusan)) {
            $jurusan = [$data->jurusan];
        }
        $jurusanText = implode(', ', $jurusan);

        // TEMPLATE
        $template = public_path('assets/images/template_loker/template_loker.jpg');

        // Path penyimpanan di STORAGE
        $filename = 'poster_' . $data->nomor_pengajuan . '_' . time() . '.jpg';
        $outputStorage = storage_path('app/public/posters/' . $filename);

        // Pastikan direktori ada
        if (! file_exists(storage_path('app/public/posters'))) {
            mkdir(storage_path('app/public/posters'), 0777, true);
        }

        // LOAD TEMPLATE
        $img = imagecreatefromjpeg($template);

        // Warna
        $blue = imagecolorallocate($img, 0, 55, 155);

        // Font
        $fontBold = public_path('assets/fonts/Roboto-Bold.ttf');
        $fontReg = public_path('assets/fonts/Roboto-Regular.ttf');

        // Posisi teks (sama seperti punyamu)
        $x = 52;
        $yStart = 1250;

        imagettftext($img, 32, 0, $x, $yStart, $blue, $fontBold, '1. ' . strtoupper($data->posisi));

        $yKualifikasi = 1600;
        $lineHeight = 32;

        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 1, $blue, $fontReg, "1. Usia Max $data->usia Tahun");
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 3, $blue, $fontReg, "2. Minimal $data->pendidikan_minimal ($jurusanText)");
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 5, $blue, $fontReg, '3. Berpengalaman Dibidangnya.');
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 7, $blue, $fontReg, '4. Bersedia ditempatkan dimana saja.');

        // Data kualifikasi
        $catatanTambahan = explode("\n", trim($data->catatan_tambahan));

        // Bersihkan setiap baris
        $catatanTambahan = array_map(function ($item) {
            return ltrim($item, "- \t");
        }, $catatanTambahan);

        $startPoint = 9; // karena poin 4 berada di kelipatan 7, maka 5 mulai di 9

        $index = 5;
        $line = $startPoint;

        foreach ($catatanTambahan as $item) {
            imagettftext(
                $img,
                32,
                0,
                $x,
                $yKualifikasi + $lineHeight * $line,
                $blue,
                $fontReg,
                "$index. $item"
            );

            $index++;
            $line += 2; // jarak antar-barusama dengan pola awal (1,3,5,7,9,...)
        }

        // Simpan ke storage
        imagejpeg($img, $outputStorage, 90);
        imagedestroy($img);

        // URL untuk tampilan
        $publicUrl = asset('storage/posters/' . $filename);

        return response()->json([
            'success' => true,
            'path' => $publicUrl,   // untuk preview
            'value' => 'posters/' . $filename,  // disimpan ke DB
        ]);
    }
}
