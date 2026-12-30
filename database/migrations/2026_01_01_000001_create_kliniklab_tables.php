<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_id', 30)->unique();
            $table->string('patient_code', 30);
            $table->string('patient_name', 100);
            $table->string('test_code', 30);
            $table->string('test_name', 100);
            $table->string('doctor_code', 30);
            $table->string('priority', 20)->default('NORMAL');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('DITERIMA');
            $table->timestamp('requested_at')->nullable();
            $table->timestamps();
        });

        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->string('request_id', 30)->unique();
            $table->string('parameter', 100);
            $table->string('value', 50);
            $table->string('unit', 30);
            $table->boolean('validated')->default(true);
            $table->timestamps();

            $table->foreign('request_id')
                ->references('request_id')
                ->on('lab_requests')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_results');
        Schema::dropIfExists('lab_requests');
    }
};
