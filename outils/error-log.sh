# Alerte sur les nouvelles erreurs de php.log (hors Deprecated).
# Lancé par la tâche planifiée Alwaysdata n° 44612, toutes les 30 min :
#   bash /home/vince63/www/outils/error-log.sh
# exit 1 = nouvelle(s) erreur(s) : Alwaysdata envoie un courriel
#          (objet « failed » = ici une alerte, pas une panne).
# exit 0 = rien de nouveau : pas de courriel.
# Le courriel signale, il ne décrit pas : aller lire php.log soi-même.

LOG=~/admin/logs/php/php.log
# Fichier d'état : nombre de lignes vues au passage précédent.
# Hors de ~/www/ : un déploiement (rsync --delete) l'effacerait.
ETAT=~/alerte-log.etat

# Fichier absent (rotation mensuelle, tant qu'aucune erreur n'est écrite) :
# compte à 0, ni erreur ni alerte.
if [ -f "$LOG" ]; then
    n=$(wc -l < "$LOG")
else
    n=0
fi

# Premier passage (pas d'état) : on part du compte actuel,
# sinon toutes les lignes existantes déclencheraient une alerte.
prec=$n
if [ -f "$ETAT" ]; then
    prec=$(cat "$ETAT")
fi

# Compte en baisse : php.log a été remplacé par la rotation,
# toutes ses lignes sont nouvelles.
if [ "$n" -lt "$prec" ]; then
    prec=0
fi

# Enregistré à chaque passage, avant la décision.
echo "$n" > "$ETAT"

# Battement de cœur : prévient Healthchecks.io que la tâche tourne,
# en exit 0 comme en exit 1. Sans ping pendant 30 + 45 min, il alerte.
# HC_PING_URL est un secret fourni par la tâche Alwaysdata :
# ne jamais l'écrire ici. Silencieux sauf erreur (dans le journal
# jobs/, préfixée STDERR:). Ne change pas le code de sortie.
curl -fsS -m 10 --retry 5 -o /dev/null "$HC_PING_URL"

# Nouvelles lignes = celles après la ligne prec. Toute ligne qui n'est
# pas Deprecated alerte : l'imprévu tombe du côté de l'alerte.
if tail -n +$((prec + 1)) "$LOG" | grep -qv 'Deprecated'; then
    echo "Nouvelle(s) erreur(s) dans php.log"
    exit 1
fi
exit 0
