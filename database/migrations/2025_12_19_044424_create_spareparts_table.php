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
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('part_number')->unique(); // Kode Barang
            $table->string('name'); // Nama Barang
            $table->string('category'); // Kategori
            $table->integer('stock')->default(0); // Stok Awal
            $table->string('unit'); // Satuan
            $table->integer('min_stock')->default(0); // Minimum Stok
            $table->string('location'); // Lokasi Penyimpanan
            $table->decimal('price', 15, 2); // Harga (Rp)
            $table->string('supplier'); // Supplier
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spareparts');
    }
};
