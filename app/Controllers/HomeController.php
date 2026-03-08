<?php

require_once BASE_PATH . '/app/Core/Controller.php';

class HomeController extends Controller
{
    public function index()
    {
        //echo "Ini dari Home Controller";
        $data = [
            'title' => 'home',
            'message' => 'Selamat datang di MINI MVC',
            'pesan' => 'Halo ini variabel baru',
        ];

        $this->view('home/index', $data);
    }

     public function about()
    {
        $data = [
            'title' => 'home',
            'message' => 'ini dari class about',
        ];

        $this->view('home/index', $data);
    }

}
