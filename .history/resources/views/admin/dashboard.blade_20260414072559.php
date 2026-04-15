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
                    <strong>{{ $todoCount - ($doneCount + $inProgressCount) }}</strong>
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
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tenggat</th>
                        <th>Pengguna</th>
                        <th>Lampiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($todos as $index => $todo)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $todo->title }}</strong><br>
                                <small style="color:#64748b;">
                                    {{ strlen($todo->description) > 40 ? substr($todo->description,0,40).'...' : $todo->description }}
                                </small>
                            </td>

                            <td>
                                <span class="status-pill status-{{ $todo->status }}">
                                    {{ ucfirst(str_replace('_',' ',$todo->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $todo->due_date ? \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y H:i') : '-' }}
                            </td>

                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div style="width:28px;height:28px;border-radius:50%;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;">
                                        {{ substr($todo->user->name,0,1) }}
                                    </div>
                                    {{ $todo->user->name }}
                                </div>
                            </td>

                            <td>
                                @if($todo->attachment)
                                    <div style="display:flex;gap:10px;align-items:center;">
                                        <button type="button"
                                            class="attachment-link"
                                            data-preview="{{ route('admin.todos.attachment.preview', $todo) }}"
                                            data-download="{{ route('admin.todos.attachment.download', $todo) }}"
                                            data-title="{{ $todo->title }}"
                                            data-filename="{{ $todo->original_filename }}"
                                            data-size="{{ $todo->file_size }}"
                                        >
                                            👁️
                                        </button>

                                        <a href="{{ route('admin.todos.attachment.download', $todo) }}">
                                            ⬇️
                                        </a>
                                    </div>
                                @else
                                    <span style="color:#999;">No file</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:30px;">
                                Belum ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="modal-overlay" id="imageModal">
    <div class="modal-content">
        <button onclick="closeModal()" style="float:right;">✖</button>

        <h3 id="modalTitle"></h3>
        <p id="modalFilename"></p>
        <p id="modalSize"></p>

        <div id="modalContent"></div>

        <br>
        <a id="modalDownloadLink" target="_blank">Download File</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.attachment-link').forEach(btn => {
        btn.addEventListener('click', function () {

            let preview = this.dataset.preview;
            let download = this.dataset.download;
            let title = this.dataset.title;
            let filename = this.dataset.filename;
            let size = this.dataset.size;

            let ext = filename.split('.').pop().toLowerCase();

            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalFilename').innerText = filename;
            document.getElementById('modalSize').innerText = formatSize(size);
            document.getElementById('modalDownloadLink').href = download;

            let content = document.getElementById('modalContent');

            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                content.innerHTML = `<img src="${preview}" style="max-width:100%">`;
            } 
            else if (ext === 'pdf') {
                content.innerHTML = `<iframe src="${preview}" width="100%" height="500"></iframe>`;
            } 
            else {
                content.innerHTML = `<p>Tidak bisa preview</p>`;
            }

            document.getElementById('imageModal').style.display = 'flex';
        });
    });

});

function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

function formatSize(bytes) {
    if (!bytes) return '';
    let sizes = ['B','KB','MB','GB'];
    let i = Math.floor(Math.log(bytes)/Math.log(1024));
    return (bytes/Math.pow(1024,i)).toFixed(2)+' '+sizes[i];
}
</script>

<style>
.modal-overlay {
    position: fixed;
    top:0;left:0;right:0;bottom:0;
    background: rgba(0,0,0,0.6);
    display:none;
    justify-content:center;
    align-items:center;
}

.modal-content {
    background:#fff;
    padding:20px;
    border-radius:10px;
    max-width:600px;
    width:100%;
}
</style>

@endsection