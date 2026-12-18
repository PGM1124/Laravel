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
        Schema::table('empleats', function (Blueprint $table) {
            $table->foreignId('oficina_id')->nullable()->constrained('oficines');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empleats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('oficina_id');
        });
    }
};
