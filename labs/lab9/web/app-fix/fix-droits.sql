-- Exercice 2 — Renforcement de la base
-- Le compte applicatif ne doit voir QUE la base app, et seulement en
-- lecture/écriture de données (pas de DROP, pas d'accès à rh).
-- À jouer :  docker compose exec -T db mysql -uroot -prootpass < fix-droits.sql

-- Table de comptage des tentatives (créée par root, car le compte applicatif
-- va perdre le droit CREATE juste après).
CREATE TABLE IF NOT EXISTS app.tentatives (
  cle VARCHAR(100) PRIMARY KEY,
  echecs INT NOT NULL DEFAULT 0,
  verrou_jusqu INT NOT NULL DEFAULT 0
);

REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'webapp'@'%';

-- Droits minimaux sur la seule base applicative.
GRANT SELECT, INSERT, UPDATE, DELETE ON app.* TO 'webapp'@'%';
-- (aucun droit sur rh.* : l'UNION cross-base ne renverra plus rien)

FLUSH PRIVILEGES;
