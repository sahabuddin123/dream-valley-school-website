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
        Schema::create('media_files', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name'); // user-friendly name
            $table->string('file_name'); // actual saved filename
            $table->string('path'); // relative path under storage (e.g. media/folder/file.jpg)
            $table->string('extension', 20);
            $table->string('mime', 100);
            $table->bigInteger('size'); // file size in bytes
            $table->string('folder_path')->nullable(); // folder relative path like "folder/sub"
            $table->unsignedBigInteger('uploaded_by')->nullable(); // user id
            $table->timestamps();

            // Indexes
            $table->index('folder_path');
            $table->index('uploaded_by');
            $table->index('created_at');

            // Foreign key (optional - only if you want strict referential integrity)
            $table->foreign('uploaded_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
