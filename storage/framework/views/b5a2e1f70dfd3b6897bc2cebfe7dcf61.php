<?php $__env->startSection('content'); ?>
    <style>
        /* CSS khusus Lector Theme Dashboard */
        .lector-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .chart-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: #495057;
        }

        .chart-card p {
            font-size: 12px;
            color: #878a99;
            margin-bottom: 15px;
        }

        /* 4 STAT CARDS */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            position: relative;
            padding: 20px;
            border-radius: 8px;
            color: white !important;
            overflow: hidden;
        }

        .stat-card p {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 5px;
            color: white !important;
            z-index: 2;
            position: relative;
        }

        .stat-card h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
            color: white !important;
            z-index: 2;
            position: relative;
        }

        .stat-card div {
            z-index: 2;
            position: relative;
        }

        /* Moving Bubbles */
        .stat-card .bubble {
            position: absolute;
            bottom: -20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            animation: float-bubble infinite linear;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes float-bubble {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0.8;
            }

            100% {
                transform: translateY(-120px) scale(1.2);
                opacity: 0;
            }
        }

        /* Wavy Background in Stats */
        .stat-bg-wave {
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 60px;
            opacity: 0.2;
            z-index: 1;
        }

        /* TABLE */
        .table-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .table-card h3 {
            font-size: 14px;
            font-weight: 600;
            color: #03045E;
            margin-bottom: 15px;
        }

        .lector-table {
            width: 100%;
            border-collapse: collapse;
        }

        .lector-table th {
            background: #0077B6;
            color: #fff;
            padding: 12px 15px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 600;
            border: none;
            text-align: left;
        }

        .lector-table td {
            padding: 12px 15px;
            font-size: 13px;
            color: #03045E;
            border-bottom: 1px solid #f1f5f7;
            border-left: none;
            border-right: none;
            vertical-align: middle;
        }

        .lector-table tr:hover td {
            background: #f4fafc;
        }

        /* BADGES */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
        }

        .badge-primary {
            background: #0077B6;
            color: white;
        }

        .badge-secondary {
            background: #00B4D8;
            color: white;
        }

        .badge-info {
            background: #90E0EF;
            color: #03045E;
        }

        .badge-warning {
            background: #CAF0F8;
            color: #0077B6;
        }

        .badge-success {
            background: #CAF0F8;
            color: #03045E;
        }

        .badge-danger {
            background: #e2e8f0;
            color: #475569;
        }
    </style>

    <div class="dashboard-wrapper" style="background: #f4f5f8; min-height: 100vh; padding: 20px; padding-top: 50px;">

        
        <div class="lector-grid">
            
            <div class="chart-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                    <div>
                        <h3 style="font-size: 14px; font-weight: 600; color: #03045E; margin: 0;">Tinjauan Sirkulasi</h3>
                        <p style="font-size: 12px; color: #878a99; margin: 5px 0 0 0;">Statistik permohonan & peminjaman buku
                        </p>
                    </div>
                    <div style="text-align: right;">
                        <h2 style="font-size: 28px; font-weight: 700; color: #03045E; margin: 0;">
                            <?php echo e(array_sum($monthlyValues)); ?></h2>
                        <p style="font-size: 12px; color: #878a99; margin: 2px 0 0 0;">Total Tahun Ini</p>
                    </div>
                </div>

                
                <div style="height: 200px; margin-bottom: 15px; position: relative; width: 100%;">
                    <canvas id="loanChart"></canvas>
                </div>

                
                <div
                    style="display: flex; justify-content: center; align-items: center; border-top: 1px solid #f1f5f7; padding-top: 12px;">
                    <div class="chart-tabs" style="display: flex; gap: 15px;">
                        <button
                            style="border: none; background: transparent; font-size: 11px; font-weight: 700; color: #0077B6; border-bottom: 2px solid #0077B6; padding-bottom: 5px; cursor: pointer; transition: all 0.2s;"
                            id="btn-monthly" onclick="switchChart('monthly')">MONTHLY</button>
                        <button
                            style="border: none; background: transparent; font-size: 11px; font-weight: 700; color: #878a99; border-bottom: 2px solid transparent; padding-bottom: 5px; cursor: pointer; transition: all 0.2s;"
                            id="btn-weekly" onclick="switchChart('weekly')">WEEKLY</button>
                        <button
                            style="border: none; background: transparent; font-size: 11px; font-weight: 700; color: #878a99; border-bottom: 2px solid transparent; padding-bottom: 5px; cursor: pointer; transition: all 0.2s;"
                            id="btn-yearly" onclick="switchChart('yearly')">YEARLY</button>
                    </div>
                </div>
            </div>

            
            <div class="chart-card">
                <h3>Tinjauan Sirkulasi</h3>
                <div style="height: 200px; display: flex; justify-content: center; align-items: center;">
                    <canvas id="donutChart"></canvas>
                </div>
                <div style="display: flex; justify-content: space-around; margin-top: 20px; text-align: center;">
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #343a40; margin: 0;"><?php echo e($activeLoans); ?></h4>
                        <p style="font-size: 12px; color: #878a99; margin: 5px 0 0 0;">Active Loans</p>
                    </div>
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #343a40; margin: 0;"><?php echo e($pendingRequests); ?>

                        </h4>
                        <p style="font-size: 12px; color: #878a99; margin: 5px 0 0 0;">Pending</p>
                    </div>
                    <div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #343a40; margin: 0;"><?php echo e($totalUsers); ?></h4>
                        <p style="font-size: 12px; color: #878a99; margin: 5px 0 0 0;">Users</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="stat-grid">
            <div class="stat-card">
                <span class="bubble"
                    style="width: 25px; height: 25px; left: 15%; animation-duration: 5s; animation-delay: 0s;"></span>
                <span class="bubble"
                    style="width: 15px; height: 15px; left: 45%; animation-duration: 4s; animation-delay: 1.5s;"></span>
                <span class="bubble"
                    style="width: 35px; height: 35px; left: 70%; animation-duration: 7s; animation-delay: 0.5s;"></span>
                <span class="bubble"
                    style="width: 20px; height: 20px; left: 85%; animation-duration: 6s; animation-delay: 2s;"></span>
                <p>Total Judul Buku</p>
                <h2><?php echo e($totalBooks); ?></h2>
                <div style="font-size: 15px; opacity: 0.8;">Data realtime perpustakaan</div>
                <svg class="stat-bg-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path fill="#ffffff" fill-opacity="1"
                        d="M0,160L48,170.7C96,181,192,203,288,197.3C384,192,480,160,576,160C672,160,768,192,864,192C960,192,1056,160,1152,144C1248,128,1344,128,1392,128L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>

            <div class="stat-card">
                <span class="bubble"
                    style="width: 20px; height: 20px; left: 10%; animation-duration: 4.5s; animation-delay: 0.5s;"></span>
                <span class="bubble"
                    style="width: 30px; height: 30px; left: 35%; animation-duration: 6.5s; animation-delay: 0s;"></span>
                <span class="bubble"
                    style="width: 15px; height: 15px; left: 60%; animation-duration: 5s; animation-delay: 2s;"></span>
                <span class="bubble"
                    style="width: 25px; height: 25px; left: 80%; animation-duration: 5.5s; animation-delay: 1s;"></span>
                <p>Peminjaman Aktif</p>
                <h2><?php echo e($activeLoans); ?></h2>
                <div style="font-size: 15px; opacity: 0.8;">Buku sedang dipinjam</div>
                <svg class="stat-bg-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path fill="#ffffff" fill-opacity="1"
                        d="M0,96L48,122.7C96,149,192,203,288,208C384,213,480,171,576,144C672,117,768,107,864,122.7C960,139,1056,181,1152,186.7C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>

            <div class="stat-card">
                <span class="bubble"
                    style="width: 28px; height: 28px; left: 20%; animation-duration: 6s; animation-delay: 1s;"></span>
                <span class="bubble"
                    style="width: 18px; height: 18px; left: 50%; animation-duration: 4.8s; animation-delay: 0.2s;"></span>
                <span class="bubble"
                    style="width: 22px; height: 22px; left: 75%; animation-duration: 5.2s; animation-delay: 1.8s;"></span>
                <span class="bubble"
                    style="width: 32px; height: 32px; left: 90%; animation-duration: 7s; animation-delay: 0s;"></span>
                <p>Permohonan Pending</p>
                <h2><?php echo e($pendingRequests); ?></h2>
                <div style="font-size: 15px; opacity: 0.8;">Menunggu persetujuan</div>
                <svg class="stat-bg-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path fill="#ffffff" fill-opacity="1"
                        d="M0,288L48,272C96,256,192,224,288,197.3C384,171,480,149,576,165.3C672,181,768,235,864,240C960,245,1056,203,1152,176C1248,149,1344,139,1392,133.3L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>

            <div class="stat-card">
                <span class="bubble"
                    style="width: 15px; height: 15px; left: 15%; animation-duration: 4.2s; animation-delay: 2.2s;"></span>
                <span class="bubble"
                    style="width: 26px; height: 26px; left: 40%; animation-duration: 5.8s; animation-delay: 0.8s;"></span>
                <span class="bubble"
                    style="width: 32px; height: 32px; left: 65%; animation-duration: 6.8s; animation-delay: 0.1s;"></span>
                <span class="bubble"
                    style="width: 20px; height: 20px; left: 80%; animation-duration: 5s; animation-delay: 1.5s;"></span>
                <p>Total Pengguna Aplikasi</p>
                <h2><?php echo e($totalUsers); ?></h2>
                <div style="font-size: 15px; opacity: 0.8;">Akun Peminjam Terdaftar</div>
                <svg class="stat-bg-wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
                    <path fill="#ffffff" fill-opacity="1"
                        d="M0,64L48,80C96,96,192,128,288,149.3C384,171,480,181,576,170.7C672,160,768,128,864,122.7C960,117,1056,139,1152,154.7C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                    </path>
                </svg>
            </div>
        </div>

        
        
        <div class="table-card">
            <h3>Order Status</h3>
            <p style="font-size: 12px; color: #878a99; margin-bottom: 20px;">Overview of Latest Loans & Requests</p>

            <div style="overflow-x: auto;">
                <table class="lector-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Customers</th>
                            <th>Instansi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php $__currentLoopData = $latestLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong>LOAN-<?php echo e(str_pad($loan->loan_id, 4, '0', STR_PAD_LEFT)); ?></strong></td>
                                <td><span style="font-size: 12px; color: #878a99;">Peminjaman</span></td>
                                <td><?php echo e($loan->loanRequest->nama_lengkap ?? '-'); ?></td>
                                <td><?php echo e($loan->loanRequest->nama_instansi ?? '-'); ?></td>
                                <td>
                                    <?php if($loan->status === 'on_loan'): ?>
                                        <span class="badge badge-info">On Loan</span>
                                    <?php elseif($loan->status === 'returned'): ?>
                                        <span class="badge badge-success">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        
                        <?php $__currentLoopData = $latestRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong>REQ-<?php echo e(str_pad($req->loan_request_id, 4, '0', STR_PAD_LEFT)); ?></strong></td>
                                <td><span style="font-size: 12px; color: #878a99;">Permohonan</span></td>
                                <td><?php echo e($req->nama_lengkap); ?></td>
                                <td><?php echo e($req->nama_instansi); ?></td>
                                <td>
                                    <?php if($req->status === 'pending'): ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php elseif($req->status === 'rejected'): ?>
                                        <span class="badge badge-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php if($latestLoans->isEmpty() && $latestRequests->isEmpty()): ?>
                            <tr>
                                <td colspan="5" align="center">Belum ada data aktivitas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* MAIN LINE CHART */
            const ctx = document.getElementById('loanChart').getContext('2d');
            const monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                'Des'
            ];
            const monthlyData = <?php echo json_encode($monthlyValues, 15, 512) ?>;

            const weeklyLabels = <?php echo json_encode($weeklyLabels, 15, 512) ?>;
            const weeklyData = <?php echo json_encode($weeklyValues, 15, 512) ?>;

            const yearlyLabels = <?php echo json_encode($yearlyLabels, 15, 512) ?>;
            const yearlyData = <?php echo json_encode($yearlyValues, 15, 512) ?>;

            // Gradient matching the Lector theme blue
            let gradient = ctx.createLinearGradient(0, 0, 0, 200);
            gradient.addColorStop(0, 'rgba(0, 119, 182, 0.4)');
            gradient.addColorStop(1, 'rgba(0, 119, 182, 0.0)');

            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Jumlah',
                        data: monthlyData,
                        borderColor: '#0077B6',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4, // Smooth curve
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0077B6',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#0077B6',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(3, 4, 94, 0.9)',
                            titleFont: {
                                family: 'Inter',
                                weight: 'bold'
                            },
                            bodyFont: {
                                family: 'Inter'
                            },
                            padding: 10,
                            cornerRadius: 6,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f7'
                            },
                            ticks: {
                                color: '#878a99',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#878a99',
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });

            window.switchChart = function(type) {
                // Reset styles
                ['btn-monthly', 'btn-weekly', 'btn-yearly'].forEach(id => {
                    let el = document.getElementById(id);
                    el.style.color = '#878a99';
                    el.style.borderBottom = '2px solid transparent';
                });

                // Set active
                let activeEl = document.getElementById('btn-' + type);
                activeEl.style.color = '#0077B6';
                activeEl.style.borderBottom = '2px solid #0077B6';
                activeEl.style.paddingBottom = '5px';

                if (type === 'monthly') {
                    chart.data.labels = monthlyLabels;
                    chart.data.datasets[0].data = monthlyData;
                } else if (type === 'weekly') {
                    chart.data.labels = weeklyLabels;
                    chart.data.datasets[0].data = weeklyData;
                } else {
                    chart.data.labels = yearlyLabels;
                    chart.data.datasets[0].data = yearlyData;
                }
                chart.update();
            };

            /* DONUT CHART */
            const ctxDonut = document.getElementById('donutChart').getContext('2d');
            const activeCount = <?php echo e($activeLoans); ?>;
            const pendingCount = <?php echo e($pendingRequests); ?>;
            const usersCount = <?php echo e($totalUsers); ?>;

            new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: ['Active Loans', 'Pending', 'Users'],
                    datasets: [{
                        data: [activeCount, pendingCount, usersCount],
                        backgroundColor: ['#0077B6', '#00B4D8', '#90E0EF'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Semester 7\Mobile P\mobile_bulk_loan\resources\views/backend/dashboard.blade.php ENDPATH**/ ?>