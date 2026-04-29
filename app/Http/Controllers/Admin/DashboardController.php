<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function index()
    {
        return view('admin.admins', [
            'artworkCount' => 12,
            'storyCount' => 5,
            'commissionCount' => 7,
            'totalViews' => 1280,

            'recentActivity' => [
                [
                    'color' => 'pink',
                    'text' => 'You uploaded <strong>Twilight Bloom</strong>',
                    'time' => '2 minutes ago'
                ],
                [
                    'color' => 'green',
                    'text' => '<strong>Commission</strong> accepted',
                    'time' => '1 hour ago'
                ],
                [
                    'color' => 'purple',
                    'text' => 'Published story <strong>Echoes</strong>',
                    'time' => '3 hours ago'
                ],
            ]
        ]);
    }
}
