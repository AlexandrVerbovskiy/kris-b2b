<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Contracts\View\Factory as ViewFactory;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private $site_name = 'Navbar';
    private $site_logo = 'https://tailwindui.com/img/logos/workflow-mark-indigo-500.svg';

    public function view($view = null, $data = [], $merge_data = [])
    {
        $factory = app(ViewFactory::class);

        $temp = ['site_name' => $this->site_name, 'site_logo' => $this->site_logo];
        $data = array_merge($data, $temp);

        if (func_num_args() === 0) {
            return $factory;
        }

        return $factory->make($view, $data, $merge_data);
    }

    public function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    public function showSuccess($message, $data)
    {
        return json_encode(["error" => false, "message" => $message, 'data' => $data]);
    }

    protected function baseRemove($data, $type)
    {
        $type = "App\Models\\" . $type;
        if (!isset($data['id']) || is_null($data['id'])) return $this->showError("No " . strtolower($type) . " found");

        try {
            $result = call_user_func_array([$type, 'where'], ['id', '=', $data['id']]);
            call_user_func([$result, 'delete']);
            return $this->showSuccess("$type deleted success", ['id' => $data['id']]);
        } catch (\Exception $e) {
            file_put_contents("log.txt", $e->getMessage());
            return $this->showError("Something went wrong");
        }
    }

    protected function baseChange($data, $base_type, $fields, $key = "id", $can_be_new = true)
    {
        $type = "App\Models\\" . $base_type;
        if (!$can_be_new) {
            if (!isset($data[$key]) || is_null($data[$key])) return $this->showError("No " . strtolower($base_type) . "s found");
        } else {
            if (!isset($data[$key]) || is_null($data[$key])) $data[$key] = -1;
        }

        try {
            if (!$can_be_new) {
                $result = call_user_func_array([$type, 'where'], [$key, '=', $data[$key]]);
                $elem = call_user_func([$result, 'first']);
                if (is_null($elem)) return $this->showError("No " . strtolower($base_type) . "s found");
            }
            
            $result = call_user_func_array([$type, 'where'], [$key, '=', $data[$key]]);
            $elem = call_user_func([$result, 'firstOrNew']);
            foreach ($fields as $field) {
                $elem->$field = $data[$field];
            }
            $elem->save();

            return $this->showSuccess("$base_type successfully saved", [strtolower($base_type) => $elem]);
        } catch (\Exception $e) {
            file_put_contents("log.txt", $e->getMessage());
            return $this->showError("Something went wrong");
        }
    }
}
