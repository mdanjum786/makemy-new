<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderByDesc('created_at')->get();
        return view('admin.announcement.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcement.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string',
            'message' => 'required|string',
            'is_active' => 'nullable',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);

        $data['is_active'] = $request->has('is_active');
        Announcement::create($data);
        return redirect()->route('admin.announcement.index')->with('success','Announcement created');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.announcement.edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'nullable|string',
            'message' => 'required|string',
            'is_active' => 'nullable',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);
        $data['is_active'] = $request->has('is_active');
        $ann = Announcement::findOrFail($id);
        $ann->update($data);
        return redirect()->route('admin.announcement.index')->with('success','Announcement updated');
    }

    public function destroy($id)
    {
        $ann = Announcement::findOrFail($id);
        $ann->delete();
        return redirect()->route('admin.announcement.index')->with('success','Announcement deleted');
    }

    public function activate($id)
    {
        // deactivate others
        Announcement::where('is_active', true)->update(['is_active' => false]);
        $ann = Announcement::findOrFail($id);
        $ann->is_active = true;
        $ann->save();
        return redirect()->route('admin.announcement.index')->with('success','Announcement activated');
    }
}
