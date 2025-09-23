<?php

namespace App\Http\Controllers;
use App\Models\Announcement;

use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcement = Announcement::all();

        return $announcement;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string',
            'image' => 'string',
            'description' => 'string',
            'content' => 'string',
            'author' => 'string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $announcement = Announcement::create([
            'title' => $validatedData['title'],
            'image' => $validatedData['image'],
            'description' => $validatedData['description'],
            'content' => $validatedData['content'],
            'author' => $validatedData['author'],
            'category_id' => $validatedData['category_id'],
        ]);

        return $announcement;
    }

    public function show(Announcement $announcement)
    {
        return $announcement;
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($request->validate([
            'title' => 'required|string',
            'image' => 'string',
            'description' => 'string',
            'content' => 'string',
            'author' => 'string',
        ]));

        return $announcement;
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return "done";
    }
}
