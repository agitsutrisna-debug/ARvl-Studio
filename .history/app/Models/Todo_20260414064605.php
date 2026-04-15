<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Todo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'due_date',
        'attachment',
        'original_filename',
        'file_mime_type',
        'file_size',
        'status',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public static function markExpiredTasks()
    {
        // No longer changing status, just a placeholder for future use
        return 0;
    }

    public function shouldExpire(): bool
    {
        return in_array($this->status, ['pending', 'in_progress'])
            && $this->due_date
            && now()->greaterThanOrEqualTo($this->due_date);
    }

    public function isExpired(): bool
    {
        $expired = $this->shouldExpire();
        // Debug: uncomment to check in logs
        // \Log::info("Todo {$this->id}: status={$this->status}, due_date={$this->due_date}, now=" . now() . ", expired={$expired}");
        return $expired;
    }

    public function expireIfNeeded(): void
    {
        // No longer needed since we don't change status
    }

    public function isEditable(): bool
    {
        return !in_array($this->status, ['done']) && !$this->isExpired();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
