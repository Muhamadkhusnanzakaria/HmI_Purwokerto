<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranKader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PendaftaranKaderController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran.
     */
    public function create()
    {
        $commissariates = DB::table('commissariates')
            ->orderBy('university')
            ->orderBy('faculty')
            ->get();

        return view('pendaftaran', compact('commissariates'));
    }

    /**
     * Memvalidasi dan menyimpan pendaftaran kader.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => [
                'required',
                'date',
                'before:today',
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['laki-laki', 'perempuan']),
            ],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'alamat' => ['required', 'string', 'max:1000'],
            'perguruan_tinggi' => ['required', 'string', 'max:255'],
            'fakultas' => ['required', 'string', 'max:255'],
            'program_studi' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,14'],
            'komisariat_id' => [
                'required',
                'integer',
                Rule::exists('commissariates', 'id'),
            ],
            'motivasi' => ['required', 'string', 'max:3000'],
            'persetujuan' => ['required', 'accepted'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'semester.between' => 'Semester harus antara 1 sampai 14.',
            'persetujuan.accepted' => 'Persetujuan pemrosesan data wajib dicentang.',
        ]);

        $pendaftaran = DB::transaction(function () use ($validated) {
            do {
                $nomor = 'HMI-' . now()->format('Ymd') . '-'
                    . Str::upper(Str::random(6));
            } while (
                PendaftaranKader::where(
                    'nomor_pendaftaran',
                    $nomor
                )->exists()
            );

            return PendaftaranKader::create([
                'nomor_pendaftaran' => $nomor,
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'email' => $validated['email'],
                'whatsapp' => $validated['whatsapp'],
                'alamat' => $validated['alamat'],
                'perguruan_tinggi' => $validated['perguruan_tinggi'],
                'fakultas' => $validated['fakultas'],
                'program_studi' => $validated['program_studi'],
                'semester' => $validated['semester'],
                'komisariat_id' => $validated['komisariat_id'] ?? null,
                'motivasi' => $validated['motivasi'],
                'persetujuan_data' => true,
                'status' => 'menunggu_verifikasi',
            ]);
        });

        return redirect()
            ->route('pendaftaran')
            ->with('success', 'Pendaftaran berhasil dikirim. Nomor pendaftaran Anda: '
                . $pendaftaran->nomor_pendaftaran);
    }
}
