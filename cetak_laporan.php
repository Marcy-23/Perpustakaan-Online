<?php
require('library/fpdf.php');
require 'koneksi.php';
require 'models/peminjaman.model.php';
require 'models/anggota.model.php';
require 'models/user.model.php';

$conn = new koneksi();
$koneksi = $conn->koneksiDB();
$peminjaman = new peminjaman($koneksi);

class PDF extends FPDF
{
    function Header()
    {
        
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'LAPORAN RIWAYAT PEMINJAMAN PERPUSTAKAAN',0,1,'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'Daftar seluruh transaksi peminjaman buku',0,1,'C');
        $this->Ln(10); 

        $this->SetFont('Arial','B',9);
        $this->SetFillColor(200, 220, 255);
        
        $this->Cell(10,10,'ID',1,0,'C',true);
        $this->Cell(40,10,'Nama Anggota',1,0,'C',true);
        $this->Cell(25,10,'Tgl Pinjam',1,0,'C',true);
        $this->Cell(25,10,'Batas Kembali',1,0,'C',true);
        $this->Cell(70,10,'Buku Dipinjam (Status)',1,0,'C',true);
        $this->Cell(20,10,'Denda',1,1,'C',true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

// ... kode sebelumnya ...

$result = $peminjaman->getAll();

while ($row = mysqli_fetch_assoc($result)) {
    $detail_result = $peminjaman->getDetailPinjam($row['id_pinjam']);

    // Susun string buku
    $list_buku = "";
    while ($detail = mysqli_fetch_assoc($detail_result)) {
        $status = $detail['tgl_kembali'] ? "(Kembali)" : "(Dipinjam)";
        $list_buku .= "- " . $detail['judul'] . " " . $status . "\n";
    }

    // --- LOGIKA MENGHITUNG TINGGI BARIS (Sama seperti sebelumnya) ---
    $cellWidth = 70;
    $cellHeight = 6;
    
    // Cek berapa baris yang dibutuhkan kolom buku
    if ($pdf->GetStringWidth($list_buku) < $cellWidth) {
        $line = 1;
    } else {
        $line = substr_count($list_buku, "\n");
        if($line == 0) $line = 1; 
    }
    
    // Hitung tinggi total baris ini
    $height = $line * $cellHeight;
    // Set tinggi minimal 10mm agar tidak terlalu gepeng
    if($height < 10) $height = 10; 

    // --- CEK PINDAH HALAMAN ---
    if ($pdf->GetY() + $height > 270) { 
        $pdf->AddPage();
    }

    // --- CETAK KOLOM BIASA ---
    $pdf->Cell(10, $height, $row['id_pinjam'], 1, 0, 'C');
    $pdf->Cell(40, $height, $row['nama'], 1, 0, 'L');
    $pdf->Cell(25, $height, $row['tgl_pinjam'], 1, 0, 'C');
    $pdf->Cell(25, $height, $row['lama_pinjam'], 1, 0, 'C');

    $currentX = $pdf->GetX();
    $currentY = $pdf->GetY();
    
    $pdf->MultiCell($cellWidth, $cellHeight, $list_buku, 0, 'L');

    $pdf->SetXY($currentX, $currentY);

    $pdf->Cell($cellWidth, $height, '', 1, 0);

    $pdf->SetXY($currentX + $cellWidth, $currentY);

    $denda = "Rp " . number_format($row['nominal_denda'], 0, ',', '.');
    $pdf->Cell(20, $height, $denda, 1, 1, 'R');
}

$pdf->Output();
?>