<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function dashboard()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('dashboard', compact('users'));
    }

    public function index($userId)
    {
        $user = User::findOrFail($userId);

        $messages = Message::where(function($q) use ($userId) {
    $q->where('sender_id', Auth::id())
      ->where('receiver_id', $userId);
})->orWhere(function($q) use ($userId) {
    $q->where('sender_id', $userId)
      ->where('receiver_id', Auth::id());
})
->orderBy('created_at', 'asc') // oldest messages first
->get();


        return view('chat.index', compact('messages', 'userId'));
    }

    public function send(Request $request, $userId)
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $userId,
            'message' => $request->message,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return ['status' => 'Message sent!'];
    }
}
