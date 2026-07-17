<?php
require_once __DIR__ . '/auth.php';

// Already logged in? Go straight to the ticket app.
if (current_user($conn)) {
    header("Location: ticket-app.php");
    exit;
}

$mode  = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($_POST['form'] === 'register') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '' || $email === '' || $password === '') {
            $error = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'รูปแบบอีเมลไม่ถูกต้อง';
        } elseif (strlen($password) < 6) {
            $error = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->fetch_assoc()) {
                $error = 'อีเมลนี้มีบัญชีอยู่แล้ว';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
                $ins->bind_param("sss", $name, $email, $hash);
                $ins->execute();
                $_SESSION['user_id'] = $ins->insert_id;
                $ins->close();
                header("Location: ticket-app.php");
                exit;
            }
            $stmt->close();
        }
        $mode = 'register';
    } else {
        $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['id'];
            header("Location: ticket-app.php");
            exit;
        }
        $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
        $mode = 'login';
    }
}
?>
<!DOCTYPE html>
<html lang="th" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $mode === 'register' ? 'สมัครสมาชิก' : 'เข้าสู่ระบบ' ?> — Neon Festival</title>
<link rel="stylesheet" href="styles.css">
<style>
  @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Anuphan:wght@300;400;500;600;700&display=swap');
  body{ font-family:'Outfit','Anuphan',sans-serif; background:#090514; }
  .glass{ background:rgba(19,13,38,.85); backdrop-filter:blur(20px); border:1px solid rgba(255,0,127,.15); }
</style>
</head>
<body class="text-white min-h-screen flex items-center justify-center px-6">
  <div class="w-full max-w-sm">
    <div class="text-center mb-8">
      <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-tr from-neon-pink to-neon-blue flex items-center justify-center font-black text-lg text-black">N</div>
      <h1 class="text-xl font-black mt-4"><?= $mode === 'register' ? 'สร้างบัญชีใหม่' : 'เข้าสู่ระบบ' ?></h1>
      <p class="text-xs text-zinc-500 mt-1">เพื่อจองบัตร เก็บตั๋ว และรับ/โอนตั๋วกับเพื่อน</p>
    </div>

    <form method="post" class="glass rounded-2xl p-6 space-y-4">
      <input type="hidden" name="form" value="<?= $mode ?>">
      <?php if ($mode === 'register'): ?>
        <input type="text" name="name" required placeholder="ชื่อของคุณ" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">
      <?php endif; ?>
      <input type="email" name="email" required placeholder="อีเมล" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">
      <input type="password" name="password" required placeholder="รหัสผ่าน" class="w-full bg-black/40 border border-neon-pink/30 focus:border-neon-pink outline-none rounded-xl px-4 py-3 text-sm placeholder-zinc-500">

      <?php if ($error): ?>
        <p class="text-[11px] text-neon-pink text-center"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <button type="submit" class="w-full py-3 rounded-full font-black text-xs text-black bg-gradient-to-r from-neon-pink to-neon-blue active:scale-95 transition">
        <?= $mode === 'register' ? 'สมัครสมาชิก' : 'เข้าสู่ระบบ' ?>
      </button>
    </form>

    <p class="text-center text-xs text-zinc-500 mt-5">
      <?php if ($mode === 'register'): ?>
        มีบัญชีอยู่แล้ว? <a href="login.php" class="text-neon-blue font-bold hover:underline">เข้าสู่ระบบ</a>
      <?php else: ?>
        ยังไม่มีบัญชี? <a href="login.php?mode=register" class="text-neon-blue font-bold hover:underline">สมัครสมาชิก</a>
      <?php endif; ?>
    </p>
  </div>
</body>
</html>
