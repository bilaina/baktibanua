<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login BaktiBanua</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-card {
            max-width: 400px;
            margin: 10vh auto;
            background: rgba(255, 255, 255, 0.1); /* Sangat terawang */
            backdrop-filter: blur(15px); /* Efek kaca */
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }

        .tab-container {
            display: flex;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            margin-bottom: 25px;
            padding: 5px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px;
            border: none;
            background: transparent;
            color: white;
            cursor: pointer;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 0.9em;
        }

        .tab-btn.active {
            background: #f1c40f; /* Kuning khas Banjar */
            color: #2c3e50;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.9);
            box-sizing: border-box;
        }

        .btn-masuk {
            width: 100%;
            padding: 12px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 style="margin-bottom: 5px;">BaktiBanua</h2>
        <p style="font-size: 0.8em; margin-bottom: 20px; opacity: 0.7;">Sistem Informasi Perhubungan</p>

        <div class="tab-container">
            <button id="tabUser" class="tab-btn active" onclick="switchRole('user')">Masyarakat</button>
            <button id="tabAdmin" class="tab-btn" onclick="switchRole('admin')">Admin Dishub</button>
        </div>

        <form id="loginForm">
            <div id="instructionText" style="margin-bottom: 10px; font-size: 0.85em; color: #f1c40f;">
                Masukkan nomor HP / Email anda untuk melapor
            </div>
            
            <input type="text" id="idInput" placeholder="Nomor Telepon / Email" required>
            <input type="password" placeholder="Kata Sandi" required>
            
            <button type="submit" class="btn-masuk">Masuk ke Sistem</button>
        </form>
    </div>

    <script>
        let selectedRole = 'user';

function switchRole(role) {
    selectedRole = role;
    const tabUser = document.getElementById('tabUser');
    const tabAdmin = document.getElementById('tabAdmin');
    const instruction = document.getElementById('instructionText');
    const inputField = document.getElementById('idInput'); // Ambil elemen input

    if(role === 'admin') {
        tabAdmin.classList.add('active');
        tabUser.classList.remove('active');
        instruction.innerText = "Halaman khusus Petugas & Dishub";
        
        // --- BERUBAH DI SINI ---
        inputField.placeholder = "Email Instansi Anda"; 
    } else {
        tabUser.classList.add('active');
        tabAdmin.classList.remove('active');
        instruction.innerText = "Masukkan nomor HP untuk melapor";
        
        // --- KEMBALIKAN KE SEMULA ---
        inputField.placeholder = "Nomor Telepon / Email";
    }
}

        document.getElementById('loginForm').onsubmit = function(e) {
            e.preventDefault();
            
            if (selectedRole === 'admin') {
                alert("Login Admin Berhasil!");
                window.location.href = "admin.php";
            } else {
                alert("Login Masyarakat Berhasil!");
                window.location.href = "index.php";
            }
        };
    </script>
</body>
</html>