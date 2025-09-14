<?php

namespace App\Services;

use Exception;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwseService{
    protected $url='https://openapi.twse.com.tw/v1/exchangeReport/TWT84U';

    public function init(){
        try{
            $response=Http::get($this->url);
 /*
            *會得到
            * [
            *   [
            *    "Code": "string",//股票代碼
            *    "Name": "string",//股票名稱
            *    "TodayLimitUp": "string",//今日漲停價
            *    "TodayOpeningRefPrice": "string",//今日開盤參考價
            *    "TodayLimitDown": "string",//今日跌停價
            *    "PreviousDayOpeningRefPrice": "string",//前一日開盤參考價
            *    "PreviousDayPrice": "string",//前一日收盤價
            *    "PreviousDayLimitUp": "string",//前一日漲停價
            *    "PreviousDayLimitDown": "string",//前一日跌停價
            *    "LastTradingDay": "string",//最後交易日
            *    "AllowOddLotTrade": "string"//零股交易
            *   ]
            *]
            */
            if ($response->successful()) {
                return ['status'=>true,'data'=>$response->json()];
            }

            return ['status'=>false,'message'=>"未連接到股票api"];

        }catch(Exception $e){
            Log::error($e->getMessage());
            return ['status'=>false,'message'=>'API 連線發生錯誤'];
        }
    }

    public function getOneStock($code){
        $all=$this->init();

        if(!$all['status']||!isset($all['data'])){
            return $all; // 如果 API 連線失敗，直接回傳錯誤
        }

        foreach($all['data'] as $stock){
            // 完全匹配股票代碼
            if($stock['Code'] === $code){
                return ['status'=>true,'data'=>$stock];
            }

            // 股票名稱模糊搜尋
            if(strpos($stock['Name'],$code) !== false){
                return ['status'=>true,'data'=>$stock];
            }
        }

        // 迴圈結束後都沒找到，才回傳錯誤
        return ['status'=>false,'message'=>'查無此股票'];
    }
}