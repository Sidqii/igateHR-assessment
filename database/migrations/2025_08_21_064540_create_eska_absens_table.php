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
        Schema::create('eska_absens', function (Blueprint $table) {
            $table->id();
            $table->date('tgl');
            $table->string('slsno');
            $table->string('slsname');
            $table->string('la')->nullable();
            $table->string('lg')->nullable();
            $table->decimal('jarak', 15, 6)->nullable();
            $table->time('waktu')->nullable();
            $table->time('time_server')->nullable();
            $table->string('ket')->nullable();
            $table->string('flag_back')->nullable();
            $table->string('branchcode')->nullable();
            $table->string('branchname')->nullable();
            $table->string('entitycode')->nullable();
            $table->string('entityname')->nullable();
            $table->string('regioncode')->nullable();
            $table->string('regionname')->nullable();
            $table->string('team')->nullable();
            $table->string('teamname')->nullable();
            $table->timestamps();

            $table->unique(['tgl', 'slsno', 'waktu']); // hindari duplikat
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eska_absens');
    }
};
