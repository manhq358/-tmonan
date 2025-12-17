<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        // Xóa dữ liệu cũ
        DB::table('foods')->delete();

        // Lấy ID của các danh mục
        $burgerCategory = Category::where('slug', 'burger')->first();
        $pizzaCategory = Category::where('slug', 'pizza')->first();
        $sushiCategory = Category::where('slug', 'sushi')->first();
        $cakeCategory = Category::where('slug', 'cake')->first();
        $drinksCategory = Category::where('slug', 'drinks')->first();
        $saladCategory = Category::where('slug', 'salad')->first();

        $foods = [
            // ============================================
            // SALAD & EGGS
            // ============================================
            [
                'name' => 'Trứng chiên đặc biệt',
                'image' => 'foods/fried_egg.png',
                'price' => 35000,
                'rating' => 4.3,
                'review_count' => 2005,
                'description' => 'Trứng gà chiên vàng ươm với lòng đào chảy mềm, tăng cường protein và độ béo bổ dưỡng cho bữa ăn, giàu vitamin A và D.',
                'category_id' => $saladCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Rau trộn tươi ngon',
                'image' => 'foods/mixed_vegetable.png',
                'price' => 42000,
                'rating' => 4.3,
                'review_count' => 100,
                'description' => 'Salad rau củ hữu cơ tươi với dầu ô liu nguyên chất và sốt mè rang, cân bằng chất xơ và vitamin cho món chính giàu protein.',
                'category_id' => $saladCategory->id,
                'is_popular' => false,
            ],

            // ============================================
            // BURGER
            // ============================================
            [
                'name' => 'Burger bò cổ điển',
                'image' => 'foods/burger.png',
                'price' => 65000,
                'rating' => 4.9,
                'review_count' => 1500,
                'description' => 'Thịt bò Úc xay tươi 100% nướng mọng nước với phô mai Cheddar tan chảy, rau tươi giòn và sốt BBQ đặc biệt, bổ sung năng lượng và hương vị đậm đà kiểu Mỹ.',
                'category_id' => $burgerCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Burger phô mai đặc biệt',
                'image' => 'foods/cheese_burger.png',
                'price' => 69000,
                'rating' => 4.7,
                'review_count' => 1200,
                'description' => 'Double patty burger với 3 lớp phô mai Emmental, Cheddar và Mozzarella kết hợp sốt BBQ đặc trưng, thịt bò xay tươi nướng vừa chín.',
                'category_id' => $burgerCategory->id,
                'is_popular' => true,
            ],

            // ============================================
            // PIZZA
            // ============================================
            [
                'name' => 'Pizza hải sản Napoli',
                'image' => 'foods/pizza.png',
                'price' => 95000,
                'rating' => 4.8,
                'review_count' => 1200,
                'description' => 'Pizza đế mỏng giòn kiểu Ý với tôm sú, mực tươi, nghêu và phô mai Mozzarella nhập khẩu, giàu omega-3 từ hải sản Địa Trung Hải.',
                'category_id' => $pizzaCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Pizza Margherita truyền thống',
                'image' => 'foods/margherita.png',
                'price' => 89000,
                'rating' => 4.6,
                'review_count' => 900,
                'description' => 'Pizza cổ điển với cà chua San Marzano, phô mai Buffalo Mozzarella tươi và lá húng quế tươi theo công thức truyền thống Naples.',
                'category_id' => $pizzaCategory->id,
                'is_popular' => false,
            ],

            // ============================================
            // SUSHI
            // ============================================
            [
                'name' => 'Sushi cá hồi tươi',
                'image' => 'foods/sushi.png',
                'price' => 120000,
                'rating' => 4.5,
                'review_count' => 800,
                'description' => 'Nigiri sushi với cá hồi Na Uy cắt lát mỏng, cơm giấm Nhật Bản và wasabi tươi xay, nguồn omega-3 dồi dào tốt cho tim mạch.',
                'category_id' => $sushiCategory->id,
                'is_popular' => false,
            ],

            // ============================================
            // CAKE & DESSERTS
            // ============================================
            [
                'name' => 'Bánh kem socola',
                'image' => 'foods/chocolate_cake.png',
                'price' => 45000,
                'rating' => 4.8,
                'review_count' => 1300,
                'description' => 'Bánh chocolate Belge 70% cacao với kem tươi Pháp, lớp ganache socola mịn màng và chocolate chips giòn tan, ngọt ngào tinh tế.',
                'category_id' => $cakeCategory->id,
                'is_popular' => true,
            ],

            // ============================================
            // DRINKS
            // ============================================
            [
                'name' => 'Nước cam ép tươi',
                'image' => 'foods/orange_juice.png',
                'price' => 30000,
                'rating' => 4.4,
                'review_count' => 600,
                'description' => '100% nước cam Valencia tươi vắt tay, giàu vitamin C tự nhiên, không đường bổ sung, không chất bảo quản, sảng khoái mát lạnh.',
                'category_id' => $drinksCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Cà phê sữa đá',
                'image' => 'foods/iced_coffee.png',
                'price' => 35000,
                'rating' => 4.6,
                'review_count' => 750,
                'description' => 'Cà phê Robusta Việt Nam rang vừa pha phin truyền thống, kết hợp sữa đặc có đường nguyên chất, hương vị đậm đà đặc trưng.',
                'category_id' => $drinksCategory->id,
                'is_popular' => false,
            ],

            // =======================================================
            // MÓN ĂN KÈM (AI GỢI Ý) - ENHANCED DESCRIPTIONS
            // =======================================================
            [
                'name' => 'Khoai tây chiên',
                'image' => 'foods/fries.png',
                'price' => 25000,
                'rating' => 4.6,
                'review_count' => 850,
                'description' => 'French fries từ khoai tây Idaho chiên giòn vàng ươm với muối biển Himalaya, bổ sung carbohydrate và khoáng chất, đi kèm hoàn hảo với burger và pizza.',
                'category_id' => $burgerCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Coca-Cola',
                'image' => 'foods/coca.png',
                'price' => 20000,
                'rating' => 4.7,
                'review_count' => 1200,
                'description' => 'Nước ngọt có gas làm lạnh 4°C, cân bằng vị ngọt cho món ăn mặn, kích thích vị giác và làm mới cảm giác, phù hợp với burger, pizza và đồ chiên.',
                'category_id' => $drinksCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Trà đào cam sả',
                'image' => 'foods/peach_tea.png',
                'price' => 30000,
                'rating' => 4.5,
                'review_count' => 900,
                'description' => 'Trà xanh Thái Nguyên cao cấp kết hợp đào nhập khẩu, cam tươi Valencia và sả thơm, giàu chất chống oxi hóa và vitamin C, thanh mát giải nhiệt.',
                'category_id' => $drinksCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Súp kem nấm',
                'image' => 'foods/mushroom_soup.png',
                'price' => 45000,
                'rating' => 4.4,
                'review_count' => 700,
                'description' => 'Cream soup nóng hổi từ nấm shiitake Nhật và nấm đùi gà tươi với kem tươi Anchor, món khai vị ấm áp giàu protein thực vật và chất xơ.',
                'category_id' => $saladCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Gỏi cuốn tôm thịt',
                'image' => 'foods/spring_roll.png',
                'price' => 35000,
                'rating' => 4.8,
                'review_count' => 1000,
                'description' => 'Bánh tráng Việt Nam cuốn tôm sú tươi, thịt heo luộc mềm, bún tươi và rau thơm đa dạng, chấm tương đậu phộng đậm đà thanh mát.',
                'category_id' => $saladCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Sashimi cá ngừ',
                'image' => 'foods/tuna_sashimi.png',
                'price' => 120000,
                'rating' => 4.7,
                'review_count' => 650,
                'description' => 'Cá ngừ đại dương sashimi grade cắt lát mỏng chuyên nghiệp với wasabi tươi xay và gừng ngâm Nhật Bản, nguồn protein cao cấp ít calo và giàu omega-3.',
                'category_id' => $sushiCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Mì Ý sốt kem',
                'image' => 'foods/pasta.png',
                'price' => 75000,
                'rating' => 4.6,
                'review_count' => 820,
                'description' => 'Pasta Fettuccine Ý với sốt Carbonara chính thống từ kem tươi, phô mai Parmesan tươi bào và bacon giòn rụm, hương vị béo ngậy đậm đà.',
                'category_id' => $pizzaCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Canh khổ qua nhồi thịt',
                'image' => 'foods/bitter_melon_soup.png',
                'price' => 40000,
                'rating' => 4.4,
                'review_count' => 500,
                'description' => 'Canh Việt thanh mát với khổ qua nhồi thịt heo băm tươi, nấm hương thơm, nước dùng trong ngọt, tốt cho tiêu hóa và giải nhiệt cơ thể.',
                'category_id' => $saladCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Bánh mì bơ tỏi',
                'image' => 'foods/garlic_bread.png',
                'price' => 30000,
                'rating' => 4.7,
                'review_count' => 1100,
                'description' => 'Baguette nướng giòn tan phết bơ lạt Pháp thơm và tỏi băm tươi, rắc phô mai Parmesan và mùi tây xanh, món ăn kèm hoàn hảo cho pizza.',
                'category_id' => $pizzaCategory->id,
                'is_popular' => true,
            ],
            [
                'name' => 'Salad trộn dầu giấm',
                'image' => 'foods/vinaigrette_salad.png',
                'price' => 38000,
                'rating' => 4.5,
                'review_count' => 740,
                'description' => 'Green salad tươi mát với dầu giấm balsamic Italia cao cấp, cân bằng acid và giảm cảm giác ngấy cho món chiên, nướng hoặc burger.',
                'category_id' => $saladCategory->id,
                'is_popular' => false,
            ],
            [
                'name' => 'Trà sữa trân châu',
                'image' => 'foods/milk_tea.png',
                'price' => 32000,
                'rating' => 4.8,
                'review_count' => 2000,
                'description' => 'Milk tea Ceylon cao cấp với trân châu đen tapioca dai mềm, sữa tươi nguyên kem và đường mật mía tự nhiên, ngọt ngào đậm đà.',
                'category_id' => $drinksCategory->id,
                'is_popular' => true,
            ],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }

        
    }
}