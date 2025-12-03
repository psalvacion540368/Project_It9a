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
        Schema::create('tblusers', function (Blueprint $table) {
            $table->id();
            $table->string('FullName');
            $table->string('EmailId');
            $table->string('Paassword');
            $table->char('ContactNo');
            $table->date('dob');
            $table->string('Address');
            $table->string('City');
            $table->string('Country');
            $table->dateTime('RegDate')->nullable();
            $table->dateTime('UpdationDate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tblusers');
    }
};
