<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel kelas
            $table->foreignId('room_class_id')->constrained('room_classes')->onDelete('cascade');
            
            $table->string('bed_number'); // Contoh: "VVIP-01"
            $table->enum('status', ['kosong', 'terisi', 'booking'])->default('kosong');
            $table->string('patient_name')->nullable(); // Nama Pasien
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beds');
    }
};
