<?php
session_start();

// ==========================================
// CẤU HÌNH HỆ THỐNG (SỬA TẠI ĐÂY)
// ==========================================
define('DATA_DIR', __DIR__ . '/data_taixiu');
define('SUPER_ADMIN_USER', 'thanhan8787');
define('SUPER_ADMIN_PASS', 'Thanhan2905@@');

$BANK_INFO = [
    'bank_id'      => 'MB',               // Mã ngân hàng VietQR (MB, VCB, TCB, ACB, BIDV...)
    'account_no'   => '0123456789',       // Số tài khoản nhận tiền
    'account_name' => 'NGUYEN VAN A',     // Tên chủ tài khoản (không dấu)
    'prefix'       => 'NAPTX'            // Tiền tố nội dung chuyển khoản
];

$KEY_PACKAGES = [
    '1d'  => ['name' => 'Gói Key 1 Ngày',      'price' => 20000,  'seconds' => 86400],
    '7d'  => ['name' => 'Gói Key 7 Ngày',      'price' => 100000, 'seconds' => 86400 * 7],
    '30d' => ['name' => 'Gói Key 30 Ngày',     'price' => 300000, 'seconds' => 86400 * 30],
    'lt'  => ['name' => 'Gói Key Vĩnh Viễn',   'price' => 800000, 'seconds' => 86400 * 3650],
];

// ==========================================
// HÀM LƯU TRỮ JSON AN TOÀN
// ==========================================
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0775, true);
}

function db_read($name, $default = []) {
    $file = DATA_DIR . '/' . $name . '.json';
    if (!file_exists($file)) {
        file_put_contents($file, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $default;
    }
    $fp = fopen($file, 'r');
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}

function db_write($name, $data) {
    $file = DATA_DIR . '/' . $name . '.json';
    $fp = fopen($file, 'c+');
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

// Khởi tạo tài khoản Admin Tổng (Thanhan8787 / Thanhan2905@@)
$users = db_read('users', []);
if (!isset($users[SUPER_ADMIN_USER])) {
    $users[SUPER_ADMIN_USER] = [
        'display_name' => 'Thanhan8787',
        'password'     => password_hash(SUPER_ADMIN_PASS, PASSWORD_DEFAULT),
        'role'         => 'super_admin', // super_admin | sub_admin | user
        'balance'      => 99999999,
        'active_key'   => 'MASTER-VIP-FOREVER',
        'key_expire'   => time() + 86400 * 3650,
        'created_at'   => date('Y-m-d H:i:s'),
    ];
    db_write('users', $users);
}

$deposits = db_read('deposits', []);
$keys_log = db_read('keys', []);
$history  = db_read('history', []);

// ==========================================
// XỬ LÝ FORM & HÀNH ĐỘNG
// ==========================================
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function redirect_with($msg, $type = 'ok', $tab = null) {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    $url = $_SERVER['PHP_SELF'] . ($tab ? '?tab=' . urlencode($tab) : '');
    header('Location: ' . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Đăng ký (chỉ tạo tài khoản user thường)
    if ($action === 'register') {
        $rawU = trim($_POST['username'] ?? '');
        $u = strtolower($rawU);
        $p = trim($_POST['password'] ?? '');
        if (!preg_match('/^[a-z0-9_]{3,20}$/', $u)) {
            redirect_with('Tên tài khoản chỉ gồm chữ cái, số, gạch dưới (3-20 ký tự).', 'err');
        }
        if (strlen($p) < 4) {
            redirect_with('Mật khẩu tối thiểu 4 ký tự.', 'err');
        }
        $users = db_read('users');
        if (isset($users[$u])) {
            redirect_with('Tài khoản đã tồn tại.', 'err');
        }
        $users[$u] = [
            'display_name' => $rawU,
            'password'     => password_hash($p, PASSWORD_DEFAULT),
            'role'         => 'user',
            'balance'      => 0,
            'active_key'   => '',
            'key_expire'   => 0,
            'created_at'   => date('Y-m-d H:i:s'),
        ];
        db_write('users', $users);
        $_SESSION['user'] = $u;
        $_SESSION['admin_unlocked'] = false;
        redirect_with('Đăng ký thành công! Chào mừng ' . $rawU, 'ok');
    }

    // 2. Đăng nhập
    if ($action === 'login') {
        $u = strtolower(trim($_POST['username'] ?? ''));
        $p = trim($_POST['password'] ?? '');
        $users = db_read('users');
        if (!isset($users[$u]) || !password_verify($p, $users[$u]['password'])) {
            redirect_with('Sai tài khoản hoặc mật khẩu.', 'err');
        }
        $_SESSION['user'] = $u;
        $_SESSION['admin_unlocked'] = false; // Luôn ẩn menu admin cho tới khi bấm đủ 10 lần
        redirect_with('Đăng nhập thành công!', 'ok');
    }

    // 3. Đăng xuất
    if ($action === 'logout') {
        unset($_SESSION['user'], $_SESSION['admin_unlocked']);
        redirect_with('Đã đăng xuất.', 'ok');
    }

    // Kiểm tra đăng nhập
    $currentUser = $_SESSION['user'] ?? null;
    if (!$currentUser) {
        redirect_with('Vui lòng đăng nhập lại.', 'err');
    }
    $users = db_read('users');
    if (!isset($users[$currentUser])) {
        unset($_SESSION['user'], $_SESSION['admin_unlocked']);
        redirect_with('Tài khoản không tồn tại.', 'err');
    }

    $role = $users[$currentUser]['role'] ?? 'user';
    $canBeAdmin = in_array($role, ['super_admin', 'sub_admin'], true);

    // 4. Mở khóa khu Admin bí mật (sau khi bấm 10 lần vào tiêu đề/logo)
    if ($action === 'unlock_admin') {
        if ($canBeAdmin) {
            $_SESSION['admin_unlocked'] = true;
            redirect_with('Đã mở khóa quyền kiểm duyệt Admin!', 'ok', 'admin');
        }
        redirect_with('Không có quyền truy cập.', 'err');
    }

    // 5. Tạo lệnh nạp tiền
    if ($action === 'create_deposit') {
        $amount = (int)($_POST['amount'] ?? 0);
        if ($amount < 10000) {
            redirect_with('Số tiền nạp tối thiểu 10.000đ.', 'err', 'deposit');
        }
        $deposits = db_read('deposits');
        $id = 'DEP' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
        array_unshift($deposits, [
            'id'         => $id,
            'username'   => $currentUser,
            'amount'     => $amount,
            'content'    => $BANK_INFO['prefix'] . ' ' . strtoupper($currentUser),
            'status'     => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        db_write('deposits', $deposits);
        redirect_with('Đã tạo phiếu nạp ' . $id . '. Vui lòng chuyển khoản đúng nội dung để Admin duyệt!', 'ok', 'deposit');
    }

    // 6. Mua Key bằng số dư
    if ($action === 'buy_key') {
        $pkgId = $_POST['pkg_id'] ?? '';
        if (!isset($KEY_PACKAGES[$pkgId])) {
            redirect_with('Gói Key không hợp lệ.', 'err', 'shop');
        }
        $pkg = $KEY_PACKAGES[$pkgId];
        if ($users[$currentUser]['balance'] < $pkg['price']) {
            redirect_with('Số dư không đủ! Vui lòng nạp thêm tiền.', 'err', 'deposit');
        }

        $users[$currentUser]['balance'] -= $pkg['price'];
        $newKey = 'TX-' . strtoupper(bin2hex(random_bytes(3))) . '-' . strtoupper(bin2hex(random_bytes(3)));
        $baseTime = max(time(), (int)$users[$currentUser]['key_expire']);
        $newExpire = $baseTime + $pkg['seconds'];

        $users[$currentUser]['active_key'] = $newKey;
        $users[$currentUser]['key_expire'] = $newExpire;
        db_write('users', $users);

        $keys_log = db_read('keys');
        array_unshift($keys_log, [
            'key'        => $newKey,
            'username'   => $currentUser,
            'package'    => $pkg['name'],
            'price'      => $pkg['price'],
            'expire_at'  => date('Y-m-d H:i:s', $newExpire),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        db_write('keys', $keys_log);

        redirect_with('Mua thành công! Mã Key: ' . $newKey . ' (Đã tự kích hoạt)', 'ok', 'tool');
    }

    // 7. Chạy Tool Tài Xỉu (Bắt buộc có Key còn hạn)
    if ($action === 'roll_tool') {
        if ((int)$users[$currentUser]['key_expire'] <= time()) {
            redirect_with('Key đã hết hạn hoặc chưa kích hoạt! Vui lòng mua Key để dùng Tool.', 'err', 'shop');
        }

        $sub = $_POST['sub_action'] ?? 'roll';
        if ($sub === 'reset' && $canBeAdmin && !empty($_SESSION['admin_unlocked'])) {
            db_write('history', []);
            redirect_with('Đã xóa lịch sử cầu.', 'ok', 'tool');
        }

        $d1 = random_int(1, 6);
        $d2 = random_int(1, 6);
        $d3 = random_int(1, 6);
        $sum = $d1 + $d2 + $d3;

        if ($d1 === $d2 && $d2 === $d3) {
            $res = 'BÃO'; $code = 'B';
        } elseif ($sum >= 11) {
            $res = 'TÀI'; $code = 'T';
        } else {
            $res = 'XỈU'; $code = 'X';
        }

        $history = db_read('history');
        array_unshift($history, [
            'dice'   => [$d1, $d2, $d3],
            'sum'    => $sum,
            'result' => $res,
            'code'   => $code,
            'by'     => $currentUser,
            'time'   => date('H:i:s'),
        ]);
        $history = array_slice($history, 0, 40);
        db_write('history', $history);
        redirect_with('Phiên mới: ' . $res . ' (' . $sum . ' điểm)', 'ok', 'tool');
    }

    // 8. Hành động của Admin (Super Admin & Sub Admin đã mở khóa)
    if ($canBeAdmin && !empty($_SESSION['admin_unlocked'])) {
        // Duyệt / Hủy phiếu nạp
        if ($action === 'admin_deposit') {
            $depId = $_POST['dep_id'] ?? '';
            $decision = $_POST['decision'] ?? '';
            $deposits = db_read('deposits');
            foreach ($deposits as &$d) {
                if ($d['id'] === $depId && $d['status'] === 'pending') {
                    if ($decision === 'approve') {
                        $d['status'] = 'approved';
                        $d['approved_by'] = $currentUser;
                        $target = $d['username'];
                        if (isset($users[$target])) {
                            $users[$target]['balance'] += (int)$d['amount'];
                            db_write('users', $users);
                        }
                    } else {
                        $d['status'] = 'rejected';
                        $d['approved_by'] = $currentUser;
                    }
                    break;
                }
            }
            unset($d);
            db_write('deposits', $deposits);
            redirect_with('Đã cập nhật phiếu nạp ' . $depId, 'ok', 'admin');
        }

        // Cộng / trừ tiền trực tiếp
        if ($action === 'admin_balance') {
            $target = strtolower(trim($_POST['target_user'] ?? ''));
            $delta  = (int)($_POST['delta'] ?? 0);
            if (!isset($users[$target])) {
                redirect_with('Không tìm thấy user: ' . $target, 'err', 'admin');
            }
            $users[$target]['balance'] = max(0, (int)$users[$target]['balance'] + $delta);
            db_write('users', $users);
            redirect_with('Đã cập nhật số dư cho ' . $target, 'ok', 'admin');
        }

        // Chỉ Super Admin (Thanhan8787) mới được tạo / xóa Admin con
        if ($role === 'super_admin') {
            if ($action === 'create_sub_admin') {
                $rawSubU = trim($_POST['sub_user'] ?? '');
                $subU = strtolower($rawSubU);
                $subP = trim($_POST['sub_pass'] ?? '');
                if (!preg_match('/^[a-z0-9_]{3,20}$/', $subU)) {
                    redirect_with('Username Admin con chỉ gồm chữ, số, gạch dưới (3-20 ký tự).', 'err', 'admin');
                }
                if (strlen($subP) < 4) {
                    redirect_with('Mật khẩu Admin con tối thiểu 4 ký tự.', 'err', 'admin');
                }
                if (isset($users[$subU])) {
                    redirect_with('Tài khoản này đã tồn tại trên hệ thống.', 'err', 'admin');
                }
                $users[$subU] = [
                    'display_name' => $rawSubU,
                    'password'     => password_hash($subP, PASSWORD_DEFAULT),
                    'role'         => 'sub_admin',
                    'balance'      => 0,
                    'active_key'   => 'SUBADMIN-VIP',
                    'key_expire'   => time() + 86400 * 3650,
                    'created_at'   => date('Y-m-d H:i:s'),
                ];
                db_write('users', $users);
                redirect_with('Đã tạo Admin con: ' . $rawSubU, 'ok', 'admin');
            }

            if ($action === 'remove_sub_admin') {
                $target = strtolower(trim($_POST['target_sub'] ?? ''));
                if (isset($users[$target]) && ($users[$target]['role'] ?? '') === 'sub_admin') {
                    unset($users[$target]);
                    db_write('users', $users);
                    redirect_with('Đã xóa tài khoản Admin con: ' . $target, 'ok', 'admin');
                }
                redirect_with('Không thể xóa tài khoản này.', 'err', 'admin');
            }
        }
    }
}

$currentUser   = $_SESSION['user'] ?? null;
$userData      = $currentUser ? ($users[$currentUser] ?? null) : null;
$role          = $userData['role'] ?? 'user';
$canBeAdmin    = in_array($role, ['super_admin', 'sub_admin'], true);
$adminUnlocked = $canBeAdmin && !empty($_SESSION['admin_unlocked']);
$hasValidKey   = $userData && ((int)$userData['key_expire'] > time());
$tab           = $_GET['tab'] ?? 'tool';
if ($tab === 'admin' && !$adminUnlocked) {
    $tab = 'tool';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Web Tool Tài Xỉu VIP</title>
<style>
  * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
  body { margin: 0; background: #090d16; color: #f1f5f9; padding: 14px; display: flex; justify-content: center; }
  .wrap { width: 100%; max-width: 500px; }
  .card { background: #131b2e; border: 1px solid #243049; border-radius: 16px; padding: 18px; margin-bottom: 14px; }
  h1, h2, h3 { margin: 0 0 12px; }
  h1 { font-size: 20px; text-align: center; color: #38bdf8; user-select: none; cursor: pointer; }
  h2 { font-size: 17px; }
  .alert { padding: 11px 14px; border-radius: 10px; margin-bottom: 12px; font-size: 14px; font-weight: 600; }
  .alert.ok { background: #064e3b; color: #6ee7b7; border: 1px solid #059669; }
  .alert.err { background: #7f1d1d; color: #fca5a5; border: 1px solid #dc2626; }
  input, select {
    width: 100%; padding: 11px 12px; margin-bottom: 10px; border-radius: 10px;
    border: 1px solid #334155; background: #0b1120; color: #f8fafc; font-size: 14px;
  }
  button {
    width: 100%; padding: 11px; border: 0; border-radius: 10px;
    font-weight: 700; font-size: 14px; cursor: pointer;
  }
  .btn-primary { background: #0ea5e9; color: #082f49; }
  .btn-green { background: #22c55e; color: #052e16; }
  .btn-red { background: #ef4444; color: #fff; }
  .btn-gray { background: #334155; color: #f8fafc; }
  .topbar { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
  .pill { background: #0b1120; border: 1px solid #243049; padding: 6px 10px; border-radius: 999px; font-size: 13px; }
  .nav { display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 6px; margin-bottom: 14px; }
  .nav a {
    text-align: center; text-decoration: none; padding: 10px 6px; border-radius: 10px;
    background: #131b2e; color: #94a3b8; font-weight: 700; font-size: 13px; border: 1px solid #243049;
  }
  .nav a.active { background: #0ea5e9; color: #082f49; border-color: #0ea5e9; }
  .dice-row { display: flex; justify-content: center; gap: 12px; margin: 14px 0; }
  .die {
    width: 62px; height: 62px; border-radius: 12px; background: #f8fafc; color: #0f172a;
    font-size: 28px; font-weight: 800; display: flex; align-items: center; justify-content: center;
  }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; }
  .T { background: #dc2626; color: #fff; }
  .X { background: #2563eb; color: #fff; }
  .B { background: #d97706; color: #fff; }
  .row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0; border-bottom: 1px solid #1e293b; font-size: 13px; gap: 8px;
  }
  .row:last-child { border-bottom: 0; }
  .qr-box { text-align: center; background: #fff; color: #0f172a; padding: 12px; border-radius: 12px; margin: 10px 0; }
  .qr-box img { max-width: 210px; border-radius: 8px; }
  .pkg {
    border: 1px solid #243049; background: #0b1120; border-radius: 12px; padding: 12px;
    margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px;
  }
  .pkg button { width: auto; padding: 9px 14px; white-space: nowrap; }
  small { color: #94a3b8; }
</style>
</head>
<body>
<div class="wrap">
  <!-- BẤM 10 LẦN VÀO TIÊU ĐỀ NÀY ĐỂ MỞ KHU ADMIN (CHỈ HIỆU LỰC VỚI TK ADMIN) -->
  <h1 id="secretTrigger">🎲 TOOL TÀI XỈU VIP</h1>

  <?php if ($canBeAdmin && !$adminUnlocked): ?>
    <form id="unlockAdminForm" method="post" style="display:none;">
      <input type="hidden" name="action" value="unlock_admin">
    </form>
  <?php endif; ?>

  <?php if ($flash): ?>
    <div class="alert <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>

  <?php if (!$userData): ?>
    <!-- MÀN HÌNH ĐĂNG NHẬP / ĐĂNG KÝ -->
    <div class="card">
      <h2>Đăng nhập sảnh</h2>
      <form method="post">
        <input type="hidden" name="action" value="login">
        <input type="text" name="username" placeholder="Tên đăng nhập" required>
        <input type="password" name="password" placeholder="Mật khẩu" required>
        <button type="submit" class="btn-primary">Đăng nhập</button>
      </form>
    </div>

    <div class="card">
      <h2>Đăng ký tài khoản mới</h2>
      <form method="post">
        <input type="hidden" name="action" value="register">
        <input type="text" name="username" placeholder="Tên đăng nhập (a-z, 0-9)" required>
        <input type="password" name="password" placeholder="Mật khẩu (tối thiểu 4 ký tự)" required>
        <button type="submit" class="btn-green">Tạo tài khoản</button>
      </form>
    </div>

  <?php else: ?>
    <!-- THANH THÔNG TIN TÀI KHOẢN -->
    <div class="card topbar">
      <div>
        <div class="pill">👤 <b><?= htmlspecialchars($userData['display_name'] ?? $currentUser) ?></b></div>
      </div>
      <div>
        <div class="pill">💰 Số dư: <b style="color:#4ade80;"><?= number_format($userData['balance']) ?>đ</b></div>
      </div>
      <form method="post" style="margin:0;">
        <input type="hidden" name="action" value="logout">
        <button type="submit" class="btn-gray" style="padding:6px 12px;font-size:12px;">Thoát</button>
      </form>
    </div>

    <!-- TRẠNG THÁI KEY -->
    <div class="card" style="padding:12px 16px;">
      <?php if ($hasValidKey): ?>
        <div style="font-size:13px;">
          🔑 Key: <b style="color:#38bdf8;"><?= htmlspecialchars($userData['active_key']) ?></b><br>
          ⏳ Hạn dùng đến: <b><?= date('H:i d/m/Y', (int)$userData['key_expire']) ?></b>
        </div>
      <?php else: ?>
        <div style="font-size:13px;color:#fca5a5;">
          🔒 Bạn chưa có Key hoặc Key đã hết hạn. Vào mục <b>Mua Key</b> để kích hoạt Tool.
        </div>
      <?php endif; ?>
    </div>

    <!-- MENU SẢNH (TAB ADMIN ẨN HOÀN TOÀN CHO TỚI KHI BẤM ĐỦ 10 LẦN) -->
    <div class="nav">
      <a href="?tab=tool" class="<?= $tab === 'tool' ? 'active' : '' ?>">🎲 Sảnh Tool</a>
      <a href="?tab=deposit" class="<?= $tab === 'deposit' ? 'active' : '' ?>">💳 Nạp Tiền</a>
      <a href="?tab=shop" class="<?= $tab === 'shop' ? 'active' : '' ?>">🔑 Mua Key</a>
      <?php if ($adminUnlocked): ?>
        <a href="?tab=admin" class="<?= $tab === 'admin' ? 'active' : '' ?>">⚙️ Admin</a>
      <?php endif; ?>
    </div>

    <?php if ($tab === 'tool'): ?>
      <!-- TAB 1: SẢNH TOOL TÀI XỈU -->
      <div class="card">
        <h2>Sảnh Phân Tích & Lắc Phiên</h2>
        <?php if (!$hasValidKey): ?>
          <div style="text-align:center;padding:20px 10px;">
            <p style="color:#94a3b8;margin-bottom:14px;">Tính năng Tool đang khóa. Hãy mua Key để mở khóa ngay!</p>
            <a href="?tab=shop" style="display:inline-block;background:#22c55e;color:#052e16;padding:10px 18px;border-radius:10px;text-decoration:none;font-weight:700;">Đi tới Cửa Hàng Key</a>
          </div>
        <?php else: ?>
          <?php $latest = $history[0] ?? null; ?>
          <div class="dice-row">
            <?php foreach (($latest['dice'] ?? ['-', '-', '-']) as $d): ?>
              <div class="die"><?= htmlspecialchars((string)$d) ?></div>
            <?php endforeach; ?>
          </div>

          <div style="text-align:center;margin-bottom:14px;">
            <?php if ($latest): ?>
              Tổng: <b><?= $latest['sum'] ?></b> &nbsp;
              <span class="badge <?= $latest['code'] ?>"><?= $latest['result'] ?></span>
              <small>(<?= $latest['time'] ?>)</small>
            <?php else: ?>
              <small>Bấm nút bên dưới để lấy phiên mới</small>
            <?php endif; ?>
          </div>

          <form method="post" style="display:flex;gap:8px;">
            <input type="hidden" name="action" value="roll_tool">
            <button type="submit" name="sub_action" value="roll" class="btn-green">🎲 Lấy Kết Quả / Lắc Phiên</button>
            <?php if ($adminUnlocked): ?>
              <button type="submit" name="sub_action" value="reset" class="btn-gray" style="width:auto;padding:0 14px;">Xóa</button>
            <?php endif; ?>
          </form>

          <div style="margin-top:16px;">
            <h3>Lịch sử cầu gần nhất</h3>
            <?php if (!$history): ?>
              <small>Chưa có dữ liệu phiên.</small>
            <?php else: ?>
              <?php foreach (array_slice($history, 0, 15) as $idx => $h): ?>
                <div class="row">
                  <span>#<?= count($history) - $idx ?> [<?= implode('-', $h['dice']) ?>] = <b><?= $h['sum'] ?></b></span>
                  <span><span class="badge <?= $h['code'] ?>"><?= $h['result'] ?></span> <small><?= $h['time'] ?></small></span>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'deposit'): ?>
      <!-- TAB 2: NẠP TIỀN -->
      <?php
        $transferNote = $BANK_INFO['prefix'] . ' ' . strtoupper($currentUser);
        $qrUrl = "https://img.vietqr.io/image/{$BANK_INFO['bank_id']}-{$BANK_INFO['account_no']}-compact2.png?addInfo=" . urlencode($transferNote) . "&accountName=" . urlencode($BANK_INFO['account_name']);
      ?>
      <div class="card">
        <h2>Nạp tiền vào tài khoản</h2>
        <div class="qr-box">
          <img src="<?= htmlspecialchars($qrUrl) ?>" alt="QR Chuyển khoản">
          <div style="font-size:13px;margin-top:6px;">
            Ngân hàng: <b><?= htmlspecialchars($BANK_INFO['bank_id']) ?></b><br>
            STK: <b><?= htmlspecialchars($BANK_INFO['account_no']) ?></b><br>
            Chủ TK: <b><?= htmlspecialchars($BANK_INFO['account_name']) ?></b><br>
            Nội dung CK: <b style="color:#dc2626;"><?= htmlspecialchars($transferNote) ?></b>
          </div>
        </div>

        <form method="post">
          <input type="hidden" name="action" value="create_deposit">
          <input type="number" name="amount" min="10000" step="1000" placeholder="Nhập số tiền đã chuyển (VD: 50000)" required>
          <button type="submit" class="btn-primary">Xác nhận đã chuyển khoản</button>
        </form>
      </div>

      <div class="card">
        <h3>Lịch sử nạp của bạn</h3>
        <?php
          $myDeps = array_filter($deposits, fn($d) => $d['username'] === $currentUser);
          if (!$myDeps):
        ?>
          <small>Chưa có giao dịch nạp tiền nào.</small>
        <?php else: ?>
          <?php foreach ($myDeps as $d): ?>
            <div class="row">
              <div>
                <b><?= number_format($d['amount']) ?>đ</b> <small>(<?= $d['id'] ?>)</small><br>
                <small><?= $d['created_at'] ?></small>
              </div>
              <div>
                <?php if ($d['status'] === 'approved'): ?>
                  <span class="badge" style="background:#16a34a;color:#fff;">Đã cộng tiền</span>
                <?php elseif ($d['status'] === 'rejected'): ?>
                  <span class="badge" style="background:#dc2626;color:#fff;">Từ chối</span>
                <?php else: ?>
                  <span class="badge" style="background:#d97706;color:#fff;">Chờ duyệt</span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'shop'): ?>
      <!-- TAB 3: MUA KEY TỰ ĐỘNG -->
      <div class="card">
        <h2>Cửa Hàng Key Tool</h2>
        <p style="font-size:13px;color:#94a3b8;margin-top:0;">Hệ thống tự trừ số dư, cấp mã Key ngẫu nhiên và tự động kích hoạt ngay lập tức.</p>

        <?php foreach ($KEY_PACKAGES as $id => $pkg): ?>
          <div class="pkg">
            <div>
              <div style="font-weight:700;"><?= htmlspecialchars($pkg['name']) ?></div>
              <div style="color:#4ade80;font-weight:700;font-size:14px;"><?= number_format($pkg['price']) ?>đ</div>
            </div>
            <form method="post" style="margin:0;">
              <input type="hidden" name="action" value="buy_key">
              <input type="hidden" name="pkg_id" value="<?= htmlspecialchars($id) ?>">
              <button type="submit" class="btn-green">Mua ngay</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="card">
        <h3>Key bạn đã mua</h3>
        <?php
          $myKeys = array_filter($keys_log, fn($k) => $k['username'] === $currentUser);
          if (!$myKeys):
        ?>
          <small>Bạn chưa mua Key nào.</small>
        <?php else: ?>
          <?php foreach ($myKeys as $k): ?>
            <div class="row">
              <div>
                <b style="color:#38bdf8;"><?= htmlspecialchars($k['key']) ?></b><br>
                <small><?= htmlspecialchars($k['package']) ?> · Hạn: <?= $k['expire_at'] ?></small>
              </div>
              <b><?= number_format($k['price']) ?>đ</b>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    <?php elseif ($tab === 'admin' && $adminUnlocked): ?>
      <!-- TAB 4: KHU KIỂM DUYỆT ADMIN -->
      <div class="card">
        <h2>Duyệt lệnh nạp tiền</h2>
        <?php
          $pendings = array_filter($deposits, fn($d) => $d['status'] === 'pending');
          if (!$pendings):
        ?>
          <small>Không có phiếu nạp nào đang chờ.</small>
        <?php else: ?>
          <?php foreach ($pendings as $d): ?>
            <div class="row">
              <div>
                <b><?= htmlspecialchars($d['username']) ?></b> nạp <b style="color:#4ade80;"><?= number_format($d['amount']) ?>đ</b><br>
                <small>ND: <?= htmlspecialchars($d['content']) ?> · <?= $d['created_at'] ?></small>
              </div>
              <form method="post" style="display:flex;gap:6px;margin:0;">
                <input type="hidden" name="action" value="admin_deposit">
                <input type="hidden" name="dep_id" value="<?= htmlspecialchars($d['id']) ?>">
                <button type="submit" name="decision" value="approve" class="btn-green" style="width:auto;padding:6px 10px;">Duyệt</button>
                <button type="submit" name="decision" value="reject" class="btn-red" style="width:auto;padding:6px 10px;">Hủy</button>
              </form>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="card">
        <h2>Cộng / Trừ tiền thành viên</h2>
        <form method="post">
          <input type="hidden" name="action" value="admin_balance">
          <input type="text" name="target_user" placeholder="Username cần chỉnh số dư" required>
          <input type="number" name="delta" placeholder="Số tiền (VD: 50000 hoặc -20000)" required>
          <button type="submit" class="btn-primary">Cập nhật số dư</button>
        </form>
      </div>

      <?php if ($role === 'super_admin'): ?>
        <!-- CHỈ ADMIN TỔNG THANHAN8787 MỚI THẤY PHẦN QUẢN LÝ ADMIN CON -->
        <div class="card">
          <h2>Tạo tài khoản Admin con</h2>
          <p style="font-size:12px;color:#94a3b8;margin-top:0;">Admin con cũng đăng nhập như thường, bấm 10 lần vào tiêu đề <b>🎲 TOOL TÀI XỈU VIP</b> để mở bảng duyệt tiền & cộng/trừ số dư.</p>
          <form method="post">
            <input type="hidden" name="action" value="create_sub_admin">
            <input type="text" name="sub_user" placeholder="Username Admin con" required>
            <input type="password" name="sub_pass" placeholder="Mật khẩu Admin con (tối thiểu 4 ký tự)" required>
            <button type="submit" class="btn-green">Tạo Admin con</button>
          </form>

          <div style="margin-top:14px;">
            <h3>Danh sách Admin con</h3>
            <?php
              $subAdmins = array_filter($users, fn($u) => ($u['role'] ?? '') === 'sub_admin');
              if (!$subAdmins):
            ?>
              <small>Chưa có Admin con nào.</small>
            <?php else: ?>
              <?php foreach ($subAdmins as $subName => $subInfo): ?>
                <div class="row">
                  <div>
                    <b><?= htmlspecialchars($subInfo['display_name'] ?? $subName) ?></b><br>
                    <small>Tạo lúc: <?= $subInfo['created_at'] ?></small>
                  </div>
                  <form method="post" style="margin:0;">
                    <input type="hidden" name="action" value="remove_sub_admin">
                    <input type="hidden" name="target_sub" value="<?= htmlspecialchars($subName) ?>">
                    <button type="submit" class="btn-red" style="width:auto;padding:6px 10px;">Xóa</button>
                  </form>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="card">
        <h3>Danh sách toàn bộ thành viên (<?= count($users) ?>)</h3>
        <?php foreach ($users as $uname => $uinfo): ?>
          <div class="row">
            <div>
              <b><?= htmlspecialchars($uinfo['display_name'] ?? $uname) ?></b>
              <?php if (($uinfo['role'] ?? '') === 'super_admin'): ?>
                <span class="badge" style="background:#f59e0b;color:#000;">Admin Tổng</span>
              <?php elseif (($uinfo['role'] ?? '') === 'sub_admin'): ?>
                <span class="badge" style="background:#0ea5e9;color:#000;">Admin Con</span>
              <?php endif; ?>
              <br>
              <small>Key: <?= $uinfo['active_key'] ?: 'Chưa có' ?></small>
            </div>
            <b style="color:#4ade80;"><?= number_format($uinfo['balance']) ?>đ</b>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script>
(function() {
  const trigger = document.getElementById('secretTrigger');
  const form = document.getElementById('unlockAdminForm');
  if (!trigger || !form) return;

  let clicks = 0;
  let timer = null;

  trigger.addEventListener('click', function() {
    clicks++;
    clearTimeout(timer);
    if (clicks >= 10) {
      clicks = 0;
      form.submit();
      return;
    }
    timer = setTimeout(() => { clicks = 0; }, 4000);
  });
})();
</script>
</body>
</html>
