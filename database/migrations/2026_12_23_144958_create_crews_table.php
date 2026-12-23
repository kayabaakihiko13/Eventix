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
        Schema::create('crews', function (Blueprint $table) {
            $table->increments('crew_id'); // integer [primary key, increment]
            $table->string('firstname'); // varchar [not null]
            $table->string('lastname'); // varchar [not null]
            $table->string('email')->unique(); // varchar [not null, unique]
            $table->string('username')->unique(); // varchar [not null, unique]
            $table->string('number_phone'); // varchar [not null]
            $table->string('identity_file_path'); // varchar [not null]
            $table->timestamps(); // created_at & updated_at timestamp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crews');
    }
};
