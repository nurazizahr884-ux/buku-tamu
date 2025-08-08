<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome Buku Tamu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: white;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .container {
            padding-top: 60px;
        }

        .jam {
            position: absolute;
            top: 20px;
            left: 30px;
            font-size: 40px;
            color: black;
            font-weight: bold;
        }

        .logo-kanan {
            position: absolute;
            top: 20px;
            right: 30px;
            width: 130px;     /* kecil tapi kelihatan */
            height: auto;
        }


        h1{
            font-size: 95px;
            margin-top: 200px;
            margin-bottom: 40px;
        }
        
        h2{
            font-size: 40px;
            margin-bottom: 40px;
        }

        form input {
            display: block;
            width: 300px;
            margin: 10px auto;
            padding: 10px;
            font-size: 16px;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #555;
            text-align: left;
        }

        button {
            background-color: black;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 12px 30px;
            font-size: 25px;
            cursor: pointer;
            margin-top: 20px;
            box-shadow: 20px black;
        }

        #form-container, #thankyou-container {
            display: none;
        }

        .thank-text {
            font-size: 24px;
        }

        #form-container form {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 10px 20px 20px 20px rgba(0, 0, 0, 0.2);
            display: inline-block;
            margin-top: 120px;
            margin-bottom: 100px;
        }

        #form-container {
            text-align: center;
        }

    </style>
</head>
<body>

    {{-- Jam --}}
    <div class="jam" id="jam">00:00:00</div>

    <a href="{{ url('/login') }}">
    <img src="{{ asset('icon.png') }}" class="logo-kanan" alt="Admin Login"></a>

    {{-- Welcome --}}
    <div class="container" id="welcome-container">
        <h1>Welcome</h1>
        <button onclick="showForm()">MASUK</button>
    </div>

    {{-- Form --}}
    <div class="container" id="form-container">
        <form id="guest-form">
             <h2>Buku Tamu</h2>
              <label for="nama">Nama Lengkap : </label>
            <input type="text" name="nama" placeholder="Nama" required>

             <label for="instansi">Instansi/Alamat : </label>
            <input type="text" name="instansi" placeholder="Instansi/Alamat" required>

             <label for="Kontak">Contact : </label>
            <input type="text" name="kontak" placeholder="Masukkan Email/No telp" required>

            <label for="jenis_kelamin">Jenis Kelamin : </label>
            <select name="jenis_kelamin" required>
                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                <option value="Perempuan">Perempuan</option>
                <option value="Laki-Laki">Laki-Laki</option> </select>

             <label for="Keperluan">Keperluan : </label>
            <select name="keperluan" required>
                <option value="" disabled selected>Pilih Keperluan</option>
                <option value="Kunjungan">Kunjungan</option>
                <option value="Kerja Sama">Kerja Sama</option>
                <option value="PKL/Magang">PKL/Magang</option>
    </select>
    <br>
            <button type="submit">Selesai</button>
        </form>
    </div>

    {{-- Ucapan Terima Kasih --}}
    <div class="container" id="thankyou-container">
        <h2>Terima Kasih</h2>
        <p class="thank-text">Data anda sudah masuk</p>
    </div>

    <script>
        function showForm() {
            document.getElementById("welcome-container").style.display = "none";
            document.getElementById("form-container").style.display = "block";
        }

        document.getElementById("guest-form").addEventListener("submit", async function(e) {
            e.preventDefault();

            const form = e.target;
            const data = {
                nama: form.nama.value,
                instansi: form.instansi.value,
                kontak: form.kontak.value,
                keperluan: form.keperluan.value,
                jenis_kelamin: form.jenis_kelamin.value
            };

            const response = await fetch("{{ url('/api/BukuTamu') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').getAttribute('content')
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

           if (response.ok && result.status === 1) {
                document.getElementById("form-container").style.display = "none";
                document.getElementById("thankyou-container").style.display = "block";

                setTimeout(() => {
                    document.getElementById("thankyou-container").style.display = "none";
                    document.getElementById("welcome-container").style.display = "block";
                }, 2000);
            } else {
                alert("Gagal mengirim data.");
            }

        });

        function updateJam() {
            const now = new Date();
            const jam = now.getHours().toString().padStart(2, '0');
            const menit = now.getMinutes().toString().padStart(2, '0');
            const detik = now.getSeconds().toString().padStart(2, '0');
            document.getElementById("jam").textContent = `${jam}:${menit}:${detik}`;
        }

        setInterval(updateJam, 1000);
        updateJam(); 
    </script>

</body>
</html>
