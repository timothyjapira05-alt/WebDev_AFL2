<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Tambah kolom 'slug' ke tabel products untuk Route Model Binding yang bersih.
     * URL jadi: /products/tropical-splash alih-alih /products/1
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tambah kolom slug setelah name, boleh null sementara
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Isi slug dari data produk yang sudah ada
        DB::table('products')->get()->each(function ($product) {
            $baseSlug = Str::slug($product->name);
            $slug = $baseSlug;
            $count = 1;
            // Pastikan slug unik jika ada nama yang sama
            while (DB::table('products')->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $count++;
            }
            DB::table('products')->where('id', $product->id)->update(['slug' => $slug]);
        });

        // Jadikan slug wajib (not null) setelah semua baris sudah diisi
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
