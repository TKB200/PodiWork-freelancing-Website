<?php include '../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | Podiwork</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: var(--bg-light);
        }

        .auth-card {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .form-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--primary-green);
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1 style="color: var(--primary-green); margin-bottom: 0.5rem;">Podi<span>work</span></h1>
            <p style="color: #636e72; margin-bottom: 2rem;">Welcome back to Sri Lanka's marketplace</p>

            <form action="../dashboard.php" method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" placeholder="name@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
            </form>

            <p style="margin-top: 2rem; font-size: 0.9rem;">
                Don't have an account? <a href="register.php"
                    style="color: var(--primary-green); font-weight: 600;">Join Now</a>
            </p>
            <a href="../index.php" style="display: block; margin-top: 1rem; color: #b2bec3; font-size: 0.8rem;">← Back
                to Home</a>
        </div>
    </div>
</body>

</html>