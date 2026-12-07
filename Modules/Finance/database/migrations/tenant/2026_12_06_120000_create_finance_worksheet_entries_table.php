<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_worksheet_entries', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $table->string('service_type', 10);
            $table->string('patient_name');
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('extra_amount')->default(0);
            $table->string('phone', 30);
            $table->string('payment_method', 30);
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['visit_date', 'doctor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_worksheet_entries');
    }
};
