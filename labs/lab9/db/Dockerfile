FROM mysql:8.0
# Le script d'init est joué automatiquement au premier démarrage du conteneur.
COPY init.sql /docker-entrypoint-initdb.d/init.sql
