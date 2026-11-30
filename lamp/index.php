<?php
// Conexión a MariaDB con los datos de las variables de entorno de la imagen
mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli('localhost', getenv('DB_USER'), getenv('DB_PASS'), getenv('DB_NAME'));
$ok = !$db->connect_error;
$filas = $ok ? $db->query('SELECT id, nombre, url, tipo FROM servicios')->fetch_all(MYSQLI_ASSOC) : [];
$e = fn($t) => htmlspecialchars((string)$t);
$os = parse_ini_file('/etc/os-release')['PRETTY_NAME'] ?? 'Linux';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>LAMP de Alejandro</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f1f5f9; color: #1e293b; max-width: 820px; margin: 40px auto; }
    .caja { background: #fff; padding: 20px 28px; border-radius: 10px; margin-bottom: 18px; }
    .lamp { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .lamp div { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .lamp b { font-size: 1.6em; color: #a80030; display: block; }
    .lamp small { color: #64748b; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1e293b; color: #fff; text-align: left; }
    th, td { padding: 8px; } tr:nth-child(even) td { background: #f4f7fa; }
    .git { display: flex; align-items: center; gap: 25px; }
    .git img { width: 140px; }
    a { color: #a80030; }
  </style>
</head>
<body>
  <h1>LAMP de Alejandro</h1>
  <p>Linux, Apache, MariaDB y PHP dentro de un único contenedor, construido con un Dockerfile propio sobre Debian.</p>

  <div class="caja lamp">
    <div><b>L</b><?= $e($os) ?></div>
    <div><b>A</b><?= $e($_SERVER['SERVER_SOFTWARE']) ?></div>
    <div><b>M</b><?= $ok ? 'MariaDB ' . $e(explode('-', $db->server_info)[0]) : 'sin conexión' ?></div>
    <div><b>P</b>PHP <?= PHP_VERSION ?><br><small>contenedor <?= $e(gethostname()) ?></small></div>
  </div>

  <div class="caja">
    <?php if (!$ok): ?>
      <p>No se pudo conectar con MariaDB: <?= $e($db->connect_error) ?></p>
    <?php else: ?>
      <h2>Servicios de la P12 (base de datos <?= $e(getenv('DB_NAME')) ?>)</h2>
      <p>Conexión correcta con el usuario <?= $e(getenv('DB_USER')) ?>. Los datos se guardan en un volumen y se conservan entre contenedores.</p>
      <table>
        <tr><th>ID</th><th>Servicio</th><th>Dirección</th><th>Tipo</th></tr>
        <?php foreach ($filas as $f): ?>
          <tr><td><?= $e($f['id']) ?></td><td><?= $e($f['nombre']) ?></td><td><?= $e($f['url']) ?></td><td><?= $e($f['tipo']) ?></td></tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </div>

  <div class="caja git">
    <img src="qr.png" alt="QR del repositorio">
    <div>
      <h2>El código está en GitHub</h2>
      <p>Dockerfiles, script de arranque y páginas en
         <a href="https://github.com/MrAlerra/P12-docker">github.com/MrAlerra/P12-docker</a>.
         El QR se generó con qrencode al construir la imagen.</p>
      <p>Imagen en Docker Hub: <a href="https://hub.docker.com/r/aramper2304/lamp">aramper2304/lamp</a></p>
    </div>
  </div>
  <p style="font-size:.85em;color:#64748b">Alejandro Ramos Pérez · 2º ASIR · P12 SRI &amp; SAD</p>
</body>
</html>
