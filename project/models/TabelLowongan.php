<?php

require_once 'models/DB.php';
require_once 'models/Lowongan.php';
require_once 'models/KontrakModelLowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan
{
    public function getAllLowongan(): array
    {
        $query = "SELECT * FROM lowongan ORDER BY id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan
    {
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, ['id' => $id]);
        $rows = $this->getAllResult();

        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void
    {
        $query = "INSERT INTO lowongan (judulPosisi, departemen, lokasi, kuota, gajiJuta) 
                  VALUES (:judulPosisi, :departemen, :lokasi, :kuota, :gajiJuta)";
        $this->executeQuery($query, [
            'judulPosisi' => $judulPosisi,
            'departemen' => $departemen,
            'lokasi' => $lokasi,
            'kuota' => $kuota,
            'gajiJuta' => $gajiJuta
        ]);
    }

    public function updateLowongan(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void
    {
        $query = "UPDATE lowongan 
                  SET judulPosisi = :judulPosisi, departemen = :departemen, lokasi = :lokasi, kuota = :kuota, gajiJuta = :gajiJuta 
                  WHERE id = :id";
        $this->executeQuery($query, [
            'id' => $id,
            'judulPosisi' => $judulPosisi,
            'departemen' => $departemen,
            'lokasi' => $lokasi,
            'kuota' => $kuota,
            'gajiJuta' => $gajiJuta
        ]);
    }

    public function deleteLowongan(int $id): void
    {
        $query = "DELETE FROM lowongan WHERE id = :id";
        $this->executeQuery($query, ['id' => $id]);
    }

    private function mapRowToLowongan(array $row): Lowongan
    {
        return new Lowongan(
            (int) $row['id'],
            (string) $row['judulPosisi'],
            (string) $row['departemen'],
            (string) $row['lokasi'],
            (int) $row['kuota'],
            (int) $row['gajiJuta']
        );
    }
}