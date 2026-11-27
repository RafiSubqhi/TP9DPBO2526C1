<?php

class Lowongan
{
    private int $id;
    private string $judulPosisi;
    private string $departemen;
    private string $lokasi;
    private int $kuota;
    private int $gajiJuta;

    public function __construct(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta)
    {
        $this->id = $id;
        $this->judulPosisi = $judulPosisi;
        $this->departemen = $departemen;
        $this->lokasi = $lokasi;
        $this->kuota = $kuota;
        $this->gajiJuta = $gajiJuta;
    }

    public function getId(): int { return $this->id; }
    public function getJudulPosisi(): string { return $this->judulPosisi; }
    public function getDepartemen(): string { return $this->departemen; }
    public function getLokasi(): string { return $this->lokasi; }
    public function getKuota(): int { return $this->kuota; }
    public function getGajiJuta(): int { return $this->gajiJuta; }
}