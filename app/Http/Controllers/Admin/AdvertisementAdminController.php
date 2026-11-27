<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementAdminController extends Controller
{
    public function index()
    {
        $ads = Advertisement::latest()->paginate(10);

        return view('admin.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banner_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480'],
            'media_type' => ['required', 'in:image,video'],
            'destination_url' => ['required', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('ads', 'public');
        }

        $videoPath = null;
        if ($request->hasFile('banner_video')) {
            $videoPath = $request->file('banner_video')->store('ads', 'public');
        }

        Advertisement::create([
            'brand_name' => $validated['brand_name'],
            'tagline' => $validated['tagline'] ?? null,
            'banner_image' => $bannerPath,
            'banner_video' => $videoPath,
            'media_type' => $validated['media_type'],
            'destination_url' => $validated['destination_url'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement created.');
    }

    public function edit(Advertisement $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Advertisement $ad)
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'banner_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480'],
            'media_type' => ['required', 'in:image,video'],
            'destination_url' => ['required', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $bannerPath = $ad->banner_image;
        $videoPath = $ad->banner_video;

        if ($request->boolean('remove_banner') && $bannerPath) {
            Storage::disk('public')->delete($bannerPath);
            $bannerPath = null;
        }

        if ($request->boolean('remove_video') && $videoPath) {
            Storage::disk('public')->delete($videoPath);
            $videoPath = null;
        }

        if ($request->hasFile('banner_image')) {
            if ($bannerPath) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner_image')->store('ads', 'public');
        }

        if ($request->hasFile('banner_video')) {
            if ($videoPath) {
                Storage::disk('public')->delete($videoPath);
            }
            $videoPath = $request->file('banner_video')->store('ads', 'public');
        }

        $ad->update([
            'brand_name' => $validated['brand_name'],
            'tagline' => $validated['tagline'] ?? null,
            'banner_image' => $bannerPath,
            'banner_video' => $videoPath,
            'media_type' => $validated['media_type'],
            'destination_url' => $validated['destination_url'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement updated.');
    }

    public function toggleActive(Advertisement $ad)
    {
        $ad->update(['is_active' => ! $ad->is_active]);

        return back()->with('success', 'Advertisement status updated.');
    }

    public function destroy(Advertisement $ad)
    {
        if ($ad->banner_image) {
            Storage::disk('public')->delete($ad->banner_image);
        }
        if ($ad->banner_video) {
            Storage::disk('public')->delete($ad->banner_video);
        }
        $ad->delete();

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement deleted.');
    }
}
