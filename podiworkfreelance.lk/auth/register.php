<?php include '../includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Podiwork | Sri Lanka's Freelance Community</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: var(--bg-light);
            padding: 2rem;
        }

        .auth-card {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            text-align: left;
        }

        .form-group {
            text-align: left;
            margin-bottom: 1.2rem;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(37, 103, 30, 0.1);
        }

        .role-selection {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .role-option {
            flex: 1;
            border: 2px solid #eee;
            padding: 1rem;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
        }

        .role-option input {
            display: none;
        }

        .role-option:hover {
            border-color: var(--secondary-green);
        }

        .role-option.active {
            border-color: var(--primary-green);
            background: rgba(37, 103, 30, 0.05);
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1 style="color: var(--primary-green); margin-bottom: 0.5rem;">Join Podi<span>work</span></h1>
            <p style="color: #636e72; margin-bottom: 2rem;">Start your journey in the local marketplace today.</p>

            <form action="../dashboard.php" method="POST">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Full Name</label>
                        <input type="text" placeholder="e.g. Kasun Perera" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" placeholder="kasun_dev" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="kasun@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" placeholder="••••••••" required>
                    </div>

                    <div class="form-group full-width">
                        <label>I want to...</label>
                        <div class="role-selection">
                            <label class="role-option active">
                                <input type="radio" name="role" value="buyer" checked>
                                <strong>Buy Services</strong>
                                <p style="font-size: 0.7rem; color: #636e72;">I'm looking for talent</p>
                            </label>
                            <label class="role-option">
                                <input type="radio" name="role" value="seller">
                                <strong>Sell Services</strong>
                                <p style="font-size: 0.7rem; color: #636e72;">I'm a freelancer</p>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"
                    style="width: 100%; margin-top: 1rem; padding: 1rem;">Create My Account</button>
            </form>

            <p style="margin-top: 2rem; font-size: 0.9rem;">
                Already have an account? <a href="login.php" style="color: var(--primary-green); font-weight: 600;">Sign
                    In</a>
            </p>
            <a href="../index.php" style="display: block; margin-top: 1rem; color: #b2bec3; font-size: 0.8rem;">← Back
                to Home</a>
        </div>
    </div>

    <script>
        // Simple UI feedback for role selection
        const options = document.querySelectorAll('.role-option');
        options.forEach(opt => {
            opt.addEventListener('click', () => {
                options.forEach(o => o.classList.remove('active'));
                opt.classList.add('active');
            });
        });
    </script>
</body>

</html>