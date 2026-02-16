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

// Ambil data surat masuk
$query = mysqli_query($conn, "SELECT * FROM surat_masuk WHERE id_surat_masuk = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data surat masuk tidak ditemukan");
}

// ================== DATA PEJABAT ==================
$nama_lurah = "H.Sarnata, S.pd.i";
$nip_lurah  = "1986654316273849001";

// ================== BUAT PDF ==================
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// ================== KOP SURAT ==================
$pdf->Image('assets/img/tangerang.png',10,10,25);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,7,'PEMERINTAH KABUPATEN TANGERANG',0,1,'C');
$pdf->Cell(190,7,'KELURAHAN BALARAJA',0,1,'C');
$pdf->Cell(190,7,'DESA SAGA',0,1,'C');

$pdf->SetFont('Arial','',10);
$pdf->Cell(190,6,'Jl. Desa saga - Bunar No 128 Desa saga Kec Balaraja-Tangerang',0,1,'C');

$pdf->Ln(3);
$pdf->Line(10,40,200,40);
$pdf->Ln(10);

// ================== JUDUL ==================
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,8,'SURAT MASUK',0,1,'C');
$pdf->Ln(5);

// ================== DATA SURAT ==================$pdf->SetFont('Arial','',11);

$labelWidth = 40;
$colonWidth = 5;
$valueWidth = 130;
$lineHeight = 7;

/* Nomor Surat */
$pdf->Cell($labelWidth,$lineHeight,'Nomor Surat',0,0);
$pdf->Cell($colonWidth,$lineHeight,':',0,0);
$pdf->Cell($valueWidth,$lineHeight,$data['nomor_surat'],0,1);

/* Tanggal */
$pdf->Cell($labelWidth,$lineHeight,'Tanggal',0,0);
$pdf->Cell($colonWidth,$lineHeight,':',0,0);
$pdf->Cell($valueWidth,$lineHeight,date('d F Y', strtotime($data['tanggal_masuk'])),0,1);

/* Sumber Surat */
$pdf->Cell($labelWidth,$lineHeight,'Sumber Surat',0,0);
$pdf->Cell($colonWidth,$lineHeight,':',0,0);
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->MultiCell($valueWidth,$lineHeight,$data['sumber_surat'],0);

/* Tujuan Surat (PASTI TURUN RAPI) */
$pdf->Cell($labelWidth,$lineHeight,'Tujuan Surat',0,0);
$pdf->Cell($colonWidth,$lineHeight,':',0,0);
$pdf->MultiCell($valueWidth,$lineHeight,$data['tujuan_surat'],0);

$pdf->Ln(3);



// ================= PERIHAL =================
$pdf->Ln(5);

/* Perihal */
$pdf->SetFont('Arial','B',11);
$pdf->Cell($labelWidth,$lineHeight,'Perihal',0,0);
$pdf->Cell($colonWidth,$lineHeight,':',0,0);
$pdf->SetFont('Arial','',11);
$pdf->MultiCell($valueWidth,$lineHeight,$data['perihal'],0);


// Isi Perihal (paragraf resmi)
$pdf->SetFont('Times','',12);

// Indent baris pertama (5 spasi)
$perihal = "     " . $data['perihal'];

// Posisi paragraf agak masuk dari kiri
$pdf->SetX(20);

// Paragraf rata kiri-kanan
$pdf->MultiCell(
    170,    // Lebar paragraf
    7,      // Tinggi baris
    $perihal,
    0,
    'J'     // Justify
);

$pdf->Ln(10);

// ================== TANDA TANGAN ==================
$pdf->Ln(10);
$pdf->Cell(120);
$pdf->Cell(70,7,'Balaraja, '.date('d F Y'),0,1,'L');

$pdf->Ln(5);
$pdf->Cell(120);
$pdf->Cell(70,7,'Kepala Desa Saga ',0,1,'L');

// Posisi tanda tangan dinamis
$y = $pdf->GetY();
$pdf->Image('assets/img/ttddesa.jpg',135,$y+3,40);

$pdf->Ln(25);
$pdf->Cell(120);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(70,7,$nama_lurah,0,1,'L');

$pdf->Cell(120);
$pdf->SetFont('Arial','',11);
$pdf->Cell(70,7,'NIP. '.$nip_lurah,0,1,'L');

// ================== OUTPUT ==================
$pdf->Output('I','Surat_Masuk_'.$data['nomor_surat'].'.pdf');
?>
