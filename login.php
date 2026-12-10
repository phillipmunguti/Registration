<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $adm_no = trim($_POST['adm_no'] ?? '');

    if ($email === '' || $adm_no === '') {
        $error = 'Please enter both your email address and admission number.';
    } else {
        // Adjust 'students' if your table has a different name
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, adm_no, course FROM students WHERE email = ? AND adm_no = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $email, $adm_no);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($student = mysqli_fetch_assoc($result)) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['full_name']  = $student['full_name'];
            $_SESSION['adm_no']     = $student['adm_no'];
            $_SESSION['course']     = $student['course'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Invalid email address or admission number.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LOGIN - KIPS COLLEGE</title>
  <style>
    :root {
      --bg: #eef2f9;
      --card: #ffffff;
      --text: #18202c;
      --muted: #5c6678;
      --border: #d7deea;
      --accent: #2563eb;
      --accent-hover: #1d4ed8;
      --focus-ring: rgba(37, 99, 235, 0.18);
      --error-bg: #fef2f2;
      --error-text: #b91c1c;
      --error-border: #fecaca;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
    }

    .split-wrapper {
      width: 100%;
      max-width: 920px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 18px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 1fr 1fr;
      box-shadow: 0 18px 40px rgba(24, 32, 44, 0.08);
    }

    .form-panel {
      padding: 44px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-header { margin-bottom: 24px; }

    .form-header h1 {
      font-size: 1.65rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      margin-bottom: 6px;
    }

    .form-header p {
      color: var(--muted);
      font-size: 0.925rem;
    }

    .error-banner {
      background: var(--error-bg);
      color: var(--error-text);
      border: 1px solid var(--error-border);
      padding: 10px 13px;
      border-radius: 8px;
      font-size: 0.875rem;
      margin-bottom: 16px;
    }

    .form-group { margin-bottom: 16px; }

    label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 11px 13px;
      font-size: 0.95rem;
      color: var(--text);
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 8px;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--focus-ring);
    }

    .submit-btn {
      width: 100%;
      margin-top: 8px;
      padding: 12px 16px;
      font-size: 0.95rem;
      font-weight: 600;
      color: #fff;
      background: var(--accent);
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.15s ease;
    }

    .submit-btn:hover { background: var(--accent-hover); }

    .form-footer {
      margin-top: 20px;
      text-align: center;
      font-size: 0.875rem;
      color: var(--muted);
    }

    .form-footer a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }

    .form-footer a:hover { text-decoration: underline; }

    .image-panel {
      position: relative;
      background: #1e293b;
      min-height: 480px;
    }

    .image-panel img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .image-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(
        to top,
        rgba(15, 23, 42, 0.82) 0%,
        rgba(15, 23, 42, 0.2) 55%,
        transparent 100%
      );
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 36px;
      color: #ffffff;
    }

    .image-overlay h2 {
      font-size: 1.35rem;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .image-overlay p {
      font-size: 0.925rem;
      color: rgba(255, 255, 255, 0.85);
      line-height: 1.5;
    }

    @media (max-width: 768px) {
      .split-wrapper { grid-template-columns: 1fr; }
      .image-panel { order: -1; min-height: 220px; }
      .form-panel { padding: 32px 24px; }
    }
  </style>
</head>
<body>
  <main class="split-wrapper">
    <section class="form-panel">
      <header class="form-header">
        <h1>Student Login</h1>
        <p>Sign in with your email and admission number.</p>
      </header>

      <?php if ($error !== ''): ?>
        <div class="error-banner"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="login.php" method="POST">
        <div class="form-group">
          <label for="email">Email address</label>
          <input
            id="email"
            name="email"
            type="email"
            autocomplete="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
          />
        </div>

        <div class="form-group">
          <label for="adm_no">Admission number</label>
          <input
            id="adm_no"
            name="adm_no"
            type="text"
            required
          />
        </div>

        <button type="submit" class="submit-btn">Log In</button>
      </form>

      <p class="form-footer">
        New student? <a href="index.html">Register here</a>
      </p>
    </section>

    <aside class="image-panel">
      <img src="img/Simon.JPG" alt="Student at KIPS College" />
      <div class="image-overlay">
        <h2>Welcome Back</h2>
        <p>Access your student portal and continue your learning journey at KIPS College.</p>
      </div>
    </aside>
  </main>
</body>
</html>
