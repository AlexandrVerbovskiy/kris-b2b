<?php

namespace App\Helpers;

use App\Jobs\TaskFillerJob;
use App\Jobs\Worker2Job;
use App\Models\DistributorName;
use App\Models\DistributorStatus;
use Illuminate\Support\Facades\DB;

trait DistributorHandleWrapperTrait
{
    use LoggerTrait;
    use FileWorksTrait;

    public $activeStatus = "active";
    public $unactiveStatus = "unactive";
    public $uploadingStatus = "upload";

    public function handleWrapper($distributor)
    {
        $distributor_number = $distributor->distributor_number;

        try {
            $distributor_name = DistributorName::where("distributor", "distributor $distributor_number")->first();
            $unactive_distributors = DistributorStatus::where("distributor", "distributor " . $distributor_number)->where("status", $this->unactiveStatus)->get();

            if (count($unactive_distributors) < 1) {
                return ["error" => true, "unshow" => true, "message" => "Can't activate distributor " . $distributor_number . " now! Distributor was activated previously!"];
            }

            DistributorStatus::where("distributor", "distributor " . $distributor_number)->update(["status" => "upload"]);

            if (isset($distributor->distributor_path) && is_dir(storage_path('app/' . $distributor->distributor_path))) {
                $this->deleteFilesFromFolders($distributor->distributor_path);
            }

            $res = $distributor->handle();

            if (array_key_exists("error", $res) && $res["error"]) {
                DistributorStatus::where("distributor", "distributor " . $distributor_number)->update(["status" => $this->unactiveStatus, "last_connection_success"=>false]);
                return ["error" => true, "message" => $res["message"]];
            }

            $res["data"]["distributor_name"] = $distributor_name->name;

            DistributorStatus::where("distributor", "distributor " . $distributor_number)->update(["status" => $this->activeStatus, "last_connection_success"=>true]);
            TaskFillerJob::dispatch(["distributor_data" => $res["data"]])->onQueue("task-filler");
            return ["error" => false];
        } catch (\Exception $e) {
            $this->logMessage($e->getMessage());
            DistributorStatus::where("distributor", "distributor " . $distributor_number)->update(["status" => $this->unactiveStatus, "last_connection_success"=>false]);
            return ["error" => true, "message" => $e->getMessage()];
        } finally {
            DB::disconnect('mysql');
        }
    }
}
