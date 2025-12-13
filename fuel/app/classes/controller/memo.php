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
        $result = $this->check_memo_owner($id);
        if ($result instanceof Response) {
            return $result;
        }
    
        return View::forge('memo/edit', [
            'memo' => $result
        ]);
    }
        
    public function action_update($id)
    {
        if (Input::method() !== 'POST') {
            return Response::redirect('memo');
        }
    
        if (!Security::check_token()) {
            return Response::forge(
                View::forge('error/forbidden', [
                    'message' => '不正なリクエストです。'
                ]),
                403
            );
        }
    
        $result = $this->check_memo_owner($id);
        if ($result instanceof Response) {
            return $result;
        }
    
        $val = \Validation::forge();
        $val->add_field('title', 'タイトル', 'required|max_length[255]');
        $val->add_field('memo', '内容', 'max_length[5000]');
        $val->set_message('required', ':label は必須項目です');
        $val->set_message('max_length', ':label は :param:1 文字以内で入力してください');
    
        if (!$val->run()) {
            return View::forge('memo/edit', [
                'memo'   => $result,
                'errors' => $val->error()
            ]);
        }
    
        Model_Memo::update_memo($id, [
            'title'      => Input::post('title'),
            'memo'       => Input::post('memo'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    
        return Response::redirect('memo');
    }
        
    public function action_delete($id)
    {
        if (Input::method() !== 'POST') {
            throw new HttpNotFoundException();
        }
    
        if (!Security::check_token()) {
            throw new HttpNotFoundException();
        }
    
        $memo = Model_Memo::find($id);
    
        if (!$memo || $memo['user_id'] !== Session::get('user_id')) {
            throw new HttpNotFoundException();
        }
    
        Model_Memo::delete($id);
    
        return Response::redirect('memo');
    }
                
            
    public function action_view($id)
        {
            $result = $this->check_memo_owner($id);
            if ($result instanceof Response) {
                return $result;
            }
        
            return View::forge('memo/view', [
                'memo' => $result
            ]);
        }

        private function check_memo_owner($id)
    {
        $memo = Model_Memo::find($id);

        if (!$memo) {
            return Response::forge(
                View::forge('error/notfound', [
                    'message' => '指定されたメモは存在しません。'
                ]),
                404
            );
        }

        if ($memo['user_id'] != Session::get('user_id')) {
            return Response::forge(
                View::forge('error/forbidden', [
                    'message' => 'このメモにアクセスする権限がありません。'
                ]),
                403
            );
        }

        return $memo; // OK の場合はメモを返す
    }

                }
