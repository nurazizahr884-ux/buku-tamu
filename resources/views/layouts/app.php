<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background-color: #003366;
            color: white;
            padding-top: 30px;
        }

        .sidebar h2 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 15px 30px;
            cursor: pointer;
        }

        .sidebar ul li:hover {
            background-color: #002244;
        }

</style>
</head>

<body class="tema-{{ $tema }}">
    
    <<div class="sidebar">
    <h2>📅 Guest App</h2>
    <ul>
        <li><a href="/admin/Beranda" style="color:white; text-decoration:none;">Beranda</a></li>
        <li><a href="/admin/Daftar_Tamu" style="color:white; text-decoration:none;">Daftar Tamu</a></li>
        <li><a href="/admin/regist" style="color:white; text-decoration:none;">Add Account</a></li>
        <li><a href="#" onclick="handleLogout()" style="color:white; text-decoration:none;">Logout</a></li>
    </ul>
</div>


<script>
function handleLogout() {
    if (confirm("Apakah kamu yakin ingin keluar dari akun?")) {
        const token = localStorage.getItem('token'); // Ambil token dari localStorage

        fetch('http://localhost:8000/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Hapus token & redirect ke login
            localStorage.removeItem('token');
            window.location.href = '/login'; // Ganti sesuai route halaman login kamu
        })
        .catch(error => {
            alert('Gagal logout!');
            console.error('Logout error:', error);
        });
    }
}
</script>

</html>
