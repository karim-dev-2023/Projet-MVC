<?php include "header.php"; ?>

<h2>Connexion</h2>

<?php if (!empty($error)) : ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<form method="POST"  action="/S16-PHPOO/10-transformation-poo/Projet/public/index.php?controller=User&action=connexion">
    Email : <input type="text" name="email" required>
    Mot de passe : <input type="password" name="password" required>
    <button>Connexion</button>
</form>

<?php include "footer.php"; ?>
