@extends('errors.minimal')
@section('title', '403')
@section('content')
    <span class="material-symbols-outlined text-[80px] text-error mb-md" style="font-variation-settings: 'FILL' 1;">block</span>
    <h1 class="font-headline-md text-headline-md text-primary mb-sm">403</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Anda tidak memiliki akses ke halaman ini.</p>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-sm px-4 py-2 bg-brand-accent text-white rounded-lg hover:bg-brand-accent/90 transition-colors">
        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">home</span>
        Kembali ke Beranda
    </a>
@endsection
