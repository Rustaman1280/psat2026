<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Guru::updateOrCreate(
            ['nip' => '11121'],
            [
                'nama_guru' => 'Pak Andriansyah M.Kom',
                'jenis_kelamin' => 'Pria',
                'hobi' => 'Sepak Bola',
            ]
        );

        Guru::updateOrCreate(
            ['nip' => '11122'],
            [
                'nama_guru' => 'Ibu Revy Cahya S.Kom',
                'jenis_kelamin' => 'Wanita',
                'hobi' => 'Membaca',
            ]
        );

        Guru::updateOrCreate(
            ['nip' => '11123'],
            [
                'nama_guru' => 'Ibu Rahmi Aprianti, S.Pd.',
                'jenis_kelamin' => 'Wanita',
                'hobi' => 'Menulis',
            ]
        );
    }
}
