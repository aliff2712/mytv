<?php

namespace App\Services;

use App\Models\Channel;
use App\Http\Resources\ChannelResource;

class ChannelService
{
    public function getActiveChannels()
    {
        return Channel::active()
            ->with('categories')
            ->orderBy('name')
            ->get();
    }

    public function getChannelById(int $id)
    {
        return Channel::with('categories')->findOrFail($id);
    }

    public function getChannelsByCategory(string $slug)
    {
        return Channel::active()
            ->whereHas('categories', function ($q) use ($slug) {
                $q->where('slug', $slug);
            })
            ->with('categories')
            ->get();
    }
}
