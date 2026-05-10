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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('studentName');
            $table->string('code')->unique();
            $table->string('phone')->nullable();
            $table->string('qualification')->nullable();
            $table->string('placeOfResidence')->nullable();
            $table->string('placeOfBrith')->nullable();
            $table->string('dataOfBirth')->nullable();
            $table->string('CountryToStudyIn')->nullable();
            $table->string('Specialization')->nullable();
            $table->string('serviceName')->nullable();
            $table->integer('servicePrice')->nullable();
            $table->string('email')->nullable();
            $table->tinyInteger('statues')->default(0);
            $table->unsignedBigInteger('serviceId')->references('id')->on('services')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
