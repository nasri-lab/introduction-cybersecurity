#!/bin/sh
set -e

# --- Comptes système (cible du brute force SSH) ---------------------------
# Ils apparaîtront dans /etc/passwd (uid >= 1000, shell /bin/bash) et
# accepteront la connexion SSH par mot de passe.
#   alice/soleil  bob/azerty  carla/letmein  david/123456  webadmin/motdepasse
#   backup/<mot de passe fort> -> le brute force NE le trouvera pas (démo)
add_user() {
  if ! id "$1" >/dev/null 2>&1; then
    useradd -m -s /bin/bash "$1"
  fi
  echo "$1:$2" | chpasswd
}

add_user alice    soleil
add_user bob      azerty
add_user carla    letmein
add_user david    123456
add_user webadmin motdepasse
add_user backup   'Xk9#rT2$pLq7!vB'

# --- Services -------------------------------------------------------------
ssh-keygen -A             # génère les clés d'hôte SSH si absentes
/usr/sbin/sshd            # démarre le serveur SSH en arrière-plan
exec apache2-foreground   # Apache au premier plan (garde le conteneur vivant)
