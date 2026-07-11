@php $s = $globalSetting ?? null; @endphp

<footer class="mt-24 px-4 sm:px-6 pb-6">
    <div class="max-w-7xl mx-auto gradient-brand rounded-[2rem] px-6 sm:px-12 py-12 sm:py-16 text-brand-200 relative overflow-hidden">

        {{-- Ambient floating rings --}}
        <div class="pointer-events-none absolute -top-16 -right-16 w-64 h-64 rounded-full border border-white/10 animate-spin-slow" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-10 w-72 h-72 rounded-full bg-brand-500/10 blur-3xl" aria-hidden="true"></div>

        <div class="relative grid gap-10 md:grid-cols-4">
            {{-- Brand --}}
            <div class="md:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    @if($s && $s->logo)
                        <img src="{{ asset('storage/' . $s->logo) }}" alt="Logo" class="w-11 h-11 rounded-xl object-cover">
                    @else
                        <span class="w-11 h-11 rounded-xl bg-white/10 text-lemon-500 grid place-items-center font-extrabold">SR</span>
                    @endif
                    <span class="font-bold text-white text-lg">{{ $s->site_name ?? 'Sahabat Remaja' }}</span>
                </div>
                <p class="text-sm leading-relaxed text-brand-200/80">
                    {{ $s->hero_subtitle ?? 'Komunitas remaja yang bergerak lewat program sosial, edukasi, dan aksi nyata di lapangan.' }}
                </p>
            </div>

            {{-- Jelajah --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Jelajah</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('programs.index') }}" class="footer-link">Program</a></li>
                    <li><a href="{{ route('volunteer.index') }}" class="footer-link">Volunteer</a></li>
                    <li><a href="{{ route('articles.index') }}" class="footer-link">Artikel</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="footer-link">Galeri</a></li>
                </ul>
            </div>

            {{-- Organisasi --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Organisasi</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('profile.index') }}" class="footer-link">Profil</a></li>
                    <li><a href="{{ route('team.index') }}" class="footer-link">Tim Kami</a></li>
                    <li><a href="{{ route('materials.index') }}" class="footer-link">Materi Edukasi</a></li>
                    <li><a href="{{ route('evacuation.index') }}" class="footer-link">Jalur Evakuasi</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h4 class="text-white font-semibold text-sm mb-4">Terhubung</h4>
                <ul class="space-y-2.5">
                    @if($s && $s->email)<li><a href="mailto:{{ $s->email }}" class="footer-link">{{ $s->email }}</a></li>@endif
                    @if($s && $s->phone)<li><a href="tel:{{ $s->phone }}" class="footer-link">{{ $s->phone }}</a></li>@endif
                    <li><a href="{{ route('contact.index') }}" class="footer-link">Kirim Pesan</a></li>
                </ul>
                <div class="flex gap-3 mt-4">
                    @if($s && $s->instagram)
                        <a href="{{ $s->instagram }}" target="_blank" rel="noopener" aria-label="Instagram" class="social-btn">IG</a>
                    @endif
                    @if($s && $s->facebook)
                        <a href="{{ $s->facebook }}" target="_blank" rel="noopener" aria-label="Facebook" class="social-btn">FB</a>
                    @endif
                    @if($s && $s->youtube)
                        <a href="{{ $s->youtube }}" target="_blank" rel="noopener" aria-label="YouTube" class="social-btn">YT</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="relative border-t border-white/10 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-200/60">
            <span>© {{ date('Y') }} {{ $s->site_name ?? 'Sahabat Remaja' }}. Dibuat dengan sepenuh hati.</span>
            @if($s && $s->address)<span>{{ $s->address }}</span>@endif
        </div>
    </div>
</footer>

@push('head')
<style>
    .footer-link { font-size:.875rem; color:rgba(212,234,255,.7); transition:.2s; }
    .footer-link:hover { color:#f1ff62; }
    .social-btn { width:2.25rem;height:2.25rem;border-radius:.7rem;background:rgba(255,255,255,.08);color:#d4eaff;display:grid;place-items:center;font-size:.7rem;font-weight:700;transition:.2s; }
    .social-btn:hover { background:#f1ff62;color:#081a44;transform:translateY(-2px); }
</style>
@endpush
