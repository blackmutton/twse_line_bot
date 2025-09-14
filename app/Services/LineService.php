<?php

namespace App\Services;

use Exception;
use GuzzleHttp\Client;
use LINE\Clients\MessagingApi\Api\MessagingApiApi;
use LINE\Clients\MessagingApi\Configuration;
use LINE\Clients\MessagingApi\Model\PushMessageRequest;
use LINE\Clients\MessagingApi\Model\TextMessage;
use Illuminate\Support\Facades\Log;

class LineService
{
    private string $channelAccessToken;

    public function __construct()
    {
        $this->channelAccessToken = config('line.bot.channel_access_token');
    }

    public function replyMessage(TwseService $twse, $to, $code)
    {
        try {
            $config = new Configuration();
            // Token for OAuth
            $config->setAccessToken($this->channelAccessToken);
            $messagingApi = new MessagingApiApi(new Client(), $config);

            $codeData = $twse->getOneStock($code);
            $textMessage = '';

            if (!$codeData['status']) {
                $textMessage = $codeData['message'];
            } else {
                $stock = $codeData['data'];
                $textMessage = "股票代碼:" . $stock['Code'] . "\n" .
                              "股票名稱:" . $stock['Name'] . "\n" .
                              "今日漲停價:" . $stock['TodayLimitUp'] . "\n" .
                              "今日開盤參考價:" . $stock['TodayOpeningRefPrice'] . "\n" .
                              "今日跌停價:" . $stock['TodayLimitDown'] . "\n" .
                              "前一日開盤參考價:" . $stock['PreviousDayOpeningRefPrice'] . "\n" .
                              "前一日收盤價:" . $stock['PreviousDayPrice'] . "\n" .
                              "前一日漲停價:" . $stock['PreviousDayLimitUp'] . "\n" .
                              "前一日跌停價:" . $stock['PreviousDayLimitDown'] . "\n" .
                              "最後交易日:" . $stock['LastTradingDay'] . "\n" .
                              "零股交易:" . $stock['AllowOddLotTrade'];
            }

            // 傳送訊息
            $messagingApi->pushMessage(new PushMessageRequest([
                'to' => $to,
                'messages' => [
                    new TextMessage([
                        'type' => 'text',
                        'text' => $textMessage
                    ])
                ]
            ]));

        } catch (Exception $e) {
            Log::error("Line發送失敗:" . $e->getMessage());
        }
    }
}
