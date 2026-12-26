<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <title>Informations — TP Docker PHP</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 3rem;
      line-height: 1.6;
    }

    table {
      border-collapse: collapse;
      margin-top: 1rem;
    }

    th,
    td {
      border: 1px solid #cbd5e1;
      padding: 0.5rem 1rem;
      text-align: left;
    }

    th {
      background: #f1f5f9;
    }
  </style>
</head>

<body>
  <h1>Informations non sensibles sur l'application</h1>
  <table>
    <tr>
      <th>Application</th>
      <td>TP Docker PHP / Apache</td>
    </tr>
    <tr>
      <th>Version applicative</th>
      <td><strong><?= htmlspecialchars($version) ?></strong></td>
    </tr>
    <tr>
      <th>Identifiant du conteneur</th>
      <td><code><?= htmlspecialchars($hostname) ?></code></td>
    </tr>
    <tr>
      <th>Version PHP</th>
      <td><?= phpversion() ?></td>
    </tr>
    <tr>
      <th>Serveur Web</th>
      <td><?= htmlspecialchars($_SERVER["SERVER_SOFTWARE"] ?? "Apache") ?></td>
    </tr>
    <tr>
      <th>Date serveur (UTC)</th>
      <td><?= gmdate("Y-m-d H:i:s") ?> UTC</td>
    </tr>
  </table>
  <p><a href="/">Retour à l'accueil</a> | <a href="/health.php">Endpoint /health.php</a></p>
</body>

</html>