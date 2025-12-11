<?php

use Fuel\Core\Controller;
use Fuel\Core\Session;
use Fuel\Core\Response;
use Fuel\Core\View;
use Fuel\Core\Input;
use Fuel\Core\Security;

class Controller_Memo extends Controller
{
    public function before()
    {
        parent::before();

        if (!Session::get('user_id')) {
            Response::redirect('user/login');
            exit;
        }
    }

    public function action_new()
    {
        return View::forge('memo/new');
    }

    public function action_index()
    {
        $user_id = Session::get('user_id');
        $memos = Model_Memo::get_by_user($user_id);

        return View::forge('memo/index', [
            'memos' => $memos
        ]);
    }

    public function action_create()
    {
        if (Input::method() !== 'POST') {
            return Response::redirect('memo');
        }
    
        if (!\Security::check_token()) {
            throw new \HttpNotFoundException();
        }
    
        $val = \Validation::forge();
    
        $val->add_field('title', 'タイトル', 'required|max_length[255]');
        $val->add_field('memo',  '内容',     'max_length[5000]');
    
        $val->set_message('required', ':label は必須項目です');
        $val->set_message('max_length', ':label は :param:1 文字以内で入力してください');
    
        if (!$val->run()) {
            return View::forge('memo/new', [
                'errors' => $val->error()
            ]);
        }
    
        $data = [
            'user_id'    => Session::get('user_id'),
            'title'      => Input::post('title'),
            'memo'       => Input::post('memo'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    
        Model_Memo::create($data);
        return Response::redirect('memo');
    }
        
    public function action_edit($id)
    {
        $memo = Model_Memo::find($id);

        return View::forge('memo/edit', [
            'memo' => $memo
        ]);
    }

    public function action_update($id)
    {
        if (Input::method() !== 'POST') {
            return Response::redirect('memo');
        }
    
        if (!\Security::check_token()) {
            throw new \HttpNotFoundException();
        }
    
        $val = \Validation::forge();
    
        $val->add_field('title', 'タイトル', 'required|max_length[255]');
        $val->add_field('memo',  '内容',     'max_length[5000]');
    
        $val->set_message('required', ':label は必須項目です');
        $val->set_message('max_length', ':label は :param:1 文字以内で入力してください');
    
        if (!$val->run()) {
            return View::forge('memo/edit', [
                'memo'   => Model_Memo::find($id),
                'errors' => $val->error()
            ]);
        }
    
        $data = [
            'title'      => Input::post('title'),
            'memo'       => Input::post('memo'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    
        Model_Memo::update_memo($id, $data);
    
        return Response::redirect('memo');
    }
        
    public function action_delete($id)
    {
        if (!Security::check_token()) {
            throw new \HttpNotFoundException();
        }

        Model_Memo::delete($id);

        return Response::redirect('memo');
    }

    public function action_view($id)
    {
        $memo = Model_Memo::find($id);

        return View::forge('memo/view', [
            'memo' => $memo
        ]);
    }
}
