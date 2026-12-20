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
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 120)->index();
            $table->string('phone', 30);
            $table->string('email', 120)->nullable()->unique();
            $table->string('vehicle_type', 20); // motor, mobil, van, truck
            $table->string('license_plate', 20)->nullable();
            $table->unsignedTinyInteger('level')->index(); // 1-5
            $table->boolean('is_active')->default(true);
            $table->timestamp('registered_at')->useCurrent()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
