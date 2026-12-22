<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Branch;
use App\Models\Category;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\Restaurant;
use App\Models\RestaurantArea;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DesignTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::first();

        $restaurant = Restaurant::firstOrCreate(
            ['slug' => 'the-stove-club'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'The Stove Club',
                'domain' => '127.0.0.1',
                'owner_id' => $owner?->id,
                'email' => 'admin@thestoveclub.com.pk',
                'phone' => '03118135074',
                'address' => 'Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi',
                'timezone' => 'Asia/Karachi',
                'currency' => 'PKR',
                'country_code' => 'PK',
                'facebook_social_link' => 'https://facebook.com/thestoveclubofficial',
                'instagram_social_link' => 'https://instagram.com/thestoveclub',
                'business_hours' => '7:00 PM - 2:00 AM',
                'opening_time' => '19:00:00',
                'closing_time' => '02:00:00',
                'status' => 'active',
                'is_closed' => 0,
            ]
        );

        // Ensure a Restaurant Admin user exists for /login -> /dashboard/restaurant
        $resRole = Role::firstOrCreate(['name' => 'Restaurant'], ['guard_name' => 'web', 'condition_dashboards' => 2]);
        $resAdmin = User::firstOrCreate(
            ['email' => 'admin@thestoveclub.com.pk'],
            [
                'name' => 'Esharib Malik',
                'password' => Hash::make('password'),
                'status' => 'active',
                'restaurant_id' => $restaurant->id,
            ]
        );
        if (! $resAdmin->restaurant_id) {
            $resAdmin->update(['restaurant_id' => $restaurant->id]);
        }
        if (! $resAdmin->hasRole('Restaurant')) {
            $resAdmin->assignRole($resRole);
        }

        // City & Areas
        $city = City::firstOrCreate(
            ['restaurant_id' => $restaurant->id, 'name' => 'Karachi'],
            ['country_code' => 'PK', 'status' => 1]
        );

        $areaFees = [
            ['name' => 'Gulshan-e-Iqbal Block 6', 'fee' => 150, 'duration' => '25-35 mins'],
            ['name' => 'Gulshan-e-Iqbal Block 13-D', 'fee' => 200, 'duration' => '30-40 mins'],
            ['name' => 'Gulistan-e-Jauhar', 'fee' => 250, 'duration' => '35-45 mins'],
            ['name' => 'Bahadurabad', 'fee' => 250, 'duration' => '35-45 mins'],
            ['name' => 'PECHS', 'fee' => 300, 'duration' => '40-50 mins'],
            ['name' => 'Clifton', 'fee' => 350, 'duration' => '45-60 mins'],
            ['name' => 'DHA', 'fee' => 350, 'duration' => '45-60 mins'],
            ['name' => 'North Nazimabad', 'fee' => 300, 'duration' => '40-50 mins'],
        ];

        $areaIds = [];
        foreach ($areaFees as $a) {
            $area = Area::firstOrCreate([
                'city_id' => $city->id,
                'restaurant_id' => $restaurant->id,
                'name' => $a['name'],
            ]);
            $areaIds[] = $area->id;

            RestaurantArea::firstOrCreate(
                ['restaurant_id' => $restaurant->id, 'area_id' => $area->id],
                ['delivery_fee' => $a['fee'], 'duration' => $a['duration']]
            );
        }

        // Branch
        $branch = Branch::firstOrCreate(
            ['restaurant_id' => $restaurant->id, 'name' => 'Gulshan-e-Iqbal Block 6 (Main Branch)'],
            [
                'city_id' => $city->id,
                'area_id' => json_encode($areaIds),
                'location' => 'Shop No-16, Block 6, Near Ibn-e-Sina Hospital, Gulshan-e-Iqbal, Karachi',
                'phone' => '03118135074',
                'paper_width' => '80mm',
                'printer_name' => 'POS-80',
            ]
        );

        // Categories & Products from design-templates/the-stove-club/pages/menu/index.html
        $menu = [
            'Appetizer' => [
                ['Dynamite Chicken', 800, 'Crispy chicken bites tossed in a fiery dynamite sauce.', null],
                ['Dynamite Fries', 450, 'Golden fries loaded with dynamite sauce and jalapenos.', null],
                ['Plain Fries', 350, 'Classic salted fries, crisp outside and soft inside.', null],
                ['Crispy Wings', 550, 'Crunchy fried wings served with a house dip.', null],
            ],
            'Stove Speciality' => [
                ['Balochi Boti', 800, 'Char-grilled boti in a Balochi-style spice rub.', null],
                ['Brain Masala', 1300, 'A rich, traditional masala cooked to order.', null],
                ['Classic Platter', 2150, 'Kababs, boti and tikka on one sharing tray.', null],
                ['Pathaka Platter', 2200, 'The louder platter — extra heat, extra grill.', null],
                ['Paneer Reshmi Handi', 1900, 'Silky reshmi handi with cottage cheese and cream.', null],
                ['Shahi Handi', 1900, 'A royal, slow-simmered handi with whole spices.', null],
            ],
            'Mandi' => [
                ['Chicken Mandi', 1700, 'Smoked rice topped with tender spiced chicken.', null],
                ['Mutton Mandi', 3000, 'Slow-cooked mutton over fragrant smoked rice, almonds and raisins.', null],
                ['Mutton Haneeth', 5700, 'Melt-in-the-mouth haneeth, the Yemeni way.', null],
                ['Chicken Madbee', 1850, 'Grilled madbee chicken over fragrant mandi rice.', null],
            ],
            "Mutton's Heaven" => [
                ['Mutton Ribs', 5900, 'Fall-off-the-bone ribs finished on the grill.', null],
                ['Mutton Chops', 2400, 'Grilled mutton chops with rock salt.', null],
                ['Mutton Paya', 1500, 'Slow-braised paya in a rich broth.', null],
                ['Mutton Steam Roast', 3200, 'Whole-cut steam roast, carved to share.', null],
            ],
            'Continental & Chinese' => [
                ['Alfredo Pasta', 1300, 'Penne in creamy alfredo sauce with grilled chicken.', null],
                ['Chicken Manchurian', 1000, 'Batter-fried chicken in a garlic-soy manchurian sauce.', null],
                ['Chicken Chow Mein', 950, 'Wok-tossed noodles with chicken and vegetables.', null],
                ['Egg Fried Rice', 600, 'Smoky egg fried rice from the wok.', null],
            ],
            'Mutton Karahi' => [
                ['Mutton White Karahi', 2300, 'White karahi with yoghurt, cream and green chillies.', [['name' => 'Half', 'price' => 2300], ['name' => 'Full', 'price' => 4200]]],
                ['Mutton Black Pepper Karahi', 2400, 'Cracked black pepper and desi ghee.', [['name' => 'Half', 'price' => 2400], ['name' => 'Full', 'price' => 4400]]],
                ['Mutton Green Karahi', 2350, 'Green chilli and coriander masala.', [['name' => 'Half', 'price' => 2350], ['name' => 'Full', 'price' => 4300]]],
                ['Mutton Shinwari Karahi', 2500, 'Tomato and salt only, Shinwari style.', [['name' => 'Half', 'price' => 2500], ['name' => 'Full', 'price' => 4600]]],
            ],
            'Chicken Karahi' => [
                ['Chicken White Karahi', 1900, 'Creamy white karahi with ginger and green chillies.', [['name' => 'Half', 'price' => 1100], ['name' => 'Full', 'price' => 1900]]],
                ['Chicken Black Pepper Karahi', 1800, 'Black pepper heat, wok-tossed.', [['name' => 'Half', 'price' => 1050], ['name' => 'Full', 'price' => 1800]]],
                ['Chicken Green Karahi', 1750, 'Fresh green masala karahi.', [['name' => 'Half', 'price' => 1000], ['name' => 'Full', 'price' => 1750]]],
                ['Chicken Shinwari Karahi', 1850, 'Simple tomato Shinwari karahi.', [['name' => 'Half', 'price' => 1050], ['name' => 'Full', 'price' => 1850]]],
            ],
            'Beef BBQ' => [
                ['Beef Seekh Kabab', 800, 'Hand-minced beef kababs over open coals.', null],
                ['Beef Bihari Boti', 950, 'Raw-papaya tenderised Bihari boti.', null],
                ['Beef Malai Boti', 1000, 'Creamy, mild malai boti cubes.', null],
                ['Beef Tikka', 900, 'Overnight-marinated beef tikka.', null],
            ],
            'Chicken BBQ' => [
                ['Malai Boti', 900, 'Creamy chicken malai boti, charred at the edges.', null],
                ['Chicken Tikka', 650, 'Leg tikka with a smoky char.', null],
                ['Chicken Seekh Kabab', 700, 'Minced chicken kababs, 4 pieces.', null],
                ['BBQ Wings', 750, 'Flame-grilled wings with house sauce.', null],
            ],
            'Beef Roll' => [
                ['Beef Seekh Roll', 380, 'Beef seekh kabab in a flaky paratha.', null],
                ['Beef Mayo Roll', 400, 'Beef strips with mayo and onion.', null],
                ['Beef Cheese Roll', 480, 'Beef roll with a melted cheese layer.', null],
                ['Beef Bihari Roll', 450, 'Bihari boti wrapped in paratha.', null],
            ],
            'Chicken Roll' => [
                ['Chicken Mayo Roll', 330, 'Grilled chicken and mayo in a flaky paratha.', null],
                ['Chicken Tikka Roll', 350, 'Tikka chunks with mint chutney.', null],
                ['Chicken Malai Roll', 420, 'Malai boti with a creamy sauce.', null],
                ['Chicken Cheese Roll', 450, 'Chicken roll with melted cheese.', null],
            ],
            'Dessert' => [
                ['Knafeh', 1000, 'Crisp pastry, molten cheese and pistachio, served warm.', null],
                ['Gulab Jamun', 350, 'Warm gulab jamun, 4 pieces.', null],
                ['Shahi Kheer', 300, 'Slow-cooked rice kheer with almonds.', null],
                ['Special Falooda', 550, 'Layered falooda with kulfa ice cream.', null],
            ],
            'Tandoor' => [
                ['Garlic Naan', 80, 'Garlic and coriander naan from the clay oven.', null],
                ['Chapati', 25, 'Soft whole-wheat chapati, made to order.', null],
                ['Roghni Naan', 120, 'Sesame-topped roghni naan.', null],
                ['Butter Naan', 100, 'Naan brushed with butter.', null],
            ],
            'Beverages' => [
                ['Soft Drink 1.5L', 250, 'Chilled 1.5 litre bottle for the table.', ['Pepsi', '7Up', 'Mirinda']],
                ['Fresh Lime', 200, 'Fresh lime with soda or water.', ['Soda', 'Water']],
                ['Mint Margarita', 300, 'Mint, lemon and soda over ice.', null],
                ['Mineral Water', 100, 'Bottled mineral water.', null],
            ],
            'Extra' => [
                ['Raita', 80, 'Chilled mint raita.', null],
                ['Fresh Salad', 150, 'Onion, tomato and cucumber salad.', null],
                ['Extra Sauce', 60, 'House sauce of your choice.', null],
                ['Green Chutney', 50, 'Fresh mint and coriander chutney.', null],
            ],
        ];

        $categoryImages = [
            'Appetizer' => 'naan-fries.webp',
            'Stove Speciality' => 'platter.webp',
            'Mandi' => 'mandi.webp',
            "Mutton's Heaven" => 'mandi.webp',
            'Continental & Chinese' => 'pasta.webp',
            'Mutton Karahi' => 'karahi.webp',
            'Chicken Karahi' => 'karahi.webp',
            'Beef BBQ' => 'bbq.webp',
            'Chicken BBQ' => 'bbq.webp',
            'Beef Roll' => 'rolls.webp',
            'Chicken Roll' => 'rolls.webp',
            'Dessert' => 'dessert.webp',
            'Tandoor' => 'naan-fries.webp',
            'Beverages' => 'drinks.webp',
            'Extra' => 'naan-fries.webp',
        ];

        $productsByName = [];
        $sort = 1;
        foreach ($menu as $catName => $items) {
            $catImg = $categoryImages[$catName] ?? 'karahi.webp';
            $category = Category::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'name' => $catName],
                ['slug' => Str::slug($catName), 'image' => $catImg, 'status' => 1, 'sort_order' => $sort++]
            );

            foreach ($items as [$pName, $pPrice, $pDesc, $extra]) {
                $variants = null;
                $options = null;
                if ($extra && is_array($extra) && isset($extra[0]['name'])) {
                    $variants = $extra;
                } elseif ($extra && is_array($extra)) {
                    $options = $extra;
                }

                $prodImg = str_contains(strtolower($pName), 'handi') ? 'handi.webp' : $catImg;

                $product = Product::updateOrCreate(
                    ['restaurant_id' => $restaurant->id, 'slug' => Str::slug($pName)],
                    [
                        'category_id' => $category->id,
                        'name' => $pName,
                        'description' => $pDesc,
                        'price' => $pPrice,
                        'image' => $prodImg,
                        'variants' => $variants,
                        'options' => $options,
                        'is_available' => 1,
                    ]
                );

                // Add sample add-ons to popular karahi/platter items
                if (in_array($pName, ['Chicken White Karahi', 'Mutton Mandi', 'Classic Platter', 'Paneer Reshmi Handi'])) {
                    ProductAddon::firstOrCreate(
                        ['product_id' => $product->id, 'name' => 'Mint Raita'],
                        ['price' => 80]
                    );
                    ProductAddon::firstOrCreate(
                        ['product_id' => $product->id, 'name' => 'Garlic Naan'],
                        ['price' => 80]
                    );
                }

                $productsByName[$pName] = $product;
            }
        }

        // Sample Orders (matching Admin Panel preview data so Dashboard & Popular Products populate)
        if (Order::where('restaurant_id', $restaurant->id)->count() === 0) {
            $sampleOrders = [
                ['#TSC-2041', 'Ahmed Raza', '03001234567', 'Block 6, Gulshan-e-Iqbal', 'delivery', 'website', 'cod', 'unpaid', 'pending', 'Chicken White Karahi', 1, 1900, 150],
                ['#TSC-2040', 'Sara Khan', '03219876543', 'Block 13-D, Gulshan-e-Iqbal', 'delivery', 'website', 'online', 'paid', 'preparing', 'Mutton Mandi', 1, 3000, 200],
                ['#TSC-2039', 'Bilal Ahmed', '03331112233', 'Counter Pickup', 'pickup', 'offline', 'Cash', 'paid', 'delivered', 'Classic Platter', 1, 2150, 0],
                ['#TSC-2038', 'Hira Shahid', '03455556677', 'PECHS Block 2', 'delivery', 'whatsapp', 'cod', 'paid', 'delivered', 'Paneer Reshmi Handi', 1, 1900, 300],
                ['#TSC-2037', 'Usman Tariq', '03124445566', 'Dine-in Table 4', 'dine_in', 'offline', 'Cash', 'paid', 'served', 'Mutton Ribs', 1, 5900, 0],
            ];

            foreach ($sampleOrders as [$uid, $cust, $phone, $addr, $type, $src, $pay, $pStatus, $oStatus, $dishName, $qty, $price, $fee]) {
                $order = Order::create([
                    'unique_order_id' => $uid,
                    'restaurant_id' => $restaurant->id,
                    'branch_id' => $branch->id,
                    'order_type' => $type,
                    'order_source' => $src,
                    'payment_method' => $pay,
                    'payment_status' => $pStatus,
                    'order_status' => $oStatus,
                    'subtotal' => $price * $qty,
                    'delivery_charges' => $fee,
                    'total_amount' => ($price * $qty) + $fee,
                    'delivery_name' => $cust,
                    'delivery_phone' => $phone,
                    'delivery_address' => $addr,
                ]);

                if (isset($productsByName[$dishName])) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $productsByName[$dishName]->id,
                        'item_name_snapshot' => $dishName,
                        'price_snapshot' => $price,
                        'quantity' => $qty,
                        'total_price' => $price * $qty,
                    ]);
                }
            }
        }
    }
}
