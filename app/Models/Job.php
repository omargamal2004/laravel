<?php

namespace App\Models;

class job{
    public static function all (){
        return [
            [
                'id' => 1,
                'name' => 'omar',
                'job' => 'backend'
            ],
            [
                'id' => 2,
                'name' => 'GamAL',
                'job' => 'frontend'
            ],

            [
                'id' => 3,
                'name' => 'amr',
                'job' => 'ui/ux'
            ]
        ];
    }
    
}

