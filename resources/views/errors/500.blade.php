@extends('errors.minimal')
@section('title', '500')
@section('content')
    <span class="material-symbols-outlined text-[80px] text-error mb-md" style="font-variation-settings: 'FILL' 1;">error</span>
    <h1 class="font-headline-md text-headline-md text-primary mb-sm">500</h1>
    <p class="font-body-md text-body-md text-on-surface-variant mb-lg">Terjadi kesalahan pada server. Silakan coba lagi nanti.</p>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-sm px-4 py-2 bg-brand-accent text-white rounded-lg hover:bg-brand-accent/90 transition-colors">
        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">home</span>
        Kembali ke Beranda
    </a>
@endsection
