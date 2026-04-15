@extends('layout.master')

@section('page-title','Kelola Tugas')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/todos.css') }}">

<div class="task-wrap">

    {{-- STAT CARDS — struktur & class identik dengan .stat-box di dashboard --}}
    <section class="task-stats-grid">

        <article class="stat-box total">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-list-check"></i></span>
                <small>Total Tugas</small>
            </div>
            <strong>{{ $todoCount }}</strong>
            <p>Semua tugas di sistem</p>
        </article>

        <article class="stat-box done">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
                <small>Done</small>
            </div>
            <strong>{{ $doneCount }}</strong>
            <p>Tugas yang sudah selesai</p>
        </article>

        <article class="stat-box in-progress">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-spinner"></i></span>
                <small>In Progress</small>
            </div>
            <strong>{{ $inProgressCount }}</strong>
            <p>Tugas sedang dikerjakan</p>
        </article>

        <article class="stat-box pending">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-hourglass-half"></i></span>
                <small>Pending</small>
            </div>
            <strong>{{ $pendingCount }}</strong>
            <p>Tugas belum dimulai</p>
        </article>

        <article class="stat-box expired">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-triangle-exclamation"></i></span>
                <small>Expired</small>
            </div>
            <strong>{{ $expiredCount }}</strong>
            <p>Tugas melewati tenggat waktu</p>
        </article>

    </section>

    {{-- TABLE --}}
    <section class="table-shell">

        <div class="table-shell-header">
            <div>
                <div class="table-shell-title">Daftar Tugas</div>
                <div class="table-shell-sub">Monitor dan tinjau semua tugas pengguna dalam satu tempat.</div>
            </div>
        </div>

        <div class="table-scroll">
            <table class="todo-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tugas</th>
                        <th>Status</th>
                        <th>Tenggat</th>
                        <th>User</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todos as $index => $todo)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="todo-title">{{ $todo->title }}</div>
                                <div class="todo-description">
                                    {{ strlen($todo->description) > 60 ? substr($todo->description, 0, 60) . '…' : $todo->description }}
                                </div>
                            </td>

                            <td>
                                @php
                                    $adminDisplayStatus = $todo->isExpired() ? 'expired' : $todo->status;
                                @endphp
                                <span class="status-pill status-{{ $adminDisplayStatus }}">
                                    {{ ucwords(str_replace('_', ' ', $adminDisplayStatus)) }}
                                </span>
                            </td>

                            <td>
                                <span class="date-cell">
                                    {{ $todo->due_date ? \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y') : '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="user-chip">
                                    <span class="user-avatar">
                                        {{ strtoupper(substr($todo->user->name, 0, 1)) }}
                                    </span>
                                    <span class="user-name">{{ $todo->user->name }}</span>
                                </span>
                            </td>

                            <td>
                                @if($todo->attachment)
                                    <div class="attachment-actions">
                                        <button
                                            onclick="showAttachmentPreview('{{ route('admin.todos.attachment.preview', $todo) }}','{{ strtolower(pathinfo($todo->original_filename, PATHINFO_EXTENSION)) }}')"
                                            class="attachment-btn"
                                            title="Preview">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @if($todo->status === 'done')
                                            <a href="{{ route('admin.todos.attachment.download', $todo) }}"
                                               class="attachment-btn"
                                               title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="placeholder-cell">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                                Belum ada tugas yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>

{{-- MODAL PREVIEW --}}
<div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
    <div class="modal-box" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Preview File</h3>
            <button class="modal-close" onclick="closeAttachmentModal()">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <div id="attachment-content"></div>
        </div>
    </div>
</div>

<script>
function showAttachmentPreview(url, ext) {
    const content = document.getElementById('attachment-content');
    ext = ext.toLowerCase();

    if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
        content.innerHTML = `<img src="${url}" class="preview-image" alt="Preview">`;
    } else if (ext === 'pdf') {
        content.innerHTML = `<iframe src="${url}" class="preview-pdf"></iframe>`;
    } else {
        content.innerHTML = `
            <div class="preview-unsupported">
                <i class="fas fa-file"></i>
                File ini tidak bisa ditampilkan secara langsung.
                <br>
                <a href="${url.replace('/preview','/download')}" class="preview-download-link">
                    <i class="fas fa-download"></i> Download File
                </a>
            </div>`;
    }

    document.getElementById('attachment-modal').classList.add('active');
}

function closeAttachmentModal() {
    document.getElementById('attachment-modal').classList.remove('active');
    document.getElementById('attachment-content').innerHTML = '';
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeAttachmentModal();
});
</script>
@endsection