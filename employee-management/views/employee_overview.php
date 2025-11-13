<?php

include 'views/header.php';

// Query agregat ringkasan
$query = "SELECT
              COUNT(*) AS total_employees,
              SUM(salary) AS total_salary,
              AVG(EXTRACT(YEAR FROM AGE(CURRENT_DATE, hire_date))) AS avg_years_service
          FROM employees;";
$result = $db->query($query);
$data = $result->fetch(PDO::FETCH_ASSOC);
?>

<h2>Ringkasan Karyawan</h2>
<p style="color:#666;">Menggunakan fungsi <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code>.</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Karyawan</h3>
        <div class="number"><?php echo $data['total_employees']; ?></div>
    </div>
    <div class="card">
        <h3>Total Gaji per Bulan</h3>
        <div class="number">Rp <?php echo number_format($data['total_salary'], 0, ',', '.'); ?></div>
    </div>
    <div class="card">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number"><?php echo number_format($data['avg_years_service'], 1, ',', '.'); ?> tahun</div>
    </div>
</div>

<?php include 'views/footer.php'; ?>
