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
        Schema::create(
            'usersecure',
            function (Blueprint $table) {
                $table->id();
                $table->string('username');
                $table->text('password');
                $table->text('pwd_enkrip');
                $table->text('hash_value');
                $table->text('salt_value');
                $table->text('final_hash');
                $table->text('decrypt')->nullable();
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('usersecure');
    }
};
