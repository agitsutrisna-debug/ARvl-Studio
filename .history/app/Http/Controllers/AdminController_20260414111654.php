<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Ambil semua todo beserta relasi user
        $todos = Todo::with('user')->latest()->get();

        // Statistik dashboard
        $userCount = User::where('role', 'user')->count();
        $todoCount = Todo::count();
        $doneCount = Todo::where('status', 'done')->count();
        $pendingCount = Todo::where('status', 'pending')->count();
        $inProgressCount = Todo::where('status', 'in_progress')->count();

        return view('admin.dashboard', compact(
            'todos', 
            'userCount', 
            'todoCount', 
            'doneCount', 
            'pendingCount', 
            'inProgressCount'
        ));
    }

    public function downloadAttachment(Todo $todo)
    {
        // Hanya boleh download jika status sudah selesai
        if ($todo->status !== 'done') {
            abort(403, 'File hanya bisa didownload ketika tugas sudah selesai.');
        }

        // Cek apakah file ada
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Ambil path file dan kirim sebagai download
        $path = Storage::disk('private')->path($todo->attachment);

        return response()->download(
            $path,
            $todo->original_filename ?? 'attachment',
            ['Content-Type' => $todo->file_mime_type ?? 'application/octet-stream']
        );
    }

    protected function authorizeTodo(Todo $todo)
    {
        // Admin bebas akses semua todo
        if (Auth::user()->role === 'admin') {
            return;
        }

        // User hanya boleh akses miliknya sendiri
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }

    public function previewAttachment(Todo $todo)
    {
        // Pastikan user punya akses ke todo ini
        $this->authorizeTodo($todo);

        // Cek file tersedia
        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $originalFilename = $todo->original_filename ?? basename($todo->attachment);
        $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));

        // File yang bisa dipreview langsung di browser
        $previewableExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        // Jika tidak bisa preview → langsung download
        if (!in_array($extension, $previewableExtensions)) {
            return $this->downloadAttachment($todo);
        }

        // Ambil isi file dan tampilkan inline
        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type' => $todo->file_mime_type ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $originalFilename . '"',
        ]);
    }
}