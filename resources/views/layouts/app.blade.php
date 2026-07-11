<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $s = $globalSetting ?? null;
        $siteName = $s->site_name ?? 'Sahabat Remaja';
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle ? $pageTitle . ' — ' . $siteName : $siteName;
        $metaDesc = trim($__env->yieldContent('meta_description'));
        if (empty($metaDesc)) {
            $metaDesc = $s->hero_subtitle ?? 'Komunitas remaja yang bergerak lewat program sosial, edukasi, dan aksi nyata di lapangan.';
        }
        $ogImage = ($s && $s->hero_image) ? asset('storage/' . $s->hero_image) : asset('favicon.ico');
        $orgEmail = $s->email ?? null;
        $orgPhone = $s->phone ?? null;
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Organization schema --}}
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'NGO',
            'name' => $siteName,
            'url' => url('/'),
            'description' => $metaDesc,
        ];
        if ($orgEmail) { $schema['email'] = $orgEmail; }
        if ($orgPhone) { $schema['telephone'] = $orgPhone; }
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="antialiased overflow-x-hidden">

    {{-- Accessibility: skip to content --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-5 focus:py-3 focus:rounded-xl focus:bg-brand-900 focus:text-white focus:shadow-lg">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen flex flex-col">
        @include('components.navbar')

        <main id="main-content" class="flex-grow">
            @yield('content')
        </main>

        @include('components.footer')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            document.documentElement.classList.add('js');

            AOS.init({
                duration: reduce ? 0 : 700,
                easing: 'ease-out-cubic',
                once: true,
                offset: 80,
                disable: reduce
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
