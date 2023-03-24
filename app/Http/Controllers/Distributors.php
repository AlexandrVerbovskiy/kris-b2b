<?php

namespace App\Http\Controllers;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\FileWorksTrait;
use App\Models\DistributorStatus;
use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use App\Models\Relation;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\File;
use function Illuminate\Events\queueable;

class Distributors
{
    private static $activeStatus = "active";
    private static $unactiveStatus = "unactive";
    private static $uploadingStatus = "upload";
    private $userAgent = " Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36";

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    private function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    private function canActivate()
    {
        $distributor = DistributorStatus::whereNot("status", "unactive")->get();
        if (count($distributor) > 0) return false;
        return true;
    }

    public function distributor1()
    {
        $distributor1 = new Distributor1();
        $res = $distributor1->handle();
        if(array_key_exists("error", $res) && $res["error"]){
            return $this->showError($res["message"]);
        }else{
            return json_encode($res);
        }
    }

    public function distributor2()
    {
        $distributor2 = new Distributor2();
        $res = $distributor2->handle();
        if(array_key_exists("error", $res) && $res["error"]){
            return $this->showError($res["message"]);
        }else{
            return json_encode($res);
        }
    }

    public function distributor3()
    {
        $key = $_GET['key'];
        $distributor3 = new Distributor3();
        $res = $distributor3->handle($key);
        if(array_key_exists("error", $res) && $res["error"]){
            return $this->showError($res["message"]);
        }else{
            return json_encode($res);
        }
    }

    public function distributor4()
    {
        return $this->showError("Can't activate distributor 4 now!");
    }
}
