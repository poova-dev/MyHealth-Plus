<?php
session_start();

function rate_limit($key, $limit = 20, $seconds = 60) {
    if (!isset($_SESSION['limit'])) $_SESSION['limit'] = [];
    $now = time();

    if (!isset($_SESSION['limit'][$key])) {
        $_SESSION['limit'][$key] = ['count'=>1, 'start'=>$now];
        return true;
    }

    $entry = &$_SESSION['limit'][$key];

    // Window reset
    if ($now - $entry['start'] > $seconds) {
        $entry['count'] = 1;
        $entry['start'] = $now;
        return true;
    }

    // Limit reached
    if ($entry['count'] >= $limit) return false;

    $entry['count']++;
    return true;
}
