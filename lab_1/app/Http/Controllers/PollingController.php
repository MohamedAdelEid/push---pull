<?php

namespace App\Http\Controllers;

use App\Services\MessageStore;
use Illuminate\Http\Request;

class PollingController extends Controller
{
    private $messages;

    public function __construct(MessageStore $messages)
    {
        $this->messages = $messages;
    }

    public function index()
    {
        return view('home');
    }

    public function shortPolling()
    {
        return view('short-polling');
    }

    public function longPolling()
    {
        return view('long-polling');
    }

    public function send(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);

        $message = $this->messages->add($request->text);

        return response()->json($message);
    }

    public function shortPoll(Request $request)
    {
        $lastId = (int) $request->query('last_id', 0);

        return response()->json([
            'messages' => $this->messages->after($lastId),
        ]);
    }

    public function longPoll(Request $request)
    {
        $lastId = (int) $request->query('last_id', 0);
        $timeout = 25;
        $start = time();

        while (time() - $start < $timeout) {
            $newMessages = $this->messages->after($lastId);

            if (!empty($newMessages)) {
                return response()->json([
                    'messages' => $newMessages,
                ]);
            }

            usleep(500000);
        }

        return response()->json([
            'messages' => [],
        ]);
    }
}
