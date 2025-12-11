<?php

use Fuel\Core\Controller;
use Fuel\Core\Input;
use Fuel\Core\Session;
use Fuel\Core\Response;
use Fuel\Core\View;

class Controller_Auth extends Controller
{
    public function before()
    {
        parent::before();
    }

    public function action_login()
    {
        // POST送信のとき
        if (Input::method() === 'POST') {
            $username = Input::post('username');
            $password = Input::post('password');

            $user = User::verify($username, $password);

            if ($user) {
                Session::set('user_id', $user['id']);
                return Response::redirect('home');
            } else {
                $data['error'] = '名前かパスワードが違います';
                return View::forge('auth/login', $data);
            }
        }

        return View::forge('auth/login');
    }

    public function action_signup()
    {
        if (Input::method() === 'POST') {
            $username = Input::post('username');
            $password = Input::post('password');

            $created = User::create($username, $password);

            if ($created) {
                return Response::redirect('login');
            } else {
                $data['error'] = '登録に失敗しました（名前が既に使われている可能性）';
                return View::forge('auth/signup', $data);
            }
        }

        return View::forge('auth/signup');
    }

    public function action_logout()
    {
        Session::destroy();
        return Response::redirect('login');
    }
}
