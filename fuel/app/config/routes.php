<?php

return [

    '_root_' => 'user/login',
    '_404_'  => 'user/login',

    'login'   => 'user/login',
    'signup'  => 'user/signup',
    'logout'  => 'user/logout',

    // Memo
    'memo'               => 'memo/index',
    'memo/create'        => 'memo/create',
    'memo/edit/(:num)'   => 'memo/edit/$1',
    'memo/update/(:num)' => 'memo/update/$1',
    'memo/delete/(:num)' => 'memo/delete/$1',

];
