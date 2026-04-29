<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ArtworkController extends Controller
{
    public function index()
    {
        return view('admin.artworks.index'); // create later
    }

    public function create()
    {
        return view('admin.artworks.create'); // create later
    }

    public function store()
    {
        return back()->with('success', 'Artwork saved (UI only)');
    }

    public function show($id)
    {
        return view('admin.artworks.show'); // optional
    }

    public function edit($id)
    {
        return view('admin.artworks.edit');
    }

    public function update()
    {
        return back()->with('success', 'Artwork updated');
    }

    public function destroy()
    {
        return back()->with('success', 'Artwork deleted');
    }
}