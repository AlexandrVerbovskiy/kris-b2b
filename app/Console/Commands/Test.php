<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\FileWorksTrait;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command test';

    use FileWorksTrait;

    private $curl_arr = array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1
    );

    private function curlGetArrOptions()
    {
        $arr = $this->curl_arr;
        $arr[CURLOPT_CUSTOMREQUEST] = 'GET';
        return $arr;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $curl = curl_init();
            $curl_array = $this->curlGetArrOptions();
            $curl_array[CURLOPT_URL] = "https://api.telegram.org/bot5878051876:AAFPUbc21So8OP7HFhqYagLadizacrCBSzc/sendMessage?chat_id=-1001716757706&text=Все нормально, тест Кріса, до Бара це не відноситься";
            curl_setopt_array($curl, $curl_array);
            $response = curl_exec($curl);
            curl_close($curl);

            $need = ["name" => "test", "pass" => "test"];
            $filename = storage_path("app\\public\\test.csv");
            if (!file_exists($filename)) {
                $this->saveCsv([0 => $need], $filename, true);
            } else {
                $this->addRowToCsv($need, $filename);
            }
            return Command::SUCCESS;
        }catch (\Exception $e){
            $curl = curl_init();
            $curl_array = $this->curlGetArrOptions();
            $curl_array[CURLOPT_URL] = "https://api.telegram.org/bot5878051876:AAFPUbc21So8OP7HFhqYagLadizacrCBSzc/sendMessage?chat_id=-1001716757706&text=Помилка Кріса: ".$e->getMessage();
            curl_setopt_array($curl, $curl_array);
            $response = curl_exec($curl);
            curl_close($curl);
        }
    }
}
