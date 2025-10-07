<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $param = [
            'name' => '腕時計',
            'price' => '15000',
            'brand_name' => 'Rolax',
            'item_description' => 'スタイリッシュなデザインのメンズ腕時計',
            'image_path' => 'images/Armani+Mens+Clock.jpg',
            'condition' => '良好'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'HDD',
            'price' => '5000',
            'brand_name' => '西芝',
            'item_description' => '高速で信頼性の高いハードディスク',
            'image_path' => 'images/HDD+Hard+Disk.jpg',
            'condition' => '目立った傷や汚れなし'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => '玉ねぎ3束',
            'price' => '300',
            'brand_name' => 'なし',
            'item_description' => '新鮮な玉ねぎ3束のセット',
            'image_path' =>'images/iLoveIMG+d.jpg',
            'condition' => 'やや傷や汚れあり'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => '革靴',
            'price' => '4000',
            'brand_name' => '',
            'item_description' => 'クラシックなデザインの革靴',
            'image_path' => 'images/Leather+Shoes+Product+Photo.jpg',
            'condition' => '状態が悪い'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'ノートPC',
            'price' => '45000',
            'brand_name' => '',
            'item_description' => '高性能なノートパソコン',
            'image_path' => 'images/Living+Room+Laptop.jpg',
            'condition' => '良好'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'マイク',
            'price' => '8000',
            'brand_name' => 'なし',
            'item_description' => '高音質のレコーディング用マイク',
            'image_path' => 'images/Music+Mic+4632231.jpg',
            'condition' => '目立った傷や汚れなし'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'ショルダーバッグ',
            'price' => '3500',
            'brand_name' => '',
            'item_description' => 'おしゃれなショルダーバッグ',
            'image_path' => 'images/Purse+fashion+pocket.jpg',
            'condition' => 'やや傷や汚れあり'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'タンブラー',
            'price' => '500',
            'brand_name' => 'なし',
            'item_description' => '使いやすいタンブラー',
            'image_path' => 'images/Tumbler+souvenir.jpg',
            'condition' => '状態が悪い'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'コーヒーミル',
            'price' => '4000',
            'brand_name' => 'Starbacks',
            'item_description' => '手動のコーヒーミル',
            'image_path' => 'images/Waitress+with+Coffee+Grinder.jpg',
            'condition' => '良好'
        ];
        DB::table('items')->insert($param);
        $param = [
            'name' => 'メイクセット',
            'price' => '2500',
            'brand_name' => '',
            'item_description' => '便利なメイクアップセット',
            'image_path' => 'images/makeupset.jpg',
            'condition' => '目立った傷や汚れなし'
        ];
        DB::table('items')->insert($param);
    }
}
