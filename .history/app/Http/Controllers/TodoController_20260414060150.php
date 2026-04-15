<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    public function index()
    {
        Todo::markExpiredTasks();

        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', [
            'todos' => $todos,
            'editTodo' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,done',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
            
            $hashedName = hash('sha256', Auth::id() . $originalName . time()) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('attachments', $hashedName, 'private');
            
            $data['attachment'] = $filePath;
            $data['original_filename'] = $originalName;
            $data['file_mime_type'] = $mimeType;
            $data['file_size'] = $fileSize;
        }

        if (!empty($data['due_date']) && Carbon::parse($data['due_date'])->isPast() && $data['status'] !== 'done') {
            $data['status'] = 'expired';
        }

        Todo::create(array_merge($data, [
            'user_id' => Auth::id(),
        ]));

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Todo $todo)
    {
        $this->authorizeTodo($todo);
        $todo->expireIfNeeded();

        if (!$todo->isEditable()) {
            return redirect()->route('dashboard')->withErrors(['Tugas tidak bisa diedit karena sudah selesai atau kadaluarsa.']);
        }

        $todos = Todo::where('user_id', Auth::id())->latest()->get();

        return view('user.dashboard', [
            'todos' => $todos,
            'editTodo' => $todo,
        ]);
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorizeTodo($todo);
        $todo->expireIfNeeded();

        if (!$todo->isEditable()) {
            return back()->withErrors(['Tugas tidak bisa diedit karena sudah selesai atau kadaluarsa.']);
        }

        $data = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'due_date' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
            'status' => 'required|in:pending,in_progress,done',
        ]);

        if (!empty($data['due_date']) && Carbon::parse($data['due_date'])->isPast() && $data['status'] !== 'done') {
            $data['status'] = 'expired';
        }

        if ($request->hasFile('attachment')) {
            if ($todo->attachment) {
                Storage::disk('private')->delete($todo->attachment);
            }
            
            $file = $request->file('attachment');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();
            
            $hashedName = hash('sha256', Auth::id() . $originalName . time()) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('attachments', $hashedName, 'private');
            
            $data['attachment'] = $filePath;
            $data['original_filename'] = $originalName;
            $data['file_mime_type'] = $mimeType;
            $data['file_size'] = $fileSize;
        }

        $todo->update($data);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if ($todo->attachment) {
            Storage::disk('private')->delete($todo->attachment);
        }

        $todo->delete();

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil dihapus.');
    }

    public function downloadAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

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

    public function previewAttachment(Todo $todo)
    {
        $this->authorizeTodo($todo);

        if (!$todo->attachment || !Storage::disk('private')->exists($todo->attachment)) {
            abort(404, 'File tidak ditemukan.');
        }

        $path = Storage::disk('private')->path($todo->attachment);
        $mime = $todo->file_mime_type ?? mime_content_type($path);

        $file = Storage::disk('private')->get($todo->attachment);

        return response($file, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . ($todo->original_filename ?? 'file') . '"',
        ]);
    }

    protected function authorizeTodo(Todo $todo)
    {
        if (Auth::user()->role === 'admin') {
            return;
        }

        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
