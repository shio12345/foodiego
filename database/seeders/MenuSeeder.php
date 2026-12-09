<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=600&q=80";

        $categories = [
            [
                'name' => 'Rice Meals',
                'description' => 'Hearty Filipino rice bowls and silog favorites.',
                'sort_order' => 1,
                'items' => [
                    ['Chicken Adobo Rice Bowl', 'Slow-cooked adobo chicken served over garlic rice with a side of atchara.', 149, 20, $img('1512058564366-18510be2db19')],
                    ['Beef Tapa Silog', 'Cured beef tapa with garlic fried rice and a sunny-side-up egg.', 169, 20, $img('1546833999-b9f581a1996d')],
                    ['Pork Sisig Rice', 'Sizzling chopped pork sisig with calamansi and chili on steamed rice.', 159, 18, $img('1603133872878-684f208fb84b')],
                    ['Garlic Butter Shrimp Rice', 'Sauteed shrimp in garlic butter served with fragrant rice.', 199, 22, $img('1565680018434-b513d5e5fd47')],
                ],
            ],
            [
                'name' => 'Pasta',
                'description' => 'Creamy, saucy, and baked pasta classics.',
                'sort_order' => 2,
                'items' => [
                    ['Creamy Carbonara', 'Al dente pasta tossed in a rich cream sauce with bacon and mushrooms.', 179, 18, $img('1621996346565-e3dbc646d9a9')],
                    ['Spaghetti Bolognese', 'Classic spaghetti with slow-simmered beef tomato sauce.', 169, 18, $img('1551183053-bf91a1d81141')],
                    ['Baked Mac & Cheese', 'Creamy macaroni baked with a golden cheese crust.', 159, 20, $img('1543339494-b4cd4f7ba686')],
                ],
            ],
            [
                'name' => 'Burgers & Sandwiches',
                'description' => 'Juicy patties and crispy chicken sandwiches.',
                'sort_order' => 3,
                'items' => [
                    ['Classic Cheeseburger', 'Beef patty, cheddar, lettuce, tomato, and house sauce on a brioche bun.', 129, 12, $img('1568901346375-23c9450c58cd')],
                    ['Bacon Double Burger', 'Two beef patties, crispy bacon, double cheese, and smoky sauce.', 189, 15, $img('1553979459-d2229ba7433b')],
                    ['Crispy Chicken Sandwich', 'Fried chicken fillet with slaw and spicy mayo on a toasted bun.', 149, 14, $img('1606755962773-d324e0a13086')],
                ],
            ],
            [
                'name' => 'Chicken & Snacks',
                'description' => 'Crowd-pleasers for sharing and snacking.',
                'sort_order' => 4,
                'items' => [
                    ['Fried Chicken (2 pcs)', 'Crispy golden fried chicken with gravy and a side of rice.', 159, 18, $img('1562967914-608f82629710')],
                    ['Loaded Fries', 'Crispy fries topped with cheese sauce, bacon bits, and jalapenos.', 119, 10, $img('1573080496219-bb080dd4f877')],
                    ['Nachos Supreme', 'Corn chips loaded with beef, cheese, salsa, and sour cream.', 139, 12, $img('1513456852971-30c0b8199d4d')],
                ],
            ],
            [
                'name' => 'Drinks',
                'description' => 'Refreshing beverages to complete your meal.',
                'sort_order' => 5,
                'items' => [
                    ['Iced Lemon Tea', 'Freshly brewed black tea with lemon and a hint of honey.', 59, 5, $img('1556679343-c7306c1976bc')],
                    ['Iced Latte', 'Double espresso poured over milk and ice.', 89, 5, $img('1461023058943-07fcbe16d735')],
                    ['Fresh Calamansi Juice', 'Locally sourced calamansi juice, sweetened to taste.', 49, 5, $img('1546173159-315724a31696')],
                    ['Softdrinks', 'Ice-cold soda in your choice of flavor.', 45, 2, $img('1581636625402-29b2a704ef13')],
                ],
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet endings to your FoodieGo order.',
                'sort_order' => 6,
                'items' => [
                    ['Chocolate Lava Cake', 'Warm chocolate cake with a molten center, served with vanilla ice cream.', 99, 10, $img('1578985545062-69928b1d9587')],
                    ['Ube Halaya Cheesecake', 'Creamy cheesecake swirled with Filipino purple yam.', 109, 8, $img('1533134242443-d4fd215305ad')],
                    ['Vanilla Ice Cream', 'Two scoops of premium vanilla bean ice cream.', 59, 3, $img('1563805042-7684c019e1cb')],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'description' => $categoryData['description'],
                'sort_order' => $categoryData['sort_order'],
                'is_active' => true,
            ]);

            foreach ($categoryData['items'] as [$name, $description, $price, $prep, $image]) {
                MenuItem::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'image_path' => $image,
                    'prep_time' => $prep,
                    'is_available' => true,
                ]);
            }
        }
    }
}
