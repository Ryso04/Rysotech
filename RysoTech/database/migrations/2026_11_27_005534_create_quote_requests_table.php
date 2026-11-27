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
       Schema::create('quote_requests', function (Blueprint $table) {
    $table->id();
    $table->string('name', 120);
    $table->string('email', 191);
    $table->string('phone', 30);
    $table->string('company', 150)->nullable();
    $table->string('service', 150)->nullable();
    $table->text('description');
    $table->decimal('budget', 12, 2)->nullable();
    $table->string('status', 30)->default('pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
    }
};
