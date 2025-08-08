@extends('layouts.app')
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }


        .main-content {
            margin-left: 220px;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            background: #eee;
            padding: 8px 15px;
            border-radius: 20px;
        }

        .user-info img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-left: 10px;
        }

        .greeting {
            background-color: #d6e0ef;
            padding: 30px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
        }

        .greeting .text h2 {
            color: #003366;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .charts {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .chart-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

         .logo-kanan {
            position: absolute;
            top: 20px;
            right: 30px;
            width: 130px;     /* kecil tapi kelihatan */
            height: auto;
        }

        .content-wrapper {
            flex: 1;
            padding: 20px;
        }

        /* Footer */
        footer {
            background-color: #003366;
            color: white;
            text-align: center;
            padding: 12px;
            font-size: 14px;
        }

    </style>
</head>

<body>
    <div class="main-content">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <img src="{{ asset('icon4.png') }}" class="logo-kanan" alt="Admin Login"></a>
            </div>
        </div>

        <div class="greeting">
            <div class="text">
                <h2>Hello, Ms. Admin</h2>
                <p>Halo, Ms. Admin! Senang sekali melihat Anda kembali di dashboard AbSence. Semua data dan fitur kini siap diakses untuk membantu Anda mengelola aktivitas harian. Semoga hari Anda menyenangkan dan penuh semangat kerja!</p>
            </div>
            <div class="image">
                <img src="{{ asset('hiu.png') }}" alt="dashboard" width="250">
            </div>
        </div>

        <div class="charts">
            <div class="chart-box">
                <canvas id="lineChart"></canvas>
            </div>
            <div class="chart-box">
                <canvas id="barChart"></canvas>
            </div>
            <div class="chart-box">
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>
    </div>

        <div class="content-wrapper">
            @yield('content')
        <footer>
            &copy; {{ date('Y') }} Guest App. All rights reserved.
    </footer>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <script>

    async function loadUserInfo() {
    try {
        const token = localStorage.getItem('access_token');
        if (!token) {
            throw new Error('Token tidak tersedia');
        }

        const response = await fetch('/api/me', {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil data user');
        }

        const user = await response.json();
        document.querySelector('.user-info').innerHTML = `
            <img src="/icon4.png" class="logo-kanan" alt="Admin Login">
            ${user.email}
        `;
    } catch (error) {
        console.error('Gagal memuat data user:', error);
        document.querySelector('.user-info').innerHTML = `
            <img src="/icon4.png" class="logo-kanan" alt="Admin Login">
            <span style="color:red;">(Gagal ambil email)</span>
        `;
    }
}

    loadUserInfo(); 

   async function loadChartData() {
    try {
        const response = await fetch('/api/bukutamu/statistik');
        if (!response.ok) throw new Error('Gagal mengambil data statistik');
        const data = await response.json();

        // ----- Line Chart (Jumlah tamu per hari) -----
        const hariLabels = data.perHari.map(item => item.hari);
        const hariTotals = data.perHari.map(item => item.total);

        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: hariLabels,
                datasets: [{
                    label: 'Jumlah Tamu per Hari',
                    data: hariTotals,
                    borderColor: '#00c4cc',
                    fill: false,
                    tension: 0.1
                }]
            }
        });

        // ----- Bar Chart (Jumlah tamu per jenis kelamin) -----
        const jkLabels = data.perJenisKelamin.map(item => item.jenis_kelamin);
        const jkTotals = data.perJenisKelamin.map(item => item.total);

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: jkLabels,
                datasets: [{
                    label: 'Jumlah Tamu per Jenis Kelamin',
                    data: jkTotals,
                    backgroundColor: ['#0077b6', '#003366']
                }]
            }
        });

        // ----- Doughnut Chart (Jumlah tamu per keperluan) -----
        const keperluanLabels = data.perKeperluan.map(item => item.keperluan);
        const keperluanTotals = data.perKeperluan.map(item => item.total);

        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: keperluanLabels,
                datasets: [{
                    label: 'Jumlah Tamu per Keperluan',
                    data: keperluanTotals,
                    backgroundColor: ['#00c4cc', '#1d3557', '#0077b6', '#ff6384', '#ffcd56'] // bisa ditambah warna
                }]
            }
        });

    } catch (error) {
        console.error(error);
    }
}

loadChartData();

</script>

</body>
