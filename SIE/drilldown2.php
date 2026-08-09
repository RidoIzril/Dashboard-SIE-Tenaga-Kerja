<!DOCTYPE HTML>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Drill Down Tembakau</title>
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/modules/data.js"></script>
        <script src="https://code.highcharts.com/modules/drilldown.js"></script>
    </head>
    <body>
        <div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
        <script type="text/javascript">
            Highcharts.chart('container', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: '<b>Data Produksi Tembakau<br/>Tahun 2015-2023</b>'
                },
                subtitle: {
                    text: 'Data per Kota'
                },
                xAxis: {
                    type: 'category'
                },
                yAxis: {
                    title: {
                        text: 'Total Produksi (Ton)'
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            format: '{point.y:.0f} Ton'
                        }
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f} Ton</b><br/>'
                },
                series: [{
                    name: "Produksi Tembakau",
                    colorByPoint: true,
                    data: [
                        <?php
                        $host = "localhost";
                        $user = "root";
                        $password = "";
                        $db = "tembakau";
                        $koneksi = new mysqli($host, $user, $password, $db) or die("Koneksi gagal");

                        $query = "SELECT kota, SUM(nilai) AS total_nilai
                                  FROM data_kota
                                  WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023
                                  GROUP BY kota";
                        $result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "{
                                name: '{$data['kota']}',
                                y: {$data['total_nilai']},
                                drilldown: '{$data['kota']}'
                            },";
                        }
                        ?>
                    ]
                }],
                drilldown: {
                    series: [
                        <?php
                        $query = "SELECT DISTINCT kota FROM data_kota WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023";
                        $result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

                        while ($data = mysqli_fetch_assoc($result)) {
                            $kota = $data['kota'];
                            echo "{
                                name: '$kota',
                                id: '$kota',
                                data: [";
                            $subquery = "SELECT tahun, nilai
                                         FROM data_kota
                                         WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023 AND kota='$kota'";
                            $subresult = mysqli_query($koneksi, $subquery) or die(mysqli_error($koneksi));

                            while ($subdata = mysqli_fetch_assoc($subresult)) {
                                echo "[{$subdata['tahun']}, {$subdata['nilai']}],";
                            }
                            echo "]
                            },";
                        }
                        ?>
                    ]
                }
            });
        </script>
    </body>
</html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Drill Down Tembakau</title>
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/modules/data.js"></script>
        <script src="https://code.highcharts.com/modules/drilldown.js"></script>
    </head>
    <body>
        <div id="container" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
        <script type="text/javascript">
            Highcharts.chart('container', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: '<b>Data Produksi Tembakau<br/>Tahun 2015-2023</b>'
                },
                subtitle: {
                    text: 'Data per Kota'
                },
                xAxis: {
                    type: 'category'
                },
                yAxis: {
                    title: {
                        text: 'Total produksi (Ton)'
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true,
                            format: '{point.y:.0f} Ton'
                        }
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                    pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f} Ton</b><br/>'
                },
                series: [{
                    name: "Produksi Tembakau",
                    colorByPoint: true,
                    data: [
                        <?php
                        $host = "localhost";
                        $user = "root";
                        $password = "";
                        $db = "tembakau";
                        $koneksi = new mysqli($host, $user, $password, $db) or die("Koneksi gagal");

                        $query = "SELECT kota, SUM(nilai) AS total_nilai
                                  FROM data_kota
                                  WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023
                                  GROUP BY kota";
                        $result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

                        while ($data = mysqli_fetch_assoc($result)) {
                            echo "{
                                name: '{$data['kota']}',
                                y: {$data['total_nilai']},
                                drilldown: '{$data['kota']}'
                            },";
                        }
                        ?>
                    ]
                }],
                drilldown: {
                    series: [
                        <?php
                        $query = "SELECT DISTINCT kota FROM data_kota WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023";
                        $result = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

                        while ($data = mysqli_fetch_assoc($result)) {
                            $kota = $data['kota'];
                            echo "{
                                name: '$kota',
                                id: '$kota',
                                data: [";
                            $subquery = "SELECT tahun, nilai
                                         FROM data_kota
                                         WHERE indikator = 'produksi' AND tahun BETWEEN 2015 AND 2023 AND kota='$kota'";
                            $subresult = mysqli_query($koneksi, $subquery) or die(mysqli_error($koneksi));

                            while ($subdata = mysqli_fetch_assoc($subresult)) {
                                echo "[{$subdata['tahun']}, {$subdata['nilai']}],";
                            }
                            echo "]
                            },";
                        }
                        ?>
                    ]
                }
            });
        </script>
    </body>
</html>
