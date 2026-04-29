<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index()
    {
        return view('admin.commissions.index');
    }

    public function show($id)
    {
        return view('admin.commissions.show');
    }

    public function update()
    {
        return back()->with('success', 'Commission updated');
    }
}
