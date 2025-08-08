@extends ('layouts.app')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

         label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            color: #555;
            text-align: left;
        }

        h2{
            font-size: 30px;
            text-align: center;
        }

         .logo-kanan {
            position: absolute;
            top: 10px;
            right: 30px;
            width: 100px;     /* kecil tapi kelihatan */
            height: auto;
        }


        button {
            width: 100%;
            padding: 12px;
            background-color: black;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: grey; /* warna abu gelap */
            color: white;
            transition: 0.3s ease;
            transform: scale(1.03);
        }

        .error, .success {
            margin-top: 10px;
            text-align: center;
        }

        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

    <img src="{{ asset('hiuu.png') }}" class="logo-kanan" alt="Admin Login"></a>

<div class="register-box">
    <h2>Register Admin</h2>
    <div id="message" class="error"></div>
    <form id="register-form">
         <label for="name">Name : </label>
        <input type="text" name="name" placeholder="Nama Lengkap" required>
         <label for="email">Email : </label>
        <input type="email" name="email" placeholder="Email" required>
         <label for="password">Password : </label>
        <input type="password" name="password" placeholder="Password" required minlength="6">
        <button type="submit">Daftar</button>
    </form>
</div>

<script>
    document.getElementById('register-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const data = {
            name: form.name.value,
            email: form.email.value,
            password: form.password.value
        };

        const messageDiv = document.getElementById('message');
        messageDiv.className = 'error';
        messageDiv.textContent = '';

        const response = await fetch("{{ url('/api/Users') }}", {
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
            messageDiv.className = 'success';
            messageDiv.textContent = "Pendaftaran berhasil! Silakan login.";
            form.reset();

            setTimeout(() => {
                window.location.href = "{{ url('/login') }}";
            }, 2000);
        } else {
            if (result.errors) {
                const errors = Object.values(result.errors).flat().join(' ');
                messageDiv.textContent = errors;
            } else {
                messageDiv.textContent = result.message || "Gagal mendaftar.";
            }
        }
    });
</script>
</body>

