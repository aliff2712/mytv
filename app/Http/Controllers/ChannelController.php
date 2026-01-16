<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ChannelService;
use App\Http\Resources\ChannelResource;

class ChannelController extends Controller
{
    public function __construct(
        protected ChannelService $channelService
    ) {}

    public function index()
    {
        return ChannelResource::collection(
            $this->channelService->getActiveChannels()
        );
    }

     public function show($id)
    {
        $channel = \App\Models\Channel::findOrFail($id);

        if ($channel->is_premium) {
            abort(403);
        }

        return response('OK', 200);
    }
}