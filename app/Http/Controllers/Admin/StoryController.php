<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index()
    {
        return view('admin.storyworks.index');
    }

    public function create()
    {
        return view('admin.storyworks.create');
    }

    public function store()
    {
        return back()->with('success', 'Story saved');
    }

    public function edit($id)
    {
        return view('admin.storyworks.edit');
    }

    public function update()
    {
        return back()->with('success', 'Story updated');
    }

    public function destroy()
    {
        return back()->with('success', 'Story deleted');
    }
}
