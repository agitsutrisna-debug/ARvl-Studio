@extends('layout.master')

@section('page-title','Welcome User')

@section('content')
<link rel="stylesheet" href="{{ asset('css/user/welcome.css') }}">
{{-- WELCOME SECTION --}}
<div class="welcome-wrap">
    <section class="welcome-hero">
        <div class="welcome-logo">
            <div class="logo-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="logo-text">
                <h2>ARvl Studio</h2>
                <small>User Workspace</small>
            </div>
        </div>

        <h1 class="welcome-title">Halo, {{ auth()->user()->name }}</h1>
        <p class="welcome-description">
            Selamat datang di dashboard Anda. Kelola aktivitas tugas harian dengan tampilan yang rapi dan mudah digunakan.
        </p>

        <div class="welcome-action">
            <a href="{{ route('user.todos') }}" class="welcome-button primary">
                <i class="fas fa-list-check"></i>
                Buka Todo List
            </a>
        </div>
    </section>

    {{-- QUICK STATS --}}
    <section class="quick-stats">
        <article class="stat-box total">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-list-check"></i></span>
                <small>Total Tugas</small>
            </div>
            <strong>{{ $todoCount }}</strong>
            <p>Semua tugas Anda</p>
        </article>

        <article class="stat-box pending">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-hourglass-half"></i></span>
                <small>Pending</small>
            </div>
            <strong>{{ $pendingCount }}</strong>
            <p>Tugas belum dimulai</p>
        </article>

        <article class="stat-box progress">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-spinner"></i></span>
                <small>In Progress</small>
            </div>
            <strong>{{ $inProgressCount }}</strong>
            <p>Tugas sedang dikerjakan</p>
        </article>

        <article class="stat-box done">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
                <small>Done</small>
            </div>
            <strong>{{ $doneCount }}</strong>
            <p>Tugas selesai</p>
        </article>

        <article class="stat-box expired">
            <div class="stat-head">
                <span class="stat-icon"><i class="fas fa-triangle-exclamation"></i></span>
                <small>Expired</small>
            </div>
            <strong>{{ $expiredCount }}</strong>
            <p>Tugas melewati tenggat</p>
        </article>
    </section>
</div>
@endsection