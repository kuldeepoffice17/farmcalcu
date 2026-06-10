<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            // First drop the generated column
            $table->dropColumn('total_payment');
            
            // Add it as a regular decimal column
            $table->decimal('total_payment', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('farmers', function (Blueprint $table) {
            $table->dropColumn('total_payment');
            $table->decimal('total_payment', 10, 2)->storedAs('time_hours * rate_per_hour');
        });
    }
};