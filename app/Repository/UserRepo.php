<?php

require_once __DIR__ . '/../core/Model.php';

class UserRepo extends Model
{
    public function createUser($pseudo, $email, $password)
    {
        $query = self::$db->prepare("INSERT INTO user (pseudo, mail, mdp) VALUES (?, ?, ?)");
        return $query->execute([$pseudo, $email, $password]);
    }

    public function getByEmail($email)
    {
        $query = self::$db->prepare("SELECT * FROM user WHERE mail = ?");
        $query->execute([$email]);
        return $query->fetch();
    }
}
