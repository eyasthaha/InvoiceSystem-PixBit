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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('invoice_number')->unique();
            $table->decimal('amount',10,2);
            $table->date('due_date');
            $table->enum('status',['pending','paid'])->default('pending');
            $table->enum('pdf_status',['pending','generated','failed']); //track pdf generation status
            $table->timestamp('pdf_generated_at')->nullable();
            $table->enum('email_status',['pending','sent','failed']); //track mail status
            $table->timestamp('email_generated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
