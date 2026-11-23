<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranKader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendaftaranKaderAdminController extends Controller
{
    /**
     * Menampilkan daftar pendaftaran kader.
     */
    public function index(Request $request)
    {
        $query = PendaftaranKader::query();

        // Pencarian berdasarkan nama, nomor pendaftaran, atau email.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_pendaftaran', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status pendaftaran.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pendaftaran = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $jumlah = [
            'total' => PendaftaranKader::count(),
            'menunggu_verifikasi' => PendaftaranKader::where(
                'status',
                'menunggu_verifikasi'
            )->count(),
            'sedang_diverifikasi' => PendaftaranKader::where(
                'status',
                'sedang_diverifikasi'
            )->count(),
            'diterima' => PendaftaranKader::where(
                'status',
                'diterima'
            )->count(),
            'ditolak' => PendaftaranKader::where(
                'status',
                'ditolak'
            )->count(),
        ];

        $statusList = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'sedang_diverifikasi' => 'Sedang Diverifikasi',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'dibatalkan' => 'Dibatalkan',
        ];

        return view('admin.pendaftaran-kader.index', compact(
            'pendaftaran',
            'jumlah',
            'statusList'
        ));
    }

    /**
     * Menampilkan detail pendaftaran.
     */
    public function show(PendaftaranKader $pendaftaranKader)
    {
        return view(
            'admin.pendaftaran-kader.show',
            compact('pendaftaranKader')
        );
    }

    /**
     * Memperbarui status dan catatan admin.
     */
    public function updateStatus(
        Request $request,
        PendaftaranKader $pendaftaranKader
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'menunggu_verifikasi',
                    'sedang_diverifikasi',
                    'perlu_perbaikan',
                    'diterima',
                    'ditolak',
                    'dibatalkan',
                ]),
            ],
            'catatan_admin' => ['nullable', 'string', 'max:3000'],
        ]);

        $pendaftaranKader->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return redirect()
            ->route('admin.pendaftaran-kader.show', $pendaftaranKader)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
