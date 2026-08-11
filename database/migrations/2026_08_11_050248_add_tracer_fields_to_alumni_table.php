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
        Schema::table('alumni', function (Blueprint $table) {
            $table->string('status')->nullable()->after('pekerjaan');
            $table->string('perusahaan')->nullable()->after('status');
            $table->string('jabatan')->nullable()->after('perusahaan');
            $table->string('bidang_pekerjaan')->nullable()->after('jabatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumni', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'perusahaan',
                'jabatan',
                'bidang_pekerjaan',
            ]);
        });
    }
};