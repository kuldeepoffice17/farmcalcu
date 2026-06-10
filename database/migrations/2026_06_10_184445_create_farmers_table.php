<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('farmer_name');
            $table->string('fathers_name');
            $table->string('time_hours'); // e.g., "2.5" for 2 hours 30 mins
            $table->string('tool');
            $table->decimal('rate_per_hour', 10, 2);
            $table->decimal('total_payment', 10, 2)->storedAs('time_hours * rate_per_hour');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};