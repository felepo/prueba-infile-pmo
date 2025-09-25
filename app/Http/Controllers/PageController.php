<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class PageController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->get();

        return view('pages.home', [
            'announcements' => $announcements,
        ]);
    }

    public function announcements()
    {
        return view('pages.create-announcements');
    }

    public function categories()
    {
        return view('pages.create-categories');
    }

    public function viewAnnouncement(Announcement $announcement)
    {
        return view('pages.view-announcements', [
            'announcement' => $announcement,
        ]);
    }
}
