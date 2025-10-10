<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produit;


class ProduitTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produit::create([
            'nom' => 'Sac en Papier Kraft Écologique',
            'description' => 'Sac robuste fabriqué à partir de papier kraft 100% recyclé. Idéal pour les boutiques bio et les magasins de produits naturels.',
            'feature' => 'Résistant, éco-friendly, personnalisable',
            'prix' => 1.50,
            'categorie_id' => 1,
            'image' => implode(',', [
                'assets/images/1.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier Blanc Classique',
            'description' => 'Sac en papier blanc élégant, parfait pour les magasins de détail et les cadeaux. Offre une surface lisse pour les impressions personnalisées.',
            'feature' => 'Surface lisse, facile à personnaliser',
            'prix' => 1.00,
            'categorie_id' => 2,
            'image' => implode(',', [ 
                'assets/images/2.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier avec Poignées',
            'description' => 'Sac en papier avec poignées renforcées, conçu pour transporter des articles lourds sans déchirure.',
            'feature' => 'Poignées renforcées, haute capacité',
            'prix' => 2.00,
            'categorie_id' => 3,
            'image' => implode(',', [
                'assets/images/3.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier Craft avec Fenêtre',
            'description' => 'Sac en papier craft avec une fenêtre transparente pour mettre en valeur le contenu. Idéal pour les boutiques de nourriture.',
            'feature' => 'Fenêtre transparente, design attrayant',
            'prix' => 1.75,
            'categorie_id' => 4,
            'image' => implode(',', [
                'assets/images/4.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier Éco Naturel',
            'description' => 'Sac fabriqué à partir de papier écologique naturel, sans teinture ni produits chimiques. Conçu pour les clients soucieux de l’environnement.',
            'feature' => 'Écologique, sans teinture',
            'prix' => 1.25,
            'categorie_id' => 5,
            'image' => implode(',', [
                'assets/images/5.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier avec Impression Personnalisée',
            'description' => 'Sac en papier de haute qualité pouvant être imprimé avec votre design ou logo. Parfait pour les événements promotionnels et les marques.',
            'feature' => 'Personnalisable, impression haute qualité',
            'prix' => 2.50,
            'categorie_id' => 6,
            'image' => implode(',', [
                'assets/images/1.jpg',
                'assets/images/5.jpg',
                'assets/images/8.jpg',
                'assets/images/6.jpg'
            ])
        ]);
        
        Produit::create([
            'nom' => 'Sac en Papier de Luxe',
            'description' => 'Sac en papier haut de gamme avec finition satinée. Idéal pour les articles de luxe et les occasions spéciales.',
            'feature' => 'Finition satinée, design élégant',
            'prix' => 3.00,
            'categorie_id' => 7,
            'image' => implode(',', [
                'assets/images/7.jpg',
                'assets/images/4.jpg',
                'assets/images/2.jpg',
                'assets/images/6.jpg'
            ])
        ]);
    
        Produit::create([
            'nom' => 'Sac en Papier avec Base Renforcée',
            'description' => 'Sac en papier avec une base renforcée pour une meilleure stabilité et une plus grande capacité de charge.',
            'feature' => 'Base renforcée, stabilité accrue',
            'prix' => 2.25,
            'categorie_id' => 9,
            'image' => implode(',', [
                'assets/images/8.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/1.jpg'
            ])
        ]);
        Produit::create([
            'nom' => 'Sac en Papier avec Base Renforcée',
            'description' => 'Sac en papier avec une base renforcée pour une meilleure stabilité et une plus grande capacité de charge.',
            'feature' => 'Base renforcée, stabilité accrue',
            'prix' => 2.25,
            'categorie_id' => 5,
            'image' => implode(',', [
                'assets/images/5.jpg',
                'assets/images/7.jpg',
                'assets/images/2.jpg',
                'assets/images/4I8XQfH3hGNnDbkKqIWXYrbUzx2KuwE7NdDRqhca.jpg'
            ])
        ]);
    }
}

    
    
