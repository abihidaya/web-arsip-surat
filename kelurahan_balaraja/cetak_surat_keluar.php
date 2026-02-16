<?php
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Koneksi DB
require 'config/db.php';

// Load FPDF
require('fpdf/fpdf.php');

// Ambil ID
if (!isset($_GET['id'])) {
    die("ID surat tidak ditemukan");
}

$id = intval($_GET['id']);

// Ambil data surat keluar
$query = mysqli_query($conn, "SELECT * FROM surat_keluar WHERE id_surat_keluar = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data surat keluar tidak ditemukan");
}

// ================== DATA PEJABAT (STATIC) ==================
$nama_lurah = "Aceng Maolana Ahyar, S.AB., M.I.P";
$nip_lurah  = "197907172010011021";

// ================== BUAT PDF ==================
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// ================== KOP SURAT ==================
$pdf->Image('assets/img/tangerang.png',10,10,25);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,7,'PEMERINTAH KABUPATEN TANGERANG',0,1,'C');
$pdf->Cell(190,7,'KELURAHAN BALARAJA',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,6,'Jl. Raya Balaraja No. 1, Tangerang',0,1,'C');

$pdf->Ln(3);
$pdf->Line(10,40,200,40);
$pdf->Ln(10);

// ================== JUDUL ==================
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,8,'SURAT KELUAR',0,1,'C');
$pdf->Ln(5);

// ================== DATA SURAT ==================
$pdf->SetFont('Arial','',11);

$pdf->Cell(40,7,'Nomor Surat',0,0);
$pdf->Cell(5,7,':',0,0);
$pdf->Cell(100,7,$data['nomor_surat'],0,1);

$pdf->Cell(40,7,'Tanggal',0,0);
$pdf->Cell(5,7,':',0,0);
$pdf->Cell(100,7,date('d F Y', strtotime($data['tanggal_keluar'])),0,1);

$pdf->Cell(40,7,'Sumber Surat',0,0);
$pdf->Cell(5,7,':',0,0);
$pdf->Cell(100,7,$data['sumber_surat'],0,1);

$pdf->Cell(40,7,'Tujuan Surat',0,0);
$pdf->Cell(5,7,':',0,0);
$pdf->Cell(100,7,$data['tujuan_surat'],0,1);

$pdf->Ln(5);

// ================== PERIHAL ==================
$pdf->SetFont('Arial','B',11);
$pdf->Cell(40,7,'Perihal',0,1);

$pdf->SetFont('Arial','',11);
$pdf->MultiCell(190,7,$data['perihal']);

$pdf->Ln(10);
// ================== TANDA TANGAN ==================
$pdf->Ln(10);
$pdf->Cell(120);
$pdf->Cell(70,7,'Balaraja, '.date('d F Y'),0,1,'L');

$pdf->Ln(5);
$pdf->Cell(120);
$pdf->Cell(70,7,'Kepala Kelurahan Balaraja',0,1,'L');

// Ambil posisi Y saat ini
$y = $pdf->GetY();

// TTD (posisi mengikuti teks)
$pdf->Image('assets/img/ttd.jpg',135,$y+3,40);

$pdf->Ln(25);
$pdf->Cell(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(70,7,$nama_lurah,0,1,'L');

$pdf->Cell(120);
$pdf->SetFont('Arial','',11);
$pdf->Cell(70,7,'NIP. '.$nip_lurah,0,1,'L');

// ================== OUTPUT ==================
$pdf->Output('I','Surat_Keluar_'.$data['nomor_surat'].'.pdf');
?>
