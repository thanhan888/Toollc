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
        'role'         => 'super_admin',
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

function redirect_with($msg, $type = 'ok', $tab = null, $authMode = null) {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    $params = [];
    if ($tab) $params['tab'] = $tab;
    if ($authMode) $params['auth'] = $authMode;
    $query = $params ? '?' . http_build_query($params) : '';
    header('Location: ' . $_SERVER['PHP_SELF'] . $query);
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
            redirect_with('Tên tài khoản chỉ gồm chữ cái, số, gạch dưới (3-20 ký tự).', 'err', null, 'register');
        }
        if (strlen($p) < 4) {
            redirect_with('Mật khẩu tối thiểu 4 ký tự.', 'err', null, 'register');
        }
        $users = db_read('users');
        if (isset($users[$u])) {
            redirect_with('Tài khoản đã tồn tại.', 'err', null, 'register');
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
            redirect_with('Sai tài khoản hoặc mật khẩu.', 'err', null, 'login');
        }
        $_SESSION['user'] = $u;
        $_SESSION['admin_unlocked'] = false;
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
$authMode      = ($_GET['auth'] ?? 'login') === 'register' ? 'register' : 'login';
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
  * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
  body {
    margin: 0;
    min-height: 100vh;
    background:
      radial-gradient(circle at 15% 15%, rgba(56, 189, 248, 0.16), transparent 40%),
      radial-gradient(circle at 85% 20%, rgba(168, 85, 247, 0.18), transparent 42%),
      radial-gradient(circle at 50% 90%, rgba(245, 158, 11, 0.14), transparent 45%),
      #060913;
    color: #f8fafc;
    padding: 16px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow-x: hidden;
  }

  /* Hiệu ứng hạt sao lấp lánh nền */
  .sparkles {
    position: fixed;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    z-index: 0;
  }
  .sparkles span {
    position: absolute;
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 0 8px 2px rgba(250, 204, 21, 0.85), 0 0 14px 4px rgba(56, 189, 248, 0.6);
    animation: twinkle 3.2s infinite ease-in-out;
  }
  .sparkles span:nth-child(1)  { top: 10%; left: 18%; animation-delay: 0s; }
  .sparkles span:nth-child(2)  { top: 22%; left: 82%; animation-delay: 0.6s; }
  .sparkles span:nth-child(3)  { top: 38%; left: 12%; animation-delay: 1.2s; }
  .sparkles span:nth-child(4)  { top: 14%; left: 54%; animation-delay: 1.8s; }
  .sparkles span:nth-child(5)  { top: 68%; left: 88%; animation-delay: 0.9s; }
  .sparkles span:nth-child(6)  { top: 76%; left: 20%; animation-delay: 2.1s; }
  .sparkles span:nth-child(7)  { top: 52%; left: 92%; animation-delay: 1.5s; }
  .sparkles span:nth-child(8)  { top: 85%; left: 60%; animation-delay: 0.3s; }
  .sparkles span:nth-child(9)  { top: 30%; left: 32%; animation-delay: 2.5s; }
  .sparkles span:nth-child(10) { top: 62%; left: 8%;  animation-delay: 1.1s; }

  @keyframes twinkle {
    0%, 100% { opacity: 0.15; transform: scale(0.7); }
    50%      { opacity: 1;    transform: scale(1.6); }
  }

  .wrap { width: 100%; max-width: 480px; position: relative; z-index: 1; }

  /* Logo tiêu đề phát sáng */
  .brand-header {
    text-align: center;
    margin-bottom: 16px;
  }
  h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 900;
    letter-spacing: 1px;
    text-transform: uppercase;
    background: linear-gradient(90deg, #fde047, #38bdf8, #e879f9, #fde047);
    background-size: 250% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shineText 4s linear infinite;
    filter: drop-shadow(0 0 14px rgba(56, 189, 248, 0.45));
    user-select: none;
    cursor: pointer;
  }
  .brand-sub {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 4px;
    letter-spacing: 0.5px;
  }
  @keyframes shineText {
    to { background-position: 250% center; }
  }

  /* Khung Auth 1 ô duy nhất viền sáng chuyển động */
  .auth-shell {
    position: relative;
    border-radius: 22px;
    padding: 2px;
    background: linear-gradient(135deg, #38bdf8, #a855f7, #f59e0b, #22c55e, #38bdf8);
    background-size: 300% 300%;
    animation: borderGlow 6s ease infinite;
    box-shadow:
      0 20px 50px rgba(0, 0, 0, 0.65),
      0 0 32px rgba(56, 189, 248, 0.25),
      0 0 48px rgba(168, 85, 247, 0.2);
  }
  @keyframes borderGlow {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .auth-box {
    background: linear-gradient(180deg, rgba(17, 24, 43, 0.96) 0%, rgba(10, 15, 29, 0.98) 100%);
    backdrop-filter: blur(16px);
    border-radius: 20px;
    padding: 24px 22px 20px;
    position: relative;
    overflow: hidden;
  }
  .auth-box::before {
    content: "";
    position: absolute;
    top: -60%;
    left: -60%;
    width: 220%;
    height: 220%;
    background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 55%);
    pointer-events: none;
  }

  .auth-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    background: rgba(56, 189, 248, 0.14);
    border: 1px solid rgba(56, 189, 248, 0.35);
    color: #7dd3fc;
    margin-bottom: 10px;
  }
  .auth-title {
    font-size: 21px;
    font-weight: 800;
    margin: 0 0 4px;
    color: #fff;
  }
  .auth-desc {
    font-size: 13px;
    color: #94a3b8;
    margin: 0 0 18px;
  }

  .field-group {
    position: relative;
    margin-bottom: 13px;
  }
  .field-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    opacity: 0.85;
    pointer-events: none;
  }
  .auth-input {
    width: 100%;
    padding: 13px 14px 13px 40px;
    margin: 0;
    border-radius: 12px;
    border: 1px solid rgba(148, 163, 184, 0.22);
    background: rgba(6, 10, 22, 0.85);
    color: #f8fafc;
    font-size: 14px;
    transition: all 0.22s ease;
  }
  .auth-input:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2), 0 0 18px rgba(56, 189, 248, 0.25);
    background: rgba(10, 16, 34, 0.98);
  }

  .btn-sparkle {
    position: relative;
    overflow: hidden;
    width: 100%;
    padding: 13px;
    margin-top: 4px;
    border: 0;
    border-radius: 12px;
    font-weight: 800;
    font-size: 15px;
    letter-spacing: 0.4px;
    cursor: pointer;
    color: #04131c;
    background: linear-gradient(90deg, #38bdf8, #818cf8, #f472b6);
    background-size: 200% auto;
    box-shadow: 0 8px 24px rgba(56, 189, 248, 0.35);
    transition: transform 0.15s ease, box-shadow 0.2s ease;
  }
  .btn-sparkle.register-btn {
    color: #041b11;
    background: linear-gradient(90deg, #34d399, #22d3ee, #facc15);
    background-size: 200% auto;
    box-shadow: 0 8px 24px rgba(52, 211, 153, 0.35);
  }
  .btn-sparkle:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 28px rgba(56, 189, 248, 0.5);
  }
  .btn-sparkle::after {
    content: "";
    position: absolute;
    top: 0;
    left: -120%;
    width: 70%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.55), transparent);
    transform: skewX(-25deg);
    animation: btnSweep 3.2s infinite;
  }
  @keyframes btnSweep {
    0%   { left: -120%; }
    45%  { left: 160%; }
    100% { left: 160%; }
  }

  /* Thanh chuyển 2 bên: Đăng nhập | Đăng ký */
  .auth-switch {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 18px;
    padding: 5px;
    background: rgba(6, 10, 22, 0.9);
    border: 1px solid rgba(148, 163, 184, 0.18);
    border-radius: 14px;
  }
  .switch-tab {
    border: 0;
    padding: 10px 8px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    background: transparent;
    color: #94a3b8;
    transition: all 0.25s ease;
  }
  .switch-tab.active-login {
    background: linear-gradient(135deg, #0ea5e9, #6366f1);
    color: #fff;
    box-shadow: 0 4px 15px rgba(14, 165, 233, 0.4);
  }
  .switch-tab.active-register {
    background: linear-gradient(135deg, #10b981, #eab308);
    color: #052e16;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
  }

  .auth-panel { display: none; animation: fadeSlide 0.28s ease; }
  .auth-panel.active { display: block; }
  @keyframes fadeSlide {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Giao diện Sảnh bên trong */
  .card {
    background: rgba(19, 27, 46, 0.94);
    border: 1px solid #243049;
    border-radius: 16px;
    padding: 18px;
    margin-bottom: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.35);
  }
  h2, h3 { margin: 0 0 12px; }
  h2 { font-size: 17px; }
  .alert { padding: 11px 14px; border-radius: 12px; margin-bottom: 12px; font-size: 14px; font-weight: 600; }
  .alert.ok { background: rgba(6, 78, 59, 0.9); color: #6ee7b7; border: 1px solid #059669; }
  .alert.err { background: rgba(127, 29, 29, 0.9); color: #fca5a5; border: 1px solid #dc2626; }
  input, select {
    width: 100%; padding: 11px 12px; margin-bottom: 10px; border-radius: 10px;
    border: 1px solid #334155; background: #0b1120; color: #f8fafc; font-size: 14px;
  }
  button {
    width: 100%; padding: 11px; border: 0; border-radius: 10px;
    font-weight: 700; font-size: 14px; cursor: pointer;
  }
  .btn-primary { background: linear-gradient(135deg, #0ea5e9, #38bdf8); color: #082f49; }
  .btn-green { background: linear-gradient(135deg, #16a34a, #4ade80); color: #052e16; }
  .btn-red { background: #ef4444; color: #fff; }
  .btn-gray { background: #334155; color: #f8fafc; }
  .topbar { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
  .pill { background: #0b1120; border: 1px solid #243049; padding: 6px 10px; border-radius: 999px; font-size: 13px; }
  .nav { display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 6px; margin-bottom: 14px; }
  .nav a {
    text-align: center; text-decoration: none; padding: 10px 6px; border-radius: 10px;
    background: #131b2e; color: #94a3b8; font-weight: 700; font-size: 13px; border: 1px solid #243049;
  }
  .nav a.active { background: linear-gradient(135deg, #0ea5e9, #6366f1); color: #fff; border-color: transparent; }
  .dice-row { display: flex; justify-content: center; gap: 12px; margin: 14px 0; }
  .die {
    width: 62px; height: 62px; border-radius: 12px; background: #f8fafc; color: #0f172a;
    font-size: 28px; font-weight: 800; display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 16px rgba(0,0,0,0.4);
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
<div class="sparkles" aria-hidden="true">
  <span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span>
</div>

<div class="wrap">
  <div class="brand-header">
    <!-- BẤM 10 LẦN VÀO TIÊU ĐỀ NÀY ĐỂ MỞ KHU ADMIN (CHỈ HIỆU LỰC VỚI TK ADMIN) -->
    <h1 id="secretTrigger">🎲 TOOL TÀI XỈU VIP ✨</h1>
    <div class="brand-sub">Hệ thống phân tích cầu & kích hoạt Key tự động 24/7</div>
  </div>

  <?php if ($canBeAdmin && !$adminUnlocked): ?>
    <form id="unlockAdminForm" method="post" style="display:none;">
      <input type="hidden" name="action" value="unlock_admin">
    </form>
  <?php endif; ?>

  <?php if ($flash): ?>
    <div class="alert <?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
  <?php endif; ?>

  <?php if (!$userData): ?>
    <!-- 1 Ô DUY NHẤT LẤP LÁNH: CHUYỂN ĐỔI GIỮA ĐĂNG NHẬP & ĐĂNG KÝ -->
    <div class="auth-shell">
      <div class="auth-box">
        <!-- PANEL ĐĂNG NHẬP -->
        <div id="panelLogin" class="auth-panel <?= $authMode === 'login' ? 'active' : '' ?>">
          <div class="auth-badge">✨ Cổng Thành Viên VIP</div>
          <h2 class="auth-title">Đăng Nhập Sảnh</h2>
          <p class="auth-desc">Truy cập ví số dư, quản lý Key và mở khóa Tool ngay.</p>

          <form method="post">
            <input type="hidden" name="action" value="login">
            <div class="field-group">
              <span class="field-icon">👤</span>
              <input class="auth-input" type="text" name="username" placeholder="Nhập tên đăng nhập" required>
            </div>
            <div class="field-group">
              <span class="field-icon">🔒</span>
              <input class="auth-input" type="password" name="password" placeholder="Nhập mật khẩu" required>
            </div>
            <button type="submit" class="btn-sparkle">🚀 ĐĂNG NHẬP NGAY</button>
          </form>
        </div>

        <!-- PANEL ĐĂNG KÝ -->
        <div id="panelRegister" class="auth-panel <?= $authMode === 'register' ? 'active' : '' ?>">
          <div class="auth-badge" style="color:#6ee7b7;border-color:rgba(52,211,153,0.4);background:rgba(16,185,129,0.15);">💎 Tạo Tài Khoản Mới</div>
          <h2 class="auth-title">Đăng Ký Thành Viên</h2>
          <p class="auth-desc">Tạo tài khoản riêng để nạp tiền và tự động mua Key 24/7.</p>

          <form method="post">
            <input type="hidden" name="action" value="register">
            <div class="field-group">
              <span class="field-icon">🪪</span>
              <input class="auth-input" type="text" name="username" placeholder="Tên tài khoản (a-z, 0-9, 3-20 ký tự)" required>
            </div>
            <div class="field-group">
              <span class="field-icon">🛡️</span>
              <input class="auth-input" type="password" name="password" placeholder="Mật khẩu (tối thiểu 4 ký tự)" required>
            </div>
            <button type="submit" class="btn-sparkle register-btn">✨ TẠO TÀI KHOẢN & VÀO SẢNH</button>
          </form>
        </div>

        <!-- THANH CHUYỂN 2 BÊN BÊN DƯỚI: 1 BÊN ĐĂNG NHẬP | 1 BÊN ĐĂNG KÝ -->
        <div class="auth-switch">
          <button type="button" id="btnShowLogin" class="switch-tab <?= $authMode === 'login' ? 'active-login' : '' ?>">🔑 Đăng Nhập</button>
          <button type="button" id="btnShowRegister" class="switch-tab <?= $authMode === 'register' ? 'active-register' : '' ?>">✨ Đăng Ký</button>
        </div>
      </div>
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

    <!-- MENU SẢNH -->
    <div class="nav">
      <a href="?tab=tool" class="<?= $tab === 'tool' ? 'active' : '' ?>">🎲 Sảnh Tool</a>
      <a href="?tab=deposit" class="<?= $tab === 'deposit' ? 'active' : '' ?>">💳 Nạp Tiền</a>
      <a href="?tab=shop" class="<?= $tab === 'shop' ? 'active' : '' ?>">🔑 Mua Key</a>
      <?php if ($adminUnlocked): ?>
        <a href="?tab=admin" class="<?= $tab === 'admin' ? 'active' : '' ?>">⚙️ Admin</a>
      <?php endif; ?>
    </div>

    <?php if ($tab === 'tool'): ?>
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
        <div class="card">
          <h2>Tạo tài khoản Admin con</h2>
          <p style="font-size:12px;color:#94a3b8;margin-top:0;">Admin con cũng đăng nhập như thường, bấm 10 lần vào tiêu đề <b>🎲 TOOL TÀI XỈU VIP ✨</b> để mở bảng duyệt tiền & cộng/trừ số dư.</p>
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
  // Chuyển đổi mượt 1 ô Đăng nhập / Đăng ký
  const btnLogin = document.getElementById('btnShowLogin');
  const btnReg   = document.getElementById('btnShowRegister');
  const pLogin   = document.getElementById('panelLogin');
  const pReg     = document.getElementById('panelRegister');

  if (btnLogin && btnReg && pLogin && pReg) {
    btnLogin.addEventListener('click', function() {
      pLogin.classList.add('active');
      pReg.classList.remove('active');
      btnLogin.classList.add('active-login');
      btnReg.classList.remove('active-register');
    });

    btnReg.addEventListener('click', function() {
      pReg.classList.add('active');
      pLogin.classList.remove('active');
      btnReg.classList.add('active-register');
      btnLogin.classList.remove('active-login');
    });
  }

  // Bấm 10 lần vào tiêu đề để mở Admin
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
