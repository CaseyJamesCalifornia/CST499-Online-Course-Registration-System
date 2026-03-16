<?php
// ---------- DATABASE CONFIGURATION ----------
$server   = 'DESKTOP-4Q2180U\\SQLEXPRESS';  // from SSMS
$database = 'employee_portal';
$username = 'portal_user';
$password = 'StrongPassword!123';           // your actual password

// ---------- CONNECT TO SQL SERVER ----------
$connectionInfo = [
    "Database" => $database,
    "UID" => $username,
    "PWD" => $password,
    "CharacterSet" => "UTF-8"
];
$con = sqlsrv_connect($server, $connectionInfo);
if (!$con) {
    die("<h3>Database connection failed:</h3><pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

$successMsg = $errorMsg = "";

// ---------- HANDLE FORM SUBMISSION ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email     = trim($_POST['email'] ?? '');
    $passwordP = $_POST['password'] ?? '';
    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $salary    = ($_POST['salary'] ?? '') === '' ? null : (float)$_POST['salary'];
    $ssn       = trim($_POST['ssn'] ?? '');

    if ($email && $passwordP && $firstName && $lastName) {
        $hashedPassword = password_hash($passwordP, PASSWORD_BCRYPT);
        $sql = "INSERT INTO dbo.tblUser
                (email,[password],firstName,lastName,[address],phone,salary,SSN)
                VALUES (?,?,?,?,?,?,?,?)";
        $params = [$email,$hashedPassword,$firstName,$lastName,$address,$phone,$salary,$ssn];

        $stmt = sqlsrv_query($con, $sql, $params);
        if ($stmt === false) {
            $errorMsg = "Insert failed: ".print_r(sqlsrv_errors(), true);
        } else {
            $successMsg = "Registration successful!";
            sqlsrv_free_stmt($stmt);
        }
    } else {
        $errorMsg = "Please fill required fields (email, password, first & last name).";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Employee Portal Registration</title>
  <style>
    body{font:14px Arial;margin:2rem}
    form{max-width:520px;padding:1rem;border:1px solid #ddd;border-radius:8px}
    label{display:block;margin:.5rem 0 .25rem}
    input{width:100%;padding:.5rem;margin-bottom:.5rem}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
    .msg{margin:1rem 0;padding:.75rem;border-radius:6px}
    .ok{background:#e8f8ee;border:1px solid #bfe6cd}
    .err{background:#fdecea;border:1px solid #f5c2c0}
  </style>
</head>
<body>
  <h1>Register</h1>
  <?php if($successMsg):?><div class="msg ok"><?=htmlspecialchars($successMsg)?></div><?php endif;?>
  <?php if($errorMsg):?><div class="msg err"><?=nl2br(htmlspecialchars($errorMsg))?></div><?php endif;?>

  <form method="post" action="register.php" autocomplete="off">
    <label>Email*</label><input type="email" name="email" required>
    <label>Password* (min 8)</label><input type="password" name="password" minlength="8" required>
    <div class="row">
      <div><label>First Name*</label><input type="text" name="firstName" required></div>
      <div><label>Last Name*</label><input type="text" name="lastName" required></div>
    </div>
    <label>Address</label><input type="text" name="address">
    <div class="row">
      <div><label>Phone</label><input type="text" name="phone"></div>
      <div><label>Salary</label><input type="number" step="0.01" name="salary"></div>
    </div>
    <label>SSN (demo only)</label><input type="text" name="ssn" placeholder="123-45-6789">
    <button type="submit">Create Account</button>
  </form>
</body>
</html>
