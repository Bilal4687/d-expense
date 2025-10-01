<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $defaultCategories = [
            ['name' => 'Food & Dining', 'icon' => '🍽️', 'color' => '#FF6B6B'],
            ['name' => 'Transportation', 'icon' => '🚗', 'color' => '#4ECDC4'],
            ['name' => 'Shopping', 'icon' => '🛒', 'color' => '#45B7D1'],
            ['name' => 'Entertainment', 'icon' => '🎬', 'color' => '#96CEB4'],
            ['name' => 'Bills & Utilities', 'icon' => '💡', 'color' => '#FFEAA7'],
            ['name' => 'Healthcare', 'icon' => '🏥', 'color' => '#DDA0DD'],
            ['name' => 'Education', 'icon' => '📚', 'color' => '#98D8C8'],
            ['name' => 'Work Income', 'icon' => '💼', 'color' => '#6C5CE7'],
            ['name' => 'Investment', 'icon' => '📈', 'color' => '#A29BFE'],
            ['name' => 'Others', 'icon' => '📝', 'color' => '#FD79A8'],
        ];

        // Create default categories for each user
        User::all()->each(function ($user) use ($defaultCategories) {
            foreach ($defaultCategories as $category) {
                Category::create([
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'color' => $category['color'],
                    'user_id' => $user->id,
                ]);
            }
        });
    }
}
