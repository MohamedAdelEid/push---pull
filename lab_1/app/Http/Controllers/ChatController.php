<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Services\MessageStore;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private $messages;

    public function __construct(MessageStore $messages)
    {
        $this->messages = $messages;
    }

    public function index()
    {
        return view('websocket', [
            'messages' => $this->messages->all(),
            'lastId' => $this->messages->latestId(),
        ]);
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'text' => 'required|string|max:255',
            'user' => 'required|string|max:50',
        ]);

        $message = $this->messages->add($data['text'], $data['user']);

        broadcast(new MessageSent($message));

        return response()->json($message);
    }
}
