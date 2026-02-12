<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    /** @use HasFactory<\Database\Factories\UserPreferenceFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'with_photo' => 'boolean',
        'gender' => 'array',
        'orientation' => 'array',
        'seeking' => 'array',
        'city' => 'array',
        'state' => 'array',
        'country' => 'array',
        'zipcode' => 'array',
        'marital_status' => 'array',
        'spiritual_beliefs' => 'array',
        'ethnicity' => 'array',
        'occupation' => 'array',
        'vaccination' => 'array',
        'willing_to_relocate' => 'array',
        'education' => 'array',
        'has_children' => 'array',
        'want_children' => 'array',
        'exercise_frequency' => 'array',
        'energy_level' => 'array',
        'body_type' => 'array',
        'political_views' => 'array',
        'eye_color' => 'array',
        'hair_color' => 'array',
        'alcohol' => 'array',
        'tobacco' => 'array',
        'marijuana' => 'array',
        'dietary_preferences' => 'array',
        'living_situation' => 'array',
        'like_pets' => 'array',
        'have_pets' => 'array',
        'languages' => 'array',
        'interests' => 'array',
        'age_range_low' => 'integer',
        'age_range_high' => 'integer',
        'height_range_low' => 'integer',
        'height_range_high' => 'integer',
        'big_five' => 'array',
        'enneagram' => 'array',
        'myers_briggs' => 'array',
        'attachment_style' => 'array',
        'disc' => 'array',
        'love_language' => 'array',
        'sun_sign' => 'array',
        'moon_sign' => 'array',
        'rising_sign' => 'array',
        'chinese_zodiac' => 'array',
        'ayurveda' => 'array',
        'starseed' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
