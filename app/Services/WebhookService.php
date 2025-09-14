<?php

namespace App\Services;


class WebhookService
{
    protected LineService $lineService;
    protected TwseService $twseService;

    public function __construct(LineService $lineService, TwseService $twseService)
    {
        $this->lineService = $lineService;
        $this->twseService = $twseService;
    }

    /**
     * 處理 LINE Webhook 事件
     *
     * @param array $events
     * @return void
     */
    public function handleEvents(array $events): void
    {
        foreach ($events as $event) {
            // 確認是 message 事件
            if ($event['type'] === 'message' && $event['message']['type'] === 'text') {
                $userId = $event['source']['userId'] ?? null;
                $text = trim($event['message']['text']);

                if ($userId && $text) {
                    // 呼叫 LineService 回覆訊息
                    $this->lineService->replyMessage($this->twseService, $userId, $text);
                }
            }
        }
    }
}
