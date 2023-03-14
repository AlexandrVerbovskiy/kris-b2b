<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Relation;
use App\Models\StructureField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index(){
        if(!Auth::user())return $this->view('auth.login');
        return $this->view('admin');
    }

    public function admin(){
        return $this->view('admin');
    }

    public function settings(){
        //return $this->view('settings', ['options'=>Option::all(), 'structure_fields'=>StructureField::all()]);
        return $this->view('settings', ['options'=>Option::all(), 'relations'=>Relation::all()]);
    }

    public function login(){
        return $this->view('auth.login');
    }

    public function registration(){
        return $this->view('auth.registration');
    }

    public function changeOption(Request $request){
        $data = json_decode($request->getContent(), true);
        return $this->baseChange($data, "Option", ["value"], "key", false);
    }

    public function changeStructureField(Request $request){
        $data = json_decode($request->getContent(), true);
        return $this->baseChange($data, "StructureField", ["key"]);
    }

    public function removeStructureField(Request $request){
        $data = json_decode($request->getContent(), true);
        return $this->baseRemove($data, "StructureField");
    }

    public function changeRelation(Request $request){
        $data = json_decode($request->getContent(), true);
        return $this->baseChange($data, "Relation", ["db_key", "file_key", "file_type"]);
    }

    public function removeRelation(Request $request){
        $data = json_decode($request->getContent(), true);
        return $this->baseRemove($data, "Relation");
    }
}
