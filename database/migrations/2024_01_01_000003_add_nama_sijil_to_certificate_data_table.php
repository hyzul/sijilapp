<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_data', function (Blueprint $table) {
            // Nama sijil/kursus, contoh: "Sijil Penyertaan Kursus Laravel Asas"
            $table->string('nama_sijil')->nullable()->after('certificate_template_id');
        });
    }

    public function down(): void
    {
        Schema::table('certificate_data', function (Blueprint $table) {
            $table->dropColumn('nama_sijil');
        });
    }
};
