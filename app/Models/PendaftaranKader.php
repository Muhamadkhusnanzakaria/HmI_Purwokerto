<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranKader extends Model
{
    protected $table = 'pendaftaran_kaders';

    protected $fillable = [
        'nomor_pendaftaran',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'email',
        'whatsapp',
        'alamat',
        'perguruan_tinggi',
        'fakultas',
        'program_studi',
        'semester',
        'komisariat_id',
        'motivasi',
        'persetujuan_data',
        'status',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'persetujuan_data' => 'boolean',
            'semester' => 'integer',
        ];
    }
}
