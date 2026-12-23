<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categorie;


class CategorieTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categorie::create(['label'=>'Boites', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['label'=>'Emballages Shawarma', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['label'=>'Emballages alimentaires', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['label'=>'Emballages Cadeaux','image'=> 'assets/images/7.jpg']);
        Categorie::create(['label'=>'Emballages Bijoux', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['label'=>'Papiers Crafts', 'image'=> 'assets/images/7.jpg']);
    }
}
