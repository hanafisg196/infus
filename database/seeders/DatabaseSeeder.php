<?php

namespace Database\Seeders;

use App\Models\Opd;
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
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('rahasia'),
        ]);
        $admin->assignRole($adminRole);

        $poster = User::create([
            'name' => 'Poster',
            'email' => 'poster@example.com',
            'password' => bcrypt('rahasia'),
        ]);
        $poster->assignRole($posterRole);
    }
}