<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vedette;


class VedetteTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vedette::create([
            'nom' => 'Sac en Papier Kraft Écologique',
            'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
            'prix' => 1.50,
            'image' => 'assets/images/1.jpg'
        ]);
        Vedette::create([
            'nom' => 'Sac en Papier Kraft Écologique',
            'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
            'prix' => 1.50,
            'image' => 'assets/images/2.jpg'
        ]);
        Vedette::create([
            'nom' => 'Sac en Papier Kraft Écologique',
            'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
            'prix' => 1.50,
            'image' => 'assets/images/3.jpg'
        ]);
        Vedette::create([
            'nom' => 'Sac en Papier Kraft Écologique',
            'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
            'prix' => 1.50,
            'image' => 'assets/images/3.jpg'
        ]);
    }
}



{
    Vedette::create([
        'nom' => 'Sac en Papier Kraft Écologique',
        'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
        'prix' => 1.50,
        'image' => 'assets/images/1X.jpg'
    ]);
    Vedette::create([
        'nom' => 'Sac en Papier Kraft Écologique',
        'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
        'prix' => 1.50,
        'image' => 'assets/images/2X.jpg'
    ]);
    Vedette::create([
        'nom' => 'Sac en Papier Kraft Écologique',
        'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
        'prix' => 1.50,
        'image' => 'assets/images/3X.jpg'
    ]);
    Vedette::create([
        'nom' => 'Sac en Papier Kraft Écologique',
        'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
        'prix' => 1.50,
        'image' => 'assets/images/4X.jpg'
    ]);
}