<?php
session_start();
$isLocalhost = ($_SERVER['SERVER_NAME'] == 'localhost' || $_SERVER['SERVER_NAME'] == '127.0.0.1');
$basePath = $isLocalhost ? '/unideals' : '';
require_once 'includes/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $university_id = $_POST["university_id"];

    if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = "An account with this email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = mysqli_prepare($conn, "INSERT INTO users (name, email, password, university_id) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "sssi", $name, $email, $hashedPassword, $university_id);

            if (mysqli_stmt_execute($stmt2)) {
                $_SESSION["user_id"] = mysqli_insert_id($conn);
                $_SESSION["user_name"] = $name;
                header("Location: index.php");
                exit();
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $error = "An account with this email already exists.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt2 = mysqli_prepare($conn, "INSERT INTO users (name, email, password, university_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "sssi", $name, $email, $hashedPassword, $university_id);

        if (mysqli_stmt_execute($stmt2)) {
            $_SESSION["user_id"] = mysqli_insert_id($conn);
            $_SESSION["user_name"] = $name;
            header("Location: index.php");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

$universities = mysqli_query($conn, "SELECT * FROM universities ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - UniDeals</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; min-height: 100vh; }

        .auth-visual {
            flex: 1;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .auth-visual::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            border-radius: 50%;
        }

        .visual-logo { font-size: 28px; font-weight: 800; color: white; margin-bottom: 24px; position: relative; z-index: 1; }
        .visual-logo span { color: #f97316; }
        .auth-visual h1 { font-size: 34px; font-weight: 800; color: white; line-height: 1.3; margin-bottom: 16px; position: relative; z-index: 1; }
        .auth-visual p { font-size: 15px; color: #94a3b8; max-width: 380px; line-height: 1.6; position: relative; z-index: 1; }

        .auth-form-side {
            width: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 40px;
        }

        .auth-box { width: 100%; max-width: 340px; }
        .auth-box h2 { font-size: 26px; font-weight: 800; color: #1a1a2e; margin-bottom: 8px; }
        .auth-box > p { color: #64748b; font-size: 14px; margin-bottom: 32px; }

        .field-group { margin-bottom: 18px; }
        .field-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .field-group input, .field-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            outline: none;
        }
        .field-group input:focus, .field-group select:focus { border-color: #f97316; }

        .btn-auth {
            width: 100%;
            padding: 13px;
            background-color: #f97316;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-auth:hover { background-color: #ea6c0a; }

        .alert-error {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .switch-auth { text-align: center; margin-top: 24px; font-size: 14px; color: #64748b; }
        .switch-auth a { color: #f97316; text-decoration: none; font-weight: 600; }

        @media (max-width: 800px) {
            .auth-visual { display: none; }
            .auth-form-side { width: 100%; }
        }
    </style>
</head>
<body>

<div class="auth-visual">
    <div class="visual-logo">Uni<span>Deals</span> Malaysia</div>
    <h1>Save your favourite deals and never miss a discount.</h1>
    <p>Create a free account to bookmark deals, get personalized offers for your university, and more.</p>
</div>

<div class="auth-form-side">
    <div class="auth-box">
        <h2>Create your account</h2>
        <p>Join students across Malaysia saving on everyday deals.</p>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Your name" required>
            </div>
            <div class="field-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="field-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="At least 6 characters" required minlength="6">
            </div>
            <div class="field-group">
                <label>University</label>
                <select name="university_id" required>
                    <option value="">Select your university</option>
                    <?php while ($u = mysqli_fetch_assoc($universities)): ?>
                        <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn-auth">Sign Up</button>
        </form>

        <div class="switch-auth">Already have an account? <a href="login.php">Log in</a></div>
    </div>
</div>

</body>
</html>