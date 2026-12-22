<?php

namespace App\Http\Controllers;

use App\Services\MetaConversionsApi;
use Illuminate\Http\Request;

class MetaConversionsController extends Controller
{
    public function pageView(Request $request, MetaConversionsApi $metaConversionsApi)
    {
        $validated = $request->validate([
            'event_id' => 'required|uuid',
            'event_source_url' => 'required|url|max:2048',
        ]);

        if (! $metaConversionsApi->sendPageView(
            $request,
            $validated['event_id'],
            $validated['event_source_url']
        )) {
            return response()->json(['message' => 'Meta PageView could not be sent.'], 502);
        }

        return response()->noContent();
    }
}
