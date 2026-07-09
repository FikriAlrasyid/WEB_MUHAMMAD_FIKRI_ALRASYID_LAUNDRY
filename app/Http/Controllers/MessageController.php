<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    private function getAllowedRoles()
    {
        return ['admin', 'operator', 'pimpinan'];
    }

    public function index(Request $request)
    {
        $me = Auth::user();
        $allowedRoles = $this->getAllowedRoles();

        if (empty($allowedRoles)) {
            abort(403, 'Akses ditolak.');
        }

        // Get all users who have the allowed roles
        $users = User::whereIn('role', $allowedRoles)
            ->where('id', '!=', $me->id)
            ->orderBy('name', 'asc')
            ->get();

        // Calculate unread counts for each contact
        foreach ($users as $user) {
            $user->unread_count = Message::where('sender_id', $user->id)
                ->where('receiver_id', $me->id)
                ->where('is_read', false)
                ->count();
        }

        $activeUser = null;
        $messages = collect();

        if ($request->has('user_id')) {
            $activeUser = User::whereIn('role', $allowedRoles)
                ->where('id', '!=', $me->id)
                ->findOrFail($request->user_id);

            // Fetch chat history
            $messages = Message::where(function ($q) use ($me, $activeUser) {
                $q->where('sender_id', $me->id)->where('receiver_id', $activeUser->id);
            })->orWhere(function ($q) use ($me, $activeUser) {
                $q->where('sender_id', $activeUser->id)->where('receiver_id', $me->id);
            })->orderBy('created_at', 'asc')->get();

            // Mark received messages from this user as read
            Message::where('sender_id', $activeUser->id)
                ->where('receiver_id', $me->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('messages.index', compact('users', 'activeUser', 'messages'));
    }

    public function store(Request $request)
    {
        $me = Auth::user();
        $allowedRoles = $this->getAllowedRoles();

        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:5000',
        ]);

        // Check if receiver is allowed
        $receiver = User::whereIn('role', $allowedRoles)
            ->where('id', '!=', $me->id)
            ->findOrFail($request->receiver_id);

        Message::create([
            'sender_id' => $me->id,
            'receiver_id' => $receiver->id,
            'message' => $request->message,
            'is_read' => false,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('messages.index', ['user_id' => $receiver->id]);
    }
}
