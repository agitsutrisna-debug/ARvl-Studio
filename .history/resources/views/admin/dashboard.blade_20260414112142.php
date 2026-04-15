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
                <!-- jumlah user -->
                <div class="hero-metric">
                    <div class="metric-label">Total Pengguna</div>
                    <div class="metric-value">{{ $userCount }}</div>
                </div>

                <!-- jumlah todo -->
                <div class="hero-metric">
                    <div class="metric-label">Total Tugas</div>
                    <div class="metric-value">{{ $todoCount }}</div>
                </div>
            </div>
        </section>

        <!-- SECTION: Statistik status -->
        <section class="stats-card">
            <div class="stat-card">
                <span>Tugas Selesai</span>
                <strong>{{ $doneCount }}</strong>
            </div>

            <div class="stat-card">
                <span>Dalam Proses</span>
                <strong>{{ $inProgressCount }}</strong>
            </div>

            <!-- hitung manual pending -->
            <div class="stat-card">
                <span>Menunggu</span>
                <strong>{{ $todoCount - ($doneCount + $inProgressCount) }}</strong>
            </div>
        </section>
    </div>

    <!-- SECTION: Tabel data -->
    <section class="table-card">
        <div class="table-panel">
            <table>
                <tbody>

                    <!-- looping semua todo -->
                    @forelse($todos as $index => $todo)
                        <tr>
                            <!-- nomor -->
                            <td>{{ $index + 1 }}</td>

                            <!-- judul + deskripsi singkat -->
                            <td>
                                <div>{{ $todo->title }}</div>
                                <div>
                                    {{ strlen($todo->description) > 40 
                                        ? substr($todo->description, 0, 40) . '...' 
                                        : $todo->description }}
                                </div>
                            </td>

                            <!-- status (format otomatis) -->
                            <td>
                                {{ ucwords(str_replace('_', ' ', $todo->status)) }}
                            </td>

                            <!-- format tanggal -->
                            <td>
                                {{ $todo->due_date 
                                    ? \Carbon\Carbon::parse($todo->due_date)->translatedFormat('d M Y H:i') 
                                    : '-' }}
                            </td>

                            <!-- ambil relasi user -->
                            <td>
                                {{ $todo->user->name }}
                            </td>

                            <!-- attachment -->
                            <td>
                                @if($todo->attachment)
                                    <button 
                                        class="attachment-link"

                                        <!-- kirim data ke JS -->
                                        data-preview="{{ route('admin.todos.attachment.preview', $todo) }}"
                                        data-download="{{ route('admin.todos.attachment.download', $todo) }}"
                                        data-title="{{ $todo->title }}"
                                        data-filename="{{ $todo->original_filename }}"
                                        data-size="{{ $todo->file_size }}"
                                    >
                                        👁
                                    </button>
                                @else
                                    No file
                                @endif
                            </td>
                        </tr>

                    @empty
                        <!-- jika kosong -->
                        <tr>
                            <td colspan="6">Belum ada tugas</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- MODAL PREVIEW -->
<div id="imageModal">
    <div>
        <h2 id="modalTitle"></h2>

        <!-- info file -->
        <span id="modalFilename"></span>
        <span id="modalSize"></span>

        <!-- isi preview -->
        <div id="modalContent"></div>

        <!-- link download -->
        <a id="modalDownloadLink">Download</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // event klik tombol preview
    document.querySelectorAll('.attachment-link').forEach(btn => {
        btn.addEventListener('click', function () {

            // ambil data dari button
            let preview = this.dataset.preview;
            let download = this.dataset.download;
            let filename = this.dataset.filename;
            let size = this.dataset.size;

            let ext = filename.split('.').pop().toLowerCase();

            // isi modal
            document.getElementById('modalFilename').innerText = filename;
            document.getElementById('modalSize').innerText = formatSize(size);
            document.getElementById('modalDownloadLink').href = download;

            let content = document.getElementById('modalContent');

            // preview sesuai tipe file
            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                content.innerHTML = `<img src="${preview}">`;
            } 
            else if (ext === 'pdf') {
                content.innerHTML = `<iframe src="${preview}"></iframe>`;
            } 
            else {
                content.innerHTML = `Tidak bisa preview`;
            }

            // tampilkan modal
            document.getElementById('imageModal').style.display = 'flex';
        });
    });

});

// tutup modal
function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// format ukuran file
function formatSize(bytes) {
    let sizes = ['B','KB','MB','GB'];
    let i = Math.floor(Math.log(bytes)/Math.log(1024));
    return (bytes/Math.pow(1024,i)).toFixed(2)+' '+sizes[i];
}
</script>
@endsection