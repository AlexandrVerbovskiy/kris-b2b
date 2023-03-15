<?php

namespace App\Http\Controllers;

use App\Helpers\FileWorksTrait;
use App\Models\DistributorStatus;
use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\RagicTrait;
use App\Models\Option;
use App\Models\Relation;
use App\Models\TempDestributor1Data;
use App\Models\TempDestributor1RagicData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Distributors
{
    private static $activeStatus = "active";
    private static $unactiveStatus = "unactive";

    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;

    private function showError($message)
    {
        return json_encode(["error" => true, "message" => $message]);
    }

    private function canActivate($number)
    {
        $distributor = DistributorStatus::where("distributor", "distributor $number")->first();
        return ['can_activate' => $distributor->status == self::$unactiveStatus, 'status' => $distributor->status];
    }

    private function changeDistributorStatus($number, $new_status)
    {
        DistributorStatus::where("distributor", "distributor $number")->update(["status" => $new_status]);
    }

    private function getOption($key)
    {
        return Option::where("key", $key)->first()->value;
    }

    private function getDistributorRelations($number)
    {
        $relations = Relation::where("file_type", "distributor $number")->get();
        $res = [];
        foreach ($relations as $relation) $res[$relation->file_key] = $relation->db_key;
        return $res;
    }

    public function distributor1()
    {
        try {
            $distributor_number = 1;
            $unzipper_path = "public\distributor" . $distributor_number;

            //перевірка чи не оновлюється зара база від цього дистрибутера(щоб не виникло якихось накладок чи збоїв)
            $resCanActivate = $this->canActivate($distributor_number);
            if (!$resCanActivate['can_activate']) return $this->showError("Can't activate distributor $distributor_number now!" . $resCanActivate['status']);

            //отримання ключових значень
            $key = $this->getOption("ragic api key");
            $user_name = $this->getOption("ragic user name");
            $tab_name = $this->getOption("ragic tab name");
            $table_name = $this->getOption("ragic table name");
            $archive_path = $this->getOption("distributor 1 link");
            $relations = $this->getDistributorRelations($distributor_number);

            //вказуємо, що зара відбувається оновлення даних з цього дистрибютера
            $this->changeDistributorStatus(1, self::$activeStatus);

            //отримуємо інформацію про відношення назв стовпців в ragic та їх id
            $tab_info = $this->getTableByUserTable($user_name, $tab_name, $table_name, $key);

            if($tab_info['error']) {
                $this->changeDistributorStatus(1, self::$unactiveStatus);
                return json_encode($tab_info);
            }

            $options = $this->getTableOptions($user_name, $tab_info['tab_key'], $tab_info['table_name']);

            //завантажаємо архів, отримуємо файли
            $resDownload = $this->downloadArchive($archive_path, "public/");
            $archive_path = $resDownload['storage_path'];
            $this->unzipper($archive_path, $unzipper_path);
            $files = $this->getFileList($unzipper_path);

            //считуємо дані з csv файлів
            $info_from_files = [];
            foreach ($files as $file) {
                if ($file['extension'] === "csv") {
                    $new_array = $this->readCsv(Storage::path($file['path']));
                    $info_from_files = array_merge($info_from_files, $new_array);
                }
            }

            //переводимо ключі з файла в ключі до бази
            foreach ($info_from_files as &$item) {
                foreach ($item as $file_key => $value) {
                    if (array_key_exists($file_key, $relations)) {
                        $db_key = $relations[$file_key];
                        if (str_contains($db_key, "[s_")) {
                            $splited_key = explode("[s_", $db_key)[0];
                            if (array_key_exists($db_key, $item)) {
                                $item[$splited_key] += floatval($item[$file_key]);
                            } else {
                                $item[$splited_key] = floatval($item[$file_key]);
                            }
                        } else {
                            $item[$db_key] = $item[$file_key];
                        }
                    }
                    unset($item[$file_key]);
                }
            }

            $temp_ragic_data = $this->getAllDataFromTable($user_name, $tab_info['tab_key'], $tab_info['table_key'], $key);
            $tempDestributor1RagicData = new TempDestributor1RagicData;
            $temp_ragic_fields = $tempDestributor1RagicData->getFillable();

            foreach ($temp_ragic_data as &$ragic_elem) {
                foreach ($ragic_elem as $ragic_elem_key => $ragic_value) {
                    if (!in_array($ragic_elem_key, $temp_ragic_fields)) unset($ragic_elem[$ragic_elem_key]);
                }
            }

            $temp_file_data = [];
            foreach ($info_from_files as $file_elem) {
                $temp_file_data[] = array_merge($file_elem, ['user_name' => $user_name, 'tab_key' => $tab_info['tab_key'], 'table_key' => $tab_info['table_key']]);
            }

            ini_set('max_execution_time', 1800);
            DB::table('temp_destributor1_ragic_data')->insertOrIgnore($temp_ragic_data);
            DB::table('temp_destributor1_data')->insertOrIgnore($temp_file_data);

            /*$need_to_update = [];
             foreach ($info_from_files as $file_elem) {
                if (!array_key_exists('SKU', $file_elem)) continue;
                foreach ($actual_ragic_info as $id => $ragic_elem) {
                    if (!array_key_exists('SKU', $ragic_elem)) continue;
                    $count_diff = 0;
                    if ($file_elem['SKU'] != $ragic_elem['SKU']) continue;

                    foreach ($file_elem as $key1 => $value) {
                        if ($value != $ragic_elem[$key1]) {
                            $count_diff++;
                        }
                    }

                    if ($count_diff > 0) $need_to_update[] = ['SKU'=>$file_elem['SKU'], 'body' => $file_elem, 'row_id' => $id, 'user_name' => $user_name, 'tab_key' => $tab_info['tab_key'], 'table_key' => $tab_info['table_key']];
                }
            }

            //переводимо текстові ключі в їх id
            foreach ($need_to_update as &$item) {
                foreach ($item['body'] as $option_name => $value) {
                    if (array_key_exists($option_name, $options)) $item['body'][$options[$option_name]] = "" . $item['body'][$option_name];
                    unset($item['body'][$option_name]);
                }
            }*/

            /*foreach ($need_to_update as &$item) {
                $this->updateData($item['user_name'], $item['tab_key'], $item['table_key'], $item['row_id'], $key, $item['body']);
            }*/

            /*//код для вставки тестових даних
            $insert_elems = [];
            foreach ($info_from_files as $item) {
                $insert_elems[] = $item;
                if(count($insert_elems)>=10) break;
            }
            foreach ($insert_elems as $insert_elem) {
                $this->saveDate($user_name, $tab_info['tab_key'], $tab_info['table_key'], $key, $insert_elem);
            }*/

            $this->changeDistributorStatus(1, self::$unactiveStatus);
            return json_encode(["error" => false, "data" => $temp_file_data]);
        } catch (\Exception $e) {
            $this->changeDistributorStatus(1, self::$unactiveStatus);
            return $this->showError($e->getMessage());
        }
    }

    public function distributor2()
    {
        $this->showError("Can't activate distributor 2 now!");
    }

    public function distributor3()
    {
        $this->showError("Can't activate distributor 3 now!");
    }

    public function distributor4()
    {
        $this->showError("Can't activate distributor 4 now!");
    }
}
