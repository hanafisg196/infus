<?php

namespace Database\Seeders;

use App\Models\Opd;
use App\Models\Platform;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia'],
            ['name' => 'Sekretariat Daerah'],
            ['name' => 'Sekretariat DPRD'],
            ['name' => 'Badan Pengelolaan Keuangan Daerah'],
            ['name' => 'Badan Penanggulangan Bencana Daerah'],
            ['name' => 'Badan Perencanaan Pembangunan Daerah, Penelitian Dan Pengembangan'],
            ['name' => 'Dinas Kependudukan Dan Pencatatan Sipil'],
            ['name' => 'Dinas Kesehatan'],
            ['name' => 'Dinas Komunikasi Dan Informatika'],
            ['name' => 'Dinas Koperasi UKM dan Perdagangan'],
            ['name' => 'Dinas Pangan dan Perikanan'],
            ['name' => 'Dinas Pariwisata, Pemuda Dan Olahraga'],
            ['name' => 'Dinas Pekerjaan Umum, Penataan Ruang dan Pertanahan'],
            ['name' => 'Dinas Pemberdayaan Masyarakat Desa, Pengendalian Penduduk Dan Keluarga Berencana'],
            ['name' => 'Dinas Penanaman Modal, Pelayanan Terpadu Satu Pintu'],
            ['name' => 'Dinas Pendidikan Dan Kebudayaan'],
            ['name' => 'Dinas Perhubungan'],
            ['name' => 'Dinas Perpustakaan Dan Kearsipan'],
            ['name' => 'Dinas Pertanian'],
            ['name' => 'Dinas Perumahan Rakyat, Kawasan Pemukiman Dan Lingkungan Hidup'],
            ['name' => 'Dinas Sosial, Pemberdayaan Perempuan Dan Perlindungan Anak'],
            ['name' => 'Inspektorat'],
            ['name' => 'Badan Kesatuan Bangsa & Politik'],
            ['name' => 'RSUD M.A Hanafiah SM Batusangkar'],
            ['name' => 'Satuan Polisi Pamong Praja Dan Pemadam Kebakaran'],
            ['name' => 'Bagian Umum'],
            ['name' => 'Bagian Kesejahteraan Rakyat'],
            ['name' => 'Bagian Perekonomian dan Sumber Daya Alam'],
            ['name' => 'Bagian Hukum'],
            ['name' => 'Bagian Pemerintahan dan Otonomi Daerah'],
            ['name' => 'Bagian Administrasi Pembangunan'],
            ['name' => 'Bagian Organisasi'],
            ['name' => 'Bagian Humas dan Protokol'],
            ['name' => 'Asisten Pemerintahan'],
            ['name' => 'Asisten Perekonomian dan Pembangunan'],
            ['name' => 'Asisten Administrasi Umum'],
        ];

        foreach ($data as $opd) {
            Opd::create($opd);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $posterRole = Role::firstOrCreate(['name' => 'poster']);

        $admin = User::create([
            'name' => 'Admin Kominfo',
            'email' => 'adminkominfo@gmail.com',
            'password' => bcrypt('rahasia'),
            'opd_id' => 1,
        ]);
        $admin->assignRole($adminRole);

        $poster = User::create([
            'name' => 'Prokopim',
            'email' => 'prokopim@gmail.com',
            'password' => bcrypt('rahasia'),
            'opd_id' => 2,
        ]);
        $poster->assignRole($posterRole);
        $poster2 = User::create([
            'name' => 'Kominfo',
            'email' => 'kominfo@gmail.com',
            'password' => bcrypt('rahasia'),
            'opd_id' => 2,
        ]);
        $poster2->assignRole($posterRole);
        $tiktok = Platform::create([
            'name' => 'tiktok',
        ]);
        $youtube = Platform::create([
            'name' => 'youtube',
        ]);
        $facebook = Platform::create([
            'name' => 'facebook',
        ]);
        $instagram = Platform::create([
            'name' => 'instagram',
        ]);

        // Post::create([
        //     'judul' => 'Contoh postingan1',
        //     'url' => 'https://www.instagram.com/reel/DeorfhFhn6t/?utm_source=ig_web_copy_link&xtok=MzRlODBiNWFlZA==&srtk=MzRlODBiNWFlZA==',
        //     'user_id' => 2,
        //     'platform_id' => $instagram->id,
        // ]);
        // Post::create([
        //     'judul' => 'Contoh postingan1',
        //     'url' => 'https://web.facebook.com/share/p/1Dab5eEtFW/',
        //     'user_id' => 2,
        //     'platform_id' => $facebook->id,
        // ]);
        // Post::create([
        //     'judul' => 'Contoh postingan1',
        //     'url' => 'https://www.tiktok.com/@kominfo.tanah.dat/video/7486632640603311365?is_from_webapp=1&sender_device=pc&web_id=7684641877291402760',
        //     'user_id' => 3,
        //     'platform_id' => $tiktok->id,
        // ]);
        // Post::create([
        //     'judul' => 'Contoh postingan1',
        //     'url' => 'https://youtu.be/8hX3gMGCOGw?si=MOminSztJnO1jk9a',
        //     'user_id' => 3,
        //     'platform_id' => $youtube->id,
        // ]);
    }
}
