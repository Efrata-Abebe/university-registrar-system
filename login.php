<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - University Registrar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 1000px;
            height: 600px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            display: flex;
            overflow: hidden;
        }

        /* Decorative Side Panel */
        .brand-panel {
            flex: 1;
            background: var(--bg-gradient);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
            position: relative;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.2);
            filter: blur(50px);
        }

        .brand-logo {
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-welcome h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .brand-welcome p {
            color: #93c5fd;
            font-size: 15px;
            line-height: 1.6;
        }

        .brand-footer {
            font-size: 13px;
            color: #94a3b8;
        }

        /* Form Side Panel */
        .form-panel {
            width: 450px;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 35px;
        }

        .form-header h2 {
            font-size: 26px;
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.input-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 16px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: var(--text-main);
            transition: all 0.2s ease;
            background: #f8fafc;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--text-main);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .login-btn:hover {
            background: var(--primary-dark);
        }

        /* Responsive UI Scaling for Smaller Screens */
        @media (max-width: 850px) {
            .brand-panel {
                display: none;
            }
            .login-card {
                max-width: 450px;
                height: auto;
            }
            .form-panel {
                width: 100%;
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-panel">
        <div class="brand-logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Hawassa University</span>
        </div>
        <div class="brand-welcome">
            <h1>University Registration Portal</h1>
            <p>Access your real-time course schedules, handle add/drop academic requests, manage sections, and monitor capacities instantly.</p>
        </div>
        <div class="brand-footer">
            &copy; University Registrar System. All rights reserved.
        </div>
    </div>

    <div class="form-panel">
        <div class="form-header">
            <h2>Welcome Back</h2>
            <p>Please enter your institutional assigned ID to log in.</p>
        </div>

        <form action="config/auth.php" method="POST">
            <div class="form-group">
                <label>University ID</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-id-card input-icon"></i>
                    <input type="text" name="university_id" required placeholder="e.g. NaScR/1234/12" autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label>Security Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input type="password" id="password_field" name="password" required placeholder="••••••••">
                    <i class="fa-solid fa-eye toggle-password" id="eye_icon" onclick="togglePasswordView()"></i>
                </div>
            </div>

            <button type="submit" name="login_btn" class="login-btn">
                <span>Sign In Securely</span>
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>
        </form>
    </div>
</div>

<script>
    function togglePasswordView() {
        const passwordInput = document.getElementById("password_field");
        const toggleIcon = document.getElementById("eye_icon");
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
</script>

</body>
</html>