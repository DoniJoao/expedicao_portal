<?php
class AuthController extends Controller
{
    // index.php?pagina=login
    public function login(): void
    {
        // Se já está logado, manda pro dashboard
        if (Auth::logado()) {
            $this->redirecionar('dashboard');
        }

        $erro = $_GET['erro'] ?? null;

        // Se for POST, processa o formulário
        if ($this->ehPost()) {
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            if ($email === '' || $senha === '') {
                $erro = 'campos';
            } else {
                $model = new Usuario($this->db());
                $usuario = $model->buscarPorEmail($email);

                if (!$usuario || !password_verify($senha, $usuario['senha'])) {
                    $erro = 'credenciais';
                } elseif (!in_array($usuario['funcao'], ['administrador', 'vendedor'], true)) {
                    $erro = 'permissao';
                } else {
                    Auth::logar($usuario);
                    $this->redirecionar('dashboard');
                }
            }
        }

        $this->view('login', ['erro' => $erro]);
    }

    // index.php?pagina=logout
    public function logout(): void
    {
        Auth::deslogar();
        $this->redirecionar('login');
    }
}