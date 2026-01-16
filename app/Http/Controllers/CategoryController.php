<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Services\ChannelService;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(
            Category::orderBy('name')->get()
        );
    }

    public function channels(string $slug, ChannelService $channelService)
    {
        return \App\Http\Resources\ChannelResource::collection(
            $channelService->getChannelsByCategory($slug)
        );
    }
}
