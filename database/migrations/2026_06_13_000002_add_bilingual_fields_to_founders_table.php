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
        Schema::table('founders', function (Blueprint $table) {
            $table->string('name_bn')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_bn');
            $table->string('title_bn')->nullable()->after('title');
            $table->string('title_en')->nullable()->after('title_bn');
            $table->string('designation_bn')->nullable()->after('designation');
            $table->string('designation_en')->nullable()->after('designation_bn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('founders', function (Blueprint $table) {
            $table->dropColumn([
                'name_bn',
                'name_en',
                'title_bn',
                'title_en',
                'designation_bn',
                'designation_en',
            ]);
        });
    }
};
