<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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

        .register-wrapper {
            text-align: center;
            width: 100%;
            max-width: 700px;
        }

        .register-wrapper h1 {
            margin: 0;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }

        .register-wrapper h2 {
            margin: 10px 0 30px;
            color: #f5c542;
            font-size: 26px;
            font-weight: normal;
        }

        .register-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .register-container h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 20px;
        }

        input[type="text"],
        input[type="email"],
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

        p {
            text-align: center;
            margin-top: 16px;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <h1>E-LEARNING</h1>
        <h2>SMP Djama'atul Ichwan</h2>

        <div class="register-container">
            <h3>Form Register</h3>
            <form method="POST" action="{{ route('register.store') }}" autocomplete="off">
                @csrf
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required autocomplete="new-password">

                <label for="level">Pilih Level:</label>
                <select name="level" id="level" required>
                    <option value="" disabled selected>-- Pilih Level --</option>
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                    <option value="admin">Admin</option>
                    <option value="ortu">Orang Tua</option>
                </select>

                <button type="submit">Daftar</button>
            </form>

            <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</body>
</html>
