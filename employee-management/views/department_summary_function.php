<?php
/**
 * FILE: views/department_summary_function.php
 * FUNGSI: TUGAS 2.2 - Menampilkan ringkasan departemen
 * Menggunakan: Table Function get_department_summary()
 */
include 'views/header.php';
?>

<h2>Ringkasan Departemen (via Function)</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data ini diambil secara real-time dari Table Function PostgreSQL <code>get_department_summary()</code>.
</p>

<?php if ($summary->rowCount() > 0) : ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Departemen</th>
                <th>Jumlah Karyawan</th>
                <th>Gaji Rata-rata</th>
                <th>Total Budget Gaji</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $summary->fetch(PDO::FETCH_ASSOC)) : ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                    <td style="text-align: center;">
                        <span style="padding: 0.25rem 0.75rem; background: #667eea; color: white; border-radius: 20px;">
                            <?php echo $row['employee_count']; ?>
                        </span>
                    </td>
                    <td><strong>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></strong></td>
                    <td>
                        <strong style="color: #27ae60;">
                            Rp <?php echo number_format($row['total_budget'], 0, ',', '.'); ?>
                        </strong>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else : ?>
    <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;">
        <p>Tidak ada data ringkasan untuk ditampilkan.</p>
    </div>
<?php endif; ?>

<?php include 'views/footers.php'; ?>