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
        Schema::create('parent_infos', function (Blueprint $table) {
            $table->id();
           // Foreign key linking to the members table
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');

            // Father's info
            $table->string('father_name')->nullable();
            $table->enum('father_status', ['alive', 'deceased'])->nullable()->default('alive');
            $table->string('father_replacement')->nullable();
            $table->string('father_address')->nullable();

            // Mother's info
            $table->string('mother_name')->nullable();
            $table->enum('mother_status', ['alive', 'deceased'])->nullable()->default('alive');
            $table->string('mother_replacement')->nullable();
            $table->string('mother_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_infos');
    }
};
