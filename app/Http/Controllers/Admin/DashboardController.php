<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pendaftaran' => $this->countTable('pendaftaran_kaders'),
            'pesan_kontak' => $this->countTable('pesan_kontaks'),
            'berita' => $this->countTable('articles'),
            'agenda' => $this->countTable('events'),
            'galeri' => $this->countTable('galleries'),
            'komisariat' => $this->countTable('commissariates'),
            'pengguna' => $this->countTable('users'),
        ];

        $pendaftaranTerbaru = Schema::hasTable('pendaftaran_kaders')
            ? DB::table('pendaftaran_kaders')
                ->select('id', 'nomor_pendaftaran', 'nama_lengkap', 'status', 'created_at')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
            : collect();

        $pesanTerbaru = Schema::hasTable('pesan_kontaks')
            ? DB::table('pesan_kontaks')
                ->select('id', 'nama', 'email', 'pesan', 'status', 'created_at')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
            : collect();

        return view('admin.dashboard', compact(
            'stats',
            'pendaftaranTerbaru',
            'pesanTerbaru'
        ));
    }

    private function countTable(string $table): int
    {
        return Schema::hasTable($table)
            ? DB::table($table)->count()
            : 0;
    }
}
