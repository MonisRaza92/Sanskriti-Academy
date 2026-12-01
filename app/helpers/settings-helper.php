<?php
require_once __DIR__ . '/../../core/database.php';

/**
 * Global Site Settings Helper
 * Loads all site_settings once per request and caches them in memory.
 */
if (!function_exists('get_all_settings')) {
    function get_all_settings(bool $refresh = false): array
    {
        static $cache = null;
        if ($cache !== null && !$refresh) {
            return $cache;
        }

        $cache = [];
        try {
            $db = new Database();
            $conn = $db->connect();
            $stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
            if ($stmt) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $cache[$row['setting_key']] = $row['setting_value'];
                }
            }
        } catch (Throwable $e) {
            // Fail gracefully if table doesn't exist yet
        }
        return $cache;
    }
}

if (!function_exists('setting')) {
    function setting(string $key, string $default = ''): string
    {
        $all = get_all_settings();
        if (isset($all[$key]) && $all[$key] !== '') {
            return $all[$key];
        }
        return $default;
    }
}
