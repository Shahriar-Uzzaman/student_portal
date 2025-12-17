<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("department", function (Blueprint $table) {
            $table->id();
            $table->string("name")->unique();
            $table->string("short_name")->unique();
            $table->unsignedBigInteger('department_head_id');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->unsignedBigInteger("faculty_id");
            $table->timestamps();
            $table->softDeletes();
            $table
                ->foreign("faculty_id")
                ->references("id")
                ->on("faculty")
                ->onDelete("cascade")
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("department");
    }
};
