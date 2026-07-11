@extends('layouts.app')

@section('title', $program->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($program->description), 155))

@section('content')

{{-- ===== HERO BANNER ===== --}}
<section class="relative pt-32 pb-16 sm:pt-40 overflow-hidden">
    <div class="absolute inset-0 -z-10" aria-hidden="true">
        @if($program->cover_image || $program->thumbnail)
            <img src="{{ asset('storage/' . ($program->cover_image ?? $program->thumbnail)) }}" alt=""
                 class="w-full h-full object-cover opacity-15">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-surface via-surface/80 to-surface"></div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6" data-aos="fade-up">
        <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 text-sm text-brand-700 font-semibold hover:text-brand-900 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Semua program
        </a>

        <div class="flex flex-wrap items-center gap-3 mb-4">
            <span class="text-xs font-bold px-3 py-1 rounded-full
                {{ $program->isRecruiting() ? 'bg-lemon-500 text-brand-950' : 'bg-brand-100 text-brand-700' }}">
                {{ $program->isRecruiting() ? 'REKRUTMEN DIBUKA' : strtoupper($program->statusLabel()) }}
            </span>
            @if($program->location)
            <span class="inline-flex items-center gap-1.5 text-sm text-brand-900/60">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $program->location }}
            </span>
            @endif
        </div>

        <h1 class="text-4xl sm:text-5xl font-extrabold text-brand-900 leading-tight max-w-3xl">{{ $program->title }}</h1>
        <p class="mt-5 text-lg text-brand-900/70 max-w-2xl leading-relaxed">{{ $program->description }}</p>

        @if($program->isRecruiting())
        <a href="{{ route('volunteer.apply', $program) }}" class="btn-spark inline-block mt-8 px-7 py-3.5 rounded-xl font-semibold">Daftar Volunteer</a>
        @endif
    </div>
</section>

<div class="max-w-5xl mx-auto px-4 sm:px-6 pb-16 space-y-16">

    {{-- ===== OVERVIEW ===== --}}
    @if($program->overview)
    <section data-aos="fade-up">
        <h2 class="text-2xl font-extrabold text-brand-900 mb-4">Tentang Program</h2>
        <div class="prose prose-brand max-w-none text-brand-900/75 leading-relaxed">{!! nl2br(e($program->overview)) !!}</div>
    </section>
    @endif

    {{-- ===== TIMELINE ===== --}}
    @if($program->timelines->count())
    <section data-aos="fade-up">
        <h2 class="text-2xl font-extrabold text-brand-900 mb-8">Timeline Kegiatan</h2>
        <div class="relative pl-8 space-y-8 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-px before:bg-brand-200">
            @foreach($program->timelines as $t)
            <div class="relative" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                <span class="absolute -left-[1.35rem] top-1.5 w-3.5 h-3.5 rounded-full bg-brand-500 ring-4 ring-brand-100"></span>
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-bold text-brand-900">{{ $t->phase }}</h3>
                    @if($t->starts_at)<span class="text-xs text-brand-900/50">{{ $t->starts_at->translatedFormat('d M Y') }}@if($t->ends_at) – {{ $t->ends_at->translatedFormat('d M Y') }}@endif</span>@endif
                </div>
                @if($t->description)<p class="text-sm text-brand-900/65 mt-1">{{ $t->description }}</p>@endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== VOLUNTEER ROLES ===== --}}
    @if($program->roles->count())
    <section data-aos="fade-up">
        <h2 class="text-2xl font-extrabold text-brand-900 mb-6">Kebutuhan Volunteer</h2>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($program->roles as $role)
            <div class="rounded-2xl bg-white border border-brand-900/5 p-6 card-float">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-brand-900">{{ $role->title }}</h3>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-brand-100 text-brand-700">{{ $role->quota }} orang</span>
                </div>
                @if($role->jobdesk)<p class="text-sm text-brand-900/65 mb-2"><span class="font-semibold text-brand-900">Jobdesk:</span> {{ $role->jobdesk }}</p>@endif
                @if($role->requirements)<p class="text-sm text-brand-900/65"><span class="font-semibold text-brand-900">Syarat:</span> {{ $role->requirements }}</p>@endif
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== FAQ ===== --}}
    @if($program->faqs->count())
    <section data-aos="fade-up" x-data="{ open: null }">
        <h2 class="text-2xl font-extrabold text-brand-900 mb-6">Pertanyaan Umum</h2>
        <div class="space-y-3">
            @foreach($program->faqs as $faq)
            <div class="rounded-2xl bg-white border border-brand-900/5 overflow-hidden">
                <button @click="open === {{ $loop->index }} ? open = null : open = {{ $loop->index }}"
                        class="w-full flex items-center justify-between gap-4 px-6 py-4 text-left"
                        :aria-expanded="open === {{ $loop->index }}">
                    <span class="font-semibold text-brand-900">{{ $faq->question }}</span>
                    <svg class="w-5 h-5 text-brand-500 transition-transform shrink-0" :class="open === {{ $loop->index }} && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === {{ $loop->index }}" x-collapse x-cloak class="px-6 pb-5 text-sm text-brand-900/70 leading-relaxed">{{ $faq->answer }}</div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== VOLUNTEER CTA ===== --}}
    @if($program->isRecruiting())
    <section class="gradient-brand rounded-[2rem] px-6 sm:px-10 py-12 text-center" data-aos="zoom-in">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Tertarik ikut program ini?</h2>
        <p class="mt-3 text-brand-200/80 max-w-lg mx-auto">Rekrutmen sedang dibuka. Daftarkan dirimu sekarang sebelum kuota penuh.</p>
        @if($program->quota > 0)
        <div class="max-w-xs mx-auto mt-6">
            <div class="flex justify-between text-xs text-brand-200/70 mb-1.5">
                <span>Kuota terisi</span><span>{{ $program->acceptedCount() }}/{{ $program->quota }}</span>
            </div>
            <div class="h-2 rounded-full bg-white/20 overflow-hidden">
                <div class="h-full rounded-full bg-lemon-500" style="width: {{ $program->quotaProgress() }}%"></div>
            </div>
        </div>
        @endif
        <a href="{{ route('volunteer.apply', $program) }}" class="btn-spark inline-block mt-8 px-7 py-3.5 rounded-xl font-semibold">Daftar Volunteer</a>
    </section>
    @endif

    {{-- ===== RELATED PROGRAMS ===== --}}
    @if($related->count())
    <section data-aos="fade-up">
        <h2 class="text-2xl font-extrabold text-brand-900 mb-6">Program Lainnya</h2>
        <div class="grid sm:grid-cols-3 gap-5">
            @foreach($related as $rel)
            <a href="{{ route('programs.show', $rel) }}" class="group rounded-2xl bg-white border border-brand-900/5 overflow-hidden card-float">
                <div class="h-32 overflow-hidden">
                    @if($rel->thumbnail)
                        <img src="{{ asset('storage/' . $rel->thumbnail) }}" alt="{{ $rel->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else<div class="w-full h-full gradient-brand"></div>@endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-sm text-brand-900 line-clamp-2 group-hover:text-brand-700 transition">{{ $rel->title }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
