<?php

use \Model\User as ModelUser;
use \Fuel\Core\Controller;
use \Fuel\Core\Session;
use \Fuel\Core\Response;
use \Fuel\Core\Input;
use \Fuel\Core\View;
use Fuel\Core\Security;

class Controller_User extends Controller
{
    public function action_login()
    {
        if (Input::method() === 'POST') {

            if (!Security::check_token()) {
                throw new \HttpNotFoundException();
            }

            $username = Input::post('username');
            $password = Input::post('password');

            $user = ModelUser::verify($username, $password);

            if ($user) {
                Session::set('user_id', $user['id']);
                return Response::redirect('memo');
            } else {
                $error = 'ユーザー名またはパスワードが間違っています';
                return Response::forge(View::forge('user/login', [
                    'error' => $error
                ]));
            }
        }

        return Response::forge(View::forge('user/login'));
    }

    public function action_signup()
    {
        if (Input::method() === 'POST') {

            if (!Security::check_token()) {
                throw new \HttpNotFoundException();
            }

            $username = Input::post('username');
            $password = Input::post('password');

            $user_id = ModelUser::create($username, $password);

            if ($user_id) {
                return Response::redirect('login');
            } else {
                $error = '登録に失敗しました（既に存在する可能性があります）';
                return Response::forge(View::forge('user/signup', [
                    'error' => $error
                ]));
            }
        }

        return Response::forge(View::forge('user/signup'));
    }

    public function action_logout()
    {
        Session::delete('user_id');
        return Response::redirect('login');
    }
}
