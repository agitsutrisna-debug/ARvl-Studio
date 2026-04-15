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

    // 🔥 AUTO UPDATE TASK JADI EXPIRED
    public static function markExpiredTasks()
    {
        return self::whereIn('status', ['pending', 'in_progress'])
            ->whereNotNull('due_date')
            ->where('due_date', '<=', now())
            ->update(['status' => 'expired']);
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    public function isEditable(): bool
    {
        return !in_array($this->status, ['done', 'expired']);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function markExpiredTasks()
    {
        $updated = self::whereIn('status', ['pending', 'in_progress'])
            ->whereNotNull('due_date')
            ->where('due_date', '<=', now())
            ->update(['status' => 'expired']);

        \Log::info("Expired updated: " . $updated);

        return $updated;
    }
}