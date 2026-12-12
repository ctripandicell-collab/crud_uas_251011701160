<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (User::count() === 0) {
            (new DatabaseSeeder())->run();
        }
    }

    public function down(): void
    {
        // Tidak menghapus data pengguna/hewan pada rollback migrasi seed awal
    }
};
