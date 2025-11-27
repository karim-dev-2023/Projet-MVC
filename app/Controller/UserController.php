<?php

require_once __DIR__ . '/../Repository/UserRepo.php';

class UserController
{
    public function inscription()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $pseudo = trim($_POST['pseudo']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            if ($password !== $confirm) {
                $msg = "Les mots de passe ne correspondent pas.";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            $repo = new UserRepo();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $repo->createUser($pseudo, $email, $hash);

            header("Location: /S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=connexion");
            exit();


            exit();
        }

        require __DIR__ . '/../views/inscription.php';
    }

    public function connexion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email']);
            $password = $_POST['password'];

            var_dump($email);
            var_dump($password);

            $repo = new UserRepo();
            $user = $repo->getByEmail($email);

            if ($user && password_verify($password, $user['mdp'])) {
                $_SESSION["user"] = $user;

                header("Location: /S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=dashboard");
                exit();

                exit();
            }

            $error = "Email ou mot de passe incorrect.";
            require __DIR__ . '/../views/connexion.php';
            return;
        }

        require __DIR__ . '/../views/connexion.php';
    }

    public function dashboard()
    {
        if (!isset($_SESSION['user'])) {
           header("Location: /S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=connexion");
exit();

        }

        require __DIR__ . '/../views/dashboard.php';
    }
}
