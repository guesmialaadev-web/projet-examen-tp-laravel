<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Soins du Visage',
                'description' => 'Produits de soin pour le visage : crèmes, sérums, masques et nettoyants.',
                'slug' => 'soins-du-visage',
            ],
            [
                'name' => 'Maquillage',
                'description' => 'Maquillage complet : fond de teint, rouge à lèvres, eye-liner, mascara et plus.',
                'slug' => 'maquillage',
            ],
            [
                'name' => 'Soins des Cheveux',
                'description' => 'Shampoings, après-shampoings, masques et traitements pour cheveux.',
                'slug' => 'soins-des-cheveux',
            ],
            [
                'name' => 'Parfums',
                'description' => 'Parfums et eaux de toilette pour hommes et femmes.',
                'slug' => 'parfums',
            ],
            [
                'name' => 'Corps et Bain',
                'description' => 'Gels douche, crèmes hydratantes, huiles et produits pour le corps.',
                'slug' => 'corps-et-bain',
            ],
            [
                'name' => 'Soins des Ongles',
                'description' => 'Vernis à ongles, soins et accessoires pour les ongles.',
                'slug' => 'soins-des-ongles',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
