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

    // Hapus atau komentari accessor getStatusAttribute yang lama
    // public function getStatusAttribute($value) { ... }

    // Tambahkan accessor baru untuk status tampilan
    public function getDisplayStatusAttribute()
    {
        if ($this->status !== 'done' && $this->due_date && $this->due_date->isPast()) {
            return 'expired';
        }
        return $this->status;
    }

    // Perbarui metode isEditable
    public function isEditable()
    {
        return $this->display_status !== 'done' && $this->display_status !== 'expired';
    }

    // Metode isExpired tetap sama
    public function isExpired()
    {
        return $this->status !== 'done' && $this->due_date && $this->due_date->isPast();
    }

}
