@extends('layout.master')

@section('page-title','Dashboard Admin')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

<div class="page-panel">
    <div class="dashboard-grid">

        <!-- SECTION: Statistik utama -->
        <section class="hero-card">
            <span class="eyebrow">Overview Dashboard</span>
            <h1>Selamat Datang di Panel Kontrol Admin</h1>

            <div class="hero-metrics">
                <div class="hero-metric">
                    <div class="metric-label">Total Pengguna</div>
                    <div class="metric-value">{{ $userCount }}</div> <!-- jumlah user -->
                </div>
                <div class="hero-metric">
                    <div class="metric-label">Total Tugas</div>
                    <div class="metric-value">{{ $todoCount }}</div> <!-- jumlah todo -->
                </div>
            </div>
        </section>

        <!-- SECTION: Statistik status -->
        <section class="stats-card">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span>Tugas Selesai</span>
                    <strong>{{ $doneCount }}</strong> <!-- jumlah done -->
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-info">
                    <span>Dalam Proses</span>
                    <strong>{{ $inProgressCount }}</strong> <!-- jumlah in progress -->
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span>Menunggu</span>
                    <!-- hitung manual pending -->
                    <strong>{{ $todoCount - ($doneCount + $inProgressCount) }}</strong>
                </div>
            </div>
        </section>
    </div>

    <!-- SECTION: tabel data todo -->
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
                    </tr>
                </thead>
                <tbody>

                    <!-- looping data todo -->
                    @forelse($todos as $index => $todo)
                        <tr>
                            <td>{{ $index + 1 }}</td> <!-- nomor urut -->

                            <td style="max-width: 250px;">
                                <div style="font-weight: 700;">{{ $todo->title }}</div>
                                <!-- potong deskripsi jika terlalu panjang -->
                                <div style="font-size: 13px; color: var(--text-muted);">
                                    {{ strlen($todo->description) > 40 
                                        ? substr($todo->description, 0, 40) . '...' 
                                        : $todo->description }}
                                </div>
                            </td>

                            <!-- format status -->
                            <td>
                                <span class="status-pill status-{{ $todo->status }}">
                                    {{ ucwords(str_replace('_', ' ', $todo->status)) }}
                                </span>
                            </td>

                            <!-- format tanggal -->
                            <td>
                                {{ $todo->due_date 
                                    ? \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y H:i') 
                                    : '-' }}
                            </td>

                            <!-- relasi ke user -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <!-- ambil huruf pertama nama -->
                                    <div style="width: 28px; height: 28px; border-radius: 50%;">
                                        {{ substr($todo->user->name, 0, 1) }}
                                    </div>
                                    {{ $todo->user->name }} <!-- nama user -->
                                </div>
                            </td>

                            <!-- attachment -->
                            <td>
                                @if($todo->attachment)
                                    <div class="attachment-actions">

                                        <!-- tombol preview (kirim data ke JS) -->
                                        <button type="button" class="attachment-link" 
                                            data-preview="{{ route('admin.todos.attachment.preview', $todo) }}" 
                                            data-download="{{ route('admin.todos.attachment.download', $todo) }}" 
                                            data-title="{{ $todo->title }}" 
                                            data-filename="{{ $todo->original_filename }}" 
                                            data-size="{{ $todo->file_size }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <!-- tombol download -->
                                        <a class="download-link" href="{{ route('admin.todos.attachment.download', $todo) }}">
                                            <i class="fas fa-download"></i>
                                        </a>

                                    </div>
                                @else
                                    <span class="placeholder-cell">No file</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <!-- jika tidak ada data -->
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada tugas yang tersedia.</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Popup Lampiran (SAMA PERSIS USER) -->
<div id="attachment-modal" class="modal-overlay" onclick="closeAttachmentModal()">
    <div class="modal-box" style="max-width: 600px;" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Lampiran Tugas</h3>
        </div>
        <div class="modal-body" style="text-align: center;">
            <div id="attachment-content"></div>
            <div class="modal-actions" style="margin-top: 20px;">
                <button type="button" class="button button-secondary" onclick="closeAttachmentModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ambil semua tombol preview
    document.querySelectorAll('.attachment-link').forEach(btn => {
        btn.addEventListener('click', function () {

            // ambil data dari button
            let preview = this.dataset.preview;
            let download = this.dataset.download;
            let title = this.dataset.title;
            let filename = this.dataset.filename;
            let size = this.dataset.size;

            let ext = filename.split('.').pop().toLowerCase(); // ambil ekstensi file

            // isi modal
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalFilename').innerText = filename;
            document.getElementById('modalSize').innerText = formatSize(size);
            document.getElementById('modalDownloadLink').href = download;

            let content = document.getElementById('modalContent');

            // preview berdasarkan tipe file
            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                content.innerHTML = `<img src="${preview}" style="max-width:100%">`;
            } 
            else if (ext === 'pdf') {
                content.innerHTML = `<iframe src="${preview}" width="100%" height="500"></iframe>`;
            } 
            else {
                content.innerHTML = `<p>Tidak bisa preview</p>`;
            }

            // tampilkan modal
            document.getElementById('imageModal').style.display = 'flex';
        });
    });

});

// fungsi tutup modal
function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

function showAttachmentPreview(url, ext) {
    const content = document.getElementById('attachment-content');

    ext = ext.toLowerCase();

    if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
        content.innerHTML = `<img src="${url}" style="max-width:100%; border-radius:10px;">`;
    } 
    else if (ext === 'pdf') {
        content.innerHTML = `<iframe src="${url}" width="100%" height="500px" style="border:none;"></iframe>`;
    } 
    else {
        content.innerHTML = `
            <p>File tidak bisa ditampilkan langsung.</p>
            <a href="${url.replace('/preview','/download')}" target="_blank" class="button button-primary">
                Download File (${ext.toUpperCase()})
            </a>
        `;
    }

    document.getElementById('attachment-modal').classList.add('active');
}

function closeAttachmentModal() {
    document.getElementById('attachment-modal').classList.remove('active');
}

// fungsi format ukuran file
function formatSize(bytes) {
    if (!bytes) return '';
    let sizes = ['B','KB','MB','GB'];
    let i = Math.floor(Math.log(bytes)/Math.log(1024));
    return (bytes/Math.pow(1024,i)).toFixed(2)+' '+sizes[i];
}
</script>

@endsection