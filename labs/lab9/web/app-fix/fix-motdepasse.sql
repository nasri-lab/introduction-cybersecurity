-- Exercice 2 — Renforcement des mots de passe
-- MD5 non salé  ->  bcrypt (via password_hash côté PHP).
-- À jouer :  docker compose exec -T db mysql -uroot -prootpass app < fix-motdepasse.sql

USE app;

-- La colonne doit accueillir un hash bcrypt (60 caractères).
ALTER TABLE utilisateurs MODIFY password VARCHAR(255) NOT NULL;

-- Remplacement des empreintes MD5 par des empreintes bcrypt
-- (mêmes mots de passe, mais désormais salés et lents à casser).
UPDATE utilisateurs SET password='$2y$10$N5/zXaL/GcJ.0lETqtQhpOFzpr9qNBl3zE1mH8K0sRuF722ekRMSW' WHERE username='admin';
UPDATE utilisateurs SET password='$2y$10$C13zdTNnw6ykrYl1rT.9VO5IgXruS5g.SW09jUmerRXzea8vfCPFe' WHERE username='alice';
UPDATE utilisateurs SET password='$2y$10$gwgzpSlcsuR3MAmTlcgHme/rYqiE3SgWZPhHJgQ/xBNF19AwC24Ji' WHERE username='bob';
UPDATE utilisateurs SET password='$2y$10$0CHXVLaO6NwlIxzbctRdHuGxFXf.igKsByG5jOoAB7EZA58yDmPyW' WHERE username='carla';
UPDATE utilisateurs SET password='$2y$10$/50ZDoUJ1LIu3f2s3dyWMu/31ChI7LtH9YtzLHpqz0xS0v7VLeA.K' WHERE username='david';
