<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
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
        $now = Carbon::now();

        // Log waktu sekarang (debug)
        Log::info('Current time for expired check: ' . $now->toDateTimeString());
        
        // Ambil task yang sudah lewat deadline
        $expiredTasks = self::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', $now)
            ->get();
            
        Log::info('Found ' . $expiredTasks->count() . ' expired tasks');
        
        // Log detail task expired
        foreach ($expiredTasks as $task) {
            Log::info('Task ID ' . $task->id . ' expired. Due date: ' . $task->due_date->toDateTimeString());
        }
        
        // Update status menjadi expired
        return self::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', $now)
            ->update(['status' => 'expired']);
    }

    public function isEditable()
    {
        // Tidak bisa diedit jika sudah done atau expired
        return $this->status !== 'done' && $this->status !== 'expired';
    }

    public function isExpired()
    {
        // Cek apakah status expired
        return $this->status === 'expired';
    }
}