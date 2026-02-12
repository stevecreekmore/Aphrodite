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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->boolean('incognito')->default(true);
            $table->boolean('is_visible')->default(true);
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('country')->nullable();
            $table->unsignedInteger('age')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->string('unit')->default('imperial');
            $table->float('height_cm')->nullable();
            $table->string('orientation')->nullable();
            $table->string('body_type')->nullable();
            $table->string('eye_color')->nullable();
            $table->string('hair_color')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('ethnicity')->nullable();
            $table->boolean('vaccination')->nullable();
            $table->string('education')->nullable();
            $table->string('political_views')->nullable();
            $table->string('occupation')->nullable();
            $table->string('enviromentality')->nullable();
            $table->string('have_children')->nullable();
            $table->string('want_children')->nullable();
            $table->string('have_pets')->nullable();
            $table->string('like_pets')->nullable();
            $table->string('tobacco')->nullable();
            $table->string('alcohol')->nullable();
            $table->string('marijuana')->nullable();
            $table->string('dietary_preferences')->nullable();
            $table->string('frequency_of_exercise')->nullable();
            $table->string('level_of_energy')->nullable();
            $table->string('living_situation')->nullable();
            $table->string('willing_to_relocate')->nullable();
            $table->json('languages')->nullable();
            $table->string('spiritual_beliefs')->nullable();
            $table->string('birth_order')->nullable();
            $table->json('interests')->nullable();
            $table->string('tagline')->nullable();
            $table->text('describe_yourself')->nullable();
            $table->text('describe_ideal_partner')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
