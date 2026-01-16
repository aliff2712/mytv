<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;


class ChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        $categories = Category::factory(5)->create();
        Channel::create([
            'name' => 'TV Nasional',
            'slug' => Str::slug('TV Nasional'),
            'stream_url' => 'https://example.com/free.m3u8',
            'is_premium' => false,
        ]);

        Channel::create([
            'name' => 'TV Sport Premium',
            'slug' => Str::slug('TV Sport Premium'),
            'stream_url' => 'https://example.com/premium.m3u8',
            'is_premium' => true,
        ]);


        Channel::factory(10)->create()->each(function ($channel) use ($categories) {
            $channel->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}
