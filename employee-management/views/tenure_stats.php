<?php

include 'views/header.php';
// Query perhitungan masa kerja (Junior, Middle, Senior)
$query = "SELECT
              CASE
                  WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) < 1 THEN 'Junior'
                  WHEN EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date)) BETWEEN 1 AND 3 THEN 'Middle'
                  ELSE 'Senior'
              END AS experience_level,
              COUNT(*) AS total_employees
          FROM employees
          GROUP BY experience_level
          ORDER BY experience_level;";
$result = $db->query($query);
?>

<h2>Statistik Masa Kerja Karyawan</h2>
<p style="color:#666;">Menggunakan fungsi <code>COUNT()</code> dan <code>CASE WHEN</code>.</p>

<?php if ($result->rowCount() > 0): ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Kategori Masa Kerja</th>
            <th>Jumlah Karyawan</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><strong><?php echo htmlspecialchars($row['experience_level']); ?></strong></td>
            <td><?php echo $row['total_employees']; ?> orang</td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Visualisasi batang sederhana -->
<div style="margin-top:2rem;">
    <h3>Visualisasi Jumlah Karyawan</h3>
    <?php
    $result->execute();
    $data = $result->fetchAll(PDO::FETCH_ASSOC);
    $max = max(array_column($data, 'total_employees'));
    foreach ($data as $row): ?>
        <div style="margin:0.5rem 0;">
            <div style="display:flex;justify-content:space-between;">
                <span><?php echo $row['experience_level']; ?></span>
                <span><?php echo $row['total_employees']; ?> orang</span>
            </div>
            <div style="background:#e9ecef;border-radius:5px;height:20px;">
                <div style="width:<?php echo ($row['total_employees']/$max*100); ?>%;background:#667eea;height:100%;border-radius:5px;"></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php else: ?>
<p>Tidak ada data masa kerja karyawan.</p>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
