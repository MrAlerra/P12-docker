-- Datos iniciales del LAMP (solo se cargan la primera vez)
-- P12 SRI & SAD - Alejandro Ramos Pérez - 2º ASIR

CREATE TABLE servicios (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  nombre  VARCHAR(40)  NOT NULL,
  url     VARCHAR(80)  NOT NULL,
  tipo    VARCHAR(20)  NOT NULL
);

INSERT INTO servicios (nombre, url, tipo) VALUES
('Apache (web)',          'apache.internet4all.es',        'On-premise'),
('Cripta WebDAV',         'apache.internet4all.es/crypta', 'On-premise'),
('Nginx Proxy Manager',   'npm.network4all.online',        'Docker'),
('Uptime Kuma',           'ukuma.network4all.online',      'Docker'),
('osTicket',              'osticket.network4all.online',   'Docker'),
('Imagen propia web-p12', 'aramper2304/web-p12',           'Docker Hub');
