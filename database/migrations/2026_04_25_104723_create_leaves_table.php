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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade')->comment('for forign key those mapping from the employees table');
            $table->date('from_date')->comment('for from the date for the employee leave');
            $table->date('to_date')->comment('for to date for the employee leave');
            $table->text('reason')->comment('for employee reason of the leave');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->comment('for employee status of the leave');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
