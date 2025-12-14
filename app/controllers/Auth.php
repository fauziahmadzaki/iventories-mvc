<?php


class Auth Extends Controller {
    public function index(){
        $data['title'] = 'Login Page';
        
        if(isset($_SESSION['validation_errors'])){
            $session = Flasher::getValidationErrors();
            $data['old'] = $session['old'];
            $data['errors'] = $session['errors'];            
        }

        $this->view('templates/header', $data);
        $this->view('auth/login', $data);
        $this->view('templates/footer');
    }

    public function register(){
        $data['title'] = 'Register Page';

        if(isset($_SESSION['validation_errors'])){
            $session = Flasher::getValidationErrors();
            $data['errors'] = $session['errors'];
            $data['old'] = $session['old'];
        }
        $this->view('templates/header', $data);
        $this->view('auth/register', $data);
        $this->view('templates/footer');
    }

    public function login(){
        $validator = new Validator($_POST);

        $validator->setRules(
            [
                'username' => 'min:3|required',
                'password' => 'min:8|required'
            ]
        );

        if($validator->passes()){
            if($this->model('User')->getUserByUsername($_POST['username'])){
            $user = $this->model('User')->getUserByUserName($_POST['username']);
            if(password_verify($_POST['password'], $user['password'])){
                $_SESSION['user_session'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name'],
                    'role' => $user['role']
                ];

                header('Location: '.BASEURL.'/home');
                exit;
            }
        }

        Flasher::setFlash('Username atau Password Salah','Gagal', 'danger');
            header('Location: '.BASEURL.'/auth');
            exit;

        // Flasher::setFlash('Username atau Password Salah', 'danger');

        }else{
            $errors = $validator->errors();
            Flasher::setValidationErrors($errors, $_POST);
            header('Location: '.BASEURL.'/auth');
            exit;
        }
    }

    public function store(){
        $validator = new Validator($_POST);
        $messages = [
            'name.required' => 'Nama wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah ada',
            'password.min' => 'Password minimal 8 Karakter',
            'password.required' => 'Password Wajib Diisi',
            'confirm_password.required' => 'Konfirmasi password wajib diisi',
            'confirm_password.min' => 'Konfirmasi password minimal 8 karakter',
        ];
        $validator->setRules([
            'name' => 'min:3|required',
            'username' => 'min:3|unique:users|required',
            'password' => 'min:8|required',
            'confirm_password' => 'min:8|match:password|required'
        ], $messages);

        if($validator->passes()){
            unset($_POST['confirm_password']);
            $user = User::getUserByUsername($_POST['username']);
            if(!$user){
                if(User::create($_POST) > 0){
                    Flasher::setFlash('Berhasil Daftar', 'Sukses','success');
                    header('Location: '.BASEURL.'/auth');
                    exit;
                }else{
                    Flasher::setFlash('Gagal Daftar', 'Gagal','danger');
                    $errors = $validator->errors();
                    Flasher::setValidationErrors($errors, $_POST);
                    header('Location: '.BASEURL.'/auth/register');
                    exit;
                }
            }else{
                Flasher::setFlash('Username Sudah Terdaftar','Gagal', 'error');
                $errors = $validator->errors();
                Flasher::setValidationErrors($errors, $_POST);
                header('Location: '.BASEURL.'/auth/register');
                exit;
            }
        }else{
            $errors = $validator->errors();
            Flasher::setValidationErrors($errors, $_POST);
            header('Location: '.BASEURL.'/auth/register');
            exit;
        }
    }

}