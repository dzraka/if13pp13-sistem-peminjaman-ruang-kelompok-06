<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'room_id', 'activity_name', 'activity_description', 'start_date', 'end_date', 'start_time', 'end_time', 'participant_count', 'document_path', 'applicant_note', 'rejection_note', 'status'])]
class Booking extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class)->latest();
    }
}
