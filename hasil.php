<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Hasil BMR - BMR Calculator</title>
</head>
<body>
    <header>
        <a href="#" class="logo">BMR</a>

        <nav>
            <a href="index.html">Home</a>
            <a href="BMR.php">Cek BMR</a>
            <a href="hasil.php" class="active">Hasil</a>
        </nav>
    </header>

    <section>
        <div class="results-container">
            <h3>Data Hasil BMR</h3>
            <p class="form-description">Daftar hasil perhitungan BMR semua mahasiswa</p>

            <?php
            $total = 0;
            $count = 0;

            if(isset($_SESSION['hasil']) && count($_SESSION['hasil']) > 0){
            ?>
            <div class="table-wrapper">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Hasil BMR (Kalori/Hari)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($_SESSION['hasil'] as $data){
                            echo "<tr>
                                    <td>".$data['nim']."</td>
                                    <td>".$data['nama']."</td>
                                    <td class='result-value'>".round($data['hasil'],2)."</td>
                                  </tr>";
                            $total += $data['hasil'];
                            $count++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="summary-box">
                <?php
                $rata = $total / $count;
                echo "<div class='summary-item'>
                        <p class='summary-label'>Total Data</p>
                        <p class='summary-value'>".$count."</p>
                      </div>
                      <div class='summary-item'>
                        <p class='summary-label'>Total BMR</p>
                        <p class='summary-value'>".round($total,2)."</p>
                      </div>
                      <div class='summary-item highlight'>
                        <p class='summary-label'>Rata-rata BMR</p>
                        <p class='summary-value'>".round($rata,2)."</p>
                      </div>";
                ?>
            </div>

            <?php
            } else {
                echo "<div class='message error'>Belum ada data hasil perhitungan. Silakan <a href='BMR.php' style='color: inherit; text-decoration: underline;'>hitung BMR</a> terlebih dahulu.</div>";
            }
            ?>
        </div>
    </section>

    <section>
        <div class="results-container">
            <h3>Statistik Lanjutan</h3>
            <p class="form-description">Analisis data statistik hasil perhitungan BMR</p>

            <?php
            if(isset($_SESSION['hasil']) && count($_SESSION['hasil']) > 0){
                // Ambil semua nilai BMR
                $bmr_values = [];
                $total = 0;
                $count = 0;
                foreach($_SESSION['hasil'] as $data){
                    $bmr_values[] = $data['hasil'];
                    $total += $data['hasil'];
                    $count++;
                }

                $rata = $total / $count;

                // Hitung BMR Tertinggi dan Terendah
                $bmr_max = max($bmr_values);
                $bmr_min = min($bmr_values);

                // Hitung Median
                sort($bmr_values);
                $median_count = count($bmr_values);
                if($median_count % 2 == 0){
                    $median = ($bmr_values[$median_count/2 - 1] + $bmr_values[$median_count/2]) / 2;
                } else {
                    $median = $bmr_values[intdiv($median_count, 2)];
                }

                // Hitung Standar Deviasi
                $variance = 0;
                foreach($bmr_values as $value){
                    $variance += pow($value - $rata, 2);
                }
                $variance = $variance / count($bmr_values);
                $std_dev = sqrt($variance);
            ?>

            <div class="stats-box">
                <div class="stat-item">
                    <p class="stat-label">BMR Tertinggi</p>
                    <p class="stat-value"><?php echo round($bmr_max, 2); ?> Kalori/Hari</p>
                </div>
                <div class="stat-item">
                    <p class="stat-label">BMR Terendah</p>
                    <p class="stat-value"><?php echo round($bmr_min, 2); ?> Kalori/Hari</p>
                </div>
                <div class="stat-item">
                    <p class="stat-label">Median BMR</p>
                    <p class="stat-value"><?php echo round($median, 2); ?> Kalori/Hari</p>
                </div>
                <div class="stat-item">
                    <p class="stat-label">Standar Deviasi</p>
                    <p class="stat-value"><?php echo round($std_dev, 2); ?></p>
                </div>
                <div class="stat-item">
                    <p class="stat-label">Rentang (Range)</p>
                    <p class="stat-value"><?php echo round($bmr_max - $bmr_min, 2); ?></p>
                </div>
            </div>

            <?php
            } else {
                echo "<div class='message error'>Tidak ada data untuk ditampilkan.</div>";
            }
            ?>
        </div>
    </section>

</body>
</html>