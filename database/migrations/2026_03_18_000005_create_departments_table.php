<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartmentsTable extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('departments', function (Blueprint $table) {
                $table->id('department_id');
                $table->string('department_name', 30);
                $table->unsignedBigInteger('location_id')->nullable();

                $table->foreign('location_id')->references('location_id')->on('locations')->nullOnDelete();
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
