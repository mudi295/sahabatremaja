<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->string('cover_image')->nullable()->after('thumbnail');
            $table->longText('overview')->nullable()->after('description');
            $table->date('recruit_opens_at')->nullable()->after('event_date');
            $table->date('recruit_closes_at')->nullable()->after('recruit_opens_at');
            $table->unsignedInteger('quota')->default(0)->after('recruit_closes_at');
            $table->string('pic_name')->nullable()->after('quota');
            $table->string('pic_contact')->nullable()->after('pic_name');
            $table->boolean('recruitment_manual_open')->nullable()->after('pic_contact');
            
            // Mengubah kolom status menggunakan fitur bawaan Laravel (aman untuk SQLite & MySQL)
            $table->string('status', 20)->default('draft')->change();
        });

        // Update data setelah struktur kolom diubah
        DB::table('programs')->where('status', 'upcoming')->update(['status' => 'coming_soon']);
        DB::table('programs')->where('status', 'ongoing')->update(['status' => 'running']);

        // Backfill slugs untuk data lama
        foreach (DB::table('programs')->whereNull('slug')->get() as $program) {
            DB::table('programs')->where('id', $program->id)->update([
                'slug' => \Illuminate\Support\Str::slug($program->title) . '-' . $program->id,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('programs')->where('status', 'coming_soon')->update(['status' => 'upcoming']);
        DB::table('programs')->where('status', 'recruiting')->update(['status' => 'upcoming']);
        DB::table('programs')->where('status', 'running')->update(['status' => 'ongoing']);

        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn([
                'slug', 'cover_image', 'overview',
                'recruit_opens_at', 'recruit_closes_at', 'quota',
                'pic_name', 'pic_contact', 'recruitment_manual_open',
            ]);

            // Kembalikan ke string biasa jika di SQLite, karena SQLite tidak mendukung ENUM bawaan lewat change()
            $table->string('status')->default('upcoming')->change();
        });
    }
};