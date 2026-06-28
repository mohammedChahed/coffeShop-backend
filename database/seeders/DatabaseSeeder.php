<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\GalleryImage;
use App\Models\CafeInfo;
use App\Models\SocialMedia;
use App\Models\OpeningHour;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([AdminUserSeeder::class]);

        // ─── Product Categories (hierarchical) ───
        $coffee = ProductCategory::create(['name' => 'Café', 'description' => 'Cafés en tout genre', 'slug' => 'coffee']);
        $accessories = ProductCategory::create(['name' => 'Accessoires', 'description' => 'Accessoires café', 'slug' => 'accessories']);
        $equipment = ProductCategory::create(['name' => 'Équipement', 'description' => 'Machines et équipements', 'slug' => 'equipment']);

        $grains = ProductCategory::create(['name' => 'Café en grains', 'description' => 'Café en grains entiers', 'slug' => 'cafe-en-grains', 'parent_id' => $coffee->id]);
        $moulu = ProductCategory::create(['name' => 'Café moulu', 'description' => 'Café déjà moulu', 'slug' => 'cafe-moulu', 'parent_id' => $coffee->id]);
        $capsules = ProductCategory::create(['name' => 'Capsules', 'description' => 'Capsules compatibles', 'slug' => 'capsules', 'parent_id' => $coffee->id]);
        $tasses = ProductCategory::create(['name' => 'Tasses', 'description' => 'Tasses à café', 'slug' => 'tasses', 'parent_id' => $accessories->id]);
        $thermos = ProductCategory::create(['name' => 'Thermos', 'description' => 'Thermos et gourdes', 'slug' => 'thermos', 'parent_id' => $accessories->id]);
        $mugs = ProductCategory::create(['name' => 'Mugs', 'description' => 'Mugs personnalisés', 'slug' => 'mugs', 'parent_id' => $accessories->id]);
        $machines = ProductCategory::create(['name' => 'Machines à café', 'description' => 'Machines espresso', 'slug' => 'machines-a-cafe', 'parent_id' => $equipment->id]);
        $moulins = ProductCategory::create(['name' => 'Moulins', 'description' => 'Moulins à café', 'slug' => 'moulins', 'parent_id' => $equipment->id]);

        // ─── Products ───
        $productData = [
            ['name' => 'Arabica Beans — Éthiopie', 'description' => 'Single-origin Ethiopian beans with floral, fruity notes and bright acidity', 'price' => 18.90, 'stock' => 42, 'image' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=400&h=400&fit=crop&auto=format', 'category_id' => $grains->id, 'featured' => true],
            ['name' => 'Café Moulu Signature', 'description' => 'Our house blend, pre-ground for optimal extraction at home', 'price' => 14.50, 'stock' => 28, 'image' => 'https://images.unsplash.com/photo-1675306408031-a9aad9f23308?w=400&h=400&fit=crop&auto=format', 'category_id' => $moulu->id, 'featured' => true],
            ['name' => 'Capsules Intenso ×10', 'description' => 'Nespresso-compatible capsules, intense roast with dark chocolate notes', 'price' => 9.90, 'stock' => 65, 'image' => 'https://images.unsplash.com/photo-1513530176992-0cf39c4cbed4?w=400&h=400&fit=crop&auto=format', 'category_id' => $capsules->id, 'featured' => false],
            ['name' => 'Robusta Cameroun', 'description' => 'Bold Cameroonian Robusta with earthy, nutty character', 'price' => 16.50, 'stock' => 19, 'image' => 'https://images.unsplash.com/photo-1580933073521-dc49ac0d4e6a?w=400&h=400&fit=crop&auto=format', 'category_id' => $grains->id, 'featured' => false],
            ['name' => 'Tasse Signature Dorée', 'description' => 'Hand-crafted ceramic cup with golden rim, 250ml capacity', 'price' => 22.00, 'stock' => 15, 'image' => 'https://images.unsplash.com/photo-1616241673111-508b4662c707?w=400&h=400&fit=crop&auto=format', 'category_id' => $tasses->id, 'featured' => true],
            ['name' => 'Thermos Premium 500ml', 'description' => 'Double-wall stainless steel thermos, keeps hot for 12 hours', 'price' => 35.00, 'stock' => 8, 'image' => 'https://images.unsplash.com/photo-1606486544554-164d98da4889?w=400&h=400&fit=crop&auto=format', 'category_id' => $thermos->id, 'featured' => false],
            ['name' => 'Mug Artisan Noir', 'description' => 'Matte black ceramic mug with embossed coffee leaf design, 350ml', 'price' => 18.00, 'stock' => 22, 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=400&h=400&fit=crop&auto=format', 'category_id' => $mugs->id, 'featured' => false],
            ['name' => 'Mug XL Confort', 'description' => 'Oversized 500ml mug for long morning sessions, dishwasher safe', 'price' => 20.00, 'stock' => 11, 'image' => 'https://images.unsplash.com/photo-1643946404043-178456b0e3f8?w=400&h=400&fit=crop&auto=format', 'category_id' => $mugs->id, 'featured' => false],
            ['name' => 'Machine Espresso Pro', 'description' => 'Semi-automatic espresso machine with 15-bar pressure pump', 'price' => 249.00, 'stock' => 5, 'image' => 'https://images.unsplash.com/photo-1583165278997-0250ea5d72e2?w=400&h=400&fit=crop&auto=format', 'category_id' => $machines->id, 'featured' => true],
            ['name' => 'Moulin à Café Conique', 'description' => 'Burr grinder with 18 grind settings for perfect consistency', 'price' => 89.00, 'stock' => 7, 'image' => 'https://images.unsplash.com/photo-1432107294469-414527cb5c65?w=400&h=400&fit=crop&auto=format', 'category_id' => $moulins->id, 'featured' => false],
        ];

        foreach ($productData as $data) {
            Product::create($data);
        }

        // ─── Menu Categories ───
        $hot = MenuCategory::create(['name' => 'Boissons Chaudes', 'description' => 'Cafés et thés chauds', 'slug' => 'hot']);
        $cold = MenuCategory::create(['name' => 'Boissons Froides', 'description' => 'Cafés glacés et jus', 'slug' => 'cold']);
        $desserts = MenuCategory::create(['name' => 'Desserts', 'description' => 'Pâtisseries et douceurs', 'slug' => 'desserts']);

        // ─── Menu Items ───
        $menuData = [
            ['name' => 'Espresso', 'description' => 'Intense concentrated coffee, full-bodied with golden crema', 'price' => 2.50, 'image' => 'https://images.unsplash.com/photo-1545731939-9c302d5d27ed?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => true],
            ['name' => 'Cappuccino', 'description' => 'Velvety espresso topped with silky steamed milk foam', 'price' => 4.00, 'image' => 'https://images.unsplash.com/photo-1600056781444-55f3b64235e3?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => true],
            ['name' => 'Café Latte', 'description' => 'Smooth espresso with perfectly steamed milk and light foam', 'price' => 4.50, 'image' => 'https://images.unsplash.com/photo-1489866492941-15d60bdaa7e0?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => true],
            ['name' => 'Thé Vert', 'description' => 'Delicate green tea with floral notes, served hot', 'price' => 3.00, 'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => false],
            ['name' => 'Americano', 'description' => 'Bold espresso diluted with hot water for a smooth finish', 'price' => 3.50, 'image' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => false],
            ['name' => 'Macchiato', 'description' => 'Espresso marked with a dollop of steamed milk foam', 'price' => 3.00, 'image' => 'https://images.unsplash.com/photo-1485808191679-5f86510bd9d4?w=400&h=400&fit=crop&auto=format', 'category_id' => $hot->id, 'popular' => false],
            ['name' => 'Iced Coffee', 'description' => 'Cold brewed coffee over ice with a hint of vanilla', 'price' => 4.50, 'image' => 'https://images.unsplash.com/photo-1462917882517-e150b2a73bc5?w=400&h=400&fit=crop&auto=format', 'category_id' => $cold->id, 'popular' => true],
            ['name' => "Jus d'Orange", 'description' => 'Freshly squeezed orange juice, vibrant and refreshing', 'price' => 3.50, 'image' => 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=400&h=400&fit=crop&auto=format', 'category_id' => $cold->id, 'popular' => false],
            ['name' => 'Smoothie Tropical', 'description' => 'Mango, pineapple, and coconut blended to perfection', 'price' => 5.00, 'image' => 'https://images.unsplash.com/photo-1546173159-315724a31696?w=400&h=400&fit=crop&auto=format', 'category_id' => $cold->id, 'popular' => false],
            ['name' => 'Cold Brew', 'description' => 'Slow-steeped for 12 hours, silky smooth coffee concentrate', 'price' => 5.00, 'image' => 'https://images.unsplash.com/photo-1517959105821-eaf2591984ca?w=400&h=400&fit=crop&auto=format', 'category_id' => $cold->id, 'popular' => true],
            ['name' => 'Croissant', 'description' => 'Buttery, flaky, golden-baked with pure French butter', 'price' => 3.00, 'image' => 'https://images.unsplash.com/photo-1565252556328-92ee4a9a0983?w=400&h=400&fit=crop&auto=format', 'category_id' => $desserts->id, 'popular' => true],
            ['name' => 'Cheesecake', 'description' => 'New York-style cheesecake with berry compote', 'price' => 5.50, 'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400&h=400&fit=crop&auto=format', 'category_id' => $desserts->id, 'popular' => false],
            ['name' => 'Cookies', 'description' => 'Double chocolate chip cookies, warm from the oven', 'price' => 2.50, 'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&h=400&fit=crop&auto=format', 'category_id' => $desserts->id, 'popular' => false],
        ];

        foreach ($menuData as $data) {
            MenuItem::create($data);
        }

        // ─── Gallery Images ───
        $galleryData = [
            ['url' => 'https://images.unsplash.com/photo-1511081692775-05d0f180a065?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Café interior with warm lighting', 'category' => 'Intérieur', 'sort_order' => 1],
            ['url' => 'https://images.unsplash.com/photo-1521017432531-fbd92d768814?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Guests enjoying coffee', 'category' => 'Intérieur', 'sort_order' => 2],
            ['url' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Cozy coffee shop corner', 'category' => 'Intérieur', 'sort_order' => 3],
            ['url' => 'https://images.unsplash.com/photo-1565252556328-92ee4a9a0983?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Croissant and coffee', 'category' => 'Produits', 'sort_order' => 4],
            ['url' => 'https://images.unsplash.com/photo-1489866492941-15d60bdaa7e0?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Latte art', 'category' => 'Produits', 'sort_order' => 5],
            ['url' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Coffee beans', 'category' => 'Produits', 'sort_order' => 6],
            ['url' => 'https://images.unsplash.com/photo-1600056781444-55f3b64235e3?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Cappuccino art', 'category' => 'Produits', 'sort_order' => 7],
            ['url' => 'https://images.unsplash.com/photo-1583165278997-0250ea5d72e2?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Espresso machine', 'category' => 'Équipements', 'sort_order' => 8],
            ['url' => 'https://images.unsplash.com/photo-1566939937483-6eabe6f79e15?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Coffee bar setup', 'category' => 'Terrasse', 'sort_order' => 9],
            ['url' => 'https://images.unsplash.com/photo-1551266681-ba5f0b95e2e5?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Barista at work', 'category' => 'Événements', 'sort_order' => 10],
            ['url' => 'https://images.unsplash.com/photo-1572231086568-6984943e6629?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Coffee culture', 'category' => 'Événements', 'sort_order' => 11],
            ['url' => 'https://images.unsplash.com/photo-1685036095128-1ed4fde03910?w=600&h=600&fit=crop&auto=format', 'alt_text' => 'Latte swirl', 'category' => 'Produits', 'sort_order' => 12],
        ];

        foreach ($galleryData as $data) {
            GalleryImage::create($data);
        }

        // ─── Cafe Info ───
        $cafe = CafeInfo::create([
            'name' => 'BrewCasa',
            'description' => 'Votre refuge artisanal au cœur de la ville',
            'address' => '12 Rue des Caféiers, Alger Centre',
            'phone' => '+213 23 45 67 89',
            'email' => 'bonjour@brewcasa.dz',
        ]);

        // ─── Social Media ───
        SocialMedia::create(['cafe_info_id' => $cafe->id, 'platform' => 'Facebook', 'url' => '#']);
        SocialMedia::create(['cafe_info_id' => $cafe->id, 'platform' => 'Instagram', 'url' => '#']);
        SocialMedia::create(['cafe_info_id' => $cafe->id, 'platform' => 'TikTok', 'url' => '#']);
        SocialMedia::create(['cafe_info_id' => $cafe->id, 'platform' => 'WhatsApp', 'url' => '#']);

        // ─── Opening Hours ───
        $hoursData = [
            ['day_of_week' => 0, 'open_time' => '07:00', 'close_time' => '21:00'],
            ['day_of_week' => 1, 'open_time' => '07:00', 'close_time' => '21:00'],
            ['day_of_week' => 2, 'open_time' => '07:00', 'close_time' => '21:00'],
            ['day_of_week' => 3, 'open_time' => '07:00', 'close_time' => '21:00'],
            ['day_of_week' => 4, 'open_time' => '07:00', 'close_time' => '22:00'],
            ['day_of_week' => 5, 'open_time' => '08:00', 'close_time' => '22:00'],
            ['day_of_week' => 6, 'open_time' => '09:00', 'close_time' => '20:00'],
        ];

        foreach ($hoursData as $data) {
            OpeningHour::create(array_merge(['cafe_info_id' => $cafe->id], $data));
        }

        // ─── Orders (from initialOrders) ───
        $products = Product::all();

        $order1 = Order::create([
            'client_name' => 'Amira Benali',
            'client_phone' => '+213 555 123 456',
            'delivery_address' => '12 Rue des Jasmins, Alger',
            'total_amount' => 58.80,
            'status' => 'delivered',
            'notes' => null,
            'created_at' => now()->subDays(4),
        ]);
        $order1->items()->createMany([
            ['product_id' => $products[0]->id, 'quantity' => 2, 'price' => $products[0]->price],
            ['product_id' => $products[4]->id, 'quantity' => 1, 'price' => $products[4]->price],
        ]);

        $order2 = Order::create([
            'client_name' => 'Karim Hadj',
            'client_phone' => '+213 555 789 012',
            'delivery_address' => '5 Avenue Mohamed V, Oran',
            'total_amount' => 249.00,
            'status' => 'confirmed',
            'notes' => null,
            'created_at' => now()->subDays(3),
        ]);
        $order2->items()->createMany([
            ['product_id' => $products[8]->id, 'quantity' => 1, 'price' => $products[8]->price],
        ]);

        $order3 = Order::create([
            'client_name' => 'Fatima Zohra',
            'client_phone' => '+213 555 345 678',
            'delivery_address' => '88 Bd Zighoud Youcef, Constantine',
            'total_amount' => 79.50,
            'status' => 'pending',
            'notes' => null,
            'created_at' => now()->subDays(2),
        ]);
        $order3->items()->createMany([
            ['product_id' => $products[1]->id, 'quantity' => 3, 'price' => $products[1]->price],
            ['product_id' => $products[6]->id, 'quantity' => 2, 'price' => $products[6]->price],
        ]);

        $order4 = Order::create([
            'client_name' => 'Youcef Tahar',
            'client_phone' => '+213 555 901 234',
            'delivery_address' => '3 Rue de la Paix, Annaba',
            'total_amount' => 66.00,
            'status' => 'pending',
            'notes' => null,
            'created_at' => now()->subDay(),
        ]);
        $order4->items()->createMany([
            ['product_id' => $products[2]->id, 'quantity' => 5, 'price' => $products[2]->price],
            ['product_id' => $products[3]->id, 'quantity' => 1, 'price' => $products[3]->price],
        ]);

        $order5 = Order::create([
            'client_name' => 'Nadia Saïd',
            'client_phone' => '+213 555 567 890',
            'delivery_address' => '21 Cité Universitaire, Tizi Ouzou',
            'total_amount' => 124.00,
            'status' => 'cancelled',
            'notes' => null,
            'created_at' => now()->subDays(5),
        ]);
        $order5->items()->createMany([
            ['product_id' => $products[9]->id, 'quantity' => 1, 'price' => $products[9]->price],
            ['product_id' => $products[5]->id, 'quantity' => 1, 'price' => $products[5]->price],
        ]);
    }
}
