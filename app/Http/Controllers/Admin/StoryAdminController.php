<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoryAdminController extends Controller
{
    public function index()
    {
        $stories = Story::with('category')
            ->orderBy('category_id')
            ->orderBy('serial_number')
            ->paginate(15);

        return view('admin.stories.index', compact('stories'));
    }

    public function create()
    {
        Category::firstOrCreate(['slug' => 'special-ghost-stories'], ['name' => 'Special Ghost Stories']);
        Category::firstOrCreate(['slug' => 'simple-ghost-stories'], ['name' => 'Simple Ghost Stories']);

        $categories = Category::all();

        return view('admin.stories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'serial_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'is_premium' => ['nullable', 'boolean'],
            'price_usd' => ['nullable', 'numeric', 'min:0'],
            'audio_file' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/mp4,audio/wav,audio/x-wav,audio/ogg', 'max:51200'],
            'audio_is_premium' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['title']).'-'.Str::random(5);
        $content = $this->normalizeContent($validated['content']);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('stories', 'public');
        }

        $audioPath = null;
        if ($request->hasFile('audio_file')) {
            $audioPath = $request->file('audio_file')->store('stories/audio', 'public');
        }

        Story::create([
            'category_id' => $validated['category_id'],
            'serial_number' => $validated['serial_number'],
            'title' => $validated['title'],
            'slug' => $slug,
            'cover_image' => $coverPath,
            'content' => $content,
            'is_published' => $request->boolean('is_published'),
            'is_premium' => $request->boolean('is_premium'),
            'price_usd' => $validated['price_usd'],
            'audio_file' => $audioPath,
            'audio_is_premium' => $request->boolean('audio_is_premium'),
        ]);

        return redirect()->route('admin.stories.index')->with('success', 'Story created successfully.');
    }

    public function edit(Story $story)
    {
        $categories = Category::all();

        return view('admin.stories.edit', compact('story', 'categories'));
    }

    public function update(Request $request, Story $story)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'serial_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'is_premium' => ['nullable', 'boolean'],
            'price_usd' => ['nullable', 'numeric', 'min:0'],
            'audio_file' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/mp4,audio/wav,audio/x-wav,audio/ogg', 'max:51200'],
            'audio_is_premium' => ['nullable', 'boolean'],
        ]);

        $coverPath = $story->cover_image;
        $audioPath = $story->audio_file;

        if ($request->boolean('remove_cover') && $coverPath) {
            Storage::disk('public')->delete($coverPath);
            $coverPath = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('stories', 'public');
        }

        if ($request->hasFile('audio_file')) {
            if ($audioPath) {
                Storage::disk('public')->delete($audioPath);
            }
            $audioPath = $request->file('audio_file')->store('stories/audio', 'public');
        }

        $story->update([
            'category_id' => $validated['category_id'],
            'serial_number' => $validated['serial_number'],
            'title' => $validated['title'],
            'cover_image' => $coverPath,
            'content' => $this->normalizeContent($validated['content']),
            'is_published' => $request->boolean('is_published'),
            'is_premium' => $request->boolean('is_premium'),
            'price_usd' => $validated['price_usd'],
            'audio_file' => $audioPath,
            'audio_is_premium' => $request->boolean('audio_is_premium'),
        ]);

        return redirect()->route('admin.stories.index')->with('success', 'Story updated successfully.');
    }

    public function togglePublish(Story $story)
    {
        $story->update(['is_published' => ! $story->is_published]);

        return back()->with('success', 'Story publish status updated.');
    }

    public function destroy(Story $story)
    {
        if ($story->cover_image) {
            Storage::disk('public')->delete($story->cover_image);
        }
        if ($story->audio_file) {
            Storage::disk('public')->delete($story->audio_file);
        }
        $story->delete();

        return redirect()->route('admin.stories.index')->with('success', 'Story deleted.');
    }

    private function normalizeContent(string $content): string
    {
        $content = str_replace(["\r\n", "\r"], "\n", $content);

        return trim(preg_replace("/\n{3,}/", "\n\n", $content) ?? $content);
    }
}
