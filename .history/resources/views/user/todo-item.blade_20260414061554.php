@php
    $statusLabels = [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'done' => 'Done',
    ];
    $statusColors = [
        'pending' => 'status-pending',
        'in_progress' => 'status-in_progress',
        'done' => 'status-done',
    ];
    $displayStatus = $todo->isExpired() ? 'Expired' : $statusLabels[$todo->status];
    $displayColor = $todo->isExpired() ? 'status-expired' : $statusColors[$todo->status];
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($todo->original_filename ?? $todo->attachment, PATHINFO_EXTENSION));
    $isImage = in_array($ext, $imageExtensions);
@endphp

<link rel="stylesheet" href="{{ asset('css/user/todo.css') }}">

<div class="task-item" data-id="{{ $todo->id }}">
    @if($todo->attachment)
        <div class="task-image-preview" onclick="showAttachmentPreview({{ $todo->id }}, '{{ $ext }}')">
            @if($isImage)
                <img 
                    src="{{ route('todos.attachment.preview', $todo) }}" 
                    class="task-image-thumbnail"
                >
            @else
                <div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:40px;color:#64748b;">
                    <i class="fas fa-file"></i>
                </div>
            @endif
        </div>
    @endif

    <div class="task-header">
        <span class="status-pill {{ $displayColor }}" style="margin-bottom: 8px;">{{ $displayStatus }}</span>
        <h4>{{ $todo->title }}</h4>
    </div>

    @if($todo->description)
        <p class="task-desc">{{ strlen($todo->description) > 80 ? substr($todo->description, 0, 80) . '...' : $todo->description }}</p>
    @endif

    <div class="task-meta">
        @if($todo->due_date)
            <span><i class="fas fa-calendar-alt"></i> {{ $todo->due_date->format('d M Y H:i') }}</span>
        @endif
        @if($todo->attachment && !$isImage)
            <span title="{{ $todo->original_filename }}"><i class="fas fa-paperclip"></i> {{ strlen($todo->original_filename) > 20 ? substr($todo->original_filename, 0, 20) . '...' : $todo->original_filename }}</span>
        @endif
    </div>

    <div class="task-actions">
        @if($todo->isEditable())
        <button
            class="button button-edit"
            onclick="editTodo(this)"
            data-id="{{ $todo->id }}"
            data-title="{{ e($todo->title) }}"
            data-description="{{ e($todo->description) }}"
            data-due-date="{{ optional($todo->due_date)->format('Y-m-d\TH:i') }}"
            data-status="{{ $todo->status }}"
        >
            <i class="fas fa-edit"></i> Edit
        </button>
        @endif
        <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:contents;">
            @csrf
            @method('DELETE')
            <button type="button" class="button button-delete" onclick="confirmDelete(this.form)">
                <i class="fas fa-trash-alt"></i> Hapus
            </button>
        </form>
        @if($todo->attachment)
            @if($todo->status === 'done')
                <a href="{{ route('todos.attachment.download', $todo) }}" class="button button-download-full">
                    <i class="fas fa-download"></i> Download Lampiran
                </a>
            @else
                <button type="button" class="button button-preview-only" disabled style="opacity: 0.6; cursor: not-allowed;">
                    <i class="fas fa-eye"></i> Preview Only
                </button>
            @endif
        @endif
    </div>
</div>
