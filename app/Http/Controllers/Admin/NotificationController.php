<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // LIST
    public function index()
    {
        $notifications = Notification::latest()->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    // MARK AS READ
    public function read($id)
    {
        $notification = Notification::findOrFail($id);

        $notification->update([
            'is_read' => true
        ]);

        return back();
    }

    // READ ALL
    public function readAll()
    {
        Notification::where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        return back();
    }

    // DELETE
    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();

        return back();
    }

    // DELETE ALL
    public function deleteAll()
    {
        Notification::truncate();

        return back();
    }
}
