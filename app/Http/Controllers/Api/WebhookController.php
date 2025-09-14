<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WebhookService;
use Exception;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected WebhookService $webhookService;

    public function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    /**
     * 接收 LINE Webhook
     */
    public function handle(Request $request)
    {
        // 驗證 LINE Webhook 簽名
        if (!$this->verifySignature($request)) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $events = $request->input('events', []);

        if (empty($events)) {
            return response()->json(['message' => 'No events'], 200);
        }

        try {
            // 交給 WebhookService 處理
            $this->webhookService->handleEvents($events);
        } catch (Exception $e) {
            Log::error('Webhook處理錯誤: ' . $e->getMessage());
            return response()->json(['error' => 'Processing failed'], 500);
        }

        return response()->json(['message' => 'OK'], 200);
    }

    /**
     * 驗證 LINE Webhook 簽名
     */
    private function verifySignature(Request $request): bool
    {
        $channelSecret = config('line.bot.channel_secret');
        $httpRequestBody = $request->getContent();
        $hash = hash_hmac('sha256', $httpRequestBody, $channelSecret, true);
        $signature = base64_encode($hash);
        $xLineSignature = $request->header('x-line-signature');

        return hash_equals($signature, $xLineSignature ?? '');
    }
}