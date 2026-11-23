<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesanKontakAdminController extends Controller
{
    /**
     * Menampilkan daftar pesan kontak.
     */
    public function index(Request $request)
    {
        $query = PesanKontak::query();

        // Pencarian berdasarkan nama, email, atau WhatsApp.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status pesan.
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $pesanKontak = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $jumlah = [
            'total' => PesanKontak::count(),
            'baru' => PesanKontak::where('status', 'baru')->count(),
            'dibaca' => PesanKontak::where('status', 'dibaca')->count(),
            'ditindaklanjuti' => PesanKontak::where(
                'status',
                'ditindaklanjuti'
            )->count(),
        ];

        $statusList = [
            'baru' => 'Belum Dibaca',
            'dibaca' => 'Sudah Dibaca',
            'ditindaklanjuti' => 'Ditindaklanjuti',
        ];

        return view(
            'admin.pesan-kontak.index',
            compact('pesanKontak', 'jumlah', 'statusList')
        );
    }

    /**
     * Menampilkan detail pesan.
     */
    public function show(PesanKontak $pesanKontak)
    {
        // Tandai sebagai sudah dibaca saat detail dibuka.
        if ($pesanKontak->status === 'baru') {
            $pesanKontak->update([
                'status' => 'dibaca',
            ]);
        }

        return view(
            'admin.pesan-kontak.show',
            compact('pesanKontak')
        );
    }

    /**
     * Memperbarui status pesan.
     */
    public function updateStatus(
        Request $request,
        PesanKontak $pesanKontak
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'baru',
                    'dibaca',
                    'ditindaklanjuti',
                ]),
            ],
        ]);

        $pesanKontak->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.pesan-kontak.show', $pesanKontak)
            ->with('success', 'Status pesan berhasil diperbarui.');
    }
    /**
     * Menghapus pesan kontak.
     */
    public function destroy(PesanKontak $pesanKontak)
    {
        $pesanKontak->delete();

        return redirect()
            ->route('admin.pesan-kontak.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
