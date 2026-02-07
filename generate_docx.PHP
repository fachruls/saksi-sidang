<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    die("Akses ditolak.");
}

include 'includes/db.php';

if (!isset($_GET['nomor_perkara'])) {
    die("Nomor perkara tidak ditemukan.");
}

$nomor_perkara = $_GET['nomor_perkara'];

$stmt = $pdo->prepare("SELECT * FROM saksi WHERE nomor_perkara = ? ORDER BY saksi_tipe");
$stmt->execute([$nomor_perkara]);
$saksi_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($saksi_data) < 2) {
    die("Data saksi tidak lengkap (minimal SAKSI I dan II).");
}

$saksi_i = null;
$saksi_ii = null;
foreach ($saksi_data as $row) {
    if ($row['saksi_tipe'] === 'I') $saksi_i = $row;
    if ($row['saksi_tipe'] === 'II') $saksi_ii = $row;
}

if (!$saksi_i || !$saksi_ii) {
    die("Data SAKSI I atau II tidak ditemukan.");
}

require_once 'vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Style\Font;
use PhpOffice\PhpWord\Style\Paragraph;

$phpWord = new PhpWord();
$phpWord->setDefaultFontName('Arial');
$phpWord->setDefaultFontSize(9); // ukuran lebih kecil agar muat 1 halaman

// Set margin lebih kecil
$section = $phpWord->addSection([
    'marginTop' => 500,
    'marginBottom' => 500,
    'marginLeft' => 700,
    'marginRight' => 700,
    'pageSizeW' => 11906, // A4 width in twips
    'pageSizeH' => 16838  // A4 height in twips
]);

// === Header ===
$table = $section->addTable(['width' => 100 * 50]);
$table->addRow();
$cell1 = $table->addCell(4000);
$cell1->addText("Nomor Antrean Sidang : " . htmlspecialchars($saksi_i['nomor_antrean'] ?? ''));

$cell2 = $table->addCell(6000);
$textrun = $cell2->addTextRun(['align' => 'center']);
$textrun->addText('INSTRUMEN SAKSI', ['bold' => true, 'size' => 12]);

$cell3 = $table->addCell(2000);
$cell3->addText("SAKSI : P / T");

// Nomor Perkara
$section->addTextBreak(5);
$section->addText("Nomor Perkara : " . htmlspecialchars($nomor_perkara) . " /Pdt. ___ /201 ___ /PA.S", null, ['alignment' => 'left']);

// === Fungsi bantu: tambah tabel saksi ===
function addSaksiTable($section, $saksi, $tipe) {
    $section->addTextBreak(5);
    $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000', 'width' => 100 * 50]);

    // Header kolom
    $table->addRow();
    $table->addCell(500)->addText('NO');
    $table->addCell(2500)->addText('IDENTITAS');
    $table->addCell(6000)->addText('');
    $table->addCell(2000)->addText('KETERANGAN');

    // Judul SAKSI
    $table->addRow();
    $cell = $table->addCell(12000, ['gridSpan' => 4, 'vAlign' => 'center']);
    $cell->addText("SAKSI $tipe", ['bold' => true, 'size' => 10, 'align' => 'center']);

    // Data
    $rows = [
        1 => ['Nama Lengkap', $saksi['nama_lengkap']],
        2 => ['Nama Ayah Kandung', $saksi['nama_ayah_kandung']],
        3 => ['Nomor NIK', $saksi['nomor_nik']],
        4 => ['Tempat, tanggal lahir', $saksi['tempat_lahir'] . ', ' . $saksi['tanggal_lahir']],
        5 => ['Agama', $saksi['agama']],
        6 => ['Status', $saksi['status_perkawinan']],
        7 => ['Pendidikan Terakhir', $saksi['pendidikan_terakhir']],
        8 => ['Pekerjaan', $saksi['pekerjaan']],
        9 => ['Alamat di', "Jalan: {$saksi['alamat_jalan']}\nGang: {$saksi['alamat_gang']}\nRT: {$saksi['alamat_rt']} RW: {$saksi['alamat_rw']} Nomor: {$saksi['alamat_nomor']}"],
        10 => ['Kelurahan / Desa', $saksi['kelurahan_desa']],
        11 => ['Kecamatan', $saksi['kecamatan']],
        12 => ['Kabupaten / Kota', $saksi['kabupaten_kota']],
        13 => ['Propinsi', $saksi['propinsi']],
        14 => ['Hubungan Dengan P / T', $saksi['hubungan_dengan_pt']],
    ];

    foreach ($rows as $no => $data) {
        $table->addRow();
        $table->addCell(500)->addText($no, ['size' => 9]);
        $table->addCell(2500)->addText($data[0], ['size' => 9]);
        $table->addCell(6000)->addText($data[1] ?? '', ['size' => 9]);
        $table->addCell(2000)->addText($no == 14 ? 'Tanda Tangan' : '', ['size' => 9]);
    }
}

// Tambahkan SAKSI I dan II
addSaksiTable($section, $saksi_i, 'I');
addSaksiTable($section, $saksi_ii, 'II');

// Footer
$section->addTextBreak(5);
$section->addText(")* lingkari sesuai pilihan", ['size' => 8]);

// === Output ke browser ===
$filename = "Instrumen_Saksi_" . preg_replace('/[^a-zA-Z0-9]/', '_', $nomor_perkara) . ".docx";

header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save('php://output');
exit;
?>s