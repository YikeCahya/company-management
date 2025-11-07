<?php
/** * FILE: views/employee_overview.php
 * FUNGSI: TUGAS 1.3 - Menampilkan ringkasan karyawan
 * Menggunakan: COUNT(), SUM(), AVG()
 */
include 'views/header.php';

/**
 * Helper function untuk mengubah detik menjadi format tahun dan bulan
 */
function format_tenure_from_seconds($seconds)
{
    if ($seconds <= 0) {
        return "N/A";
    }
    // Konversi detik ke hari
    $days = floor($seconds / (60 * 60 * 24));
    
    // Rata-rata hari dalam setahun (memperhitungkan kabisat)
    $avg_days_in_year = 365.2425;
    // Rata-rata hari dalam sebulan
    $avg_days_in_month = $avg_days_in_year / 12;
    
    $years = floor($days / $avg_days_in_year);
    $months = floor(($days - ($years * $avg_days_in_year)) / $avg_days_in_month);
    
    return sprintf('%d tahun, %d bulan', $years, $months);
}

// Ambil data dan format
$total_employees = $overview['total_employees'] ?? 0;
$total_salary = $overview['total_monthly_salary'] ?? 0;
$avg_tenure_seconds = $overview['avg_tenure_seconds'] ?? 0;

$avg_tenure_formatted = format_tenure_from_seconds($avg_tenure_seconds);
?>

<h2>Ringkasan Karyawan Global</h2>

<p style="margin-bottom: 2rem; color: #666;">
    Ringkasan global data karyawan menggunakan <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code> pada <code>hire_date</code>.
</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Karyawan</h3>
        <div class="number"><?php echo $total_employees; ?></div>
    </div>
    <div class="card">
        <h3>Total Gaji (Bulanan)</h3>
        <div class="number">Rp <?php echo number_format($total_salary, 0, ',', '.'); ?></div>
    </div>
    <div class="card">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number" style="font-size: 1.5rem;"><?php echo $avg_tenure_formatted; ?></div>
    </div>
</div>

<?php include 'views/footers.php'; ?>