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
        Schema::create('post_details_models', function (Blueprint $table) {
            $table->id();
            $table->longText('image_posting')->nullable();
            $table->string("image_details")->nullable();
            $table->timestamp('date_inserted')->useCurrent();
            $table->timestamp('date_posted')->useCurrent();
            $table->string('posting_status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_details_models');
    }
};
