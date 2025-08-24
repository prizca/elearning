<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #123c7a;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-wrapper {
            text-align: center;
            width: 100%;
            max-width: 700px;
        }

        .header-flex {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo-img {
            width: 80px;
            height: auto;
            margin-right: 15px;
        }

        .text-heading {
            text-align: left;
        }

        .text-heading h1 {
            color: white;
            font-size: 28px;
            margin: 0;
            font-weight: bold;
        }

        .text-heading h2 {
            color: #f5c542;
            font-size: 20px;
            margin: 5px 0 0;
            font-weight: normal;
        }

        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 20px;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 500;
            text-align: left;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #5087e0;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #3a66b2;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        @media (max-width: 500px) {
            .header-flex {
                flex-direction: column;
                text-align: center;
            }

            .logo-img {
                margin: 0 0 10px 0;
            }

            .text-heading {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">

        <!-- Header dengan logo + teks di sebelah kanan -->
        <div class="header-flex">
            <img src="{{ asset('images/logo-smp.png') }}" alt="Logo Sekolah" class="logo-img">
            <div class="text-heading">
                <h1>E-LEARNING</h1>
                <h2>SMP Djama'atul Ichwan</h2>
            </div>
        </div>

        <div class="login-container">
            <h2>Login</h2>
            @if(session('error'))
                <div class="error-message">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <!-- Input palsu untuk mengelabui autofill browser -->
                <input type="text" name="fakeusernameremembered" style="display:none">
                <input type="password" name="fakepasswordremembered" style="display:none">

                <input type="text" name="username" placeholder="Username" required autocomplete="off">
                <input type="password" name="password" placeholder="Password" required autocomplete="new-password">

                <label for="level">Pilih Level:</label>
                <select name="level" id="level" required>
                    <option value="" disabled selected>-- Pilih Level --</option>
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
