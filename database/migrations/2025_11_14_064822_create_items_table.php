<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemsTable extends Migration
{
    public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->integer('jumlah');
        $table->string('kategori');
        $table->string('kondisi');
        $table->timestamps();
    });
}

}
