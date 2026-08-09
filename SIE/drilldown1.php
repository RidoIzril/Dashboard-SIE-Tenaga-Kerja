<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Drilldown Tenaga Kerja</title>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/drilldown.js"></script>
</head>

<body>
    <div id="container" style="min-width: 300px; height: 550px; margin: 0 auto"></div>

<?php
// Koneksi Database
$koneksi = new mysqli("localhost", "root", "", "datasie") 
    or die("Koneksi database gagal!");

// =========================
//  LEVEL UTAMA = PER INDIKATOR
// =========================
$mainQuery = "
    SELECT indikator, SUM(nilai) AS total_nilai
    FROM data_kota
    GROUP BY indikator
";

$mainResult = mysqli_query($koneksi, $mainQuery);

// =========================
//  AMBIL LIST INDIKATOR
// =========================
$indikatorList = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT DISTINCT indikator FROM data_kota"),
    MYSQLI_ASSOC
);
?>

<script type="text/javascript">
Highcharts.chart('container', {
    chart: { type: 'column' },

    title: {
        text: '<b>Jumlah Tenaga Kerja<br/>Berdasarkan Indikator (2022–2024)</b>'
    },

    subtitle: {
        text: 'Klik kategori untuk drilldown Kota → Tahun'
    },

    xAxis: { type: 'category' },

    yAxis: {
        title: { text: 'Jumlah Pekerja' }
    },

    legend: { enabled: false },

    plotOptions: {
        series: {
            borderWidth: 0,
            dataLabels: {
                enabled: true,
                format: '{point.y:.0f}'
            }
        }
    },

    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<b>{point.name}</b>: {point.y:.0f}<br/>'
    },

    // =============================
    //  LEVEL UTAMA (PER INDIKATOR)
    // =============================
    series: [{
        name: "Indikator",
        colorByPoint: true,
        data: [
            <?php
            while ($row = mysqli_fetch_assoc($mainResult)) {
                echo "{
                    name: '{$row['indikator']}',
                    y: {$row['total_nilai']},
                    drilldown: '{$row['indikator']}'
                },";
            }
            ?>
        ]
    }],

    // =======================================
    //  DRILLDOWN LEVEL-1 (PER KOTA)
    //  DRILLDOWN LEVEL-2 (PER TAHUN)
    // =======================================
    drilldown: {
        series: [
            <?php
            foreach ($indikatorList as $ind) {
                $indikator = $ind["indikator"];

                echo "{
                    id: '$indikator',
                    name: 'Kota untuk $indikator',
                    data: [";

                // Ambil kota sesuai indikator
                $cityRes = mysqli_query(
                    $koneksi,
                    "SELECT kota, SUM(nilai) AS total_nilai 
                     FROM data_kota 
                     WHERE indikator = '$indikator'
                     GROUP BY kota"
                );

                while ($city = mysqli_fetch_assoc($cityRes)) {
                    echo "{
                        name: '{$city['kota']}',
                        y: {$city['total_nilai']},
                        drilldown: '{$indikator}_{$city['kota']}'
                    },";
                }

                echo "]
                },";

                // DRILLDOWN LEVEL 2 (TAHUN)
                $cityRes2 = mysqli_query(
                    $koneksi,
                    "SELECT DISTINCT kota FROM data_kota WHERE indikator = '$indikator'"
                );

                while ($city2 = mysqli_fetch_assoc($cityRes2)) {
                    $kota = $city2['kota'];

                    echo "{
                        id: '{$indikator}_{$kota}',
                        name: 'Tahun - $indikator ($kota)',
                        data: [";

                    $yearRes = mysqli_query(
                        $koneksi,
                        "SELECT tahun, nilai 
                         FROM data_kota 
                         WHERE indikator = '$indikator' AND kota = '$kota'
                         ORDER BY tahun ASC"
                    );

                    while ($yr = mysqli_fetch_assoc($yearRes)) {
                        echo "['{$yr['tahun']}', {$yr['nilai']}],";
                    }

                    echo "]
                    },";
                }
            }
            ?>
        ]
    }
});
</script>

</body>
</html>
