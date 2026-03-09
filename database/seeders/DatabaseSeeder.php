<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Task;
use App\Models\Transaction;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Schema::disableForeignKeyConstraints();

        User::truncate();
        Category::truncate();
        Product::truncate();
        Transaction::truncate();
        Task::truncate();

        User::factory(20)->create();
        User::factory(10)->unverified()->create();
        Category::factory(100)->create();
        Task::factory(100)->create();
        Product::factory(100)->create()->each(function ($product){
            $categories = Category::all()->random(mt_rand(1,5))->pluck('id');

            $product->categories()->attach($categories);
        });
        Transaction::factory(100)->create();


        Schema::enableForeignKeyConstraints();

    }
}
