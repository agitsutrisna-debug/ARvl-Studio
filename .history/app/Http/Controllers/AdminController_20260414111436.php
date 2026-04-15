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
        $todos = Todo::with('user')->latest()->get();
        $userCount = User::where('role', 'user')->count();
        $todoCount = Todo::count();
        $doneCount = Todo::where('status', 'done')->count();
        $pendingCount = Todo::where('status', 'pending')->count();
        $inProgressCount = Todo::where('status', 'in_progress')->count();

        return view('admin.dashboard', compact('todos', 'userCount', 'todoCount', 'doneCount', 'pendingCount', 'inProgressCount'));
    }

    public function downloadAttachment(Todo $todo)
    {
        if ($todo->status !== 'done') {
            abort(403, 'File hanya bisa didownload ketika tugas sudah selesai.');
        }

        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = Storage::disk('private')->path($todo->attachment);

        return response()->download(
            $path,
            $todo->original_filename ?? 'attachment',
            ['Content-Type' => $todo->file_mime_type ?? 'application/octet-stream']
        );
    }

    protected function authorizeTodo(Todo $todo)
    {
        if (auth()->user()->role === 'admin') {
            return;
        }

        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }
    }
    public function previewAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $originalFilename = $todo->original_filename ?? basename($todo->attachment);
        $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));

        $previewableExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        if (!in_array($extension, $previewableExtensions)) {
            return $this->downloadAttachment($todo);
        }

        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type' => $todo->file_mime_type ?? 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $originalFilename . '"',
        ]);
    }
}