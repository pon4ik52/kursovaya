<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bookings') || ! Schema::hasColumn('bookings', 'breed') || Schema::hasColumn('bookings', 'breed_id')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('breed_id')->nullable()->after('id');
        });

        foreach (DB::table('bookings')->select('id', 'breed')->get() as $booking) {
            $name = trim($booking->breed) ?: 'Другая порода собаки';
            $animalType = match ($name) {
                'Кошка' => 'cat',
                'Кролик' => 'rabbit',
                default => 'dog',
            };

            $breedId = DB::table('breeds')->where('name', $name)->value('id');
            if (! $breedId) {
                $breedId = DB::table('breeds')->insertGetId([
                    'name' => $name,
                    'animal_type' => $animalType,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('bookings')->where('id', $booking->id)->update(['breed_id' => $breedId]);
        }

        DB::statement('ALTER TABLE bookings MODIFY breed_id BIGINT UNSIGNED NOT NULL');
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('breed_id')->references('id')->on('breeds')->restrictOnDelete();
            $table->dropColumn('breed');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('bookings') || ! Schema::hasColumn('bookings', 'breed_id') || Schema::hasColumn('bookings', 'breed')) {
            return;
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('breed', 120)->nullable();
        });

        foreach (DB::table('bookings')->select('id', 'breed_id')->get() as $booking) {
            $name = DB::table('breeds')->where('id', $booking->breed_id)->value('name') ?? 'Другая порода собаки';
            DB::table('bookings')->where('id', $booking->id)->update(['breed' => $name]);
        }

        DB::statement('ALTER TABLE bookings MODIFY breed VARCHAR(120) NOT NULL');
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['breed_id']);
            $table->dropColumn('breed_id');
        });
    }
};
