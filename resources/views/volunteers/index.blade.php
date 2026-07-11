@extends('layouts.app')

@section('title', 'Rekrutmen Volunteer')
@section('meta_description', 'Daftar program yang sedang membuka rekrutmen volunteer. Pilih program sesuai lokasi dan minatmu.')

@section('content')
<section class="pt-32 pb-16 sm:pt-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        @if(session('success'))
        <div class="mb-8 rounded-2xl bg-brand-100 border border-brand-500/20 px-6 py-4 text-brand-900" data-aos="fade-down">
            {{ session('success') }}
        </div>
        @endif

        <div class="max-w-2xl" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-100 text-brand-700 text-sm font-semibold mb-5">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                Volunteer berbasis program
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-brand-900 leading-tight">Bergabung sebagai volunteer</h1>
            <p class="mt-5 text-lg text-brand-900/70 leading-relaxed">Kami tidak membuka relawan umum. Setiap program merekrut volunteer untuk lokasi dan kebutuhan yang spesifik — pilih yang paling cocok denganmu.</p>
        </div>

        @if($programs->count())
        <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($programs as $program)
            <div class="rounded-3xl bg-white border border-brand-900/5 overflow-hidden card-float flex flex-col" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                <div class="h-44 relative overflow-hidden">
                    @if($program->cover_image || $program->thumbnail)
                        <img src="{{ asset('storage/' . ($program->cover_image ?? $program->thumbnail)) }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full gradient-brand"></div>
                    @endif
                    <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1 rounded-full bg-lemon-500 text-brand-950">REKRUTMEN DIBUKA</span>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 text-sm text-brand-900/60 mb-2">
                        @if($program->location)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $program->location }}
                        @endif
                    </div>
                    <h2 class="font-bold text-lg text-brand-900 line-clamp-2">{{ $program->title }}</h2>
                    <p class="text-sm text-brand-900/60 mt-2 line-clamp-2 flex-grow">{{ $program->description }}</p>

                    @if($program->quota > 0)
                    <div class="mt-5">
                        <div class="flex justify-between text-xs text-brand-900/60 mb-1.5">
                            <span>Kuota terisi</span><span class="font-semibold">{{ $program->acceptedCount() }}/{{ $program->quota }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-brand-200 overflow-hidden">
                            <div class="h-full rounded-full bg-brand-500 transition-all" style="width: {{ $program->quotaProgress() }}%"></div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-5 flex items-center justify-between gap-3">
                        @if($program->recruit_closes_at)
                        <span class="text-xs text-brand-900/50">Tutup {{ $program->recruit_closes_at->translatedFormat('d M Y') }}</span>
                        @else<span></span>@endif
                        <a href="{{ route('volunteer.apply', $program) }}" class="btn-solid px-5 py-2.5 rounded-xl text-sm font-semibold">Daftar →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        {{-- Empty state --}}
        <div class="mt-12 rounded-3xl bg-white border border-brand-900/5 p-12 text-center" data-aos="fade-up">
            <div class="w-16 h-16 rounded-2xl bg-brand-100 text-brand-700 grid place-items-center mx-auto mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-brand-900">Belum ada rekrutmen yang dibuka</h2>
            <p class="mt-2 text-brand-900/60 max-w-md mx-auto">Saat ini tidak ada program yang sedang merekrut volunteer. Pantau halaman program untuk kegiatan yang akan datang.</p>
            <a href="{{ route('programs.index') }}" class="btn-solid inline-block mt-6 px-6 py-3 rounded-xl font-semibold">Lihat Program</a>
        </div>
        @endif
    </div>
</section>
@endsection
