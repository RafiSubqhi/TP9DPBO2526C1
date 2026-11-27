<?php

require_once 'models/KontrakModelLowongan.php';
require_once 'views/KontrakViewLowongan.php';
require_once 'presenters/KontrakPresenterLowongan.php';

class PresenterLowongan implements KontrakPresenterLowongan
{
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    public function tampilkanLowongan(): string
    {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);
        $rowsHtml = '';

        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center; color: #667280; padding: 24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    public function tampilkanFormLowongan(?int $id = null): string
    {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: lowongan.php");
                exit();
            }

            $formData = [
                'id' => $lowongan->getId(),
                'judulPosisi' => $lowongan->getJudulPosisi(),
                'departemen' => $lowongan->getDepartemen(),
                'lokasi' => $lowongan->getLokasi(),
                'kuota' => $lowongan->getKuota(),
                'gajiJuta' => $lowongan->getGajiJuta(),
            ];

            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", []);
    }

    public function tambahLowongan(string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void
    {
        $this->model->addLowongan($judulPosisi, $departemen, $lokasi, $kuota, $gajiJuta);
        header("Location: lowongan.php");
        exit();
    }

    public function ubahLowongan(int $id, string $judulPosisi, string $departemen, string $lokasi, int $kuota, int $gajiJuta): void
    {
        $this->model->updateLowongan($id, $judulPosisi, $departemen, $lokasi, $kuota, $gajiJuta);
        header("Location: lowongan.php");
        exit();
    }

    public function hapusLowongan(int $id): void
    {
        $this->model->deleteLowongan($id);
        header("Location: lowongan.php");
        exit();
    }

    private function buildRowHtml(int $no, Lowongan $lowongan): string
    {
        $id = $lowongan->getId();
        $judulPosisi = htmlspecialchars($lowongan->getJudulPosisi(), ENT_QUOTES, 'UTF-8');
        $departemen = htmlspecialchars($lowongan->getDepartemen(), ENT_QUOTES, 'UTF-8');
        $lokasi = htmlspecialchars($lowongan->getLokasi(), ENT_QUOTES, 'UTF-8');
        $kuota = $lowongan->getKuota();
        $gajiJuta = $lowongan->getGajiJuta();

        return "<tr>
            <td>{$no}</td>
            <td>{$judulPosisi}</td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$kuota} Orang</td>
            <td>Rp {$gajiJuta} Juta</td>
            <td>
                <a href='lowongan.php?page=form&id={$id}' class='btn-edit'>Edit</a>
                <form method='POST' action='lowongan.php' style='display:inline;' onsubmit=\"return confirm('Yakin hapus lowongan ini?');\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }
}