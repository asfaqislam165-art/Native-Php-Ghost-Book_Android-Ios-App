<?php

namespace App\Http\Controllers;

use App\Models\Favourite;
use App\Models\Story;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function index()
    {
        $favourites = auth()->user()
            ->favourites()
            ->with('story.category')
            ->latest()
            ->paginate(12);

        return view('favourites.index', compact('favourites'));
    }

    public function toggle(Request $request, Story $story)
    {
        $user = $request->user();

        $existing = Favourite::where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Removed from Favourites.';
        } else {
            Favourite::firstOrCreate([
                'user_id' => $user->id,
                'story_id' => $story->id,
            ]);
            $status = 'added';
            $message = 'Saved to Favourites.';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
