<?php

namespace App\Services;

use PDO;
use RuntimeException;

class IndonesiaRegionService
{
    private ?PDO $pdo = null;

    /**
     * Get all provinces in Indonesia sorted alphabetically.
     *
     * @return list<array{code: string, name: string}>
     */
    public function getProvinces(): array
    {
        $stmt = $this->connection()->query('SELECT code, name FROM provinces ORDER BY name');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_values(array_map(static fn (array $row): array => [
            'code' => (string) $row['code'],
            'name' => (string) $row['name'],
        ], $rows));
    }

    /**
     * Get regencies/cities belonging to a province code.
     *
     * @return list<array{code: string, name: string}>
     */
    public function getRegencies(string $provinceCode): array
    {
        $provinceCode = trim($provinceCode);
        if (! preg_match('/^\d{2}$/', $provinceCode)) {
            return [];
        }

        $stmt = $this->connection()->prepare('SELECT code, name FROM regencies WHERE province_code = ? ORDER BY name');
        $stmt->execute([$provinceCode]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_values(array_map(static fn (array $row): array => [
            'code' => (string) $row['code'],
            'name' => (string) $row['name'],
        ], $rows));
    }

    /**
     * Get all villages (desa/kelurahan) belonging to a regency/city code.
     *
     * @return list<array{code: string, name: string, label: string}>
     */
    public function getVillagesByRegency(string $regencyCode): array
    {
        $regencyCode = trim($regencyCode);
        if (! preg_match('/^\d{2}\.\d{2}$/', $regencyCode)) {
            return [];
        }

        $stmt = $this->connection()->prepare(
            'SELECT v.code, v.name, d.name AS district_name
             FROM villages v
             JOIN districts d ON d.code = v.district_code
             WHERE v.regency_code = ?
             ORDER BY v.name, d.name'
        );
        $stmt->execute([$regencyCode]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $nameCounts = [];
        foreach ($rows as $row) {
            $nameKey = mb_strtolower((string) $row['name']);
            $nameCounts[$nameKey] = ($nameCounts[$nameKey] ?? 0) + 1;
        }

        return array_values(array_map(static function (array $row) use ($nameCounts): array {
            $name = (string) $row['name'];
            $districtName = (string) $row['district_name'];
            $isDuplicate = ($nameCounts[mb_strtolower($name)] ?? 0) > 1;

            return [
                'code' => (string) $row['code'],
                'name' => $name,
                'label' => $isDuplicate ? "{$name} (Kec. {$districtName})" : $name,
            ];
        }, $rows));
    }

    /**
     * Validate and resolve province, regency, and village codes into official names.
     *
     * @return array{
     *     province_code: string,
     *     province: string,
     *     regency_code: string,
     *     regency: string,
     *     village_code: string,
     *     village: string,
     *     address: string
     * }|null
     */
    public function resolveSelection(string $provinceCode, string $regencyCode, string $villageCode): ?array
    {
        $provinceCode = trim($provinceCode);
        $regencyCode = trim($regencyCode);
        $villageCode = trim($villageCode);

        $stmt = $this->connection()->prepare(
            'SELECT
                p.code AS province_code,
                p.name AS province,
                r.code AS regency_code,
                r.name AS regency,
                v.code AS village_code,
                v.name AS village
             FROM villages v
             JOIN regencies r ON r.code = v.regency_code
             JOIN provinces p ON p.code = r.province_code
             WHERE v.code = ? AND r.code = ? AND p.code = ?
             LIMIT 1'
        );
        $stmt->execute([$villageCode, $regencyCode, $provinceCode]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $row) {
            return null;
        }

        $province = (string) $row['province'];
        $regency = (string) $row['regency'];
        $village = (string) $row['village'];

        return [
            'province_code' => (string) $row['province_code'],
            'province' => $province,
            'regency_code' => (string) $row['regency_code'],
            'regency' => $regency,
            'village_code' => (string) $row['village_code'],
            'village' => $village,
            'address' => "{$village}, {$regency}, {$province}",
        ];
    }

    private function connection(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dbPath = database_path('data/wilayah.sqlite');
        if (! file_exists($dbPath)) {
            throw new RuntimeException("Indonesian region dataset not found at {$dbPath}");
        }

        $this->pdo = new PDO('sqlite:'.$dbPath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        return $this->pdo;
    }
}
