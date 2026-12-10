<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    private const SIZES = [
        'boots' => ['39', '40', '41', '42', '43', '44', '45'],
        'apparel' => ['S', 'M', 'L', 'XL', 'XXL'],
        'gloves' => ['7', '8', '9', '10'],
        'ball' => ['3', '4', '5'],
        'ball5' => ['5'],
        'socks' => ['S', 'M', 'L'],
    ];

    public function run(): void
    {
        $categories = collect([
            ['Football Boots', 'football-boots', 'BOOT FIT, MATCH READY', 'Boots for match days, training sessions and every playing surface: firm ground, artificial grass and indoor courts.', 'categories/football-boots.png'],
            ['Jerseys', 'jerseys', 'WEAR YOUR COLORS', 'Home, away and training shirts for the national team and the clubs you love.', 'categories/jerseys.jpg'],
            ['Footballs', 'footballs', 'MADE FOR EVERY TOUCH', 'Match balls, training balls and futsal balls in every size.', 'categories/footballs.png'],
            ['Goalkeeper Gear', 'goalkeeper-gear', 'OWN YOUR BOX', 'Gloves, padded kit and protection built for keepers.', 'categories/goalkeeper-gear.png'],
            ['Training Gear', 'training-gear', 'PUT IN THE WORK', 'Apparel and drills equipment to sharpen speed, agility and touch.', 'categories/training-gear.png'],
            ['Accessories', 'accessories', 'THE FINISHING TOUCH', 'Socks, shin guards, bags and everything else for match day.', 'categories/accessories.png'],
            ['Equipment', 'equipment', 'READY FOR KICKOFF', 'Goals, nets, pumps and team kit for coaches and clubs.', 'categories/equipment.png'],
        ])->mapWithKeys(fn ($c, $i) => [$c[1] => Category::create([
            'name' => $c[0], 'slug' => $c[1], 'tagline' => $c[2], 'description' => $c[3],
            'image' => 'images/'.$c[4], 'sort_order' => $i + 1,
        ])]);

        $brands = collect(['Nike', 'adidas', 'PUMA', 'Mizuno', 'Khmer Spot'])
            ->mapWithKeys(fn ($b) => [$b => Brand::create(['name' => $b, 'slug' => Str::slug($b)])]);

        $teams = collect([
            ['Cambodia', 'national', 'cambodia'], ['Argentina', 'national', 'argentina'], ['France', 'national', 'france'],
            ['Brazil', 'national', 'brazil'], ['England', 'national', 'england'], ['Spain', 'national', 'spain'],
            ['Japan', 'national', 'japan'], ['Senegal', 'national', 'senegal'], ['Morocco', 'national', 'morocco'],
            ['United States', 'national', 'united-states'], ['Italy', 'national', 'italy'],
            ['Real Madrid', 'club', 'real-madrid'], ['Barcelona', 'club', 'barcelona'], ['Manchester United', 'club', 'manchester-united'],
            ['Liverpool', 'club', 'liverpool'], ['Phnom Penh Crown FC', 'club', 'phnom-penh-crown'], ['Visakha FC', 'club', 'visakha'],
            ['Boeung Ket FC', 'club', 'boeung-ket'], ['PKR Svay Rieng', 'club', 'pkr-svay-rieng'],
        ])->mapWithKeys(fn ($t, $i) => [$t[0] => Team::create([
            'name' => $t[0], 'slug' => Str::slug($t[0]), 'type' => $t[1], 'logo' => 'images/teams/'.$t[2].'.png', 'sort_order' => $i,
        ])]);

        // name, category, brand, team, kicker, price, compare_at, image, sizes, featured, new, stock, sold
        $rows = [
            ['Cambodia Home Jersey', 'jerseys', 'Khmer Spot', 'Cambodia', 'National team / Home', 29.99, null, 'cambodia-home-jersey.jpg', 'apparel', true, false, 60, 128],
            ['Cambodia Away Jersey', 'jerseys', 'Khmer Spot', 'Cambodia', 'National team / Away', 29.99, 34.99, 'cambodia-away-jersey.png', 'apparel', true, false, 45, 72],
            ['Cambodia Third Jersey', 'jerseys', 'Khmer Spot', 'Cambodia', 'National team / 2026', 34.99, null, 'cambodia-third-jersey.png', 'apparel', false, true, 40, 12],
            ['Pro Match Football', 'footballs', 'adidas', null, 'Match ball / Size 5', 34.99, null, 'pro-match-football.png', 'ball5', true, false, 80, 86],
            ['Velocity FG Boots', 'football-boots', 'Nike', null, 'Firm ground / Unisex', 79.99, 89.99, 'velocity-fg-boots.png', 'boots', true, false, 25, 94],
            ['Elite Goalkeeper Gloves', 'goalkeeper-gear', 'adidas', null, 'Match fit / Adult', 39.99, null, 'elite-goalkeeper-gloves.png', 'gloves', true, false, 30, 53],
            ['Training Track Jacket', 'training-gear', 'PUMA', null, 'Lightweight / Black', 54.99, 64.99, 'training-track-jacket.png', 'apparel', true, false, 22, 41],
            ['Control Indoor Boots', 'football-boots', 'PUMA', null, 'Indoor court / Unisex', 64.99, null, 'control-indoor-boots.png', 'boots', false, true, 18, 8],
            ['Street Skills Ball', 'footballs', 'Nike', null, 'Training ball / Size 5', 24.99, null, 'street-skills-ball.png', 'ball', false, true, 70, 16],
            ['Core Training Shorts', 'training-gear', 'Khmer Spot', null, 'Performance / Adult', 19.99, null, 'core-training-shorts.png', 'apparel', false, true, 55, 6],
            ['Match Day Backpack', 'accessories', 'Khmer Spot', null, 'Team edition / 24L', 39.99, null, 'match-day-backpack.png', null, false, true, 20, 10],
            ['Grip Crew Socks', 'accessories', 'Nike', null, 'Performance / 3 pack', 14.99, null, 'grip-crew-socks.png', 'socks', false, true, 90, 5],

            ['Phantom Strike FG Boot', 'football-boots', 'Nike', null, 'Firm ground / Speed', 84.00, null, null, 'boots', false, false, 14, 33],
            ['Copa Classic Leather Boot', 'football-boots', 'adidas', null, 'Firm ground / Leather', 92.00, null, null, 'boots', true, false, 9, 40],
            ['Future Play AG Boot', 'football-boots', 'PUMA', null, 'Artificial grass / Agility', 76.00, 95.00, null, 'boots', false, false, 12, 21],
            ['Morelia Indoor Control', 'football-boots', 'Mizuno', null, 'Indoor / Touch', 68.00, null, null, 'boots', false, false, 4, 11],
            ['Speed Pro FG Boot', 'football-boots', 'adidas', null, 'Firm ground / Elite', 99.00, null, null, 'boots', false, true, 7, 18],

            ['Madrid White Home Shirt', 'jerseys', 'adidas', 'Real Madrid', 'Club / Home', 48.00, null, null, 'apparel', false, false, 30, 44],
            ['Barcelona Match Jersey', 'jerseys', 'Nike', 'Barcelona', 'Club / Home', 46.00, null, null, 'apparel', false, false, 28, 39],
            ['Liverpool Away Shirt', 'jerseys', 'Nike', 'Liverpool', 'Club / Away', 44.00, 52.00, null, 'apparel', false, false, 16, 25],
            ['Manchester United Home Shirt', 'jerseys', 'adidas', 'Manchester United', 'Club / Home', 46.00, null, null, 'apparel', false, false, 20, 31],
            ['Boeung Ket 2026/27 Home Jersey', 'jerseys', 'Khmer Spot', 'Boeung Ket FC', 'Cambodian Premier League / Home', 24.99, null, null, 'apparel', false, true, 35, 9],
            ['Phnom Penh Crown Home Jersey', 'jerseys', 'Khmer Spot', 'Phnom Penh Crown FC', 'Cambodian Premier League / Home', 24.99, null, null, 'apparel', false, false, 30, 14],
            ['Visakha FC Home Jersey', 'jerseys', 'Khmer Spot', 'Visakha FC', 'Cambodian Premier League / Home', 24.99, null, null, 'apparel', false, false, 26, 7],
            ['PKR Svay Rieng Home Jersey', 'jerseys', 'Khmer Spot', 'PKR Svay Rieng', 'Cambodian Premier League / Home', 24.99, null, null, 'apparel', false, false, 24, 6],
            ['Argentina Home Shirt', 'jerseys', 'adidas', 'Argentina', 'National team / Home', 49.00, null, null, 'apparel', false, false, 18, 27],
            ['Brazil Home Shirt', 'jerseys', 'Nike', 'Brazil', 'National team / Home', 49.00, 59.00, null, 'apparel', false, false, 15, 22],
            ['Japan Home Shirt', 'jerseys', 'adidas', 'Japan', 'National team / Home', 47.00, null, null, 'apparel', false, false, 12, 10],
            ['Cambodia Training Top', 'jerseys', 'PUMA', 'Cambodia', 'National team / Training', 29.00, null, null, 'apparel', false, false, 40, 19],

            ['Flight Match Ball', 'footballs', 'Nike', null, 'Match ball / FIFA quality', 38.00, null, null, 'ball5', false, false, 35, 29],
            ['League Training Ball', 'footballs', 'adidas', null, 'Training ball / Durable', 24.00, null, null, 'ball', false, false, 50, 24],
            ['Sala Futsal Ball', 'footballs', 'PUMA', null, 'Futsal / Low bounce', 29.00, null, null, null, false, false, 22, 12],
            ['Junior Control Ball', 'footballs', 'adidas', null, 'Kids / Size 3–4', 17.00, 21.00, null, 'ball', false, false, 40, 15],

            ['Predator Grip Gloves', 'goalkeeper-gear', 'adidas', null, 'Match / Negative cut', 42.00, null, null, 'gloves', false, false, 16, 20],
            ['Match Ready Goalkeeper Shirt', 'goalkeeper-gear', 'Nike', null, 'Padded / Long sleeve', 36.00, null, null, 'apparel', false, false, 14, 9],
            ['Keeper Padded Shorts', 'goalkeeper-gear', 'PUMA', null, 'Hip protection', 31.00, null, null, 'apparel', false, false, 12, 6],
            ['Finger Support Gloves', 'goalkeeper-gear', 'Nike', null, 'Training / Finger saves', 28.00, 35.00, null, 'gloves', false, false, 3, 13],
            ['Elbow and Knee Guard Set', 'goalkeeper-gear', 'adidas', null, 'Protection / Adult', 22.00, null, null, null, false, false, 20, 4],

            ['Training Cone Set', 'training-gear', 'Nike', null, '20 cones / Carry bag', 16.00, null, null, null, false, false, 45, 17],
            ['Speed Agility Ladder', 'training-gear', 'adidas', null, '6 m / Adjustable rungs', 28.00, null, null, null, false, false, 25, 14],
            ['Quick-Step Hurdles', 'training-gear', 'PUMA', null, 'Set of 6', 34.00, 42.00, null, null, false, false, 10, 8],
            ['Solo Rebound Training Net', 'training-gear', 'Nike', null, 'Rebounder / Foldable', 55.00, null, null, null, false, false, 6, 5],
            ['Flat Marker Disc Pack', 'training-gear', 'adidas', null, '10 discs / Non-slip', 12.00, null, null, null, false, false, 60, 11],

            ['Match Crew Football Socks', 'accessories', 'Nike', null, 'Cushioned / 1 pair', 12.00, null, null, 'socks', false, false, 80, 30],
            ['Lightweight Shin Guards', 'accessories', 'adidas', null, 'Slip-in / Adult', 18.00, null, null, 'socks', false, false, 50, 26],
            ['Training Duffel Bag', 'accessories', 'PUMA', null, '45 L / Boot pocket', 39.00, 48.00, null, null, false, false, 15, 9],
            ['Pitchside Water Bottle', 'accessories', 'Nike', null, '750 ml / BPA free', 9.00, null, null, null, false, false, 100, 21],
            ['Grip Sports Tape Roll', 'accessories', 'adidas', null, '3.8 cm × 10 m', 7.00, null, null, null, false, false, 0, 18],

            ['Pop-Up Training Goals', 'equipment', 'Nike', null, 'Pair / 1.2 m', 68.00, null, null, null, false, false, 8, 6],
            ['Replacement Goal Net', 'equipment', 'adidas', null, '7-a-side / Weatherproof', 32.00, null, null, null, false, false, 12, 3],
            ['Double-Action Ball Pump', 'equipment', 'PUMA', null, 'Includes 2 needles', 14.00, null, null, null, false, false, 40, 19],
            ['Reversible Team Bib Set', 'equipment', 'Nike', null, '10 bibs / 2 colours', 45.00, 55.00, null, null, false, false, 18, 7],
            ['Match Preparation Kit', 'equipment', 'adidas', null, 'Coach bundle', 88.00, null, null, null, false, true, 5, 2],
        ];

        $copy = [
            'football-boots' => 'Engineered for quick cuts and clean strikes, with a supportive heel, a responsive soleplate and an upper that moulds to your foot after a few sessions.',
            'jerseys' => 'Breathable, quick-dry fabric keeps you cool in Cambodian heat, with an athletic fit, ribbed collar and heat-applied badge. Wear it on the pitch or in the stands.',
            'footballs' => 'Thermally bonded panels give a consistent flight and true bounce, while the textured casing improves grip and control in wet or dry conditions.',
            'goalkeeper-gear' => 'Built for keepers who want confidence on every dive: grippy contact zones, strategic padding and a secure, comfortable fit.',
            'training-gear' => 'Designed for repeat sessions: durable, easy to pack and ready for drills that sharpen your speed, agility and touch.',
            'accessories' => 'The small things that make a big difference on match day. Durable, comfortable and made to last a full season.',
            'equipment' => 'Club-grade equipment for coaches, academies and weekend teams. Quick to set up, tough enough for daily use.',
        ];

        $products = collect($rows)->map(function ($r, $i) use ($categories, $brands, $teams, $copy) {
            [$name, $cat, $brand, $team, $kicker, $price, $compare, $image, $sizes, $featured, $new, $stock, $sold] = $r;

            $product = Product::create([
                'category_id' => $categories[$cat]->id,
                'brand_id' => $brands[$brand]->id,
                'team_id' => $team ? $teams[$team]->id : null,
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'KS-'.strtoupper(substr(Str::slug($cat, ''), 0, 3)).'-'.str_pad((string) ($i + 101), 4, '0', STR_PAD_LEFT),
                'kicker' => $kicker,
                'description' => $copy[$cat],
                'price' => $price,
                'compare_at_price' => $compare,
                'stock' => $stock,
                'specs' => array_filter([
                    'Brand' => $brand,
                    'Team' => $team,
                    'Category' => $categories[$cat]->name,
                    'Care' => in_array($cat, ['jerseys', 'training-gear', 'goalkeeper-gear'], true) ? 'Machine wash cold, hang dry' : null,
                ]),
                'image' => $image ? 'images/products/'.$image : null,
                'is_active' => true,
                'is_featured' => $featured,
                'is_new' => $new,
                'sold_count' => $sold,
            ]);
            $product->forceFill(['created_at' => now()->subDays($new ? random_int(1, 10) : random_int(20, 200))])->save();

            if ($sizes) {
                $list = self::SIZES[$sizes];
                foreach ($list as $j => $size) {
                    // Spread stock over sizes, middle sizes get the most.
                    $share = intdiv($stock, count($list)) + ($j < $stock % count($list) ? 1 : 0);
                    $product->variants()->create(['size' => $size, 'stock' => $share, 'sort_order' => $j]);
                }
            }
            if ($image) {
                $product->images()->create(['path' => 'images/products/'.$image, 'sort_order' => 0]);
            }
            // A second "on the pitch" photo for the national team kits (gallery + hover demo).
            if ($team === 'Cambodia' && $image) {
                $product->images()->create(['path' => 'images/banners/cambodia-team.png', 'sort_order' => 1]);
            }

            return $product->load('variants');
        });

        self::seedBanners();

        Coupon::create(['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'min_subtotal' => 0, 'is_active' => true]);
        Coupon::create(['code' => 'GOAL5', 'type' => 'fixed', 'value' => 5, 'min_subtotal' => 40, 'is_active' => true]);
        Coupon::create(['code' => 'KICKOFF20', 'type' => 'percent', 'value' => 20, 'min_subtotal' => 100, 'max_uses' => 100, 'expires_at' => now()->addMonths(3), 'is_active' => true]);

        $this->seedReviews($products);
        $this->seedOrders($products);
    }

    public static function seedBanners(): void
    {
        $banners = [
            ['Home of Cambodian football', 'Wear the Kouprey with pride', 'The new Cambodia national team jerseys are here. Home, away and third kits in every size.', 'Shop Cambodia', '/team/cambodia', 'images/banners/cambodia-team.png'],
            ['Club collection', 'Your club. Your colours.', 'Shirts and supporter gear from Barcelona, Real Madrid, Liverpool and more.', 'Shop jerseys', '/category/jerseys', 'images/banners/barcelona.png'],
            ['Cambodian Premier League', 'Back the local heroes', 'Official-style kits from Boeung Ket, Phnom Penh Crown, Visakha and Svay Rieng.', 'Shop local clubs', '/team/boeung-ket-fc', 'images/banners/boeung-ket.png'],
        ];
        foreach ($banners as $i => [$eyebrow, $title, $subtitle, $button, $link, $image]) {
            Banner::create([
                'eyebrow' => $eyebrow, 'title' => $title, 'subtitle' => $subtitle, 'button_text' => $button,
                'link' => $link, 'image' => $image, 'theme' => 'dark', 'sort_order' => $i, 'is_active' => true,
            ]);
        }
    }

    private function seedReviews($products): void
    {
        $authors = ['Sokha P.', 'Dara K.', 'Vannak S.', 'Sreymom C.', 'Rithy T.', 'Bopha L.', 'Chenda M.', 'Visal R.', 'Kimsan H.', 'Narith O.'];
        $texts = [
            [5, 'Exactly what I wanted', 'The quality is great and it fits true to size. Delivery to Phnom Penh took one day. Ready for the next match!'],
            [5, 'Love it', 'Looks even better in person. Comfortable for a full 90 minutes in the heat.'],
            [4, 'Very good', 'Solid quality for the price. Took one session to break in but now it is perfect.'],
            [5, 'Fast delivery', 'Ordered on Monday, arrived Tuesday. Packaging was neat and the product is authentic.'],
            [4, 'Happy with it', 'Good value. I would size up if you are between sizes.'],
            [3, 'Okay', 'Decent, but the colour is slightly different from the photo. Still happy overall.'],
        ];

        foreach ($products as $product) {
            $count = $product->is_featured ? random_int(3, 6) : random_int(0, 3);
            foreach (collect($authors)->shuffle()->take($count) as $author) {
                [$rating, $title, $body] = $texts[array_rand($texts)];
                Review::create([
                    'product_id' => $product->id,
                    'author_name' => $author,
                    'rating' => $rating,
                    'title' => $title,
                    'body' => $body,
                ])->forceFill(['created_at' => now()->subDays(random_int(1, 90))])->save();
            }
        }
    }

    private function seedOrders($products): void
    {
        $customer = User::where('email', 'customer@spotshop.test')->first();
        $names = ['Sokha Pich', 'Dara Kim', 'Vannak Sok', 'Sreymom Chan', 'Rithy Tep', 'Bopha Lim'];
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'delivered', 'delivered', 'cancelled'];
        $inStock = $products->where('stock', '>', 0)->values();

        for ($i = 0; $i < 24; $i++) {
            $isCustomer = $i % 4 === 0 && $customer;
            $name = $isCustomer ? $customer->name : $names[array_rand($names)];
            $items = $inStock->random(random_int(1, 3));
            $subtotal = 0;
            $lines = [];
            foreach ($items as $p) {
                $qty = random_int(1, 2);
                $subtotal += $p->price * $qty;
                $lines[] = [
                    'product_id' => $p->id, 'product_name' => $p->name, 'product_image' => $p->image ?: $p->category->image,
                    'size' => $p->variants->isNotEmpty() ? $p->variants->random()->size : null,
                    'price' => $p->price, 'quantity' => $qty, 'line_total' => $p->price * $qty,
                ];
            }
            $zone = $i % 3 ? 'phnom-penh' : 'province';
            $shipping = Order::shippingFor($zone, $subtotal);
            $status = $statuses[array_rand($statuses)];
            $created = now()->subDays(random_int(0, 13))->subMinutes(random_int(0, 600));

            $order = Order::create([
                'number' => 'KS-'.$created->format('ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $isCustomer ? $customer->id : null,
                'status' => $status,
                'payment_method' => $i % 2 ? 'cod' : 'aba',
                'payment_status' => in_array($status, ['delivered', 'shipped'], true) ? 'paid' : 'unpaid',
                'customer_name' => $name,
                'customer_email' => $isCustomer ? $customer->email : Str::slug($name, '.').'@example.com',
                'customer_phone' => '012 '.random_int(100, 999).' '.random_int(100, 999),
                'shipping_address' => 'No. '.random_int(1, 300).', Street '.random_int(100, 600),
                'shipping_city' => $zone === 'phnom-penh' ? 'Phnom Penh' : collect(['Siem Reap', 'Battambang', 'Kampot', 'Sihanoukville'])->random(),
                'shipping_zone' => $zone,
                'subtotal' => $subtotal,
                'discount' => 0,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
            ]);
            $order->items()->createMany($lines);
            $order->forceFill(['created_at' => $created, 'updated_at' => $created])->save();
        }
    }
}
