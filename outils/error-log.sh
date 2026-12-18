LOG=~/admin/logs/php/php.log
ETAT=~/alerte-log.etat

if [ -f "$LOG" ]; then
    n=$(wc -l < "$LOG")
else
    n=0
fi

prec=$n
if [ -f "$ETAT" ]; then
    prec=$(cat "$ETAT")
fi

if [ "$n" -lt "$prec" ]; then
    prec=0
fi

echo "$n" > "$ETAT"
if tail -n +$((prec + 1)) "$LOG" | grep -qv 'Deprecated'; then
    echo "Nouvelle(s) erreur(s) dans php.log"
    exit 1
fi
exit 0
