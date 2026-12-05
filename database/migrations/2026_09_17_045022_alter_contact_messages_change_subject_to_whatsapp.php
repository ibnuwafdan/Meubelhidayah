<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            // Ganti kolom subject menjadi whatsapp untuk nomor WA pelanggan
            $table->renameColumn('subject', 'whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->renameColumn('whatsapp', 'subject');
        });
    }
};
