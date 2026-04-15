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
        return static::whereIn('status', ['pending', 'in_progress'])
            ->whereNotNull('due_date')
            ->where('due_date', '<', now())
            ->update(['status' => 'expired']);
    }

    public function shouldExpire(): bool
    {
        return in_array($this->status, ['pending', 'in_progress'])
            && $this->due_date
            && $this->due_date->isPast();
    }

    public function expireIfNeeded(): void
    {
        if ($this->shouldExpire()) {
            $this->status = 'expired';
            $this->save();
            $this->refresh();
        }
    }

    public function isEditable(): bool
    {
        return !in_array($this->status, ['done', 'expired']);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
