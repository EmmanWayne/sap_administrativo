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
        Schema::create('laboratories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->string('location')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('status')->default('active');
            $table->text('observations')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'deleted_at']);
        });

        Schema::create('equipment_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('country')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipment_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('technical_status')->nullable();
            $table->boolean('is_historical')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipment_conditions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('institutional_code')->unique();
            $table->string('name');
            $table->string('serial_number')->nullable();
            $table->string('inventory_number')->nullable();
            $table->string('service_tag')->nullable();
            $table->foreignId('laboratory_id')->constrained()->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('equipment_brands')->nullOnDelete();
            $table->string('model')->nullable();
            $table->string('processor')->nullable();
            $table->string('ram')->nullable();
            $table->string('storage')->nullable();
            $table->string('storage_type')->nullable();
            $table->string('operating_system')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->string('physical_location')->nullable();
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('status_id')->nullable()->constrained('equipment_statuses')->nullOnDelete();
            $table->foreignId('condition_id')->nullable()->constrained('equipment_conditions')->nullOnDelete();
            $table->string('original_status')->nullable();
            $table->text('observations')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['laboratory_id', 'deleted_at'], 'equipment_laboratory_deleted_index');
            $table->index(['status_id', 'deleted_at'], 'equipment_status_deleted_index');
            $table->index(['brand_id', 'deleted_at'], 'equipment_brand_deleted_index');
            $table->index('serial_number');
            $table->index('inventory_number');
            $table->index('service_tag');
        });

        Schema::create('equipment_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('field')->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->index(['equipment_id', 'created_at']);
        });

        Schema::create('equipment_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk')->default('public');
            $table->string('path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inventory_import_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename');
            $table->string('stored_path')->nullable();
            $table->unsignedInteger('total_records')->default(0);
            $table->unsignedInteger('imported_records')->default(0);
            $table->unsignedInteger('skipped_records')->default(0);
            $table->unsignedInteger('warning_records')->default(0);
            $table->unsignedInteger('error_records')->default(0);
            $table->string('status')->default('pending');
            $table->text('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('inventory_import_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('inventory_import_batches')->cascadeOnDelete();
            $table->string('laboratory_sheet')->nullable();
            $table->unsignedInteger('row_number')->nullable();
            $table->string('error_type');
            $table->text('message');
            $table->text('raw_data')->nullable();
            $table->timestamps();

            $table->index(['batch_id', 'error_type']);
        });

        Schema::create('inventory_import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('inventory_import_batches')->cascadeOnDelete();
            $table->string('action');
            $table->foreignId('equipment_id')->nullable()->constrained('equipment')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index(['batch_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_import_logs');
        Schema::dropIfExists('inventory_import_errors');
        Schema::dropIfExists('inventory_import_batches');
        Schema::dropIfExists('equipment_photos');
        Schema::dropIfExists('equipment_movements');
        Schema::dropIfExists('equipment');
        Schema::dropIfExists('equipment_conditions');
        Schema::dropIfExists('equipment_statuses');
        Schema::dropIfExists('equipment_brands');
        Schema::dropIfExists('laboratories');
    }
};
