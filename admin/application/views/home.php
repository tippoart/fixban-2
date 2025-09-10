<style>
    #layoutSidenav_content {
        background-color: #F4F4F4;
    }

    .grafik {
        width: 60rem;
        border-radius: 20px;
    }

    .revenue-stats {
        margin: 20px 0;
        text-align: center;
    }

    .transaction-table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .transaction-table th,
    .transaction-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    .transaction-table th {
        background-color: #f2f2f2;
    }

    .transaction-table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .transaction-table th,
    .transaction-table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

 

    /* Warna baris selang-seling */
    .transaction-table tbody tr:nth-child(odd) {
        background-color:rgb(228, 236, 244);
        /* Warna baris ganjil */
    }

    .transaction-table tbody tr:nth-child(even) {
        background-color:rgb(255, 255, 255);
        /* Warna baris genap */
    }

  
</style>

<div id="layoutSidenav_content" class="body-all d-flex justify-content-center">
    <div class="container-fluid d-flex flex-column align-items-center justify-content-center">
        <!-- Tambahkan Jumlah Pendapatan -->
        <div class="revenue-stats">
            <h4>Total Pendapatan Mingguan</h4>
            <p><strong>Total Pendapatan:</strong> Rp.<span id="totalRevenueCount"><?php echo array_sum(array_column($weekly_revenue, 'daily_revenue')); ?></span></p>
            <p><strong>Total Transaksi:</strong> <span id="totalTransactionCount"><?php echo array_sum(array_column($weekly_revenue, 'total_transactions')); ?></span></p>
        </div>

        <!-- Tabel Transaksi Harian -->
        <div class="row mt-4 grafik bg-white">
            <table class="transaction-table rounded-4">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Transaksi</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($weekly_revenue)): ?>
                        <?php foreach ($weekly_revenue as $revenue): ?>
                            <tr>
                                <td><?php echo $revenue['date']; ?></td>
                                <td><?php echo $revenue['total_transactions']; ?></td>
                                <td><?php echo number_format($revenue['daily_revenue'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada data transaksi untuk ditampilkan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Grafik Pendapatan Mingguan -->
        <div class="row mt-4 grafik bg-white mb-5">
            <div class="d-flex justify-content-center">
                <div id="chartContainer" style="height: 300px; width: 100%;"></div>
            </div>
        </div>
    </div>


</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://canvasjs.com/assets/script/jquery.canvasjs.min.js"></script>

<script>
    $(document).ready(function() {
        // Data pendapatan per hari dalam minggu terakhir
        var weeklyRevenue = <?php echo json_encode($weekly_revenue); ?>;

        // Debugging: Cetak data yang dikirim ke JavaScript
        console.log(weeklyRevenue);

        var dataPoints = [];
        var totalRevenue = 0;

        if (weeklyRevenue.length > 0) {
            weeklyRevenue.forEach(function(revenue) {
                var date = new Date(revenue.date);
                dataPoints.push({
                    x: date,
                    y: parseInt(revenue.daily_revenue)
                });
                totalRevenue += parseInt(revenue.daily_revenue);
            });

            // Menampilkan total pendapatan di halaman
            $('#totalRevenueCount').text(totalRevenue.toLocaleString());

            var chart = new CanvasJS.Chart("chartContainer", {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Grafik Pendapatan",
                },
                axisX: {
                    valueFormatString: "DDD"
                },
                axisY: {
                    title: "Jumlah Pendapatan",
                    gridThickness: 1
                },
                toolTip: {
                    shared: true
                },
                legend: {
                    cursor: "pointer",
                    verticalAlign: "top",
                    horizontalAlign: "center",
                    dockInsidePlotArea: true,
                    itemclick: toggleDataSeries
                },
                data: [{
                    type: "splineArea",
                    name: "Total Pendapatan",
                    showInLegend: true,
                    xValueFormatString: "DDD",
                    dataPoints: dataPoints
                }]
            });

            function toggleDataSeries(e) {
                if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                    e.dataSeries.visible = false;
                } else {
                    e.dataSeries.visible = true;
                }
                chart.render();
            }

            chart.render();
        } else {
            // Jika tidak ada data, tampilkan pesan
            $('#chartContainer').html('<p class="text-center">Tidak ada data transaksi untuk ditampilkan.</p>');
        }
    });
</script>