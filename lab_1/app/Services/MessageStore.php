<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class MessageStore
{
    private const KEY = 'polling_messages';
    private const COUNTER_KEY = 'polling_counter';

    public function all(): array
    {
        return array_map(function ($message) {
            return [
                'id' => $message['id'] ?? 0,
                'text' => $message['text'] ?? '',
                'user' => $message['user'] ?? 'مجهول',
                'time' => $message['time'] ?? '',
            ];
        }, Cache::get(self::KEY, []));
    }

    public function add(string $text, ?string $user = null): array
    {
        $id = Cache::increment(self::COUNTER_KEY);
        $message = [
            'id' => $id,
            'text' => $text,
            'user' => $user ?? 'مجهول',
            'time' => now()->format('H:i:s'),
        ];

        $messages = $this->all();
        $messages[] = $message;
        Cache::forever(self::KEY, $messages);

        return $message;
    }

    public function after(int $lastId): array
    {
        return array_values(array_filter($this->all(), function ($message) use ($lastId) {
            return $message['id'] > $lastId;
        }));
    }

    public function latestId(): int
    {
        $messages = $this->all();

        if (empty($messages)) {
            return 0;
        }

        return end($messages)['id'];
    }
}
