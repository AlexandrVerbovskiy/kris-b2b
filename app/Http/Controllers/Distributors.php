<?php

namespace App\Http\Controllers;

use App\Console\Kernel;
use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\DistributorParsers\Distributor1;
use App\Helpers\DistributorParsers\Distributor2;
use App\Helpers\DistributorParsers\Distributor3;
use App\Helpers\DistributorParsers\Distributor4;
use App\Helpers\DistributorParsers\Distributor5;
use App\Helpers\LoggerTrait;
use App\Jobs\Distributor5Job;
use App\Models\DistributorCookies;
use App\Models\DistributorStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class Distributors
{
    use LoggerTrait;
    use DistributorHandleWrapperTrait;

    protected $artisan;

    public function __construct(Kernel $artisan)
    {
        $this->artisan = $artisan;
    }

    private function baseDistributor($distributor)
    {
        ini_set('memory_limit', '1024M');
        $res = $this->handleWrapper($distributor);
        if (array_key_exists("error", $res) && $res["error"]) return json_encode(["error" => true, "message" => $res["message"]]);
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

    public function distributor5()
    {
        $cookies = DistributorCookies::where("distributor", "distributor 5")->first();
        if (!is_null($cookies->error)) return json_encode(["error" => true, "message" => $cookies->error]);

        $distributor = new Distributor5();
        $res_test = $distributor->basePage();
        if(array_key_exists("error", $res_test) && $res_test["error"]) return json_encode($res_test);

        DistributorStatus::where("distributor", "distributor 5")->update(["status" => "upload"]);

        Distributor5Job::dispatch()->onQueue("distributor");
        return json_encode(["error" => false, "data" => []]);
    }
}
