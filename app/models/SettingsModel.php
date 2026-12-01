<?php
require_once __DIR__ . '/../../core/database.php';

class SettingsModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAllGrouped(): array
    {
        $stmt = $this->conn->query("SELECT setting_key, setting_value, setting_group FROM site_settings ORDER BY id ASC");
        $grouped = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $grouped[$row['setting_group']][$row['setting_key']] = $row['setting_value'];
        }
        return $grouped;
    }

    public function getFlat(): array
    {
        $stmt = $this->conn->query("SELECT setting_key, setting_value FROM site_settings");
        $flat = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $flat[$row['setting_key']] = $row['setting_value'];
        }
        return $flat;
    }

    public function upsertMany(array $settings, string $group = 'general'): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO site_settings (setting_key, setting_value, setting_group)
             VALUES (:k, :v, :g)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group)"
        );
        foreach ($settings as $key => $value) {
            $stmt->execute([
                ':k' => $key,
                ':v' => $value,
                ':g' => $group,
            ]);
        }
        return true;
    }
}
