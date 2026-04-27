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
        Schema::create("applications", function (Blueprint $table) {
            $table->id();
            $table->integer("user_id");
            $table->integer("course_id");
            $table->date("start_date");
            $table
                ->enum("payment_method", ["cash", "transfer"])
                ->default("cash");
            $table
                ->enum("status", ["new", "in_progress", "completed"])
                ->default("new");
            $table->text("comment")->nullable();
            $table->timestamps();
            $table
                ->foreign("user_id")
                ->references("id")
                ->on("users")
                ->onDelete("cascade")
                ->onUpdate("cascade");
            $table
                ->foreign("course_id")
                ->references("id")
                ->on("courses")
                ->onDelete("cascade")
                ->onUpdate("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("applications");
    }
};
