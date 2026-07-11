@extends('layouts.app')

@section('title', 'Program')
@section('meta_description', 'Jelajahi seluruh program Sahabat Remaja — kegiatan sosial, edukasi, dan aksi nyata di berbagai lokasi.')

@section('content')
<section class="pt-32 pb-16 sm:pt-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="max-w-2xl" data-aos="fade-up">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-brand-900 leading-tight">Program Kami</h1>
            <p class="mt-5 text-lg text-brand-900/70 leading-relaxed">Setiap program dirancang untuk memberi dampak nyata pada komunitas — dari edukasi hingga aksi kemanusiaan di lapangan.</p>
        </div>

        @if($programs->count())
        <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($programs as $program)
            <a href="{{ route('programs.show', $program) }}" class="group rounded-3xl bg-white border border-brand-900/5 overflow-hidden card-float flex flex-col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                <div class="h-48 relative overflow-hidden">
                    @if($program->cover_image || $program->thumbnail)
                        <img src="{{ asset('storage/' . ($program->cover_image ?? $program->thumbnail)) }}" alt="{{ $program->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else<div class="w-full h-full gradient-brand"></div>@endif
                    <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1 rounded-full
                        {{ $program->isRecruiting() ? 'bg-lemon-500 text-brand-950' : 'bg-white/90 text-brand-700' }}">
                        {{ $program->isRecruiting() ? 'REKRUTMEN DIBUKA' : $program->statusLabel() }}
                    </span>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    @if($program->location)
                    <span class="inline-flex items-center gap-1.5 text-sm text-brand-900/60 mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $program->location }}
                    </span>
                    @endif
                    <h2 class="font-bold text-lg text-brand-900 group-hover:text-brand-700 transition line-clamp-2">{{ $program->title }}</h2>
                    <p class="text-sm text-brand-900/60 mt-2 line-clamp-3 flex-grow">{{ $program->description }}</p>
                    <span class="mt-4 text-brand-700 font-semibold text-sm">Selengkapnya →</span>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-12">{{ $programs->links() }}</div>
        @else
        <div class="mt-12 rounded-3xl bg-white border border-brand-900/5 p-12 text-center" data-aos="fade-up">
            <h2 class="text-xl font-bold text-brand-900">Belum ada program</h2>
            <p class="mt-2 text-brand-900/60">Program akan segera hadir. Pantau terus halaman ini.</p>
        </div>
        @endif
    </div>
</section>
@endsection
