<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;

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

    public function user()
    {
        return $this->belongsTo(User::class);
    }



    public static function markExpiredTasks()
    {
        return self::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::now())
            ->update(['status' => 'expired']);
    }

    public function getStatusAttribute($value)
    {
        if ($value !== 'done' && $this->due_date && $this->due_date->isPast()) {
            return 'expired';
        }
        return $value;
    }

    public function isEditable()
    {
        return $this->status !== 'done' && $this->status !== 'expired';
    }

    // Tambahkan metode ini untuk pengecekan status
    public function isExpired()
    {
        return $this->status !== 'done' && $this->due_date && $this->due_date->isPast();
    }

    // Pastikan metode isEditable sudah benar
    public function isEditable()
    {
        return !$this->isExpired() && $this->status !== 'done';
    }
}
