<?php

namespace App\Http\Controllers\Works;

use App\Http\Controllers\Controller;
use App\Models\Artworks\Artworks;
use App\Models\Artworks\Artworks_Tags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ArtworksController extends Controller
{
    public function index()
    {
        $artworks = Artworks::with('tags')
            ->latest()
            ->get();

        return view('admin.artworks', compact('artworks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:digital,traditional,fanart,oc',
            'status'      => 'required|in:draft,published',
            'medium'      => 'nullable|string|max:255',
            'tags'        => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $imagePath = null;

            // Determine admin id: prefer session('admin_id') (custom admin auth),
            // fall back to auth()->user() if available.
            $sessionAdminId = session('admin_id');
            $currentUser    = auth()->user();

            if (!$sessionAdminId && !$currentUser) {
                return redirect()
                    ->route('artworks.index')
                    ->with('error', 'You must be logged in to upload artworks.');
            }

        if ($request->hasFile('image')) {
            $image       = $request->file('image');
            $filename    = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destination = public_path('uploads/artworks');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $image->move($destination, $filename);
            $imagePath = 'uploads/artworks/' . $filename;
        }

            $adminId = $sessionAdminId ?? ($currentUser->admin_id ?? $currentUser->id ?? null);

        $artwork = Artworks::create([
            'admin_id'    => $adminId,
            'title'       => $request->title,
            'description' => $request->description,
            'image_path'  => $imagePath,
            'category'    => $request->category,
            'status'      => $request->status,
            'medium'      => $request->medium,
            'views'       => 0,
        ]);

        if ($request->filled('tags')) {
            foreach (explode(',', $request->tags) as $tag) {
                $cleanTag = trim($tag);
                if ($cleanTag !== '') {
                    Artworks_Tags::create([
                        'art_id'   => $artwork->art_id,
                        'tag_name' => $cleanTag,
                    ]);
                }
            }
        }

        return redirect()
            ->route('artworks.index')
            ->with('success', 'Artwork uploaded successfully.');
    }

    public function update(Request $request, $id)
    {
        $artwork = Artworks::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|in:digital,traditional,fanart,oc',
            'status'      => 'required|in:draft,published',
            'medium'      => 'nullable|string|max:255',
            'tags'        => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($artwork->image_path && File::exists(public_path($artwork->image_path))) {
                File::delete(public_path($artwork->image_path));
            }

            $image       = $request->file('image');
            $filename    = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destination = public_path('uploads/artworks');

            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }

            $image->move($destination, $filename);
            $artwork->image_path = 'uploads/artworks/' . $filename;
        }

        $artwork->title       = $request->title;
        $artwork->description = $request->description;
        $artwork->category    = $request->category;
        $artwork->status      = $request->status;
        $artwork->medium      = $request->medium;
        $artwork->save();

        // Replace tags
        Artworks_Tags::where('art_id', $artwork->art_id)->delete();

        if ($request->filled('tags')) {
            foreach (explode(',', $request->tags) as $tag) {
                $cleanTag = trim($tag);
                if ($cleanTag !== '') {
                    Artworks_Tags::create([
                        'art_id'   => $artwork->art_id,
                        'tag_name' => $cleanTag,
                    ]);
                }
            }
        }

        return redirect()
            ->route('artworks.index')
            ->with('success', 'Artwork updated successfully.');
    }

    public function destroy($id)
    {
        $artwork = Artworks::findOrFail($id);

        if ($artwork->image_path && File::exists(public_path($artwork->image_path))) {
            File::delete(public_path($artwork->image_path));
        }

        Artworks_Tags::where('art_id', $artwork->art_id)->delete();
        $artwork->delete();

        // Return JSON for fetch requests, redirect otherwise
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('artworks.index')
            ->with('success', 'Artwork deleted successfully.');
    }

    public function gallery()
    {
        $artworks = Artworks::with('tags')
            ->where('status', 'published')
            ->latest()
            ->get();

        $tags = Artworks_Tags::query()
            ->select('tag_name')
            ->distinct()
            ->orderBy('tag_name')
            ->pluck('tag_name');

        return view('home.gallery', compact('artworks', 'tags'));
    }

    public function show($id)
    {
        $artwork = Artworks::with('tags')->findOrFail($id);
        $artwork->increment('views');

        return view('home.artwork-details', compact('artwork'));
    }

    /**
     * Return latest published artworks as JSON for client-side polling.
     */
    public function latest()
    {
        $artworks = Artworks::with('tags')
            ->where('status', 'published')
            ->latest()
            ->take(50)
            ->get()
            ->map(function ($a) {
                // tags may be stored under 'tag_name' on the pivot model
                $tags = [];
                if ($a->tags && $a->tags->count()) {
                    // try common keys
                    $tags = $a->tags->map(function ($t) {
                        return $t->tag_name ?? $t->name ?? null;
                    })->filter()->values()->all();
                }

                return [
                    'art_id' => $a->art_id,
                    'title' => $a->title,
                    'description' => $a->description,
                    'image_url' => $a->image_path ? asset($a->image_path) : null,
                    'tags' => $tags,
                ];
            });

        return response()->json($artworks);
    }
}