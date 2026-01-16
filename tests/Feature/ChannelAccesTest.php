<?php

use App\Models\Channel;
use function Pest\Laravel\get;

test('guest can access free channel', function () {
    $channel = Channel::factory()->create([
        'is_premium' => false,
    ]);

    get('/channels/'.$channel->id)
        ->assertStatus(200);
});

test('guest cannot access premium channel', function () {
    $channel = Channel::factory()->create([
        'is_premium' => true,
    ]);

    get('/channels/'.$channel->id)
        ->assertStatus(403);
});
