@extends('layout.master')

@section('page-title','Dashboard Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<div class="page-panel">
    <div class="dashboard-grid">
        <section class="hero-card">
            <span class="eyebrow">Overview Dashboard</span>
            <h1>Selamat Datang di Panel Kontrol Admin</h1>

            <div class="hero-metrics">
                <div class="hero-metric">
                    <div class="metric-label">Total Pengguna</div>
                    <div class="metric-value">{{ $userCount }}</div>
                </div>
                <div class="hero-metric">
                    <div class="metric-label">Total Tugas</div>
                    <div class="metric-value">{{ $todoCount }}</div>
                </div>
            </div>
        </section>

        <section class="stats-card">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span>Tugas Selesai</span>
                    <strong>{{ $doneCount }}</strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-info">
                    <span>Dalam Proses</span>
                    <strong>{{ $inProgressCount }}</strong>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span>Menunggu</span>
                    <strong>{{ $pendingCount }}</strong>
                </div>
            </div>
        </section>
    </div>

    <section class="table-card">
        <div class="table-header">
            <h2 class="table-title">Daftar Tugas Pengguna</h2>
            <p class="table-subtitle">Tinjau semua tugas yang dibuat oleh pengguna terdaftar.</p>
        </div>

        <div class="table-panel">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Tugas</th>
                        <th>Status</th>
                        <th>Tenggat Waktu</th>
                        <th>Pengguna</th>
                        <th>Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todos as $index => $todo)
                        <tr>
                            <td data-label="#">{{ $index + 1 }}</td>
                            <td data-label="Judul Tugas" class="task-title-cell">
                                <div style="font-weight: 700;">{{ $todo->title }}</div>
                                <div style="font-size: 13px; color: var(--text-muted);">{{ strlen($todo->description) > 40 ? substr($todo->description, 0, 40) . '...' : $todo->description }}</div>
                            </td>
                            <td data-label="Status">
                                @php
                                    $displayStatus = $todo->isExpired() ? 'Expired' : ucwords(str_replace('_', ' ', $todo->status));
                                    $statusClass = $todo->isExpired() ? 'status-expired' : 'status-' . $todo->status;
                                @endphp
                                <span class="status-pill {{ $statusClass }}">{{ $displayStatus }}</span>
                            </td>
                            <td data-label="Tenggat Waktu">{{ $todo->due_date ? \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y H:i') : '-' }}</td>
                            <td data-label="Pengguna">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--bg-surface-soft); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: var(--primary);">{{ substr($todo->user->name, 0, 1) }}</div>
                                    {{ $todo->user->name }}
                                </div>
                            </td>
                            <td data-label="Lampiran">
                                @if($todo->attachment)
                                    <div class="attachment-actions">
                                        <button type="button" class="attachment-link" 
                                            data-preview="{{ route('admin.todos.attachment.preview', $todo) }}" 
                                            data-download="{{ route('admin.todos.attachment.download', $todo) }}" 
                                            data-title="{{ $todo->title }}" 
                                            data-filename="{{ $todo->original_filename }}" 
                                            data-size="{{ $todo->file_size }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a class="download-link" href="{{ route('admin.todos.attachment.download', $todo) }}">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                @else
                                    <span class="placeholder-cell">No file</span>
                                @endif
                            </td>
                            <td data-label="Aksi">
                                @if($todo->isExpired())
                                    <form action="{{ route('admin.todos.destroy', $todo) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="button button-delete" onclick="confirmDelete(this.form)" style="padding: 6px 12px; font-size: 12px;">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="placeholder-cell">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 48px; color: var(--text-muted);">Belum ada tugas yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="modal-overlay" id="imageModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal()">&times;</button>
        <h2 class="modal-title" id="modalTitle"></h2>
        <div class="modal-meta">
            <span id="modalFilename"></span>
            <span id="modalSize"></span>
        </div>
        <div id="modalContent" class="modal-image" src="" alt="Lampiran"></div>
        <div class="modal-actions">
            <a id="modalDownloadLink" class="download-link" href="" target="_blank">Download File</a>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.attachment-link').forEach(btn => {
        btn.addEventListener('click', function () {

            const preview = this.dataset.preview;
            const download = this.dataset.download;
            const title = this.dataset.title;
            const filename = this.dataset.filename;

            const ext = filename.split('.').pop().toLowerCase();
            const content = document.getElementById('modalContent');

            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalFilename').innerText = filename;
            document.getElementById('modalDownloadLink').href = download;

            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                content.innerHTML = `<img src="${preview}" class="modal-image">`;
            } 
            else if (ext === 'pdf') {
                content.innerHTML = `<iframe src="${preview}" width="100%" height="500px"></iframe>`;
            } 
            else {
                content.innerHTML = `
                    <p style="color:#64748b;">
                        <i class="fas fa-file"></i> File tidak bisa ditampilkan langsung.
                    </p>
                `;
            }

            document.getElementById('imageModal').classList.add('active');
        });
    });

    function closeModal() {
        document.getElementById('imageModal').classList.remove('active');
    }
</script>

@endsection
