<?php
declare(strict_types=1);

const COUNTER_FILE = __DIR__ . 'counter.json';

function updateVisitorCounter(bool $count = true): ?array
{
    if (!file_exists(COUNTER_FILE)) {
        $init = [
            'today' => 0,
            'yesterday' => 0,
            'total' => 0,
            'date' => date('Y-m-d'),
            'ips' => [],
            'month_current' => 0,
            'month_last' => 0,
            'month' => date('Y-m'),
        ];
        file_put_contents(COUNTER_FILE, json_encode($init, JSON_PRETTY_PRINT));
    }

    $data = json_decode(file_get_contents(COUNTER_FILE), true);

    $heute = date('Y-m-d');
    $monat = date('Y-m');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';

    // Tageswechsel
    if ($data['date'] !== $heute) {
        $data['yesterday'] = $data['today'];
        $data['today'] = 0;
        $data['date'] = $heute;
        $data['ips'] = [];
    }

    // Monatswechsel
    if (!isset($data['month']) || $data['month'] !== $monat) {
        $data['month_last'] = $data['month_current'];
        $data['month_current'] = 0;
        $data['month'] = $monat;
    }

    // Zählen nur, wenn erlaubt (z. B. nur auf index.php im Root)
    if ($count && !in_array($ip, $data['ips'], true)) {
        $data['today']++;
        $data['total']++;
        $data['month_current']++;
        $data['ips'][] = $ip;

        file_put_contents(COUNTER_FILE, json_encode($data, JSON_PRETTY_PRINT));
    }

    return $data;
}
?>