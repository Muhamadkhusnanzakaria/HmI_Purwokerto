
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('organization_id')
                ->nullable()
                ->comment('Organisasi opsional')
                ->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan kolom menjadi wajib secara otomatis,
        // karena profil alumni mungkin sudah tersimpan tanpa organisasi.
    }
};
