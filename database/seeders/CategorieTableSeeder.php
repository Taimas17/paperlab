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
        Categorie::create(['Label'=>'Boites', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['Label'=>'Emballages Shawarma', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['Label'=>'Emballages alimentaires', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['Label'=>'Emballages Cadeaux','image'=> 'assets/images/7.jpg']);
        Categorie::create(['Label'=>'Emballages Bijoux', 'image'=> 'assets/images/7.jpg']);
        Categorie::create(['Label'=>'Papiers Crafts', 'image'=> 'assets/images/7.jpg']);
    }
}
