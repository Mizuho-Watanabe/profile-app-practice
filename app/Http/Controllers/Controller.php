<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    //書き足した文
    public function profile()
    {
        //①固定値を定義
        $name = '山田太郎';
        $age = 25;
        $hobbies = ['プログラミング', '読書', '旅行'];

        //②ビューを定義
        return view('profile',[
            'name' =>  $name ,
            'age' => $age ,
            'hobbies' => $hobbies
            ]);
    }
}
