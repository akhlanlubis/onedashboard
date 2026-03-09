<?php

namespace App\Http\Controllers;

use App\Models\MsIndikator;
use App\Models\MsPic;
use App\Models\MsPicIndikator;
use DB;
use Illuminate\Http\Request;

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
