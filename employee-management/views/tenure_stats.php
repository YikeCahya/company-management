<?php
/** * FILE: views/tenure_stats.php
 * FUNGSI: TUGAS 1.2 - Menampilkan karyawan berdasarkan masa kerja
 * Menggunakan: COUNT(), CASE WHEN, GROUP BY
 */
include 'views/header.php';
?>

<h2>Statistik Masa Kerja Karyawan</h2>

<p style="margin-bottom: 2rem; color: #666;">
    Data ini mengelompokkan karyawan berdasarkan masa kerja (tenure) menggunakan fungsi PostgreSQL <code>AGE()</code>, <code>COUNT()</code>, dan <code>CASE WHEN</code>.
</p>

<?php if ($stats->rowCount() > 0) : ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Grup Masa Kerja</th>
                <th>Jumlah Karyawan</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['tenure_group']); ?></strong>
                    </td>
                    <td style="text-align: center;">
                        <span style="padding: 0.25rem 0.75rem; background: #667eea; color: white; border-radius: 20px;">
                            <?php echo $row['total_employees']; ?> orang
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else : ?>
    <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;">
        <p>Tidak ada data statistik untuk ditampilkan.</p>
    </div>
<?php endif; ?>

<?php include 'views/footers.php'; ?>