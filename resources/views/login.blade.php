<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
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

        .login-box {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            font-size: 30px;
            text-align: center;
        }

         .logo-kiri {
            position: absolute;
            top: 20px;
            left: 30px;
            width: 60px;     /* kecil tapi kelihatan */
            height: auto;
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

        .error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<a href="{{ url('/welcome') }}">
    <img src="{{ asset('icon2.png') }}" class="logo-kiri" alt="Admin Login"></a>

<div class="login-box">
    <h2>Login Admin</h2>
    <div class="error" id="error-message"></div>
    <form id="login-form">
        <label for="email">Email : </label>
        <input type="email" name="email" placeholder="Email" required>
         <label for="password">Password : </label>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

<script>
    document.getElementById('login-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const email = e.target.email.value;
        const password = e.target.password.value;
        const errorBox = document.getElementById('error-message');
        errorBox.textContent = '';

        const response = await fetch("{{ url('/api/login') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ email, password })
        });

        const result = await response.json();

        if (response.ok && result.status === 1) {
            localStorage.setItem('access_token', result.access_token);
            window.location.href = "{{ url('/admin/Beranda') }}";
        } else {
            errorBox.textContent = result.message || "Login gagal!";
        }
    });
</script>

</body>
</html>
