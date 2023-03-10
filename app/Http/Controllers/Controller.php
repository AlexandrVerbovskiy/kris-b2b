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

    public function view($view = null, $data = [], $mergeData = [])
    {
        $factory = app(ViewFactory::class);

        $temp = ['site_name' => $this->site_name, 'site_logo' => $this->site_logo];
        $data = array_merge($data, $temp);

        if (func_num_args() === 0) {
            return $factory;
        }

        return $factory->make($view, $data, $mergeData);
    }

    public function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    public function showSuccess($message, $data)
    {
        return json_encode(["error" => false, "message" => $message, 'data' => $data]);
    }
}
