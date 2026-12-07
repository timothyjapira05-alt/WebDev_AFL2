<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel khusus untuk menampilkan logo perusahaan partner/kolaborasi di halaman Get In Touch.
     * Hanya dikelola oleh Admin melalui Admin Panel.
     */
    public function up(): void
    {
        Schema::create('partner_logos', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 150);
            $table->string('category', 100)->nullable();
            $table->string('logo');
            $table->string('website_url', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_logos');
    }
};
