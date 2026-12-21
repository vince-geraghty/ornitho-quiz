#!/usr/bin/env bash
set -euo pipefail

# Deploiement OrnithoQuizz vers Alwaysdata.
# Par defaut : essai a blanc. Rien n'est transfere sans --go.
#   ./scripts/deploy.sh              essai
#   ./scripts/deploy.sh --go         transfert reel
#   ./scripts/deploy.sh --delete     essai, en signalant les fichiers excedentaires du serveur
#   ./scripts/deploy.sh --go --delete  transfert reel + suppression des excedentaires

HOTE=vince63@ssh-vince63.alwaysdata.net
DEST="$HOTE:/home/vince63/www/"
SRC="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)/"

MODE=(--dry-run)
DELETE=()

for arg in "$@"; do
  case "$arg" in
    --go)     MODE=() ;;
    --delete) DELETE=(--delete) ;;
    *) echo "Option inconnue : $arg" >&2; exit 1 ;;
  esac
done

BRANCHE_DEPLOIEMENT="main"
BRANCHE=$(git -C "$SRC" branch --show-current)

if [ ${#MODE[@]} -eq 0 ]; then
  if [ "$BRANCHE" != "$BRANCHE_DEPLOIEMENT" ]; then
    echo "Refus : branche courante '$BRANCHE', deploiement attendu depuis '$BRANCHE_DEPLOIEMENT'." >&2
    exit 1
  fi
  if [ -n "$(git -C "$SRC" status --porcelain)" ]; then
    echo "Refus : arbre de travail non propre. Committe, remise ou nettoie avant de deployer." >&2
    exit 1
  fi
else
  echo "[essai] branche courante : $BRANCHE"
fi

# Pas de -t : git redate chaque fichier qu'il écrit (clone, pull, switch), donc
# les dates source ne reflètent pas les modifications réelles et diffèrent d'un
# poste à l'autre. La production porte la date du déploiement ; la date de
# modification réelle se lit avec `git log -1 --format=%ci -- <fichier>`.
#
# --checksum est donc OBLIGATOIRE : sans -t, la vérification rapide de rsync
# (taille + date) ne correspond jamais et re-transférerait tout à chaque fois.

rsync -rlzvi "${MODE[@]}" "${DELETE[@]}" \
  --checksum \
  --chmod=D755,F644 \
  --exclude='/.env' \
  --exclude='/.git/' \
  --exclude='/.gitattributes' \
  --exclude='/.gitignore' \
  --exclude='/.vscode/' \
  --exclude='/Dockerfile' \
  --exclude='/README.md' \
  --exclude='/apache.conf' \
  --exclude='/conception/' \
  --exclude='/docker-compose.yml' \
  --exclude='/php-error-logging.ini' \
  --exclude='/scripts/' \
  --exclude='/storage/' \
  --exclude='/public/birdnet-model/' \
  --exclude='/.dockerignore' \
  --exclude='/vendor/' \
  "$SRC" "$DEST"

# vendor/ n'est pas transféré (artefact de construction) : le serveur le
# reconstruit lui-même depuis composer.lock.
# - Après rsync : composer install doit lire le composer.lock qui vient d'arriver.
# - Seulement avec --go : l'essai à blanc doit rester en lecture seule.
# - À chaque --go : si vendor/ correspond déjà au verrou, Composer ne fait rien.
#   La détection d'un changement lui est laissée plutôt que réécrite ici.
if [ ${#MODE[@]} -eq 0 ]; then
  ssh "$HOTE" 'cd ~/www && composer install --no-dev --optimize-autoloader'
fi
