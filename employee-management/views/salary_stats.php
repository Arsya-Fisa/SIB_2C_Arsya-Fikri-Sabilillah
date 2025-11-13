<?php

include 'views/header.php';

// Query ambil data agregat gaji
$query = "SELECT 
              department,
              AVG(salary) AS avg_salary,
              MAX(salary) AS highest_salary,
              MIN(salary) AS lowest_salary
          FROM employees
          GROUP BY department
          ORDER BY department;";
$result = $db->query($query);
?>

<h2>Statistik Gaji per Departemen</h2>
<p style="color:#666;">Data menggunakan fungsi <code>AVG()</code>, <code>MAX()</code>, dan <code>MIN()</code>.</p>

<?php if ($result->rowCount() > 0): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Gaji Rata-rata</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
            <td>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($row['highest_salary'], 0, ',', '.'); ?></td>
            <td>Rp <?php echo number_format($row['lowest_salary'], 0, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p>Tidak ada data karyawan untuk ditampilkan.</p>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
