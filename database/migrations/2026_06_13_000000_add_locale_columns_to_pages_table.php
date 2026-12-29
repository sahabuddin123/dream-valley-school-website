<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('title_bn')->nullable()->after('title_en');
            $table->text('excerpt_en')->nullable()->after('excerpt');
            $table->text('excerpt_bn')->nullable()->after('excerpt_en');
            $table->longText('content_en')->nullable()->after('content');
            $table->longText('content_bn')->nullable()->after('content_en');
        });
    }

    public function down()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'title_bn', 'excerpt_en', 'excerpt_bn', 'content_en', 'content_bn']);
        });
    }
};
