<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->string('uploaded_video_path')->nullable()->after('video_url');
            $table->string('pdf_notes_path')->nullable()->after('uploaded_video_path');
        });
    }

    public function down(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->dropColumn(['uploaded_video_path', 'pdf_notes_path']);
        });
    }
};
