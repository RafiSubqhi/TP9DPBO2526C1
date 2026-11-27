<?php

require_once 'models/Lowongan.php';

interface KontrakModelLowongan
{
    public function getAllLowongan(): array;
    public function getLowonganById(int $id): ?Lowongan;
    public function addLowongan(string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void;
    public function updateLowongan(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void;
    public function deleteLowongan(int $id): void;
}