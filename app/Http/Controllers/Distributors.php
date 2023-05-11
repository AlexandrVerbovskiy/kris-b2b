<?php

namespace App\Http\Controllers;

use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Models\DistributorStatus;
use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\RagicTrait;
use Illuminate\Support\Facades\DB;


class Distributors
{
    private static $activeStatus = "active";
    private static $unactiveStatus = "unactive";
    private static $uploadingStatus = "upload";
    private $userAgent = " Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/109.0.0.0 Safari/537.36";

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;
    use LoggerTrait;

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
        ini_set('memory_limit', '1024M');
        try {
            $distributor1 = new Distributor1();
            $res = $distributor1->handle();
            if (array_key_exists("error", $res) && $res["error"]) {
                return $this->showError($res["message"]);
            } else {
                return json_encode($res);
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return $this->showError($e->getMessage());
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function distributor2()
    {
        ini_set('memory_limit', '1024M');
        try {
            $distributor2 = new Distributor2();
            $res = $distributor2->handle();
            if (array_key_exists("error", $res) && $res["error"]) {
                return $this->showError($res["message"]);
            } else {
                return json_encode($res);
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return $this->showError($e->getMessage());
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function distributor3()
    {
        ini_set('memory_limit', '1024M');
        try {
            $key = $_GET['key'];
            $distributor3 = new Distributor3();
            $res = $distributor3->handle($key);
            if (array_key_exists("error", $res) && $res["error"]) {
                return $this->showError($res["message"]);
            } else {
                return json_encode($res);
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return $this->showError($e->getMessage());
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function distributor4()
    {
        ini_set('memory_limit', '1024M');
        try {
            $distributor4 = new Distributor4();
            $res = $distributor4->handle();
            if (array_key_exists("error", $res) && $res["error"]) {
                return $this->showError($res["message"]);
            } else {
                return json_encode($res);
            }
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return $this->showError($e->getMessage());
        } finally {
            DB::disconnect('mysql');
        }
    }
}
