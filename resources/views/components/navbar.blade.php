@php $s = $globalSetting ?? null; @endphp

<nav x-data="{ scrolled: false, open: false }"
     x-init="scrolled = window.scrollY > 20; window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
     class="fixed top-0 inset-x-0 z-50 px-4 sm:px-6 pt-3 sm:pt-4">
    <div class="max-w-7xl mx-auto rounded-2xl border transition-all duration-300"
         :class="scrolled
            ? 'glass border-brand-900/10 shadow-lg shadow-brand-900/5'
            : 'bg-transparent border-transparent'">
        <div class="flex items-center justify-between gap-4 px-4 sm:px-5 py-3">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0 group">
                @if($s && $s->logo)
                    <img src="{{ asset('storage/' . $s->logo) }}" alt="{{ $s->site_name ?? 'Logo' }}"
                         class="w-10 h-10 rounded-xl object-cover">
                @else
                    <span class="w-10 h-10 rounded-xl bg-brand-900 text-lemon-500 grid place-items-center font-extrabold text-sm shrink-0 transition-transform group-hover:scale-105">SR</span>
                @endif
                <span class="min-w-0">
                    <span class="block font-bold text-brand-900 leading-tight truncate">{{ $s->site_name ?? 'Sahabat Remaja' }}</span>
                    <span class="block text-[11px] text-brand-700/70 leading-tight">Bergerak. Peduli. Nyata.</span>
                </span>
            </a>

            {{-- Desktop menu --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('profile.index') }}" class="nav-link">Profil</a>
                <a href="{{ route('programs.index') }}" class="nav-link">Program</a>
                <a href="{{ route('volunteer.index') }}"
                   class="nav-link {{ request()->routeIs('volunteer.*') ? 'text-brand-700 font-semibold' : '' }}">Volunteer</a>
                <a href="{{ route('articles.index') }}" class="nav-link">Artikel</a>

                {{-- Dropdown: Lainnya --}}
                <div x-data="{ o: false }" class="relative" @mouseenter="o = true" @mouseleave="o = false">
                    <button class="nav-link flex items-center gap-1" :aria-expanded="o" aria-haspopup="true">
                        Lainnya
                        <svg class="w-3.5 h-3.5 transition-transform" :class="o && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="o" x-cloak x-transition.origin.top
                         class="absolute right-0 mt-2 w-56 glass rounded-2xl border border-brand-900/10 shadow-xl shadow-brand-900/10 p-2">
                        <a href="{{ route('materials.index') }}" class="dropdown-link">Materi</a>
                        <a href="{{ route('materials.videos') }}" class="dropdown-link">Video Edukasi</a>
                        <a href="{{ route('gallery.index') }}" class="dropdown-link">Galeri</a>
                        <a href="{{ route('team.index') }}" class="dropdown-link">Tim Kami</a>
                        <a href="{{ route('evacuation.index') }}" class="dropdown-link text-red-600">Jalur Evakuasi</a>
                        <a href="{{ route('contact.index') }}" class="dropdown-link">Kontak</a>
                    </div>
                </div>

                <a href="{{ route('volunteer.index') }}"
                   class="btn-spark ml-2 px-5 py-2.5 rounded-xl text-sm font-semibold">
                    Gabung Volunteer
                </a>
            </div>

            {{-- Mobile toggle --}}
            <button @click="open = true" class="lg:hidden p-2 rounded-lg text-brand-900 hover:bg-brand-100"
                    aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak class="lg:hidden fixed inset-0 z-50">
        <div x-show="open" x-transition.opacity @click="open = false"
             class="absolute inset-0 bg-brand-950/40 backdrop-blur-sm"></div>
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
             class="absolute right-0 top-0 h-full w-80 max-w-[85vw] bg-surface shadow-2xl p-6 overflow-y-auto">
            <div class="flex items-center justify-between mb-8">
                <span class="font-bold text-brand-900">Menu</span>
                <button @click="open = false" class="p-2 rounded-lg hover:bg-brand-100" aria-label="Tutup menu">
                    <svg class="w-6 h-6 text-brand-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="flex flex-col gap-1">
                <a href="{{ route('profile.index') }}" @click="open=false" class="mobile-link">Profil</a>
                <a href="{{ route('programs.index') }}" @click="open=false" class="mobile-link">Program</a>
                <a href="{{ route('volunteer.index') }}" @click="open=false" class="mobile-link text-brand-700 font-semibold">Volunteer</a>
                <a href="{{ route('articles.index') }}" @click="open=false" class="mobile-link">Artikel</a>
                <a href="{{ route('materials.index') }}" @click="open=false" class="mobile-link">Materi</a>
                <a href="{{ route('gallery.index') }}" @click="open=false" class="mobile-link">Galeri</a>
                <a href="{{ route('team.index') }}" @click="open=false" class="mobile-link">Tim Kami</a>
                <a href="{{ route('evacuation.index') }}" @click="open=false" class="mobile-link text-red-600">Jalur Evakuasi</a>
                <a href="{{ route('contact.index') }}" @click="open=false" class="mobile-link">Kontak</a>
                <a href="{{ route('volunteer.index') }}" @click="open=false"
                   class="btn-spark mt-4 px-5 py-3 rounded-xl text-sm font-semibold text-center">Gabung Volunteer</a>
            </nav>
        </div>
    </div>
</nav>

@push('head')
<style>
    .nav-link { padding:.5rem .75rem; border-radius:.6rem; font-size:.875rem; font-weight:500; color:#3a4668; transition:.2s; }
    .nav-link:hover { color:#112358; background:#e8f3ff; }
    .dropdown-link { display:block; padding:.6rem .85rem; border-radius:.6rem; font-size:.875rem; font-weight:500; color:#3a4668; transition:.15s; }
    .dropdown-link:hover { color:#112358; background:#e8f3ff; }
    .mobile-link { padding:.85rem 1rem; border-radius:.75rem; font-size:.95rem; font-weight:500; color:#2a3757; transition:.15s; }
    .mobile-link:hover { background:#e8f3ff; }
</style>
@endpush
