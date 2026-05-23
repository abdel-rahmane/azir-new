<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\UserEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TrackingController extends Controller {
    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'event_type'    => 'required|in:view_listing,search,click,contact',
            'listing_id'    => 'nullable|integer',
            'category_slug' => 'nullable|string|max:100',
            'search_query'  => 'nullable|string|max:255',
            'time_spent'    => 'nullable|integer|min:0|max:3600',
        ]);
        UserEvent::create([
            ...$validated,
            'user_id'    => auth()->id(),
            'session_id' => session()->getId(),
            'ip_address' => $request->ip(),
        ]);
        return response()->json(['ok' => true]);
    }
}
