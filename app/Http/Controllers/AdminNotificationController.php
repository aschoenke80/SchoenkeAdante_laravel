<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        $users = User::query()->orderBy('name')->get();

        return view('admin.notifications.index', [
            'notifications' => $notifications,
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:info,success,warning,danger'],
            'link' => ['nullable', 'string', 'max:500'],
            'user_id' => ['nullable', 'exists:users,id'],
            'is_global' => ['nullable', 'boolean'],
        ]);

        $validated['is_global'] = $request->has('is_global');

        if ($validated['is_global']) {
            $validated['user_id'] = null;
        }

        Notification::query()->create($validated);

        return back()->with('success', 'Notification sent.');
    }

    public function destroy(Notification $notification): RedirectResponse
    {
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }
}
