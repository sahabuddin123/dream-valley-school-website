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
        Schema::table('events', function (Blueprint $table) {
            $table->string('title_bn')->nullable()->after('title');
            $table->string('title_en')->nullable()->after('title_bn');
            $table->text('msg_bn')->nullable()->after('msg');
            $table->text('msg_en')->nullable()->after('msg_bn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['title_bn', 'title_en', 'msg_bn', 'msg_en']);
        });
    }
};
