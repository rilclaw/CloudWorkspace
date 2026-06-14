<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'nama' => 'Frixtho A C Latumahina',
                'nim' => '102022300029',
                'kelas' => 'SI4703',
                'role' => 'Project Manager & Systems Analyst',
                'foto' => null,
            ],
            [
                'nama' => 'Naufal Rahmat Muzakky',
                'nim' => '102022300167',
                'kelas' => 'SI4703',
                'role' => 'Cloud DevOps Engineer',
                'foto' => null,
            ],
            [
                'nama' => 'Ghifari Derriel AryaSatya',
                'nim' => '102022330310',
                'kelas' => 'SI4703',
                'role' => 'Cloud Infrastructure Architect / Lead Developer',
                'foto' => null,
            ],
        ];

        foreach ($members as $member) {
            Anggota::updateOrCreate(
                ['nim' => $member['nim']],
                $member
            );
        }
    }
}
