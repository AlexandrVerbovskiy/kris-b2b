<?php

namespace App\Http\Controllers;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\LoggerTrait;
use App\Jobs\TestJob;
use App\Models\DistributorCookies;
use App\Models\DistributorName;
use App\Models\DistributorStatus;
use App\Models\Option;
use App\Models\Relation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    use ApiKeyGenerateTrait;
    use LoggerTrait;

    public function truncateUsers()
    {
        User::truncate();
        Auth::logout();
        return "success";
    }

    private function getDistributorsNames()
    {
        $distributors_names = DistributorName::all();
        $res = [];
        foreach ($distributors_names as $distributor_name) $res[$distributor_name->distributor] = $distributor_name->name;
        return $res;
    }

    private function updateApiKey()
    {
        $login = Option::where("key", "ragic login")->first()->value;
        $password = Option::where("key", "ragic password")->first()->value;
        $res_generating_key = $this->generateKey($login, $password);
        if (!$res_generating_key['error']) {
            Option::where("key", "ragic api key")->update(["value" => $res_generating_key['key']]);
        }
        return $res_generating_key;
    }

    public function regenerateApiKey()
    {
        $res_generating_key = $this->updateApiKey();
        if (!$res_generating_key['error'])
            return json_encode(['error' => false, 'data' => $res_generating_key['key']]);
        return json_encode($res_generating_key);
    }

    public function index()
    {
        try {
            if (!Auth::user()) return $this->view('auth.login');
            $distributors = DistributorStatus::all();
            $cookies = DistributorCookies::where("distributor", "distributor 5")->first();

            foreach ($distributors as $distributor) {
                if ($distributor->distributor == "distributor 5") {
                    if ($distributor->status == "upload" && !is_null($cookies->error)) {
                        $distributor->message = $cookies->error;
                        $distributor->status = "error";
                    }
                }
            }

            return $this->view('admin', ['distributors' => $distributors, "distributors_names" => $this->getDistributorsNames()]);
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function settings()
    {
        $options = Option::orderByRaw("CASE WHEN `key` LIKE '%ragic%' THEN 2 ELSE 1 END")->get();

        try {
            //return $this->view('settings', ['options'=>Option::all(), 'relations' => Relation::all(), 'structure_fields'=>StructureField::all()]);
            return $this->view('settings', ['relations' => Relation::all(), 'options' => $options, "distributors_names" => $this->getDistributorsNames()]);
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function newSettings(){
        try {
            return $this->view('new-settings', ['relations' => Relation::all(), 'options' => Option::get(), "distributors_names" => $this->getDistributorsNames()]);
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function login()
    {
        return $this->view('auth.login');
    }

    public function registration()
    {
        return $this->view('auth.registration');
    }

    public function changeOption(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            $res = $this->baseChange($data, "Option", ["value"], "key", false);
            return json_encode($res);
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function changeDistributorName(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            $res = $this->baseChange($data, "DistributorName", ["name"], "distributor", false);
            return json_encode($res);
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function changeStructureField(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            return json_encode($this->baseChange($data, "StructureField", ["key"]));
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function removeStructureField(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            return json_encode($this->baseRemove($data, "StructureField"));
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function changeRelation(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            return json_encode($this->baseChange($data, "Relation", ["db_key", "file_key", "file_type"]));
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }

    public function removeRelation(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            return json_encode($this->baseRemove($data, "Relation"));
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            return abort(500);
        } finally {
            DB::disconnect('mysql');
        }
    }
}
