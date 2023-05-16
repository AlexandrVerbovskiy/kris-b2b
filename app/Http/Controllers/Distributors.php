<?php

namespace App\Http\Controllers;

use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\LoggerTrait;

class Distributors
{
    use LoggerTrait;
    use DistributorHandleWrapperTrait;

    private function baseDistributor($distributor)
    {
        ini_set('memory_limit', '1024M');
        $res = $this->handleWrapper($distributor);
        if(array_key_exists("error", $res) && $res["error"]) return json_encode(["error" => true, "message" => $res["message"]]);
        return json_encode($res);
    }

    public function distributor1()
    {
        return $this->baseDistributor(new Distributor1());
    }

    public function distributor2()
    {
        return $this->baseDistributor(new Distributor2());
    }

    public function distributor3()
    {
        ini_set('memory_limit', '1024M');
        return $this->baseDistributor(new Distributor3($_GET['key']));
    }

    public function distributor4()
    {
        return $this->baseDistributor(new Distributor4());
    }
}
