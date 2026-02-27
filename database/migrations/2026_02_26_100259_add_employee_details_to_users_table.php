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
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('employee_id')->unique()->nullable();
            $table->date('joining_date')->nullable();
            $table->string('department')->nullable();
            $table->string('job_title')->nullable();
            $table->string('contract_type')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->string('system_role')->nullable();
            $table->json('workspace_access')->nullable();
            $table->string('professional_email')->unique()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'gender', 'dob', 'phone', 'address', 'employee_id', 'joining_date', 
                'department', 'job_title', 'contract_type', 'salary', 'system_role', 
                'workspace_access', 'professional_email'
            ]);
        });
    }
};
