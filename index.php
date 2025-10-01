<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Test connexion BDD</title>
</head>
<body>
  <h2>Formulaire de connexion</h2>
  <form action="" method="post">
    <label for="username">Nom d'utilisateur :</label>
    <input type="text" id="username" name="username" required><br><br>

    <label for="password">Mot de passe :</label>
    <input type="password" id="password" name="password" required><br><br>

    <button type="submit">Se connecter</button>
  </form>

  <!-- Lien mot de passe oublié -->
  <p><a href="oubli.php">Mot de passe oublié ?</a></p>

  <hr>

  <?php
  include '_conf.php';

  // Test de connexion à la base
  if ($bdd = mysqli_connect($serveurBDD, $userBDD, $mdpBDD, $nomBDD)) {
      echo "<p style='color:green;'>Connexion réussie à la base de données ✅</p>";
  } else {
      echo "<p style='color:red;'>ERREUR DE CONNEXION BDD ❌</p>";
  }
  ?>
</body>
</html>
