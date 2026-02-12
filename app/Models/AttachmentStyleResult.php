<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttachmentStyleResult extends Model
{
    /** @use HasFactory<\Database\Factories\AttachmentStyleResultFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    /**
     * Get the user that this attachment style result belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
