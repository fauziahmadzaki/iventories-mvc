<?php
// app/controllers/Home.php

class Home extends Controller {
    public function index() {
        $this->view('templates/header');
        $this->view('index');
        $this->view('templates/footer');
    }


}