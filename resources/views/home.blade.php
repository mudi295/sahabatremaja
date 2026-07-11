@extends('layouts.app')

@section('content')
@php $s = $setting ?? ($globalSetting ?? null); @endphp

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden pt-32 pb-20 sm:pt-40 sm:pb-28">
    {{-- Ambient background --}}
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute top-10 -left-24 w-96 h-96 rounded-full bg-brand-200/50 blur-3xl"></div>
        <div class="absolute -top-10 right-0 w-80 h-80 rounded-full bg-brand-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 w-72 h-72 rounded-full bg-lemon-500/10 blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-12 items-center">
        <div data-aos="fade-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-100 text-brand-700 text-sm font-semibold mb-6">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                Komunitas Remaja Bergerak
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-900 leading-[1.05] tracking-tight">
                {{ $s->hero_title ?? 'Remaja yang peduli, bergerak, dan berdampak nyata' }}
            </h1>
            <p class="mt-6 text-lg text-brand-900/70 max-w-xl leading-relaxed">
                {{ $s->hero_subtitle ?? 'Kami menghubungkan anak muda dengan program sosial, edukasi, dan aksi kemanusiaan di lapangan — satu program, satu dampak, satu kota pada satu waktu.' }}
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('volunteer.index') }}" class="btn-spark px-7 py-3.5 rounded-xl font-semibold">
                    Jadi Volunteer
                </a>
                <a href="{{ route('programs.index') }}" class="btn-solid px-7 py-3.5 rounded-xl font-semibold">
                    Lihat Program
                </a>
            </div>
        </div>

        {{-- Hero visual --}}
        <div class="relative" data-aos="fade-left" data-aos-delay="150">
            <div class="relative rounded-[2rem] overflow-hidden shadow-2xl shadow-brand-900/20 card-float">
                @if($s && $s->hero_image)
                    <img src="{{ asset('storage/' . $s->hero_image) }}" alt="Kegiatan Sahabat Remaja"
                         class="w-full h-[420px] object-cover">
                @else
                    <div class="w-full h-[420px] gradient-brand grid place-items-center">
                        <span class="text-lemon-500 text-6xl font-extrabold animate-floaty">SR</span>
                    </div>
                @endif
            </div>
            {{-- Floating stat card --}}
            <div class="absolute -bottom-6 -left-6 glass rounded-2xl px-5 py-4 shadow-xl animate-floaty" style="animation-delay:1s">
                <div class="text-2xl font-extrabold text-brand-900">{{ $recruitingPrograms->count() ?? 0 }}</div>
                <div class="text-xs text-brand-900/60 font-medium">Rekrutmen dibuka</div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MISSION & VISION ============ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16 grid md:grid-cols-2 gap-6">
    <div class="rounded-3xl bg-white border border-brand-900/5 p-8 card-float" data-aos="fade-up">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 grid place-items-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h2 class="text-xl font-bold text-brand-900 mb-2">Misi Kami</h2>
        <p class="text-brand-900/70 leading-relaxed">Memberdayakan remaja lewat program terstruktur yang berdampak langsung pada komunitas — dari edukasi hingga aksi tanggap.</p>
    </div>
    <div class="rounded-3xl bg-white border border-brand-900/5 p-8 card-float" data-aos="fade-up" data-aos-delay="100">
        <div class="w-12 h-12 rounded-xl bg-brand-100 text-brand-700 grid place-items-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </div>
        <h2 class="text-xl font-bold text-brand-900 mb-2">Visi Kami</h2>
        <p class="text-brand-900/70 leading-relaxed">Menjadi wadah gerakan anak muda yang berkelanjutan, inklusif, dan dipercaya untuk menciptakan perubahan sosial yang nyata.</p>
    </div>
</section>

{{-- ============ IMPACT NUMBERS ============ --}}
@if($statistics->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
    <div class="gradient-brand rounded-[2rem] px-6 sm:px-12 py-12 grid grid-cols-2 lg:grid-cols-4 gap-8"
         x-data="counters()" x-init="init($el)">
        @foreach($statistics as $stat)
        <div class="text-center" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 80 }}">
            <div class="text-4xl sm:text-5xl font-extrabold text-white"
                 x-ref="c{{ $loop->index }}" data-target="{{ (int) filter_var($stat->value, FILTER_SANITIZE_NUMBER_INT) }}">0</div>
            <div class="text-brand-200/80 text-sm font-medium mt-2">{{ $stat->label ?? $stat->title ?? '' }}</div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ FOCUS AREAS ============ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12" data-aos="fade-up">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-900">Fokus Gerakan</h2>
        <p class="mt-4 text-brand-900/60">Empat pilar yang menjadi arah setiap program yang kami jalankan.</p>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
            ['Edukasi', 'Literasi, keterampilan, dan pendampingan belajar untuk remaja.'],
            ['Kesehatan', 'Kampanye gizi, kesehatan mental, dan pencegahan stunting.'],
            ['Lingkungan', 'Aksi bersih, penghijauan, dan kesiapsiagaan bencana.'],
            ['Sosial', 'Bakti komunitas, penggalangan, dan pemberdayaan warga.'],
        ] as $i => $area)
        <div class="rounded-2xl bg-white border border-brand-900/5 p-6 card-float" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
            <div class="w-11 h-11 rounded-xl bg-brand-500/10 text-brand-500 grid place-items-center mb-4 font-extrabold">{{ sprintf('%02d', $i+1) }}</div>
            <h3 class="font-bold text-brand-900 mb-1.5">{{ $area[0] }}</h3>
            <p class="text-sm text-brand-900/60 leading-relaxed">{{ $area[1] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ============ PROGRAMS ============ --}}
@if($programs->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="flex items-end justify-between mb-10" data-aos="fade-up">
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-900">Program Terbaru</h2>
            <p class="mt-3 text-brand-900/60">Inisiatif yang sedang dan akan kami jalankan.</p>
        </div>
        <a href="{{ route('programs.index') }}" class="hidden sm:inline text-brand-700 font-semibold hover:text-brand-900 transition">Semua program →</a>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($programs as $program)
        <a href="{{ route('programs.show', $program) }}" class="group rounded-3xl bg-white border border-brand-900/5 overflow-hidden card-float" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
            <div class="h-48 overflow-hidden">
                @if($program->thumbnail)
                    <img src="{{ asset('storage/' . $program->thumbnail) }}" alt="{{ $program->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                @else
                    <div class="w-full h-full gradient-brand"></div>
                @endif
            </div>
            <div class="p-6">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-brand-100 text-brand-700">{{ $program->statusLabel() }}</span>
                    @if($program->location)<span class="text-xs text-brand-900/50">{{ $program->location }}</span>@endif
                </div>
                <h3 class="font-bold text-brand-900 group-hover:text-brand-700 transition line-clamp-2">{{ $program->title }}</h3>
                <p class="text-sm text-brand-900/60 mt-2 line-clamp-2">{{ $program->description }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

{{-- ============ VOLUNTEER RECRUITMENT ============ --}}
@if($recruitingPrograms->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="rounded-[2rem] bg-brand-900 px-6 sm:px-12 py-12 relative overflow-hidden">
        <div class="pointer-events-none absolute -top-20 -right-20 w-72 h-72 rounded-full bg-brand-500/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6 mb-10" data-aos="fade-up">
            <div>
                <h2 class="text-3xl font-extrabold text-white">Rekrutmen Volunteer Dibuka</h2>
                <p class="mt-3 text-brand-200/80 max-w-lg">Setiap program membuka relawan untuk lokasi dan kebutuhan spesifik. Pilih yang paling dekat dengan kamu.</p>
            </div>
            <a href="{{ route('volunteer.index') }}" class="btn-spark px-6 py-3 rounded-xl font-semibold shrink-0">Lihat Semua</a>
        </div>
        <div class="relative grid md:grid-cols-3 gap-5">
            @foreach($recruitingPrograms as $program)
            <a href="{{ route('volunteer.apply', $program) }}" class="glass rounded-2xl p-6 card-float" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-lemon-500 text-brand-950">DIBUKA</span>
                    @if($program->location)<span class="text-xs text-brand-900/60 font-medium">{{ $program->location }}</span>@endif
                </div>
                <h3 class="font-bold text-brand-900 line-clamp-2">{{ $program->title }}</h3>
                @if($program->quota > 0)
                <div class="mt-4">
                    <div class="flex justify-between text-xs text-brand-900/60 mb-1.5">
                        <span>Kuota terisi</span><span>{{ $program->acceptedCount() }}/{{ $program->quota }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-brand-200 overflow-hidden">
                        <div class="h-full rounded-full bg-brand-500" style="width: {{ $program->quotaProgress() }}%"></div>
                    </div>
                </div>
                @endif
                @if($program->recruit_closes_at)
                <div class="mt-4 text-xs text-brand-900/50">Ditutup {{ $program->recruit_closes_at->translatedFormat('d M Y') }}</div>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ LATEST STORIES ============ --}}
@if($articles->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="flex items-end justify-between mb-10" data-aos="fade-up">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-900">Cerita Terbaru</h2>
        <a href="{{ route('articles.index') }}" class="hidden sm:inline text-brand-700 font-semibold hover:text-brand-900 transition">Semua artikel →</a>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($articles as $article)
        <a href="{{ route('articles.show', $article) }}" class="group rounded-3xl bg-white border border-brand-900/5 overflow-hidden card-float" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
            <div class="h-44 overflow-hidden">
                @if($article->thumbnail ?? $article->image ?? false)
                    <img src="{{ asset('storage/' . ($article->thumbnail ?? $article->image)) }}" alt="{{ $article->title }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                @else
                    <div class="w-full h-full bg-brand-100"></div>
                @endif
            </div>
            <div class="p-6">
                <h3 class="font-bold text-brand-900 group-hover:text-brand-700 transition line-clamp-2">{{ $article->title }}</h3>
                <p class="text-sm text-brand-900/60 mt-2 line-clamp-2">{{ strip_tags($article->excerpt ?? $article->content ?? '') }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

{{-- ============ GALLERY ============ --}}
@if($galleries->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-900 mb-10 text-center" data-aos="fade-up">Galeri Kegiatan</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach($galleries as $g)
        <div class="aspect-square rounded-2xl overflow-hidden group" data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
            @if($g->image ?? $g->thumbnail ?? false)
                <img src="{{ asset('storage/' . ($g->image ?? $g->thumbnail)) }}" alt="{{ $g->title ?? 'Galeri' }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            @else
                <div class="w-full h-full bg-brand-100"></div>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ TESTIMONIALS ============ --}}
@if($testimonials->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-900 mb-10 text-center" data-aos="fade-up">Kata Mereka</h2>
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($testimonials as $t)
        <div class="rounded-3xl bg-white border border-brand-900/5 p-7 card-float" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
            <svg class="w-8 h-8 text-brand-200 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
            <p class="text-brand-900/75 leading-relaxed">{{ $t->message ?? $t->content ?? '' }}</p>
            <div class="mt-5 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 grid place-items-center font-bold text-sm">{{ strtoupper(substr($t->name ?? 'A', 0, 1)) }}</div>
                <div>
                    <div class="font-semibold text-brand-900 text-sm">{{ $t->name ?? 'Anonim' }}</div>
                    <div class="text-xs text-brand-900/50">{{ $t->role ?? $t->position ?? 'Volunteer' }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- ============ CTA ============ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="gradient-brand rounded-[2rem] px-6 sm:px-12 py-16 text-center relative overflow-hidden" data-aos="zoom-in">
        <div class="pointer-events-none absolute inset-0 opacity-30" aria-hidden="true">
            <div class="absolute top-0 left-1/4 w-64 h-64 rounded-full bg-lemon-500/20 blur-3xl animate-floaty"></div>
        </div>
        <div class="relative">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white max-w-2xl mx-auto leading-tight">Satu langkah kecilmu, dampak besar bagi banyak orang</h2>
            <p class="mt-4 text-brand-200/80 max-w-lg mx-auto">Bergabunglah dengan program yang sedang membuka rekrutmen volunteer hari ini.</p>
            <a href="{{ route('volunteer.index') }}" class="btn-spark inline-block mt-8 px-8 py-4 rounded-xl font-semibold text-lg">Mulai Sekarang</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function counters() {
        return {
            init(el) {
                const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const run = () => {
                    el.querySelectorAll('[data-target]').forEach(node => {
                        const target = parseInt(node.dataset.target) || 0;
                        if (reduce || target === 0) { node.textContent = target.toLocaleString('id-ID'); return; }
                        let cur = 0;
                        const step = Math.max(1, Math.ceil(target / 60));
                        const tick = () => {
                            cur += step;
                            if (cur >= target) { node.textContent = target.toLocaleString('id-ID'); return; }
                            node.textContent = cur.toLocaleString('id-ID');
                            requestAnimationFrame(tick);
                        };
                        tick();
                    });
                };
                const obs = new IntersectionObserver((entries) => {
                    entries.forEach(e => { if (e.isIntersecting) { run(); obs.disconnect(); } });
                }, { threshold: 0.3 });
                obs.observe(el);
            }
        };
    }
</script>
@endpush
