<?php

namespace Database\Seeders;

use App\Models\Venue;
use App\Models\Wedding;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WeddingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timezone = 'Asia/Jakarta';
        $slug = Str::slug('Andi dan Siti 2025');

        $wedding = Wedding::query()->updateOrCreate(
            ['slug' => $slug],
            [
                'user_id' => null,
                'title' => 'Undangan Digital Andi & Siti',
                'tagline' => 'Dengan memohon rahmat dan ridho Allah SWT',
                'wedding_date' => '2025-03-08',
                'welcome_message' => 'Kami mengundang kehadiran Bapak/Ibu/Saudara/i untuk menyaksikan momen bahagia kami.',
                'timezone' => $timezone,
                'primary_color' => '#C08F4F',
                'secondary_color' => '#F7E7CE',
                'hero_image_path' => null,
                'audio_track_path' => null,
            ],
        );

        // Reset related data to keep the seeder idempotent.
        $wedding->events()->delete();
        $wedding->partners()->delete();

        $groom = $wedding->partners()->create([
            'role' => 'pengantin_pria',
            'full_name' => 'Andi Saputra',
            'nickname' => 'Andi',
            'honorific' => 'Putra dari',
            'gender' => 'male',
            'profession' => 'Software Engineer',
            'instagram_username' => 'andisaputra',
            'facebook_url' => null,
            'twitter_username' => null,
            'bio' => 'Putra pertama dari Bapak Rudi Saputra dan Ibu Dewi Lestari.',
            'photo_path' => null,
            'display_order' => 1,
        ]);

        $groom->parents()->createMany([
            [
                'relation' => 'father',
                'full_name' => 'Bapak Rudi Saputra',
                'honorific' => 'Bpk.',
                'contact_phone' => '+62 812-1111-2222',
            ],
            [
                'relation' => 'mother',
                'full_name' => 'Ibu Dewi Lestari',
                'honorific' => 'Ibu',
                'contact_phone' => '+62 813-3333-4444',
            ],
        ]);

        $bride = $wedding->partners()->create([
            'role' => 'pengantin_wanita',
            'full_name' => 'Siti Rahmawati',
            'nickname' => 'Siti',
            'honorific' => 'Putri dari',
            'gender' => 'female',
            'profession' => 'Product Designer',
            'instagram_username' => 'sitirahma',
            'facebook_url' => null,
            'twitter_username' => null,
            'bio' => 'Putri kedua dari Bapak Ahmad Fauzi dan Ibu Ratna Sari.',
            'photo_path' => null,
            'display_order' => 2,
        ]);

        $bride->parents()->createMany([
            [
                'relation' => 'father',
                'full_name' => 'Bapak Ahmad Fauzi',
                'honorific' => 'Bpk.',
                'contact_phone' => '+62 812-5555-6666',
            ],
            [
                'relation' => 'mother',
                'full_name' => 'Ibu Ratna Sari',
                'honorific' => 'Ibu',
                'contact_phone' => '+62 813-7777-8888',
            ],
        ]);

        $akadVenue = Venue::query()->updateOrCreate(
            ['slug' => 'masjid-agung-bandung'],
            [
                'name' => 'Masjid Agung Bandung',
                'label' => 'Lokasi Akad',
                'address_line1' => 'Jl. Asia Afrika No. 1',
                'address_line2' => 'Balonggede',
                'district' => 'Regol',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40251',
                'country_code' => 'ID',
                'latitude' => -6.9218510,
                'longitude' => 107.6077490,
                'google_maps_url' => 'https://maps.app.goo.gl/masjidagungbandung',
                'plus_code' => '4H75+7F Bandung',
                'contact_phone' => null,
                'contact_email' => null,
                'notes' => 'Area parkir tersedia di basement.',
            ],
        );

        $receptionVenue = Venue::query()->updateOrCreate(
            ['slug' => 'the-trans-luxury-hotel'],
            [
                'name' => 'The Trans Luxury Hotel',
                'label' => 'Lokasi Resepsi',
                'address_line1' => 'Jl. Gatot Subroto No. 289',
                'address_line2' => null,
                'district' => 'Batununggal',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40273',
                'country_code' => 'ID',
                'latitude' => -6.9250950,
                'longitude' => 107.6363810,
                'google_maps_url' => 'https://maps.app.goo.gl/thetransluxuryhotel',
                'plus_code' => '4H64+XH Bandung',
                'contact_phone' => '+62 22-87348888',
                'contact_email' => 'events@thetranshotel.com',
                'notes' => 'Lobby hotel tersedia valet parking.',
            ],
        );

        $wedding->events()->createMany([
            [
                'venue_id' => $akadVenue->id,
                'event_type' => 'akad_nikah',
                'title' => 'Akad Nikah',
                'start_at' => Carbon::create(2025, 3, 8, 9, 0, 0, $timezone),
                'end_at' => Carbon::create(2025, 3, 8, 10, 0, 0, $timezone),
                'timezone' => $timezone,
                'dress_code' => 'Busana muslim putih atau pastel',
                'live_stream_url' => 'https://youtube.com/live/example-akad',
                'meeting_link' => null,
                'notes' => 'Dimohon hadir 15 menit sebelum acara dimulai.',
                'display_order' => 1,
                'is_primary' => true,
            ],
            [
                'venue_id' => $receptionVenue->id,
                'event_type' => 'resepsi',
                'title' => 'Resepsi Pernikahan',
                'start_at' => Carbon::create(2025, 3, 8, 19, 0, 0, $timezone),
                'end_at' => Carbon::create(2025, 3, 8, 21, 0, 0, $timezone),
                'timezone' => $timezone,
                'dress_code' => 'Formal / Batik',
                'live_stream_url' => null,
                'meeting_link' => 'https://zoom.us/j/123456789',
                'notes' => 'Resepsi dimulai tepat pukul 19.00 WIB.',
                'display_order' => 2,
                'is_primary' => false,
            ],
        ]);
    }
}
