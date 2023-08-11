<?php

namespace App\Helpers\DistributorParsers;

use App\Helpers\ApiKeyGenerateTrait;
use App\Helpers\CurlTrait;
use App\Helpers\DistributorHandleWrapperTrait;
use App\Helpers\FileWorksTrait;
use App\Helpers\LoggerTrait;
use App\Helpers\RagicTrait;
use App\Jobs\WorkerJob;
use App\Models\DistributorCookies;
use Symfony\Component\DomCrawler\Crawler;

class Distributor5 extends Base
{
    public $distributor_number = 5;

    use LoggerTrait;
    use ApiKeyGenerateTrait;
    use RagicTrait;
    use FileWorksTrait;
    use DistributorHandleWrapperTrait;
    use CurlTrait;

    public function categoryLinks($data)
    {
        //$names = ["Poynting Antennas"];
        $names = ["Peplink routers", "Peplink antennas", "Poynting Antennas"];
        $crawler = new Crawler($data);
        $hrefs = [];

        foreach ($names as $name) {
            $name = strtolower($name);
            $link = $crawler->filterXPath('//a[img[translate(@alt, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz") = "' . $name . '"]]');
            if ($link->count() > 0) {
                $link = $link->first();
                $hrefs[] = $link->attr('href');
            }
        }

        return $hrefs;
    }

    public function categoryBasePage($link, $cookie)
    {
        $res = $this->curlGetBase($link, $cookie);
        $crawler = new Crawler($res);
        $links = $crawler->filter(".pagination li:not(.a.next)");
        $last_page_link = $links->last()->filter("a");
        return $last_page_link->html();
    }

    public function categoryPage($link, $cookie, $index)
    {
        $res = $this->curlGetBase($link . "page" . $index . ".html", $cookie);
        $crawler = new Crawler($res);
        $links = $crawler->filter(".products>.product a.h4");
        $hrefs = [];
        foreach ($links as $node) {
            $hrefs[] = $node->getAttribute('href');
        }
        return $hrefs;
    }

    public function productPage($link, $cookie)
    {
        $res = $this->curlGetBase($link, $cookie);
        $crawler = new Crawler($res);
        $qty_block = $crawler->filter(".stock.instock");
        $sku_block = $crawler->filter("#specs dd");

        $qty = 0;
        $sku = "";

        if ($qty_block->count() > 0) {
            $qty_info = $qty_block->text();
            $qty_info = trim($qty_info);

            if (strtolower($qty_info) != "backorder") {
                $qty = explode(" ", $qty_info)[0];
            }
        }
        if ($sku_block->count() > 0) $sku = $sku_block->text();
        $sku = str_replace("FCCBV-", "", $sku);
        $sku = str_replace("fccbv-", "", $sku);
        return ["sku" => $sku, "qty" => $qty];
    }

    public function basePage()
    {
        $cookies = DistributorCookies::where("distributor", "distributor 5")->first();

        $res = "No cookie reading site was visited. Perhaps the algorithm has not reached this point";

        if (is_null($cookies->cookies)) {
            $res = $cookies->error ?? $res;
            return ["error" => true, "message" => $res];
        }

        $cookies = json_decode($cookies->cookies, true);

        $cookies_rows = "";
        foreach ($cookies as $cookie) $cookies_rows .= $cookie['name'] . "=" . $cookie['value'] . "; ";

        try {
            $res = $this->curlGetBase('https://shop.frontierbv.nl/account/', $cookies_rows);

            if (!str_contains($res, "logout")) {
                return ["error" => true, "message" => "Login to the account was not completed, possibly the wrong login or password"];
            }

            $links = $this->categoryLinks($res);
        } catch (\Exception $e) {
            return ["error" => true, "message" => "Error categoryLinks " . $e->getMessage()];
        }

        return ["links" => $links, "cookies" => $cookies_rows];
    }

    public function handle()
    {
        ini_set('memory_limit', '1024M');

        try {
            $base_info = $this->startFunction();
            if (array_key_exists("error", $base_info) && $base_info["error"]) return $base_info;

            $base_page_res = $this->basePage();
            if (array_key_exists("error", $base_page_res)) {
                return $base_page_res;
            }

            $links = $base_page_res["links"];
            $cookies = $base_page_res["cookies"];

            $categories_info = [];
            foreach ($links as $link) {
                try {
                    $res = $this->categoryBasePage($link, $cookies);
                    $categories_info[] = ["link" => $link, "page_count" => intval($res)];
                } catch (\Exception $e) {
                    return ["error" => true, "message" => "Error productPage " . $e->getMessage() . " " . $link];
                }
            }

            $product_links = [];
            foreach ($categories_info as $category) {
                //if ($category["link"] != "https://shop.frontierbv.nl/poynting-antennas/") continue;
                $count = $category["page_count"];
                $link = $category["link"];
                for ($i = 1; $i <= $count; $i++) {
                    try {
                        $product_links = array_merge($product_links, $this->categoryPage($link, $cookies, $i));
                    } catch (\Exception $e) {
                        return ["error" => true, "message" => "Error categoryPage " . $e->getMessage() . " " . $link . "page" . $i . ".html"];
                    }
                }
            }
            
            $products = [];
            foreach ($product_links as $link) {
                try {
                    $product_info = $this->productPage($link, $cookies);
                    $products[] = ['sku' => $product_info['sku'], 'qty' => $product_info['qty']];
                } catch (\Exception $e) {
                    return ["error" => true, "message" => "Error productPage " . $e->getMessage() . " " . $link];
                }
            }

            /*$product = $this->productPage("https://shop.frontierbv.nl/acw-652.html", $cookies);
            $products = [['sku' => $product['sku'], 'qty' => $product['qty']]];*/
            $res = $this->fileKeysToDbKeys($products, $base_info['relations'], $base_info);
            return ["error" => false, "data" => $res];
        } catch (\Exception $e) {
            return ["error" => true, "message" => $e->getMessage()];
        }
    }
}
