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
        // 1. Workflow Definitions
        Schema::create('workflow_definitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index(); // Multi-tenancy
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('trigger_type'); // e.g., 'event', 'schedule', 'manual'
            $table->string('trigger_event')->nullable(); // e.g., 'App\Events\StockLow'
            $table->jsonb('trigger_conditions')->nullable();
            $table->jsonb('steps'); // Sequential or conditional steps
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0);
            $table->jsonb('settings')->nullable(); // retry, timeout, etc.
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });

        // 2. Workflow Runs (Instances)
        Schema::create('workflow_runs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('workflow_definition_id')->index();
            $table->string('status')->default('pending'); // pending, running, waiting_approval, completed, failed, cancelled
            $table->jsonb('context'); // Operational context at start
            $table->jsonb('variables')->nullable(); // Dynamic variables during execution
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('error_message')->nullable();
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('workflow_definition_id')->references('id')->on('workflow_definitions')->onDelete('cascade');
        });

        // 3. Workflow Steps (Execution details)
        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('workflow_run_id')->index();
            $table->integer('step_index');
            $table->string('step_type'); // 'action', 'condition', 'approval', 'task'
            $table->string('status')->default('pending');
            $table->jsonb('input_data')->nullable();
            $table->jsonb('output_data')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('workflow_run_id')->references('id')->on('workflow_runs')->onDelete('cascade');
        });

        // 4. Automation Rules
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->string('name');
            $table->string('module')->index(); // inventory, finance, etc.
            $table->jsonb('conditions');
            $table->jsonb('actions');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });

        // 5. Approval Flows
        Schema::create('approval_flows', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('workflow_run_id')->nullable()->index();
            $table->string('approvable_type')->nullable(); // Model being approved
            $table->uuid('approvable_id')->nullable();
            $table->integer('current_level')->default(1);
            $table->integer('total_levels');
            $table->string('status')->default('pending');
            $table->jsonb('steps'); // Array of approvers per level
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });

        // 6. Smart Tasks
        Schema::create('smart_tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id')->index();
            $table->uuid('workflow_run_id')->nullable()->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type'); // operational, financial, etc.
            $table->string('priority')->default('medium');
            $table->string('status')->default('pending');
            $table->uuid('assigned_to')->nullable()->index();
            $table->timestamp('due_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });

        // 7. Workflow Logs
        Schema::create('workflow_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('workflow_run_id')->index();
            $table->string('level')->default('info');
            $table->string('message');
            $table->jsonb('context')->nullable();
            $table->timestamps();

            $table->foreign('workflow_run_id')->references('id')->on('workflow_runs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_logs');
        Schema::dropIfExists('smart_tasks');
        Schema::dropIfExists('approval_flows');
        Schema::dropIfExists('automation_rules');
        Schema::dropIfExists('workflow_steps');
        Schema::dropIfExists('workflow_runs');
        Schema::dropIfExists('workflow_definitions');
    }
};
