<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les catégories
        $soinsVisage = Category::where('slug', 'soins-du-visage')->first();
        $maquillage = Category::where('slug', 'maquillage')->first();
        $soinsCheveux = Category::where('slug', 'soins-des-cheveux')->first();
        $parfums = Category::where('slug', 'parfums')->first();
        $corpsBain = Category::where('slug', 'corps-et-bain')->first();
        $ongles = Category::where('slug', 'soins-des-ongles')->first();

        $products = [
            // Soins du Visage
            [
                'name' => 'Crème Hydratante Visage',
                'description' => 'Crème hydratante quotidienne pour tous types de peaux. Enrichie en acide hyaluronique pour une hydratation intense et durable.',
                'price' => 24.99,
                'stock' => 50,
                'category_id' => $soinsVisage->id,
                'slug' => 'creme-hydratante-visage',
                'image' => '',
            ],
            [
                'name' => 'Sérum Vitamine C',
                'description' => 'Sérum anti-âge à la vitamine C pour éclaircir et unifier le teint. Réduit les taches et les signes de vieillissement.',
                'price' => 32.50,
                'stock' => 30,
                'category_id' => $soinsVisage->id,
                'slug' => 'serum-vitamine-c',
                'image' => 'https://www.happyness.tn/ecommercews/myimages/IMAGES/SF-SER-SER-SOV/SOV-SER-EVO-0002.jpg',
            ],
            [
                'name' => 'Masque Purifiant Argile',
                'description' => 'Masque purifiant à l\'argile verte pour nettoyer en profondeur et réduire les imperfections.',
                'price' => 18.99,
                'stock' => 40,
                'category_id' => $soinsVisage->id,
                'slug' => 'masque-purifiant-argile',
                'image' => 'https://images.unsplash.com/photo-1571875257727-256c39da42af?w=500&h=500&fit=crop',
            ],
            [
                'name' => 'Nettoyant Visage Doux',
                'description' => 'Nettoyant visage doux et respectueux pour tous types de peaux, même sensibles.',
                'price' => 15.99,
                'stock' => 60,
                'category_id' => $soinsVisage->id,
                'slug' => 'nettoyant-visage-doux',
                'image' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c7885b3?w=500&h=500&fit=crop',
            ],

            // Maquillage
            [
                'name' => 'Fond de Teint Matifiant',
                'description' => 'Fond de teint longue tenue avec fini mat. Couvrance moyenne à haute, disponible en 12 teintes.',
                'price' => 28.99,
                'stock' => 45,
                'category_id' => $maquillage->id,
                'slug' => 'fond-de-teint-matifiant',
                'image' => 'https://www.easypara.fr/media/catalog/product/1/0/107467.jpg?optimize=medium&bg-color=255,255,255&fit=bounds&height=700&width=700&canvas=700:700',
            ],
            [
                'name' => 'Rouge à Lèvres Longue Tenue',
                'description' => 'Rouge à lèvres liquide longue tenue, résistant à l\'eau et aux baisers. 8 teintes disponibles.',
                'price' => 19.99,
                'stock' => 55,
                'category_id' => $maquillage->id,
                'slug' => 'rouge-levres-longue-tenue',
                'image' => 'https://static.wixstatic.com/media/99c612_7e7bc6eae5be4319b4f0acf7254aea60~mv2.png/v1/fill/w_480,h_480,al_c,q_85,usm_0.66_1.00_0.01,enc_avif,quality_auto/99c612_7e7bc6eae5be4319b4f0acf7254aea60~mv2.png',
            ],
            [
                'name' => 'Palette Fard à Paupières',
                'description' => 'Palette de 12 fards à paupières aux tons neutres et smokey. Texture ultra-pigmentée et facile à appliquer.',
                'price' => 35.99,
                'stock' => 25,
                'category_id' => $maquillage->id,
                'slug' => 'palette-fard-paupieres',
                'image' => 'https://beautystore.tn/26098-medium_default/palette-fard-%C3%A0-paupi%C3%A8re--the-true-icon-.jpg',
            ],
            [
                'name' => 'Mascara Volume Intense',
                'description' => 'Mascara volume intense pour des cils ultra-dramatiques. Résistant à l\'eau et aux larmes.',
                'price' => 22.50,
                'stock' => 50,
                'category_id' => $maquillage->id,
                'slug' => 'mascara-volume-intense',
                'image' => 'https://beautystore.tn/837-large_default/mascara-i-love-extreme-crazy-volume.jpg',
            ],

            // Soins des Cheveux
            [
                'name' => 'Shampoing Réparateur',
                'description' => 'Shampoing réparateur pour cheveux abîmés. Enrichi en kératine et huiles nourrissantes.',
                'price' => 16.99,
                'stock' => 70,
                'category_id' => $soinsCheveux->id,
                'slug' => 'shampoing-reparateur',
                'image' => 'https://www.lamode.tn/74356-large_default/shampooing-evoluderm-reparateur-delice-de-karite.webp',
            ],
            [
                'name' => 'Masque Capillaire Hydratant',
                'description' => 'Masque capillaire intensif pour cheveux secs et déshydratés. Action hydratante jusqu\'à 48h.',
                'price' => 24.99,
                'stock' => 40,
                'category_id' => $soinsCheveux->id,
                'slug' => 'masque-capillaire-hydratant',
                'image' => 'https://lepetitolivier.fr/cdn/shop/files/1008531-le-petit-olivier-masque-soin-reparateur-karite-macadamia-produit.jpg?v=1698003907&width=1080',
            ],
            [
                'name' => 'Huile Capillaire Nourrissante',
                'description' => 'Huile capillaire multi-usages pour nourrir, lisser et faire briller les cheveux.',
                'price' => 21.50,
                'stock' => 35,
                'category_id' => $soinsCheveux->id,
                'slug' => 'huile-capillaire-nourrissante',
                'image' => 'https://image.made-in-china.com/202f0j00fyVhYnNdbtRU/Nourishing-Hair-Care-Oil-for-Healthy-Shiny-Locks.webp',
            ],

            // Parfums
            [
                'name' => 'Eau de Parfum Femme',
                'description' => 'Eau de parfum féminine aux notes florales et fruitées. Flacon de 50ml.',
                'price' => 45.99,
                'stock' => 20,
                'category_id' => $parfums->id,
                'slug' => 'eau-de-parfum-femme',
                'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=500&h=500&fit=crop',
            ],
            [
                'name' => 'Eau de Toilette Homme',
                'description' => 'Eau de toilette masculine aux notes boisées et épicées. Flacon de 100ml.',
                'price' => 38.99,
                'stock' => 25,
                'category_id' => $parfums->id,
                'slug' => 'eau-de-toilette-homme',
                'image' => 'https://www.lamode.tn/22800-large_default/eau-de-toilette-dior-homme.webp',
            ],

            // Corps et Bain
            [
                'name' => 'Gel Douche Parfumé',
                'description' => 'Gel douche parfumé aux extraits naturels. Nettoie et hydrate la peau en douceur.',
                'price' => 12.99,
                'stock' => 80,
                'category_id' => $corpsBain->id,
                'slug' => 'gel-douche-parfume',
                'image' => 'https://www.galimard.com/wp-content/uploads/2021/10/GEL-DOUCHE-250ml.jpg',
            ],
            [
                'name' => 'Crème Corps Hydratante',
                'description' => 'Crème hydratante pour le corps à l\'aloe vera. Texture légère et non grasse.',
                'price' => 18.99,
                'stock' => 60,
                'category_id' => $corpsBain->id,
                'slug' => 'creme-corps-hydratante',
                'image' => 'https://drest.s3.eu-west-3.amazonaws.com/wp-content/uploads/2025/09/02115135/1011036-le-petit-olivier-creme-corps-hydratante-olive-complementaire-600x600.jpg',
            ],
            [
                'name' => 'Huile de Massage Relaxante',
                'description' => 'Huile de massage aux huiles essentielles pour détendre et apaiser les muscles.',
                'price' => 26.99,
                'stock' => 30,
                'category_id' => $corpsBain->id,
                'slug' => 'huile-massage-relaxante',
                'image' => 'https://biolane.fr/cdn/shop/files/VISUELFICHEPRODUITRITUELDUSOIR_5.jpg?v=1710256673&width=1445',
            ],

            // Soins des Ongles
            [
                'name' => 'Vernis à Ongles Longue Tenue',
                'description' => 'Vernis à ongles longue tenue, brillant et résistant. 20 couleurs disponibles.',
                'price' => 8.99,
                'stock' => 100,
                'category_id' => $ongles->id,
                'slug' => 'vernis-ongles-longue-tenue',
                'image' => 'https://resize.prod.femina.ladmedia.fr/r/652,/img/var/2024-06/vernis-a-ongles-longue-tenue-essie-gel.jpg?5521e2affd',
            ],
            [
                'name' => 'Base et Top Coat',
                'description' => 'Kit base et top coat pour protéger et faire durer votre manucure.',
                'price' => 14.99,
                'stock' => 45,
                'category_id' => $ongles->id,
                'slug' => 'base-top-coat',
                'image' => 'https://m.media-amazon.com/images/I/71JkbwiXv3L._UF350,350_QL80_.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
