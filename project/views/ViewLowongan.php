<?php

require_once 'views/KontrakViewLowongan.php';

class ViewLowongan implements KontrakViewLowongan
{
    public function renderDaftar(string $rowsHtml, int $totalData): string
    {
        $template = file_get_contents('template/skin_lowongan.html');
        $template = str_replace('{{TABLE_ROWS}}', $rowsHtml, $template);
        $template = str_replace('{{TOTAL_DATA}}', (string) $totalData, $template);
        return $template;
    }

    public function renderForm(string $title, string $action, array $data = []): string
    {
        $template = file_get_contents('template/form_lowongan.html');

        $replacements = [
            '{{FORM_TITLE}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            '{{ACTION}}' => htmlspecialchars($action, ENT_QUOTES, 'UTF-8'),
            '{{ID}}' => isset($data['id']) ? htmlspecialchars((string) $data['id'], ENT_QUOTES, 'UTF-8') : '',
            '{{JUDUL_POSISI}}' => isset($data['judulPosisi']) ? htmlspecialchars((string) $data['judulPosisi'], ENT_QUOTES, 'UTF-8') : '',
            '{{DEPARTEMEN}}' => isset($data['departemen']) ? htmlspecialchars((string) $data['departemen'], ENT_QUOTES, 'UTF-8') : '',
            '{{LOKASI}}' => isset($data['lokasi']) ? htmlspecialchars((string) $data['lokasi'], ENT_QUOTES, 'UTF-8') : '',
            '{{KUOTA}}' => isset($data['kuota']) ? htmlspecialchars((string) $data['kuota'], ENT_QUOTES, 'UTF-8') : '',
            '{{GAJI_JUTA}}' => isset($data['gajiJuta']) ? htmlspecialchars((string) $data['gajiJuta'], ENT_QUOTES, 'UTF-8') : '',
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}