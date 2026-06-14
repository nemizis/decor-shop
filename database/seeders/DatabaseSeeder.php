<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $admin = Role::create(['name' => 'admin', 'label' => 'Администратор']);
        $mod   = Role::create(['name' => 'moderator', 'label' => 'Модератор']);
        $user  = Role::create(['name' => 'user', 'label' => 'Пользователь']);

        // Users
        $adminUser = User::create([
            'role_id'  => $admin->id,
            'name'     => 'Администратор',
            'email'    => 'admin@decor-shop.ru',
            'phone'    => '+7 (800) 123-45-67',
            'address'  => 'г. Москва, ул. Примерная, д. 1',
            'password' => Hash::make('admin123'),
        ]);

        $modUser = User::create([
            'role_id'  => $mod->id,
            'name'     => 'Модератор',
            'email'    => 'moder@decor-shop.ru',
            'password' => Hash::make('moder123'),
        ]);

        $testUser = User::create([
            'role_id'  => $user->id,
            'name'     => 'Анна Иванова',
            'email'    => 'user@decor-shop.ru',
            'phone'    => '+7 (915) 555-10-20',
            'address'  => 'г. Санкт-Петербург, пр. Невский, д. 5',
            'password' => Hash::make('user123'),
        ]);

        // Categories
        $cats = [
            ['name' => 'Картины и постеры',    'slug' => 'kartiny'],
            ['name' => 'Подушки и пледы',       'slug' => 'podushki'],
            ['name' => 'Вазы и статуэтки',      'slug' => 'vazy'],
            ['name' => 'Свечи и аромадиффузоры','slug' => 'svechi'],
            ['name' => 'Зеркала',               'slug' => 'zerkala'],
            ['name' => 'Текстиль',              'slug' => 'tekstil'],
        ];
        foreach ($cats as $c) {
            Category::create($c);
        }

        // Products
        $products = [
            ['category_id'=>1,'name'=>'Постер «Ботаника»','description'=>'Элегантный постер с ботаническими мотивами в скандинавском стиле.','price'=>1290,'old_price'=>1590,'stock'=>25,'image'=>null,'is_featured'=>true],
            ['category_id'=>1,'name'=>'Картина «Золотой лес»','description'=>'Картина на холсте с изображением осеннего леса, теплые оттенки.','price'=>3490,'old_price'=>null,'stock'=>10,'image'=>null,'is_featured'=>true],
            ['category_id'=>2,'name'=>'Подушка «Вельвет беж»','description'=>'Мягкая подушка из бархатистого вельвета, наполнитель — холлофайбер.','price'=>890,'old_price'=>1190,'stock'=>50,'image'=>null,'is_featured'=>false],
            ['category_id'=>2,'name'=>'Плед «Уют»','description'=>'Тёплый плед из натурального хлопка, размер 130×170 см.','price'=>2190,'old_price'=>null,'stock'=>30,'image'=>null,'is_featured'=>true],
            ['category_id'=>3,'name'=>'Ваза «Марбл»','description'=>'Керамическая ваза с мраморным рисунком, высота 25 см.','price'=>1890,'old_price'=>2390,'stock'=>15,'image'=>null,'is_featured'=>false],
            ['category_id'=>3,'name'=>'Статуэтка «Слон»','description'=>'Фарфоровая статуэтка слона — символ удачи и мудрости.','price'=>690,'old_price'=>null,'stock'=>40,'image'=>null,'is_featured'=>false],
            ['category_id'=>4,'name'=>'Свеча «Ваниль»','description'=>'Ароматическая свеча с запахом ванили и карамели, время горения — 40 часов.','price'=>590,'old_price'=>750,'stock'=>80,'image'=>null,'is_featured'=>true],
            ['category_id'=>4,'name'=>'Аромадиффузор «Лаванда»','description'=>'Диффузор с натуральными палочками и ароматом лаванды, объём 100 мл.','price'=>1390,'old_price'=>null,'stock'=>35,'image'=>null,'is_featured'=>false],
            ['category_id'=>5,'name'=>'Зеркало «Арка»','description'=>'Настенное зеркало в форме арки с деревянной рамой, 60×150 см.','price'=>7990,'old_price'=>9990,'stock'=>8,'image'=>null,'is_featured'=>true],
            ['category_id'=>6,'name'=>'Скатерть «Лён»','description'=>'Натуральная льняная скатерть с вышивкой, размер 140×200 см.','price'=>2490,'old_price'=>null,'stock'=>20,'image'=>null,'is_featured'=>false],
            ['category_id'=>1,'name'=>'Постер «Геометрия»','description'=>'Современный постер с геометрическим орнаментом в чёрно-белых тонах.','price'=>990,'old_price'=>null,'stock'=>45,'image'=>null,'is_featured'=>false],
            ['category_id'=>2,'name'=>'Набор подушек «Уют»','description'=>'Комплект из двух декоративных подушек с вышивкой.','price'=>1590,'old_price'=>1990,'stock'=>22,'image'=>null,'is_featured'=>false],
        ];
        foreach ($products as $p) {
            Product::create($p);
        }

        // Promotions
        Promotion::create([
            'title'            => 'Летняя распродажа',
            'description'      => 'Скидки до 30% на весь текстиль и подушки! Успейте обновить интерьер к лету.',
            'image'            => null,
            'discount_percent' => 30,
            'starts_at'        => '2026-06-01',
            'ends_at'          => '2026-06-30',
            'is_active'        => true,
        ]);
        Promotion::create([
            'title'            => 'Новинки июля',
            'description'      => 'Встречайте новую коллекцию декора. Первые 50 покупателей получат подарок!',
            'image'            => null,
            'discount_percent' => null,
            'starts_at'        => '2026-07-01',
            'ends_at'          => '2026-07-31',
            'is_active'        => true,
        ]);
        Promotion::create([
            'title'            => 'День рождения магазина',
            'description'      => 'Нам 5 лет! Скидка 15% на всё по промокоду BIRTHDAY5.',
            'image'            => null,
            'discount_percent' => 15,
            'starts_at'        => '2026-06-10',
            'ends_at'          => '2026-06-20',
            'is_active'        => true,
        ]);

        // Reviews
        $reviewData = [
            [1, 5, 'Отличный постер! Выглядит ещё лучше вживую. Упаковка надёжная, доставка быстрая.'],
            [2, 4, 'Красивая картина, хорошо вписалась в интерьер. Рамка чуть хлипковата, но в целом довольна.'],
            [4, 5, 'Плед шикарный! Очень мягкий и тёплый. Уже заказала ещё один в подарок.'],
            [7, 5, 'Свеча горит ровно, аромат приятный и ненавязчивый. Брала уже третий раз!'],
            [9, 5, 'Зеркало просто восхитительное, стало центром нашей гостиной. Доставили аккуратно.'],
            [3, 4, 'Подушка мягкая и красивая. Цвет немного отличается от фото, но всё равно нравится.'],
        ];
        foreach ($reviewData as [$productId, $rating, $text]) {
            Review::create([
                'user_id'    => $testUser->id,
                'product_id' => $productId,
                'rating'     => $rating,
                'text'       => $text,
                'status'     => 'approved',
            ]);
        }
    }
}
