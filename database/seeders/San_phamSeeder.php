<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class San_phamSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Danh mục 1 - Cà phê rang xay
            [
                'name' => 'Cà phê Arabica rang xay',
                'price' => 120000,
                'category_id' => 1,
                'description' => 'Arabica nguyên chất, hương thơm nhẹ.'
            ],
            [
                'name' => 'Cà phê Robusta rang đậm',
                'price' => 100000,
                'category_id' => 1,
                'description' => 'Vị đậm, hậu vị mạnh.'
            ],
            [
                'name' => 'Cà phê Blend Moka',
                'price' => 150000,
                'category_id' => 1,
                'description' => 'Phối trộn hương vị cân bằng.'
            ],

            // Danh mục 2 - Cà phê hạt
            [
                'name' => 'Cà phê Robusta hạt',
                'price' => 90000,
                'category_id' => 2,
                'description' => 'Hạt rang mộc, vị đậm.'
            ],
            [
                'name' => 'Cà phê Arabica hạt',
                'price' => 130000,
                'category_id' => 2,
                'description' => 'Hương thơm trái cây nhẹ.'
            ],
            [
                'name' => 'Cà phê hạt Colombia',
                'price' => 180000,
                'category_id' => 2,
                'description' => 'Cà phê nhập khẩu Colombia.'
            ],

            // Danh mục 3 - Cà phê hòa tan
            [
                'name' => 'Cà phê hòa tan 3in1',
                'price' => 50000,
                'category_id' => 3,
                'description' => 'Tiện lợi, dễ pha.'
            ],
            [
                'name' => 'Cà phê hòa tan 2in1',
                'price' => 45000,
                'category_id' => 3,
                'description' => 'Ít đường, phù hợp người ăn kiêng.'
            ],
            [
                'name' => 'Cà phê sữa hòa tan',
                'price' => 60000,
                'category_id' => 3,
                'description' => 'Vị béo, dễ uống.'
            ],

            // Danh mục 4 - Cà phê đặc sản
            [
                'name' => 'Cà phê Ethiopia',
                'price' => 250000,
                'category_id' => 4,
                'description' => 'Hương hoa quả, chua nhẹ.'
            ],
            [
                'name' => 'Cà phê Kenya AA',
                'price' => 270000,
                'category_id' => 4,
                'description' => 'Chất lượng cao, vị đặc trưng.'
            ],
            [
                'name' => 'Cà phê Guatemala',
                'price' => 260000,
                'category_id' => 4,
                'description' => 'Hương chocolate nhẹ.'
            ],

            // thêm random
            [
                'name' => 'Cold Brew đóng chai',
                'price' => 70000,
                'category_id' => 3,
                'description' => 'Pha lạnh, uống liền.'
            ],
            [
                'name' => 'Espresso nguyên chất',
                'price' => 140000,
                'category_id' => 1,
                'description' => 'Dành cho máy pha espresso.'
            ],
            [
                'name' => 'Cà phê túi lọc',
                'price' => 80000,
                'category_id' => 3,
                'description' => 'Tiện lợi như trà túi lọc.'
            ],
        ];

        foreach ($products as $product) {
            DB::table('san_pham')->insert([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'category_id' => $product['category_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}