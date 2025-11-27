<?php

require_once __DIR__ . '/../Repository/UserRepo.php';

class UserController
{
    public function inscription()
    {
        $msg = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $pseudo          = trim($_POST["pseudo"]);
            $email           = trim($_POST["email"]);
            $password        = $_POST["password"];
            $confirmPassword = $_POST["confirm_password"];

            // Regex pour sécurité du mot de passe
            $regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

            // Vérifications
            if (strlen($pseudo) < 3) {
                $msg = "Le pseudo doit avoir minimum 3 caractères";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $msg = "L'adresse mail n'est pas valide";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            if (!preg_match($regex, $password) || !preg_match($regex, $confirmPassword)) {
                $msg = "Le mot de passe doit contenir au moins 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre et 1 caractère spécial";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            if ($password !== $confirmPassword) {
                $msg = "Les mots de passe ne correspondent pas";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            // Vérifier si email existe déjà en BDD
            $repo = new UserRepo();
            $existe = $repo->getByEmail($email);

            if ($existe) {
                $msg = "Cet email est déjà utilisé.";
                require __DIR__ . '/../views/inscription.php';
                return;
            }

            // Hash du mot de passe
            $mdp = password_hash($password, PASSWORD_DEFAULT);

            // Insertion en BDD
            $repo->createUser($pseudo, $email, $mdp);

          
            header("Location: /S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=connexion");
            exit();
        }

        require __DIR__ . '/../views/inscription.php';
    }


    public function connexion()
    {
        $erreur = "";
        $success = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // Vérifier que les champs existent
            if (!isset($_POST["email"], $_POST["password"])) {
                $erreur = "Veuillez remplir tous les champs.";
                require __DIR__ . '/../views/connexion.php';
                return;
            }

            $email = trim($_POST["email"]);
            $password = $_POST["password"];

          
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "Adresse email invalide.";
                require __DIR__ . '/../views/connexion.php';
                return;
            }

            
            $repo = new UserRepo();
            $user = $repo->getByEmail($email);

            if (!$user) {
                $erreur = "Aucun compte n'existe avec cet email.";
                require __DIR__ . '/../views/connexion.php';
                return;
            }

            
            if (!password_verify($password, $user["mdp"])) {
                $erreur = "Mot de passe incorrect.";
                require __DIR__ . '/../views/connexion.php';
                return;
            }

          
            $_SESSION["connected_user"] = [
                "id"     => $user['id'],
                "pseudo" => $user["pseudo"],
                "email"  => $user["mail"]
            ];

           
            $success = "Bienvenue " . htmlspecialchars($user["pseudo"]);

            
            header("Location: /S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=dashboard");
            exit();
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
