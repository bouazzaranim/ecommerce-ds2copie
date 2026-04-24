<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Utilisateurs ─────────────────────────────────────────────────────

        $admin = User::create([
            'name'              => 'Admin Malachite',
            'email'             => 'admin@malachite.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $user1 = User::create([
            'name'              => 'Sophie Laurent',
            'email'             => 'sophie@example.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        $user2 = User::create([
            'name'              => 'Marc Dupont',
            'email'             => 'marc@example.com',
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        // ─── Catégories ───────────────────────────────────────────────────────

        $categories = [
            ['name' => 'Pierres de Protection',  'slug' => 'protection',    'icon' => '🛡️',  'description' => 'Pierres qui créent un bouclier énergétique contre les influences négatives.'],
            ['name' => 'Pierres de Guérison',    'slug' => 'guerison',      'icon' => '💚',  'description' => 'Cristaux réputés pour leurs vertus thérapeutiques et régénératrices.'],
            ['name' => 'Pierres d\'Amour',       'slug' => 'amour',         'icon' => '💗',  'description' => 'Gemmes qui favorisent l\'amour, la compassion et les relations harmonieuses.'],
            ['name' => 'Pierres de Clarté',      'slug' => 'clarte',        'icon' => '✨',  'description' => 'Cristaux qui amplifient la clarté mentale et la concentration.'],
            ['name' => 'Pierres de Spiritualité','slug' => 'spiritualite',  'icon' => '🔮',  'description' => 'Pierres qui ouvrent les chakras supérieurs et la conscience spirituelle.'],
            ['name' => 'Collections Rares',      'slug' => 'rares',         'icon' => '💎',  'description' => 'Pièces d\'exception et gemmes précieuses de collection.'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::create($cat);
        }

        // ─── Produits ─────────────────────────────────────────────────────────

        $products = [
            // Protection
            [
                'name'        => 'Malachite Brute Premium',
                'category'    => 'protection',
                'price'       => 89.00,
                'stock'       => 12,
                'description' => 'Spécimen brut de malachite d\'une qualité exceptionnelle, extrait des mines du Congo. Ses spirales vertes hypnotiques en font une pièce de collection unique.',
                'benefits'    => "Protection contre les énergies négatives\nAbsorbe les ondes électromagnétiques\nFavorise la transformation personnelle\nStimule l'empathie et la compassion\nAmplificateur d'énergie puissant",
                'origin'      => 'République Démocratique du Congo',
                'chakra'      => 'Chakra du Cœur (Anahata)',
                'weight'      => '250g',
                'dimensions'  => '8x5x4 cm',
                'is_featured' => true,
                'user'        => $admin,
            ],
            [
                'name'        => 'Obsidienne Noire Sphère',
                'category'    => 'protection',
                'price'       => 65.00,
                'stock'       => 8,
                'description' => 'Sphère parfaitement polie d\'obsidienne volcanique noire. Verre naturel formé lors d\'éruptions volcaniques il y a des millénaires.',
                'benefits'    => "Puissant bouclier énergétique\nDissout les blocages émotionnels\nRévèle la vérité cachée\nPurifie l'aura\nProtège lors des voyages astraux",
                'origin'      => 'Mexique',
                'chakra'      => 'Chakra Racine (Muladhara)',
                'weight'      => '180g',
                'dimensions'  => '6 cm Ø',
                'is_featured' => true,
                'user'        => $admin,
            ],
            [
                'name'        => 'Tourmaline Noire Brute',
                'category'    => 'protection',
                'price'       => 45.00,
                'stock'       => 20,
                'description' => 'Cristal brut de tourmaline noire aux stries caractéristiques. La pierre de protection par excellence dans la lithothérapie.',
                'benefits'    => "Neutralise les énergies toxiques\nPurifie et transforme l'énergie dense\nProtège contre la manipulation\nAncre et stabilise\nFavorise la clarté d'esprit",
                'origin'      => 'Brésil',
                'chakra'      => 'Chakra Racine (Muladhara)',
                'weight'      => '120g',
                'dimensions'  => '6x3 cm',
                'is_featured' => false,
                'user'        => $admin,
            ],
            // Guérison
            [
                'name'        => 'Chrysocolle Cabochon',
                'category'    => 'guerison',
                'price'       => 110.00,
                'stock'       => 5,
                'description' => 'Magnifique cabochon de chrysocolle aux nuances turquoise-bleu-vert. Pierre de sérénité profonde et de communication.',
                'benefits'    => "Apaise les inflammations\nCalme l'anxiété et le stress\nFavorise l'expression créative\nSoulage les douleurs chroniques\nRéhydrate énergétiquement",
                'origin'      => 'Pérou',
                'chakra'      => 'Chakra de la Gorge (Vishuddha)',
                'weight'      => '85g',
                'dimensions'  => '5x4 cm',
                'is_featured' => true,
                'user'        => $user1,
            ],
            [
                'name'        => 'Fluorite Arc-en-Ciel',
                'category'    => 'guerison',
                'price'       => 55.00,
                'stock'       => 15,
                'description' => 'Tour de fluorite multicolore présentant des bandes vertes, violettes et bleues. Pierre de netteté mentale et d\'organisation.',
                'benefits'    => "Clarifie le mental et les pensées\nAbsorbe et neutralise le stress\nAide à la concentration\nAméliore l'apprentissage\nÉquilibre les chakras",
                'origin'      => 'Chine',
                'chakra'      => 'Chakra du Troisième Œil (Ajna)',
                'weight'      => '200g',
                'dimensions'  => '10x4 cm',
                'is_featured' => false,
                'user'        => $admin,
            ],
            // Amour
            [
                'name'        => 'Quartz Rose Brésilien',
                'category'    => 'amour',
                'price'       => 38.00,
                'stock'       => 25,
                'description' => 'Pointe naturelle de quartz rose du Brésil d\'une belle translucidité rosée. La pierre de l\'amour inconditionnel et de l\'harmonie.',
                'benefits'    => "Ouvre le chakra du cœur\nAttire l\'amour et les relations positives\nGuérit les blessures émotionnelles\nFavorise l\'amour de soi\nApporte douceur et compassion",
                'origin'      => 'Brésil',
                'chakra'      => 'Chakra du Cœur (Anahata)',
                'weight'      => '95g',
                'dimensions'  => '7x3 cm',
                'is_featured' => true,
                'user'        => $user1,
            ],
            [
                'name'        => 'Rhodonite Polie',
                'category'    => 'amour',
                'price'       => 42.00,
                'stock'       => 18,
                'description' => 'Galet poli de rhodonite rose et noir aux veines caractéristiques. Pierre du pardon et de la réconciliation.',
                'benefits'    => "Guérit les traumatismes émotionnels\nFavorise le pardon\nÉquilibre les émotions\nDéveloppe l\'altruisme\nRenforce la confiance en soi",
                'origin'      => 'Australie',
                'chakra'      => 'Chakra du Cœur (Anahata)',
                'weight'      => '130g',
                'dimensions'  => '6x5 cm',
                'is_featured' => false,
                'user'        => $user2,
            ],
            // Clarté
            [
                'name'        => 'Cristal de Roche Pointe',
                'category'    => 'clarte',
                'price'       => 72.00,
                'stock'       => 10,
                'description' => 'Magnifique pointe de cristal de roche d\'une clarté cristalline exceptionnelle. Amplificateur universel d\'énergie.',
                'benefits'    => "Amplifie toutes les énergies\nPurifie et nettoie l\'espace\nFavorise la clarté mentale\nAide à la manifestation\nHarmonise les chakras",
                'origin'      => 'Madagascar',
                'chakra'      => 'Tous les chakras',
                'weight'      => '180g',
                'dimensions'  => '12x4 cm',
                'is_featured' => false,
                'user'        => $admin,
            ],
            [
                'name'        => 'Citrine Naturelle Brute',
                'category'    => 'clarte',
                'price'       => 95.00,
                'stock'       => 7,
                'description' => 'Géode de citrine naturelle non traitée aux teintes dorées-orangées. Pierre de l\'abondance et de la joie.',
                'benefits'    => "Attire la prospérité et l\'abondance\nBoost la créativité\nÉlève le moral et la joie\nStimule le plexus solaire\nJamais besoin de purification",
                'origin'      => 'Brésil',
                'chakra'      => 'Chakra du Plexus Solaire (Manipura)',
                'weight'      => '320g',
                'dimensions'  => '9x7 cm',
                'is_featured' => true,
                'user'        => $admin,
            ],
            // Spiritualité
            [
                'name'        => 'Améthyste Cathédrale',
                'category'    => 'spiritualite',
                'price'       => 145.00,
                'stock'       => 4,
                'description' => 'Spectaculaire géode d\'améthyste cathédrale aux cristaux violets profonds. Pièce maîtresse pour la méditation et la spiritualité.',
                'benefits'    => "Ouvre et active le troisième œil\nFavorise la méditation profonde\nProtège contre la psychose et l\'addiction\nAide à lâcher prise\nConnecte à la sagesse supérieure",
                'origin'      => 'Uruguay',
                'chakra'      => 'Chakra du Troisième Œil & Couronne',
                'weight'      => '850g',
                'dimensions'  => '18x12 cm',
                'is_featured' => true,
                'user'        => $admin,
            ],
            [
                'name'        => 'Labradorite Palmstone',
                'category'    => 'spiritualite',
                'price'       => 58.00,
                'stock'       => 14,
                'description' => 'Pierre de paume de labradorite aux reflets spectaculaires : bleus, verts, dorés. Le labradorescence en fait une pierre unique.',
                'benefits'    => "Révèle les dons psychiques\nProtège l\'aura\nFavorise les rêves lucides\nStimule l\'imagination\nPierre de transformation et de magie",
                'origin'      => 'Finlande',
                'chakra'      => 'Chakra du Troisième Œil (Ajna)',
                'weight'      => '110g',
                'dimensions'  => '7x5 cm',
                'is_featured' => true,
                'user'        => $user2,
            ],
            // Rares
            [
                'name'        => 'Alexandrite Naturelle Taillée',
                'category'    => 'rares',
                'price'       => 890.00,
                'stock'       => 2,
                'description' => 'Pierre précieuse d\'alexandrite naturelle de 3.2 carats. Phénomène extraordinaire : verte à la lumière du jour, rouge sous lumière incandescente.',
                'benefits'    => "Pierre de chance et de bonne fortune\nFavorise l\'intuition\nEquilibre le système nerveux\nRenforce la confiance\nPierre de transformation et d\'adaptabilité",
                'origin'      => 'Sri Lanka',
                'chakra'      => 'Chakra du Cœur & Couronne',
                'weight'      => '0.64g (3.2 carats)',
                'dimensions'  => '8x6 mm',
                'is_featured' => true,
                'user'        => $admin,
            ],
            [
                'name'        => 'Tanzanite Brute Rare',
                'category'    => 'rares',
                'price'       => 420.00,
                'stock'       => 3,
                'description' => 'Cristal brut de tanzanite extrait des mines du Kilimandjaro. Stone des joyaux les plus rares au monde, uniquement trouvée en Tanzanie.',
                'benefits'    => "Élève la fréquence vibratoire\nFacilite la méditation profonde\nÉveille la compassion\nDéveloppe la clairvoyance\nPierre de transformation spirituelle",
                'origin'      => 'Tanzanie (Mererani)',
                'chakra'      => 'Chakra de la Gorge, Troisième Œil & Couronne',
                'weight'      => '42g',
                'dimensions'  => '4x3 cm',
                'is_featured' => true,
                'user'        => $admin,
            ],
        ];

        $productModels = [];
        foreach ($products as $p) {
            $cat  = $categoryModels[$p['category']];
            $user = $p['user'];

            $model = Product::create([
                'user_id'     => $user->id,
                'category_id' => $cat->id,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']),
                'description' => $p['description'],
                'benefits'    => $p['benefits'],
                'origin'      => $p['origin'],
                'chakra'      => $p['chakra'],
                'price'       => $p['price'],
                'stock'       => $p['stock'],
                'weight'      => $p['weight'],
                'dimensions'  => $p['dimensions'],
                'is_featured' => $p['is_featured'],
                'is_active'   => true,
            ]);

            $productModels[] = $model;
        }

        // ─── Avis ─────────────────────────────────────────────────────────────

        $reviews = [
            [$user1, $productModels[0], 5, 'Pierre magnifique !', 'Qualité exceptionnelle, la malachite est absolument splendide. Je la sens vraiment protectrice.'],
            [$user2, $productModels[0], 4, 'Très belle pièce', 'Couleur profonde et belle énergie. Livraison soignée.'],
            [$user1, $productModels[5], 5, 'Parfaite pour la méditation', 'Le quartz rose brésilien est d\'une qualité remarquable. Je le recommande vivement.'],
            [$user2, $productModels[9], 5, 'Améthyste somptueuse', 'La cathédrale d\'améthyste a transformé mon espace. Les cristaux sont profonds et brillants.'],
            [$user1, $productModels[10], 5, 'Labradorescence magique', 'Les reflets de la labradorite sont à couper le souffle. Pierre de grande qualité.'],
            [$user2, $productModels[8], 4, 'Belle citrine', 'Couleur naturelle belle, je préférerais une géode plus grande mais le rapport qualité/prix est excellent.'],
        ];

        foreach ($reviews as [$reviewer, $product, $rating, $title, $comment]) {
            Review::create([
                'user_id'     => $reviewer->id,
                'product_id'  => $product->id,
                'rating'      => $rating,
                'title'       => $title,
                'comment'     => $comment,
                'is_approved' => true,
            ]);
        }

        // ─── Commandes de démonstration ───────────────────────────────────────

        $order1 = Order::create([
            'user_id'          => $user1->id,
            'status'           => 'delivered',
            'total_amount'     => 127.00,
            'shipping_address' => '15 rue de la Paix',
            'shipping_city'    => 'Paris',
            'shipping_zip'     => '75001',
            'shipping_country' => 'France',
            'paid_at'          => now()->subDays(10),
        ]);

        OrderItem::create([
            'order_id'    => $order1->id,
            'product_id'  => $productModels[0]->id,
            'quantity'    => 1,
            'unit_price'  => 89.00,
            'total_price' => 89.00,
        ]);
        OrderItem::create([
            'order_id'    => $order1->id,
            'product_id'  => $productModels[5]->id,
            'quantity'    => 1,
            'unit_price'  => 38.00,
            'total_price' => 38.00,
        ]);

        $order2 = Order::create([
            'user_id'          => $user2->id,
            'status'           => 'pending',
            'total_amount'     => 203.00,
            'shipping_address' => '8 avenue des Fleurs',
            'shipping_city'    => 'Lyon',
            'shipping_zip'     => '69000',
            'shipping_country' => 'France',
        ]);

        OrderItem::create([
            'order_id'    => $order2->id,
            'product_id'  => $productModels[9]->id,
            'quantity'    => 1,
            'unit_price'  => 145.00,
            'total_price' => 145.00,
        ]);
        OrderItem::create([
            'order_id'    => $order2->id,
            'product_id'  => $productModels[10]->id,
            'quantity'    => 1,
            'unit_price'  => 58.00,
            'total_price' => 58.00,
        ]);

        $this->command->info('✅ Seeder Malachite terminé !');
        $this->command->info('👤 Admin : admin@malachite.com / password');
        $this->command->info('👤 User  : sophie@example.com / password');
    }
}
