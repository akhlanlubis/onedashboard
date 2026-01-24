<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmployeeApplicant>
 */
class EmployeeApplicantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // return [
        //     'company_id' => fake()->numberBetween(1, 5),
        //     'nama' => fake()->name(),
        //     'nik' => fake()->numerify('##############'), // 16 digit
        //     'tempat_lahir' => fake()->city(),
        //     'tanggal_lahir' => fake()->date('Y-m-d', '-20 years'),
        //     'foto' => fake()->imageUrl(640, 480, 'people', true),
        //     'surat_lamaran' => fake()->filePath(),
        //     'curriculum_vitae' => fake()->filePath(),
        //     'ktp' => fake()->filePath(),
        //     'sim' => fake()->filePath(),
        //     'bpjs' => fake()->filePath(),
        //     'nomor_hp' => fake()->phoneNumber(),
        //     'email' => 'farikadevteam@gmail.com',
        // ];

        return [
            'company_id' => fake()->numberBetween(1, 5),
            'user_id' => fake()->numberBetween(1, 10),
            'tanggal_lahir' => fake()->date('Y-m-d', '-20 years'),
            'tempat_lahir' => fake()->city(),
            'nik' => fake()->numerify('##############'), // 16 digit
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'nomor_hp' => fake()->phoneNumber(),
            'telepon_rumah' => fake()->phoneNumber(),
            'suku' => fake()->word(),
            'agama' => fake()->word(),
            'alamat_ktp' => fake()->address(),
            'alamat_domisili' => fake()->address(),
            'foto' => fake()->imageUrl(640, 480, 'people', true),
            'surat_lamaran' => fake()->filePath(),
            'curriculum_vitae' => fake()->filePath(),
            'ktp' => fake()->filePath(),
            'sim' => fake()->filePath(),
            'bpjs' => fake()->filePath(),
            'status' => 'pending',
        ];
    }
}
