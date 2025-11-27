<?php include "header.php"; ?>

<h2>Inscription</h2>

<?php if (!empty($msg)) : ?>
    <p style="color:red"><?= $msg ?></p>
<?php endif; ?>

<form method="POST"       action="/S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=inscription">
    Pseudo : <input type="text" name="pseudo" required>
    Email : <input type="email" name="email" required>
    Mot de passe : <input type="password" name="password" required>
    Confirmer : <input type="password" name="confirm_password" required>
    <button>S'inscrire</button>
</form>

<?php include "footer.php"; ?>
