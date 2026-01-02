<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'grade')) {
                $table->string('grade', 50)->nullable()->after('additional_info');
            }
            if (!Schema::hasColumn('courses', 'credit_value')) {
                $table->string('credit_value', 50)->nullable()->after('grade');
            }
            if (!Schema::hasColumn('courses', 'assessment_evaluation')) {
                $table->text('assessment_evaluation')->nullable()->after('credit_value');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (Schema::hasColumn('courses', 'assessment_evaluation')) {
                $table->dropColumn('assessment_evaluation');
            }
            if (Schema::hasColumn('courses', 'credit_value')) {
                $table->dropColumn('credit_value');
            }
            if (Schema::hasColumn('courses', 'grade')) {
                $table->dropColumn('grade');
            }
        });
    }
};
