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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('with_photos')->nullable()->default(false);
            $table->json('gender')->nullable();
            $table->json('orientation')->nullable();
            $table->json('seeking')->nullable();
            $table->json('city')->nullable();
            $table->json('state')->nullable();
            $table->json('country')->nullable();
            $table->json('zipcode')->nullable();
            $table->json('marital_status')->nullable();
            $table->json('spiritual_beliefs')->nullable();
            $table->json('ethnicity')->nullable();
            $table->json('occupation')->nullable();
            $table->json('vaccination')->nullable();
            $table->json('willing_to_relocate')->nullable();
            $table->json('education')->nullable();
            $table->json('has_children')->nullable();
            $table->json('want_children')->nullable();
            $table->json('exercise_frequency')->nullable();
            $table->json('energy_level')->nullable();
            $table->json('body_type')->nullable();
            $table->json('political_views')->nullable();
            $table->json('eye_color')->nullable();
            $table->json('hair_color')->nullable();
            $table->json('alcohol')->nullable();
            $table->json('tobacco')->nullable();
            $table->json('marijuana')->nullable();
            $table->json('dietary_preferences')->nullable();
            $table->json('living_situation')->nullable();
            $table->json('like_pets')->nullable();
            $table->json('have_pets')->nullable();
            $table->json('languages')->nullable();
            $table->json('interests')->nullable();
            $table->unsignedInteger('age_range_low')->nullable();
            $table->unsignedInteger('age_range_high')->nullable();
            $table->unsignedInteger('height_range_low')->nullable();
            $table->unsignedInteger('height_range_high')->nullable();
            $table->json('big_five')->nullable();
            $table->json('enneagram')->nullable();
            $table->json('myers_briggs')->nullable();
            $table->json('attachment_style')->nullable();
            $table->json('disc')->nullable();
            $table->json('love_language')->nullable();
            $table->json('sun_sign')->nullable();
            $table->json('moon_sign')->nullable();
            $table->json('rising_sign')->nullable();
            $table->json('chinese_zodiac')->nullable();
            $table->json('ayurveda')->nullable();
            $table->json('starseed')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
