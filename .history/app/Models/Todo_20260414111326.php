<?php
/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $status
 * @property \App\Models\User $user
 */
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
        $now = Carbon::now();
        \Log::info('Current time for expired check: ' . $now->toDateTimeString());
        
        $expiredTasks = self::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', $now)
            ->get();
            
        \Log::info('Found ' . $expiredTasks->count() . ' expired tasks');
        
        foreach ($expiredTasks as $task) {
            \Log::info('Task ID ' . $task->id . ' expired. Due date: ' . $task->due_date->toDateTimeString());
        }
        
        return self::where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->where('due_date', '<', $now)
            ->update(['status' => 'expired']);
    }

    // HAPUS SEMUA ACCESSOR YANG BERHUBUNGAN DENGAN STATUS
    // Kita akan gunakan status langsung dari database
    
    public function isEditable()
    {
        return $this->status !== 'done' && $this->status !== 'expired';
    }

    public function isExpired()
    {
        return $this->status === 'expired';
    }
}