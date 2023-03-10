<?php

namespace App\Http\Controllers;

use App\Models\Option;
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

    public function options(){
        return $this->view('options', ['options'=>Option::all(), 'structure_fields'=>StructureField::all()]);
    }

    public function login(){
        return $this->view('auth.login');
    }

    public function registration(){
        return $this->view('auth.registration');
    }

    public function changeOption(Request $request){
        $data = json_decode($request->getContent(), true);

        if(!isset($data['key'])||is_null($data['key'])) $this->showError("No options found");

        try {
            $option = Option::where(['key' => $data['key']])->first();
            if(is_null($option)) return $this->showError("No options found");

            $option = Option::firstOrNew(['key' => $data['key']]);
            $option->value = $data['value'];
            $option->save();

            return $this->showSuccess("Option successfully saved", ['option' => $option]);
        } catch (\Exception $e) {
            file_put_contents("log.txt", $e->getMessage());
            return $this->showError("Something went wrong");
        }
    }

    public function changeStructureField(Request $request){
        $data = json_decode($request->getContent(), true);

        if(!isset($data['id'])||is_null($data['id'])) $this->showError("No fields found");

        try {
            $field = StructureField::where(['id' => $data['id']])->firstOrNew();
            $field->key = $data['key'];
            $field->save();

            return $this->showSuccess("Structure successfully saved", ['field' => $field]);
        } catch (\Exception $e) {
            file_put_contents("log.txt", $e->getMessage());
            return $this->showError("Something went wrong");
        }
    }
}
