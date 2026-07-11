@extends('layouts.app')

@section('title', 'Daftar Volunteer — ' . $program->title)
@section('meta_description', 'Formulir pendaftaran volunteer untuk program ' . $program->title . ($program->location ? ' di ' . $program->location : '') . '.')

@section('content')
<section class="pt-32 pb-16 sm:pt-40">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">

        <a href="{{ route('volunteer.index') }}" class="inline-flex items-center gap-2 text-sm text-brand-700 font-semibold hover:text-brand-900 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke daftar rekrutmen
        </a>

        <div class="rounded-3xl bg-white border border-brand-900/5 overflow-hidden" data-aos="fade-up">
            {{-- Program header --}}
            <div class="gradient-brand px-6 sm:px-10 py-8">
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-lemon-500 text-brand-950">REKRUTMEN DIBUKA</span>
                <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-white">{{ $program->title }}</h1>
                @if($program->location)
                <p class="mt-2 text-brand-200/80 text-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $program->location }}
                </p>
                @endif
            </div>

            {{-- Form --}}
            <form action="{{ route('volunteer.store', $program) }}" method="POST" class="px-6 sm:px-10 py-8 space-y-5">
                @csrf

                @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    Periksa kembali isian formulir. Ada {{ $errors->count() }} kolom yang perlu diperbaiki.
                </div>
                @endif

                @if($program->roles->count())
                <div>
                    <label for="program_role_id" class="form-label">Posisi yang dilamar</label>
                    <select name="program_role_id" id="program_role_id" class="form-input">
                        <option value="">— Pilih posisi —</option>
                        @foreach($program->roles as $role)
                        <option value="{{ $role->id }}" @selected(old('program_role_id') == $role->id)>{{ $role->title }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="form-label">Nama lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-input" placeholder="Nama kamu">
                    </div>
                    <div>
                        <label for="phone" class="form-label">No. WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required class="form-input" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="form-input" placeholder="nama@email.com">
                    </div>
                    <div>
                        <label for="city" class="form-label">Kota / domisili</label>
                        <input type="text" name="city" id="city" value="{{ old('city') }}" class="form-input" placeholder="Contoh: Bandung">
                    </div>
                </div>

                <div>
                    <label for="skills" class="form-label">Keahlian / minat</label>
                    <input type="text" name="skills" id="skills" value="{{ old('skills') }}" class="form-input" placeholder="Desain, dokumentasi, mengajar, dll">
                </div>

                <div>
                    <label for="motivation" class="form-label">Motivasi bergabung</label>
                    <textarea name="motivation" id="motivation" rows="4" class="form-input" placeholder="Ceritakan kenapa kamu ingin ikut program ini">{{ old('motivation') }}</textarea>
                </div>

                <button type="submit" class="btn-spark w-full py-4 rounded-xl font-semibold text-lg">Kirim Pendaftaran</button>
                <p class="text-xs text-center text-brand-900/50">Dengan mendaftar, kamu setuju dihubungi tim untuk proses seleksi.</p>
            </form>
        </div>
    </div>
</section>
@endsection

@push('head')
<style>
    .form-label { display:block; font-size:.875rem; font-weight:600; color:#2a3757; margin-bottom:.4rem; }
    .form-input { width:100%; padding:.75rem 1rem; border-radius:.85rem; background:#f4f9ff; border:1px solid rgba(17,35,88,.1); color:#1b2440; font-size:.9rem; transition:.2s; }
    .form-input:focus { outline:none; border-color:#0192c6; background:#fff; box-shadow:0 0 0 3px rgba(1,146,198,.12); }
</style>
@endpush
