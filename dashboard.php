<?php
session_start();

// Redirect back to login if the student is not signed in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$fullName = $_SESSION['full_name'] ?? 'Student';
$admNo    = $_SESSION['adm_no'] ?? '';
$course   = $_SESSION['course'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Dashboard - KIPS COLLEGE</title>
  <style>
    :root {
      --bg: #eef2f9;
      --card: rgba(255, 255, 255, 0.95);
      --text: #18202c;
      --muted: #5c6678;
      --border: #d7deea;
      --accent: #2563eb;
      --accent-hover: #1d4ed8;
      --danger: #dc2626;
      --danger-hover: #b91c1c;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      color: var(--text);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      background:
        linear-gradient(rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0.68)),
        url("img/Brian.JPG") center / cover no-repeat fixed;
    }

    .dashboard-card {
      width: 100%;
      max-width: 540px;
      background: var(--card);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, 0.35);
      border-radius: 18px;
      padding: 40px 36px;
      box-shadow: 0 24px 50px rgba(15, 23, 42, 0.35);
    }

    .header {
      margin-bottom: 24px;
      border-bottom: 1px solid var(--border);
      padding-bottom: 16px;
    }

    .header h1 {
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .header p {
      color: var(--muted);
      font-size: 0.925rem;
    }

    .info-grid {
      display: grid;
      gap: 14px;
      margin-bottom: 28px;
    }

    .info-item {
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px 16px;
    }

    .info-label {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--muted);
      font-weight: 600;
      margin-bottom: 4px;
    }

    .info-value {
      font-size: 1rem;
      font-weight: 600;
    }

    .actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      flex: 1;
      text-align: center;
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 0.925rem;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.15s ease;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
    }

    .btn-primary:hover { background: var(--accent-hover); }

    .btn-logout {
      background: var(--danger);
      color: #fff;
    }

    .btn-logout:hover { background: var(--danger-hover); }
  </style>
</head>
<body>
  <main class="dashboard-card">
    <header class="header">
      <h1>Welcome, <?= htmlspecialchars($fullName) ?></h1>
      <p>KIPS College Student Portal</p>
    </header>

    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">Admission Number</div>
        <div class="info-value"><?= htmlspecialchars($admNo) ?></div>
      </div>

      <div class="info-item">
        <div class="info-label">Course</div>
        <div class="info-value"><?= htmlspecialchars($course) ?></div>
      </div>
    </div>

    <div class="actions">
      <a href="list.php" class="btn btn-primary">View Registered Students</a>
      <a href="logout.php" class="btn btn-logout">Log Out</a>
    </div>
  </main>
</body>
</html>
