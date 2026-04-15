<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;

class Todo extends Model
{
    use HasFactory;

    // Field yang boleh diisi (mass assignment)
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

    // Casting otomatis ke tipe data
    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function user()
    {
        // Relasi: Todo milik satu user
        return $this->belongsTo(User::class);
    }

    public static function markExpiredTasks()
    {
        return 0;
    }

    public function isEditable()
    {
        // Tidak bisa diedit jika sudah done atau expired
        return $this->status !== 'done'
            && $this->status !== 'expired'
            && !$this->isExpired();
    }

    public function isExpired()
    {
        // Expired dihitung dari tenggat waktu tanpa memindahkan kolom status.
        return in_array($this->status, ['pending', 'in_progress'], true)
            && $this->due_date
            && $this->due_date->isPast();
    }
}