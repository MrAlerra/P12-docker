<?php
// Si se pide ?info, se muestra phpinfo() completo
if (isset($_GET['info'])) { phpinfo(); exit; }
$os = parse_ini_file('/etc/os-release')['PRETTY_NAME'] ?? 'Linux';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Debian + Apache + PHP</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; max-width: 700px; margin: 60px auto; }
    .caja { background: #fff; padding: 25px 35px; border-radius: 10px; border-top: 6px solid #a80030; }
    td { padding: 6px 20px 6px 0; } td:first-child { color: #64748b; }
    a { color: #a80030; }
  </style>
</head>
<body>
  <div class="caja">
    <h1>Debian + Apache + PHP</h1>
    <p>Imagen propia <b>aramper2304/debian-php</b>, construida con un Dockerfile sobre Debian. Es el primer nivel del LAMP.</p>
    <table>
      <tr><td>Sistema</td><td><?= htmlspecialchars($os) ?></td></tr>
      <tr><td>Servidor web</td><td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE']) ?></td></tr>
      <tr><td>PHP</td><td><?= PHP_VERSION ?></td></tr>
      <tr><td>Contenedor</td><td><?= htmlspecialchars(gethostname()) ?></td></tr>
    </table>
    <p><a href="?info">Ver phpinfo()</a></p>
    <p style="font-size:.85em;color:#64748b">Alejandro Ramos Pérez · 2º ASIR · P12 SRI &amp; SAD</p>
  </div>
</body>
</html>
