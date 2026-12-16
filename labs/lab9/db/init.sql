-- ============================================================
--  Lab Injection — initialisation de la base
--  Deux bases sur le même serveur :
--    app  : l'application (utilisateurs, produits)
--    rh   : base « sensible » RH (cible de l'UNION cross-base)
-- ============================================================

-- ---------- Base applicative ----------
CREATE DATABASE IF NOT EXISTS app CHARACTER SET utf8mb4;

USE app;

CREATE TABLE utilisateurs (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password CHAR(32) NOT NULL,         -- mot de passe hashé en MD5 (volontairement faible)
  role     VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Mots de passe stockés en MD5 (non salé) : cassables en ligne ou au dictionnaire.
--   admin  -> password     carla  -> letmein
--   alice  -> soleil       david  -> 123456
--   bob    -> azerty
INSERT INTO utilisateurs (username, password, role) VALUES
  ('admin', '5f4dcc3b5aa765d61d8327deb882cf99', 'admin'),
  ('alice', '23206deb7eba65b3fbc80a2ffbc53c28', 'user'),
  ('bob',   'ab4f63f9ac65152575886860dde480a1', 'user'),
  ('carla', '0d107d09f5bbe40cade3de5c71e9e9b7', 'user'),
  ('david', 'e10adc3949ba59abbe56e057f20f883e', 'user');

CREATE TABLE produits (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(100) NOT NULL,
  description VARCHAR(255) NOT NULL,
  prix        DECIMAL(10,2) NOT NULL
);

-- Livre d'or (cible de l'XSS stockée) : les messages sont rendus tels quels.
CREATE TABLE commentaires (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  auteur  VARCHAR(50)  NOT NULL,
  message VARCHAR(500) NOT NULL,
  cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO commentaires (auteur, message) VALUES
  ('alice', 'Super boutique, livraison rapide !'),
  ('bob',   'Le clavier est top.');

INSERT INTO produits (nom, description, prix) VALUES
  ('Clavier mécanique', 'Switchs bleus, rétroéclairé', 450.00),
  ('Souris sans fil',   'Capteur optique 16000 dpi',   280.00),
  ('Écran 27 pouces',   'Dalle IPS 144 Hz',           2300.00),
  ('Casque audio',      'Réduction de bruit active',   990.00),
  ('Webcam HD',         '1080p, micro intégré',        350.00);

-- ---------- Base RH sensible (cible de l'exfiltration) ----------
CREATE DATABASE IF NOT EXISTS rh CHARACTER SET utf8mb4;

USE rh;

CREATE TABLE employes (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  nom     VARCHAR(100) NOT NULL,
  poste   VARCHAR(100) NOT NULL,
  cin     VARCHAR(20)  NOT NULL,      -- donnée personnelle
  rib     VARCHAR(30)  NOT NULL,      -- donnée bancaire
  salaire DECIMAL(10,2) NOT NULL
);

INSERT INTO employes (nom, poste, cin, rib, salaire) VALUES
  ('Nadia Bennani',   'Directrice RH',       'AB123456', '007780000112345678901234', 48000.00),
  ('Karim Idrissi',   'Développeur senior',  'CD987654', '011450000298765432109876', 32000.00),
  ('Salma Haddad',    'Comptable',           'EF456789', '013510000345678901234567', 27000.00),
  ('Youssef El Amrani','Administrateur sys', 'GH112233', '022630000456789012345678', 35000.00);

-- ============================================================
--  Compte applicatif VOLONTAIREMENT SUR-PRIVILÉGIÉ
--  Il a accès aux DEUX bases (app + rh) : c'est ce qui permet,
--  via l'UNION, d'aller lire la base rh depuis l'appli.
--  >>> Corrigé à l'exercice 2 (droits réduits à app uniquement). <<<
-- ============================================================
CREATE USER 'webapp'@'%' IDENTIFIED BY 'webapp123';
GRANT ALL PRIVILEGES ON app.* TO 'webapp'@'%';
GRANT ALL PRIVILEGES ON rh.*  TO 'webapp'@'%';
FLUSH PRIVILEGES;
