<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class PageController extends Controller
{
    public function index()
    {
        $announcements = Announcement::all();

        return view('pages.home', [
            'announcements' => $announcements,
        ]);
    }
}
