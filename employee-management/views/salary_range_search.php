<?php
/**
 * FILE: views/salary_range_search.php
 * FUNGSI: TUGAS 2.1 - Form dan hasil untuk pencarian gaji
 * Menggunakan: Table Function get_employees_by_salary_range()
 */
include 'views/header.php';

// Tetapkan nilai default untuk form
$min_salary_val = $_GET['min_salary'] ?? '5000000';
$max_salary_val = $_GET['max_salary'] ?? '10000000';
?>

<h2>Cari Karyawan Berdasarkan Gaji</h2>
<p style="margin-bottom: 1rem; color: #666;">
    Pencarian ini memanggil Table Function PostgreSQL <code>get_employees_by_salary_range()</code>.
</p>

<form method="GET" action="index.php">
    <input type="hidden" name="action" value="search_salary_range">
    
    <div style="display: grid; grid-template-columns: 1fr 1fr 150px; gap: 1rem; align-items: flex-end; background: #f9f9f9; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
        <div class="form-group" style="margin: 0;">
            <label for="min_salary" class="form-label">Gaji Minimum</label>
            <input type="number" name="min_salary" id="min_salary" class="form-input" value="<?php echo htmlspecialchars($min_salary_val); ?>" required>
        </div>
        <div class="form-group" style="margin: 0;">
            <label for="max_salary" class="form-label">Gaji Maksimum</label>
            <input type="number" name="max_salary" id="max_salary" class="form-input" value="<?php echo htmlspecialchars($max_salary_val); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary" style="height: 48px;">Cari</button>
    </div>
</form>

<?php if (isset($results)) : ?>
    <h3 style="margin-top: 2rem;">
        Hasil Pencarian (<?php echo $results->rowCount(); ?> karyawan ditemukan)
    </h3>
    
    <?php if ($results->rowCount() > 0) : ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Departemen</th>
                    <th>Posisi</th>
                    <th>Gaji</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $results->fetch(PDO::FETCH_ASSOC)) : ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['position']); ?></td>
                        <td><strong>Rp <?php echo number_format($row['salary'], 0, ',', '.'); ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else : ?>
        <div style="text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;">
            <p>Tidak ada karyawan yang ditemukan dalam rentang gaji tersebut.</p>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include 'views/footers.php'; ?>