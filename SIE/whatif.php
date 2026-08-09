<?php
// ============================
//  KONEKSI DATABASE
// ============================
$host = "localhost";
$user = "root";
$pass = "";
$db = "datasie";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);


// ============================
//  FUNGSI AMBIL DATA PER KOTA PER TAHUN
// ============================
function getDataByYearCity($conn, $year, $kota)
{
    $query = "
        SELECT indikator, nilai
        FROM data_kota
        WHERE tahun = ? AND kota = ?
        ORDER BY indikator ASC
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $year, $kota);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['indikator']] = floatval($row['nilai']);
    }
    return $data;
}


// ============================
//  FORM DIKIRIM (POST)
// ============================
$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $year = intval($_POST['year']);
    $kota = $_POST['kota'];
    $indikator = $_POST['indikator'];
    $new_value = floatval($_POST['new_value']);

    // Ambil data asli
    $data = getDataByYearCity($conn, $year, $kota);

    if (!isset($data[$indikator])) {
        die("<b>Error:</b> Indikator tidak ditemukan di database.");
    }

    $old_value = $data[$indikator];

    // Hitung total lama
    $total_old = array_sum($data);

    // Ganti nilai indikator ke nilai baru
    $data[$indikator] = $new_value;

    // Total baru
    $total_new = array_sum($data);

    // Persentase perubahan
    $percent_change = ($old_value != 0)
        ? (($new_value - $old_value) / $old_value) * 100
        : 0;

    $results = [
        "kota" => $kota,
        "year" => $year,
        "indikator" => $indikator,
        "old_value" => $old_value,
        "new_value" => $new_value,
        "percent" => $percent_change,
        "total_old" => $total_old,
        "total_new" => $total_new
    ];
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>WHAT IF — Data Pekerja</title>

    <style>
        body { font-family: Arial; background: #f5f6fa; }
        .container {
            width: 800px; margin: 20px auto;
            background: white; padding: 20px;
            border-radius: 8px;
            box-shadow: 0 3px 5px rgba(0,0,0,.1);
        }
        table { width: 100%; border-collapse: collapse; margin-top:20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #eee; }
    </style>
</head>

<body>

<div class="container">
    <h2>WHAT-IF ANALISIS DATA PEKERJA</h2>

    <form method="POST">

        <label>Pilih Tahun:</label>
        <select name="year" required>
            <option value="2022">2022</option>
            <option value="2023">2023</option>
            <option value="2024">2024</option>
        </select>
        <br><br>

        <label>Pilih Kota:</label>
        <select name="kota" required>
            <option value="ACEH">ACEH</option>
    <option value="SUMATERA UTARA">SUMATERA UTARA</option>
    <option value="SUMATERA BARAT">SUMATERA BARAT</option>
    <option value="RIAU">RIAU</option>
    <option value="KEP. RIAU">KEPULAUAN RIAU</option>
    <option value="JAMBI">JAMBI</option>
    <option value="SUMATERA SELATAN">SUMATERA SELATAN</option>
    <option value="BENGKULU">BENGKULU</option>
    <option value="LAMPUNG">LAMPUNG</option>
    <option value="KEP. BANGKA BELITUNG">KEPULAUAN BANGKA BELITUNG</option>
    <option value="DKI JAKARTA">DKI JAKARTA</option>
    <option value="BANTEN">BANTEN</option>
    <option value="JAWA BARAT">JAWA BARAT</option>
    <option value="JAWA TENGAH">JAWA TENGAH</option>
    <option value="DI YOGYAKARTA">DI YOGYAKARTA</option>
    <option value="JAWA TIMUR">JAWA TIMUR</option>
    <option value="BALI">BALI</option>
    <option value="NUSA TENGGARA BARAT">NUSA TENGGARA BARAT</option>
    <option value="NUSA TENGGARA TIMUR">NUSA TENGGARA TIMUR</option>
    <option value="KALIMANTAN BARAT">KALIMANTAN BARAT</option>
    <option value="KALIMANTAN TENGAH">KALIMANTAN TENGAH</option>
    <option value="KALIMANTAN SELATAN">KALIMANTAN SELATAN</option>
    <option value="KALIMANTAN TIMUR">KALIMANTAN TIMUR</option>
    <option value="KALIMANTAN UTARA">KALIMANTAN UTARA</option>
    <option value="SULAWESI UTARA">SULAWESI UTARA</option>
    <option value="SULAWESI TENGAH">SULAWESI TENGAH</option>
    <option value="SULAWESI SELATAN">SULAWESI SELATAN</option>
    <option value="SULAWESI TENGGARA">SULAWESI TENGGARA</option>
    <option value="GORONTALO">GORONTALO</option>
    <option value="SULAWESI BARAT">SULAWESI BARAT</option>
    <option value="MALUKU">MALUKU</option>
    <option value="MALUKU UTARA">MALUKU UTARA</option>
    <option value="PAPUA">PAPUA</option>
    <option value="PAPUA BARAT">PAPUA BARAT</option>
    <option value="PAPUA BARAT DAYA">PAPUA BARAT DAYA</option>
    <option value="PAPUA TENGAH">PAPUA TENGAH</option>
    <option value="PAPUA PEGUNUNGAN">PAPUA PEGUNUNGAN</option>
    <option value="PAPUA SELATAN">PAPUA SELATAN</option>
        </select>
        <br><br>

        <label>Indikator:</label>
        <select name="indikator" required>
            <option>Berusaha Sendiri</option>
            <option>Berusaha Dibantu Buruh Tidak Tetap</option>
            <option>Berusaha Dibantu Buruh Tetap</option>
            <option>Buruh/Karyawan/Pegawai</option>
            <option>Pekerja Bebas Pertanian</option>
            <option>Pekerja Bebas Non Pertanian</option>
            <option>Pekerja Keluarga Tak Dibayar</option>
            <option>Total</option>
        </select>
        <br><br>

        <label>Nilai Baru:</label>
        <input type="number" step="0.01" name="new_value" required>
        <br><br>

        <button type="submit">Hitung What-If</button>
    </form>


    <?php if (!empty($results)): ?>
    <h3>HASIL ANALISIS</h3>

    <table>
        <tr>
            <th>Keterangan</th>
            <th>Nilai</th>
        </tr>

        <tr>
            <td>Kota</td>
            <td><?= $results["kota"] ?></td>
        </tr>

        <tr>
            <td>Tahun</td>
            <td><?= $results["year"] ?></td>
        </tr>

        <tr>
            <td>Indikator</td>
            <td><?= $results["indikator"] ?></td>
        </tr>

        <tr>
            <td>Nilai Lama</td>
            <td><?= number_format($results["old_value"]) ?></td>
        </tr>

        <tr>
            <td>Nilai Baru</td>
            <td><b><?= number_format($results["new_value"]) ?></b></td>
        </tr>

        <tr>
            <td>Perubahan (%)</td>
            <td><?= number_format($results["percent"], 2) ?> %</td>
        </tr>

        <tr>
            <td>Total Lama Kota</td>
            <td><?= number_format($results["total_old"]) ?></td>
        </tr>

        <tr>
            <td>Total Baru Kota</td>
            <td><b><?= number_format($results["total_new"]) ?></b></td>
        </tr>
    </table>
    <?php endif; ?>

</div>

</body>
</html>
