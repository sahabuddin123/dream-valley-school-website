<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            // add reference number
            $table->string('reference_number', 10)->unique()->nullable()->after('id');
            // drop school_name
            if (Schema::hasColumn('admissions', 'school_name')) {
                $table->dropColumn('school_name');
            }
        });

        // Fill existing records with unique 6-digit reference numbers
        $rows = DB::table('admissions')->whereNull('reference_number')->get();
        foreach ($rows as $row) {
            $ref = null;
            do {
                $ref = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
            } while (DB::table('admissions')->where('reference_number', $ref)->exists());
            DB::table('admissions')->where('id', $row->id)->update(['reference_number' => $ref]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            if (Schema::hasColumn('admissions', 'reference_number')) {
                $table->dropUnique(['reference_number']);
                $table->dropColumn('reference_number');
            }
            if (!Schema::hasColumn('admissions', 'school_name')) {
                $table->string('school_name')->nullable()->after('id');
            }
        });
    }
};
