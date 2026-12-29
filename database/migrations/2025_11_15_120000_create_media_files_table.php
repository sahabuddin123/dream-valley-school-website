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
        if (!Schema::hasTable('media_files')) {
            Schema::create('media_files', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');                          // display name
            $table->string('file_name');                     // saved filename
            $table->string('path');                          // relative path under storage
            $table->string('extension', 20);                 // file extension (jpg, pdf, etc)
            $table->string('mime', 100);                     // MIME type
            $table->bigInteger('size');                      // file size in bytes
            $table->string('folder_path')->nullable();       // folder organization path
            $table->unsignedBigInteger('uploaded_by')->nullable();  // FK to users
            $table->timestamps();

            // Indexes for performance
            $table->index('folder_path');
            $table->index('uploaded_by');
            $table->index('created_at');

            // Foreign key
            $table->foreign('uploaded_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
            }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_files');
    }
};
