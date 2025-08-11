# PHP-Counter
Ein kleiner Besucher-Counter

- PHP-Version: 8.4!
- Keine mySQLi-Datenbank notwendig!

## Anleitung
- Datei herunterladen.
- Auf deinem FTP-Server hochladen
- require_once 'counter.php'; in deiner index.php ganz oben einbinden.

## Code für die Statisik
```
<table>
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
```
