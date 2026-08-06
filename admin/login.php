<?php
session_start();
// Jika sudah login, langsung lempar ke dashboard agar tidak login dua kali
if (isset($_SESSION['admin_logged'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Kredensial Login Sesuai Gambar Kamu
    if ($username === 'admin' && $password === 'desa2026') {
        $_SESSION['admin_logged'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Membangun Desa Dengan Teknologi</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        
        body { 
            background-color: #f0fdf4;
            background-image: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #16a34a 100%);
            display: flex; 
            height: 100vh; 
            align-items: center; 
            justify-content: center; 
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: -20%;
            right: -10%;
            width: 70vw;
            height: 140vh;
            background: rgba(34, 197, 94, 0.2);
            border-radius: 45%;
            transform: rotate(-15deg);
            z-index: 1;
        }

        body::after {
            content: "";
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 60vw;
            height: 100vh;
            background: rgba(2, 132, 199, 0.15);
            border-radius: 50%;
            z-index: 1;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-box { 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            padding: 45px 35px; 
            border-radius: 24px; 
            width: 100%; 
            max-width: 430px; 
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.5);
            z-index: 5;
            border: 1px solid rgba(255, 255, 255, 0.7);
            animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .badge-tech {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            border: 1px solid #bae6fd;
        }

        .login-header h2 {
            color: #0f172a;
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .login-header h2 span {
            color: #16a34a;
        }
        
        .login-header p {
            color: #64748b;
            font-size: 0.85rem;
            margin-top: 6px;
            font-weight: 500;
        }

        .form-group { 
            margin-bottom: 22px; 
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #334155;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0; 
            border-radius: 12px;
            font-size: 0.95rem;
            color: #0f172a;
            outline: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #f8fafc;
        }

        .form-group input:focus {
            border-color: #0284c7;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.2);
            transform: translateY(-1px);
        }
        
        .form-group:focus-within label {
            color: #0284c7;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #0284c7 0%, #16a34a 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .btn-submit:hover { 
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(2, 132, 199, 0.4);
            filter: brightness(1.1);
        }
        
        .btn-submit:active {
            transform: translateY(1px);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }
        
        .error-msg { 
            color: #991b1b; 
            background: #fee2e2;
            padding: 12px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600; 
            margin-bottom: 20px; 
            text-align: center; 
            border: 1px solid #fca5a5;
            animation: shake 0.3s ease-in-out;
        }

        .box-footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.75rem;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-header">
            <span class="badge-tech">KKN Informatika 2026</span>
            <h2>Membangun Desa<br>Dengan <span>Teknologi</span></h2>
            <p>Transformasi Digital & Pengelolaan Desa Sehat</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Form action kosong berarti data dikirimkan kembali ke file ini sendiri via POST -->
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">User Akses:</label>
                <input type="text" id="username" name="username" placeholder="admin@kasbi.or.id" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi:</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit">Masuk ke Sistem</button>
        </form>

        <div class="box-footer">
            <p>Kolaborasi Mahasiswa KKN & Komunitas Desa</p>
        </div>
    </div>
</body>
</html>