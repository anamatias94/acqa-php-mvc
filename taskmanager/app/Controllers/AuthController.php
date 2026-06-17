<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

/**
 * AuthController
 *
 * Camada "C" do MVC. Cuida do cadastro, login e logout.
 * A senha é guardada com HASH BCRYPT (password_hash) e conferida com
 * password_verify — nunca guardamos a senha em texto puro.
 */
class AuthController extends Controller
{
    /** Mostra a tela de login */
    public function showLogin(): void
    {
        $this->view('auth.login');
    }

    /** Mostra a tela de cadastro */
    public function showRegister(): void
    {
        $this->view('auth.register');
    }

    /** Processa o cadastro (POST) */
    public function register(): void
    {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];
        if ($name === '') {
            $errors[] = 'O nome é obrigatório.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Informe um e-mail válido.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        $userModel = new User();
        if (empty($errors) && $userModel->findByEmail($email) !== null) {
            $errors[] = 'Este e-mail já está cadastrado.';
        }

        if (!empty($errors)) {
            $this->view('auth.register', [
                'errors' => $errors,
                'old'    => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        // >>> bcrypt aplicado aqui <<<
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $userModel->create($name, $email, $hash);

        $this->redirect('login');
    }

    /** Processa o login (POST) */
    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        // confere o hash bcrypt
        if ($user === null || !password_verify($password, $user['password'])) {
            $this->view('auth.login', [
                'errors' => ['E-mail ou senha incorretos.'],
                'old'    => ['email' => $email],
            ]);
            return;
        }

        // cria a sessão do usuário logado
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        $this->redirect('dashboard');
    }

    /** Encerra a sessão */
    public function logout(): void
    {
        session_destroy();
        $this->redirect('login');
    }
}
