<?php

namespace App\Console\Commands;

use App\Helpers\LoggerTrait;
use Illuminate\Console\Command;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramTest extends Command
{
    protected $signature = 'command:telegram';
    protected $description = 'Command telegram info';

    use LoggerTrait;

    public function handle()
    {
       /* $bot = Telegram::bot();
        $response = $bot->getUpdates();

        $chatIds = [];
        foreach ($response as $update) {
            if (isset($update['message']['chat']['id'])) {
                $chatId = $update['message']['chat']['id'];
                if (!in_array($chatId, $chatIds)) {
                    $chatIds[] = $chatId;
                }
            }
        }
        var_dump("Chat ids:");
        var_dump($chatIds);*/
        $this->sendTelegramMessage("Test");
    }
}
