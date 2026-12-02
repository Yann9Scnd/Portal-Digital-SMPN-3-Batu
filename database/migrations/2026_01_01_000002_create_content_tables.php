<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->string('purpose', 50);
            $table->boolean('is_public')->default(false);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('school_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 80);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('attachment_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'start_date']);
            $table->index('category');
        });

        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('description')->nullable();
            $table->string('category', 80);
            $table->string('target_class', 40)->nullable();
            $table->unsignedInteger('page_count')->nullable();
            $table->foreignId('cover_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->foreignId('document_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->string('external_url')->nullable();
            $table->string('access_mode', 30)->default('preview_and_download');
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'category', 'target_class']);
        });

        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code')->unique();
            $table->string('name');
            $table->string('category', 80);
            $table->string('public_location')->nullable();
            $table->string('specific_location')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 40)->default('Unit');
            $table->string('condition', 30)->default('baik');
            $table->foreignId('photo_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->text('description')->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('maintenance_history')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'category', 'condition']);
        });

        Schema::create('laboratory_items', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code')->unique();
            $table->string('name');
            $table->string('category', 80);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 40)->default('Unit');
            $table->string('condition', 30)->default('baik');
            $table->string('public_location')->nullable();
            $table->string('storage_location')->nullable();
            $table->foreignId('photo_file_id')->nullable()->constrained('media_files')->nullOnDelete();
            $table->text('description')->nullable();
            $table->text('maintenance_notes')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'category', 'condition']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratory_items');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('ebooks');
        Schema::dropIfExists('school_events');
        Schema::dropIfExists('media_files');
    }
};
