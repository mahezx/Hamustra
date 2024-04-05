<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('email')->unique();
            $table->string('nama_lengkap');
            $table->text('alamat');
            $table->string('no_telepon');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin',['laki-laki', 'perempuan']);
            $table->string('avatar')->nullable();
            $table->boolean('is_active');
            $table->timestamp('last_active')->nullable();
            $table->boolean('is_enable')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
