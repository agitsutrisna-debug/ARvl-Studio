@php
    $statusLabels = ['pending'=>'Pending','in_progress'=>'In Progress','done'=>'Done','expired'=>'Expired'];
    $statusColors = ['pending'=>'status-pending','in_progress'=>'status-in_progress','done'=>'status-done','expired'=>'status-expired'];

    $displayStatus = $statusLabels[$todo->status] ?? $todo->status;
    $displayColor  = $statusColors[$todo->status] ?? 'status-pending';

    $imageExtensions = ['jpg','jpeg','png','gif','webp'];
    $ext    = strtolower(pathinfo($todo->original_filename ?? $todo->attachment ?? '', PATHINFO_EXTENSION));
    $isImage = in_array($ext, $imageExtensions);
@endphp

<div class="task-item" data-id="{{ $todo->id }}">

    {{-- Preview lampiran --}}
    @if($todo->attachment)
        <div class="task-image-preview"
            onclick="showAttachmentPreview('{{ route('admin.todos.attachment.preview', $todo) }}', '{{ $ext }}')">
            @if($isImage)
                <img src="{{ route('admin.todos.attachment.preview', $todo) }}" class="task-image-thumbnail">
            @else
                <div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:40px;color:#64748b;">
                    <i class="fas fa-file"></i>
                </div>
            @endif
        </div>
    @endif

    {{-- Header --}}
    <div class="task-header">
        <span class="status-pill {{ $displayColor }}" style="margin-bottom:8px;">{{ $displayStatus }}</span>
        <h4>{{ $todo->title }}</h4>
        {{-- Badge nama user --}}
        <span style="font-size:12px; color:var(--text-muted); font-weight:600;">
            <i class="fas fa-user" style="color:var(--primary);"></i>
            {{ $todo->user->name ?? '-' }}
        </span>
    </div>

    @if($todo->description)
        <p class="task-desc">
            {{ strlen($todo->description) > 80 ? substr($todo->description, 0, 80).'...' : $todo->description }}
        </p>
    @endif

    <div class="task-meta">
        @if($todo->due_date)
            <span><i class="fas fa-calendar-alt"></i> {{ $todo->due_date->format('d M Y H:i') }}</span>
        @endif
        @if($todo->attachment && !$isImage)
            <span title="{{ $todo->original_filename }}">
                <i class="fas fa-paperclip"></i>
                {{ strlen($todo->original_filename) > 20 ? substr($todo->original_filename,0,20).'...' : $todo->original_filename }}
            </span>
        @endif
    </div>

    {{-- Actions --}}
    <div class="task-actions">
        {{-- Tombol Edit --}}
        <button class="button button-edit"
            onclick="openAdminEditModal(
                {{ $todo->id }},
                {{ $todo->user_id }},
                '{{ addslashes($todo->title) }}',
                '{{ addslashes($todo->description) }}',
                '{{ optional($todo->due_date)->format('Y-m-d\TH:i') }}',
                '{{ $todo->status }}'
            )">
            <i class="fas fa-edit"></i> Edit
        </button>

        {{-- Tombol Hapus --}}
        <form action="{{ route('admin.todos.destroy', $todo) }}" method="POST" style="display:contents;">
            @csrf
            @method('DELETE')
            <button type="button" class="button button-delete" onclick="confirmAdminDelete(this.form)">
                <i class="fas fa-trash-alt"></i> Hapus
            </button>
        </form>

        {{-- Download lampiran (hanya jika done) --}}
        @if($todo->attachment && $todo->status === 'done')
            <a href="{{ route('admin.todos.attachment.download', $todo) }}" class="button button-download-full">
                <i class="fas fa-download"></i> Download Lampiran
            </a>
        @endif
    </div>
</div>