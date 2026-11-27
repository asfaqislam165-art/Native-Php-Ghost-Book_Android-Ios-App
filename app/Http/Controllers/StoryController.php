<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Story;

class StoryController extends Controller
{
    public function special()
    {
        $category = Category::firstOrCreate(
            ['slug' => 'special-ghost-stories'],
            ['name' => 'Special Ghost Stories']
        );

        $stories = Story::where('category_id', $category->id)
            ->where('is_published', true)
            ->orderBy('serial_number', 'asc')
            ->paginate(10);

        $userFavouriteIds = auth()->check()
            ? auth()->user()->favourites()->pluck('story_id')->toArray()
            : [];

        return view('stories.index', compact('category', 'stories', 'userFavouriteIds'));
    }

    public function simple()
    {
        $category = Category::firstOrCreate(
            ['slug' => 'simple-ghost-stories'],
            ['name' => 'Simple Ghost Stories']
        );

        $stories = Story::where('category_id', $category->id)
            ->where('is_published', true)
            ->orderBy('serial_number', 'asc')
            ->paginate(10);

        $userFavouriteIds = auth()->check()
            ? auth()->user()->favourites()->pluck('story_id')->toArray()
            : [];

        return view('stories.index', compact('category', 'stories', 'userFavouriteIds'));
    }

    public function premium()
    {
        $stories = Story::where('is_published', true)
            ->where('is_premium', true)
            ->orderBy('category_id')
            ->orderBy('serial_number', 'asc')
            ->paginate(10);

        $userFavouriteIds = auth()->check()
            ? auth()->user()->favourites()->pluck('story_id')->toArray()
            : [];

        $pageTitle = 'Premium Stories';

        return view('stories.index', compact('pageTitle', 'stories', 'userFavouriteIds'));
    }

    public function show(Story $story)
    {
        if (! $story->is_published && (! auth()->check() || ! auth()->user()->isAdmin())) {
            abort(404);
        }

        $user = auth()->user();
        $canAccessPremium = ! $story->is_premium
            || ($user && ($user->canAccessPremiumStories() || $user->hasPurchasedStory($story)));

        if (! $canAccessPremium) {
            return view('stories.locked', compact('story'));
        }

        $canAccessAudio = ! $story->audio_is_premium
            || ($user && ($user->membership_tier === 'ultimate' || $user->hasPurchasedStory($story)));

        $previousStory = Story::where('category_id', $story->category_id)
            ->where('is_published', true)
            ->where('serial_number', '<', $story->serial_number)
            ->orderBy('serial_number', 'desc')
            ->first();

        $nextStory = Story::where('category_id', $story->category_id)
            ->where('is_published', true)
            ->where('serial_number', '>', $story->serial_number)
            ->orderBy('serial_number', 'asc')
            ->first();

        $isFavourited = $story->isFavouritedBy(auth()->user());

        return view('stories.show', compact('story', 'previousStory', 'nextStory', 'isFavourited', 'canAccessAudio'));
    }
}
