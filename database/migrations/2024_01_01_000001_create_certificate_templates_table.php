<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Nama template, contoh: "Sijil Kursus 2026"
            $table->string('background_path');       // Path gambar background sijil (storage)
            $table->unsignedInteger('width')->default(1123);  // saiz canvas (px) - A4 landscape 96dpi ~1123x794
            $table->unsignedInteger('height')->default(794);
            $table->json('fields');                  // Posisi & gaya untuk setiap field (nama, ic, no_siri)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_templates');
    }
};
