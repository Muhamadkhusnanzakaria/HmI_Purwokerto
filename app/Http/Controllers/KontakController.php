<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class KontakController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Validasi data formulir
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email terlalu panjang.',
            'phone.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.max' => 'Isi pesan maksimal 5000 karakter.',
        ]);

        // Simpan pesan ke database
        PesanKontak::create([
            'nama' => $validated['name'],
            'email' => $validated['email'],
            'whatsapp' => $validated['phone'] ?? null,
            'pesan' => $validated['message'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('kontak')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi HMI Cabang Purwokerto.');
    }
}
