<?php

namespace Modules\Realtime\Services;

use Modules\Realtime\Models\LeagueChatMessageModel;

class ChatService
{
    protected $model;
    protected $broadcast;

    public function __construct()
    {
        $this->model     = new LeagueChatMessageModel();
        $this->broadcast = new RealtimeBroadcastService();
    }

    public function send(int $leagueId, int $userId, string $message): array
    {
        $message = $this->sanitize($message);

        if (strlen($message) === 0 || strlen($message) > 1000) {
            throw new \RuntimeException('Messaggio non valido');
        }

        $id = $this->model->insert([
            'league_id' => $leagueId,
            'user_id'   => $userId,
            'message'   => $message,
        ]);

        $record = $this->model->find($id);

        $this->broadcast->chatMessage($leagueId, [
            'id'      => $id,
            'user_id' => $userId,
            'message' => $message,
            'time'    => $record['created_at'] ?? date('Y-m-d H:i:s'),
        ]);

        return $record ?? [];
    }

    public function getMessages(int $leagueId, int $limit = 100): array
    {
        return array_reverse($this->model->getByLeague($leagueId, $limit));
    }

    protected function sanitize(string $text): string
    {
        return htmlspecialchars(strip_tags(trim($text)), ENT_QUOTES, 'UTF-8');
    }
}
