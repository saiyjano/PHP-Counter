# PHP-Counter
Ein kleiner Besucher-Counter

- PHP-Version: 8.4!
- Keine mySQLi-Datenbank notwendig!

## Anleitung
- Datei herunterladen.
- Auf deinem FTP-Server hochladen
- Code in deine Index.php am Start einfügen:

``` 
<?php
require_once __DIR__ . 'counter.php'; 

// Besucherzähler aktualisieren und Werte holen
$visits = updateVisitorCounter(true);
?>
```

## Code für die Statistik
```
<?php if ($visits && is_array($visits)) { ?>
        <table cellpadding="3" cellspacing="4">
            <tr>
                <th>GESAMTE ZEIT</th>
                <th>HEUTE</th>
                <th>GESTERN</th>
                <th>AKTUELLER MONAT</th>
                <th>LETZTER MONAT</th>
            </tr>
            <tr style="text-align:center;">
                <td><?= $visits['total'] ?></td>
                <td><?= $visits['today'] ?></td>
                <td><?= $visits['yesterday'] ?></td>
                <td><?= $visits['month_current'] ?></td>
                <td><?= $visits['month_last'] ?></td>
            </tr>
        </table>
    <?php } else {
        echo "Zähler nicht verfügbar.";
    } ?>
```
