<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            // Mengizinkan kolom surat_pengajuan bernilai null saat berstatus draft
            $table->string('surat_pengajuan')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('loan_requests', function (Blueprint $table) {
            $table->string('surat_pengajuan')->nullable(false)->change();
        });
    }
};