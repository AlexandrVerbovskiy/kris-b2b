<?php

namespace App\Http\Controllers;

use App\Helpers\ApiKeyGenerateTrait;
use App\Models\DistributorStatus;
use App\Models\Option;
use App\Models\Relation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    use ApiKeyGenerateTrait;

    public function truncateUsers()
    {
        User::truncate();
        Auth::logout();
        return "success";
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
        if (!Auth::user()) return $this->view('auth.login');
        return $this->view('admin', ['distributors' => DistributorStatus::all()]);
    }

    public function admin()
    {
        return $this->view('admin', ['distributors' => DistributorStatus::all()]);
    }

    public function settings()
    {
        //return $this->view('settings', ['options'=>Option::all(), 'relations' => Relation::all(), 'structure_fields'=>StructureField::all()]);
        return $this->view('settings', ['options' => Option::all()]);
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
        $data = json_decode($request->getContent(), true);
        $res = $this->baseChange($data, "Option", ["value"], "key", false);

        if (!$res['error'] && ($data['key'] == "ragic login" || $data['key'] == "ragic password")) {
            $key_info = $this->updateApiKey();
            if ($key_info['error']) return json_encode($this->showError($key_info['message']));
            $res['data'] = array_merge($res['data'], ['key' => $key_info['key']]);
        }
        return json_encode($res);
    }

    public function changeStructureField(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return json_encode($this->baseChange($data, "StructureField", ["key"]));
    }

    public function removeStructureField(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return json_encode($this->baseRemove($data, "StructureField"));
    }

    public function changeRelation(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return json_encode($this->baseChange($data, "Relation", ["db_key", "file_key", "file_type"]));
    }

    public function removeRelation(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        return json_encode($this->baseRemove($data, "Relation"));
    }
}
