<?php

declare(strict_types=1);

class SiswaRepository
{
    private PDO $pdo;

    public function __construct(Database $database)
    {
        $this->pdo = $database->getConnection();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findAll(): array
    {
        $sql = 'SELECT s.id, s.nis, s.nama, s.kelas_id, k.nama_kelas
                FROM siswa s
                LEFT JOIN kelas k ON s.kelas_id = k.id
                ORDER BY s.id DESC';

        $stmt = $this->pdo->query($sql);

        /** @var list<array<string, mixed>> */
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, nis, nama, kelas_id FROM siswa WHERE id = :id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(string $nis, string $nama, ?int $kelasId = null): int
    {
        $sql = 'INSERT INTO siswa (nis, nama, kelas_id) VALUES (:nis, :nama, :kelas_id)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nis'      => trim($nis),
            ':nama'     => trim($nama),
            ':kelas_id' => $kelasId,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $nis, string $nama, ?int $kelasId = null): bool
    {
        $sql = 'UPDATE siswa
                SET nis = :nis, nama = :nama, kelas_id = :kelas_id
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id'       => $id,
            ':nis'      => trim($nis),
            ':nama'     => trim($nama),
            ':kelas_id' => $kelasId,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM siswa WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getDaftarKelas(): array
    {
        $stmt = $this->pdo->query('SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC');

        /** @var list<array<string, mixed>> */
        return $stmt->fetchAll();
    }
}
