<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_role_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->string('skills')->nullable();
            $table->longText('motivation')->nullable();
            $table->enum('status', [
                'pending',
                'reviewing',
                'interview',
                'accepted',
                'onboarding',
                'rejected',
            ])->default('pending');
            $table->timestamp('interviewed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['program_id', 'status']);
        });

        // Backfill from the legacy volunteers table if it holds data.
        // Legacy rows have no program link, so attach them to a placeholder
        // "Program Umum (Arsip)" program to preserve records without loss.
        if (Schema::hasTable('volunteers') && DB::table('volunteers')->exists()) {
            $archiveId = DB::table('programs')->insertGetId([
                'title' => 'Program Umum (Arsip Relawan Lama)',
                'slug' => 'arsip-relawan-lama',
                'description' => 'Arsip pendaftar relawan dari sistem lama sebelum migrasi ke sistem berbasis program.',
                'status' => 'completed',
                'quota' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach (DB::table('volunteers')->get() as $v) {
                $status = match ($v->status) {
                    'approved' => 'accepted',
                    'rejected' => 'rejected',
                    default => 'pending',
                };

                DB::table('volunteer_applications')->insert([
                    'program_id' => $archiveId,
                    'program_role_id' => null,
                    'name' => $v->name,
                    'email' => $v->email,
                    'phone' => $v->phone,
                    'city' => $v->city ?? null,
                    'skills' => $v->skills ?? null,
                    'motivation' => $v->motivation ?? null,
                    'status' => $status,
                    'created_at' => $v->created_at ?? now(),
                    'updated_at' => $v->updated_at ?? now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_applications');
        DB::table('programs')->where('slug', 'arsip-relawan-lama')->delete();
    }
};
