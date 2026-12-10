<?php
session_start();

// ==========================================
// CẤU HÌNH HỆ THỐNG (SỬA TẠI ĐÂY)
// ==========================================
define('DATA_DIR', __DIR__ . '/data_taixiu');
define('SUPER_ADMIN_USER', 'thanhan8787');
define('SUPER_ADMIN_PASS', 'Thanhan2905@@');
define('ADMIN_TELE_LINK', 'https://t.me/minhhoang881');
define('ADMIN_TELE_HANDLE', '@minhhoang881');

// Ảnh giao diện sạch, sắc nét (có thể thay bằng URL ảnh riêng hoặc đường dẫn file ảnh của bạn)
define('IMG_GAME_LC79', "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 240 240'><defs><linearGradient id='g1' x1='0' y1='0' x2='1' y2='1'><stop offset='0%25' stop-color='%23f59e0b'/><stop offset='55%25' stop-color='%23b45309'/><stop offset='100%25' stop-color='%23451a03'/></linearGradient></defs><circle cx='120' cy='120' r='116' fill='url(%23g1)' stroke='%23fde047' stroke-width='6'/><circle cx='120' cy='120' r='98' fill='none' stroke='%23fef08a' stroke-width='2' stroke-dasharray='8 6' opacity='0.75'/><text x='120' y='96' text-anchor='middle' font-size='44'>🎲</text><text x='120' y='148' text-anchor='middle' font-family='Arial,sans-serif' font-size='34' font-weight='900' fill='%23ffffff'>LC79</text><text x='120' y='178' text-anchor='middle' font-family='Arial,sans-serif' font-size='14' font-weight='700' fill='%23fde68a' letter-spacing='2'>VIP TOOL</text></svg>");
define('IMG_GAME_BETVIP', "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 240 240'><defs><linearGradient id='g2' x1='0' y1='0' x2='1' y2='1'><stop offset='0%25' stop-color='%23a855f7'/><stop offset='55%25' stop-color='%236d28d9'/><stop offset='100%25' stop-color='%232e1065'/></linearGradient></defs><circle cx='120' cy='120' r='116' fill='url(%23g2)' stroke='%23e879f9' stroke-width='6'/><circle cx='120' cy='120' r='98' fill='none' stroke='%23f5d0fe' stroke-width='2' stroke-dasharray='8 6' opacity='0.75'/><text x='120' y='96' text-anchor='middle' font-size='44'>👑</text><text x='120' y='148' text-anchor='middle' font-family='Arial,sans-serif' font-size='32' font-weight='900' fill='%23ffffff'>BETVIP</text><text x='120' y='178' text-anchor='middle' font-family='Arial,sans-serif' font-size='14' font-weight='700' fill='%23f5d0fe' letter-spacing='2'>ROYAL AI</text></svg>");
define('IMG_SEPAY_QR', "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 260 260'><rect width='260' height='260' rx='18' fill='%23ffffff'/><rect x='14' y='14' width='232' height='232' rx='12' fill='none' stroke='%23e2e8f0' stroke-width='3'/><rect x='30' y='30' width='56' height='56' rx='8' fill='none' stroke='%230f172a' stroke-width='9'/><rect x='46' y='46' width='24' height='24' rx='4' fill='%230f172a'/><rect x='174' y='30' width='56' height='56' rx='8' fill='none' stroke='%230f172a' stroke-width='9'/><rect x='190' y='46' width='24' height='24' rx='4' fill='%230f172a'/><rect x='30' y='174' width='56' height='56' rx='8' fill='none' stroke='%230f172a' stroke-width='9'/><rect x='46' y='190' width='24' height='24' rx='4' fill='%230f172a'/><rect x='104' y='36' width='12' height='12' fill='%230f172a'/><rect x='128' y='36' width='12' height='24' fill='%230f172a'/><rect x='150' y='48' width='12' height='12' fill='%230f172a'/><rect x='104' y='68' width='24' height='12' fill='%230f172a'/><rect x='140' y='72' width='16' height='16' fill='%230f172a'/><rect x='36' y='104' width='16' height='12' fill='%230f172a'/><rect x='64' y='104' width='12' height='24' fill='%230f172a'/><rect x='88' y='116' width='20' height='12' fill='%230f172a'/><rect x='120' y='104' width='20' height='20' fill='%230f172a'/><rect x='152' y='112' width='16' height='16' fill='%230f172a'/><rect x='180' y='104' width='12' height='24' fill='%230f172a'/><rect x='204' y='116' width='20' height='12' fill='%230f172a'/><rect x='44' y='140' width='12' height='20' fill='%230f172a'/><rect x='76' y='144' width='20' height='12' fill='%230f172a'/><rect x='108' y='140' width='16' height='16' fill='%230f172a'/><rect x='136' y='148' width='24' height='12' fill='%230f172a'/><rect x='172' y='140' width='12' height='24' fill='%230f172a'/><rect x='196' y='144' width='28' height='16' fill='%230f172a'/><rect x='104' y='176' width='20' height='12' fill='%230f172a'/><rect x='136' y='176' width='12' height='24' fill='%230f172a'/><rect x='160' y='184' width='20' height='12' fill='%230f172a'/><rect x='192' y='176' width='16' height='16' fill='%230f172a'/><rect x='214' y='196' width='12' height='28' fill='%230f172a'/><rect x='104' y='204' width='16' height='20' fill='%230f172a'/><rect x='156' y='208' width='28' height='16' fill='%230f172a'/><rect x='104' y='104' width='52' height='52' rx='10' fill='%231e1b4b' stroke='%23f59e0b' stroke-width='3'/><text x='130' y='136' text-anchor='middle' font-family='Arial,sans-serif' font-size='15' font-weight='900' fill='%23fde047'>MB QR</text></svg>");

$BANK_INFO = [
    'bank_id'      => 'MB',               // Ngân hàng MB (Quân đội)
    'account_no'   => '8883862905',       // Số TK thật theo mã QR
    'account_display'=> '888*****905',     // Số TK hiển thị rút gọn
    'account_name' => 'NGUYEN VAN A',     // Tên chủ tài khoản (không dấu)
    'prefix'       => 'NAPTX'            // Tiền tố lưu sổ sách nội bộ
];

function gen_rand_note_10() {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $out = '';
    $max = strlen($chars) - 1;
    for ($i = 0; $i < 10; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}

$KEY_PACKAGES = [
    '1d'  => ['name' => 'Gói Key 1 Ngày',    'price' => 35000,  'seconds' => 86400],
    '3d'  => ['name' => 'Gói Key 3 Ngày',    'price' => 75000,  'seconds' => 86400 * 3],
    '7d'  => ['name' => 'Gói Key 7 Ngày',    'price' => 150000, 'seconds' => 86400 * 7],
    '30d' => ['name' => 'Gói Key 1 Tháng',   'price' => 299000, 'seconds' => 86400 * 30],
    'lt'  => ['name' => 'Gói Key Vĩnh Viễn', 'price' => 499000, 'seconds' => 86400 * 3650],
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
        'phone'        => '0900000000',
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

function redirect_with($msg, $type = 'ok', $tab = null, $authMode = null, $game = null) {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    $params = [];
    if ($tab) $params['tab'] = $tab;
    if ($authMode) $params['auth'] = $authMode;
    if ($game) $params['game'] = $game;
    $query = $params ? '?' . http_build_query($params) : '';
    header('Location: ' . $_SERVER['PHP_SELF'] . $query);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Đăng ký (Tên đăng nhập, Mk, Nhập lại mk, Sdt)
    if ($action === 'register') {
        $rawU  = trim($_POST['username'] ?? '');
        $u     = strtolower($rawU);
        $p     = trim($_POST['password'] ?? '');
        $p2    = trim($_POST['password_confirm'] ?? '');
        $phone = preg_replace('/\D+/', '', trim($_POST['phone'] ?? ''));

        if (!preg_match('/^[a-z0-9_]{3,20}$/', $u)) {
            redirect_with('Tên đăng nhập chỉ gồm chữ cái, số, gạch dưới (3-20 ký tự).', 'err', null, 'register');
        }
        if (strlen($p) < 4) {
            redirect_with('Mật khẩu tối thiểu 4 ký tự.', 'err', null, 'register');
        }
        if ($p !== $p2) {
            redirect_with('Mật khẩu nhập lại không khớp!', 'err', null, 'register');
        }
        if (!preg_match('/^0\d{8,11}$/', $phone)) {
            redirect_with('Số điện thoại không hợp lệ (bắt đầu bằng 0, 9-12 số).', 'err', null, 'register');
        }
        $users = db_read('users');
        if (isset($users[$u])) {
            redirect_with('Tài khoản đã tồn tại.', 'err', null, 'register');
        }

        $users[$u] = [
            'display_name' => $rawU,
            'phone'        => $phone,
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
        redirect_with('Đăng ký thành công! Chào mừng ' . $rawU, 'ok', 'tool');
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
        redirect_with('Đăng nhập thành công! Chào mừng vào Sảnh VIP.', 'ok', 'tool');
    }

    // 3. Đăng xuất
    if ($action === 'logout') {
        unset($_SESSION['user'], $_SESSION['admin_unlocked'], $_SESSION['unlocked_games']);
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
    $hasValidKey = ((int)$users[$currentUser]['key_expire'] > time());

    // 4. Mở khóa khu Admin bí mật (sau khi bấm 10 lần vào tiêu đề/logo)
    if ($action === 'unlock_admin') {
        if ($canBeAdmin) {
            $_SESSION['admin_unlocked'] = true;
            redirect_with('Đã mở khóa quyền kiểm duyệt Admin!', 'ok', 'admin');
        }
        redirect_with('Không có quyền truy cập.', 'err');
    }

    // 5. Nhập Key khi bấm vào 1 trong 2 game (LC79 hoặc BETVIP)
    if ($action === 'verify_game_key') {
        $gameCode = ($_POST['game'] ?? 'lc79') === 'betvip' ? 'betvip' : 'lc79';
        $inputKey = strtoupper(trim($_POST['key_code'] ?? ''));
        $savedKey = strtoupper(trim($users[$currentUser]['active_key'] ?? ''));

        if (!$hasValidKey || $savedKey === '') {
            redirect_with('Tài khoản chưa có Key hoặc Key đã hết hạn! Vui lòng vào Mua Key.', 'err', 'shop', null, $gameCode);
        }
        if ($inputKey !== $savedKey) {
            redirect_with('Mã Key không đúng với Key đang kích hoạt của tài khoản!', 'err', 'tool', null, $gameCode);
        }

        $_SESSION['unlocked_games'][$gameCode] = true;
        redirect_with('Nhập Key hợp lệ! Đã mở khóa Tool ' . strtoupper($gameCode) . '.', 'ok', 'tool', null, $gameCode);
    }

    // 6. Tạo lệnh nạp tiền (kèm số tiền & nội dung CK)
    if ($action === 'create_deposit') {
        $amount = (int)($_POST['amount'] ?? 0);
        if ($amount < 10000) {
            redirect_with('Số tiền nạp tối thiểu 10.000đ.', 'err', 'deposit');
        }
        $deposits = db_read('deposits');
        $id = 'DEP' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
        $randNote = strtoupper(trim($_POST['note_10'] ?? ''));
        if (!preg_match('/^[A-Z0-9]{10}$/', $randNote)) {
            $randNote = gen_rand_note_10();
        }
        array_unshift($deposits, [
            'id'         => $id,
            'username'   => $currentUser,
            'amount'     => $amount,
            'content'    => $randNote,
            'status'     => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        db_write('deposits', $deposits);
        redirect_with('Đã tạo phiếu nạp ' . $id . ' (' . number_format($amount) . 'đ). Vui lòng chuyển khoản đúng nội dung!', 'ok', 'deposit');
    }

    // 7. Mua Key bằng số dư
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
        $_SESSION['unlocked_games'] = ['lc79' => false, 'betvip' => false];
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

        redirect_with('Mua thành công! Mã Key của bạn: ' . $newKey . ' (Dùng mã này để nhập khi bấm vào LC79 hoặc BETVIP)', 'ok', 'tool');
    }

    // 8. Chạy Tool Tài Xỉu cho từng Game (LC79 / BETVIP)
    if ($action === 'roll_tool') {
        $gameCode = ($_POST['game'] ?? 'lc79') === 'betvip' ? 'betvip' : 'lc79';
        if (!$hasValidKey || empty($_SESSION['unlocked_games'][$gameCode])) {
            redirect_with('Vui lòng nhập Key hợp lệ trước khi chạy Tool ' . strtoupper($gameCode) . '!', 'err', 'tool', null, $gameCode);
        }

        $sub = $_POST['sub_action'] ?? 'roll';
        if ($sub === 'reset' && $canBeAdmin && !empty($_SESSION['admin_unlocked'])) {
            $history = array_values(array_filter($history, fn($item) => ($item['game'] ?? 'lc79') !== $gameCode));
            db_write('history', $history);
            redirect_with('Đã xóa lịch sử cầu ' . strtoupper($gameCode) . '.', 'ok', 'tool', null, $gameCode);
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

        array_unshift($history, [
            'game'   => $gameCode,
            'dice'   => [$d1, $d2, $d3],
            'sum'    => $sum,
            'result' => $res,
            'code'   => $code,
            'by'     => $currentUser,
            'time'   => date('H:i:s'),
        ]);
        $history = array_slice($history, 0, 80);
        db_write('history', $history);
        redirect_with('[' . strtoupper($gameCode) . '] Phiên mới: ' . $res . ' (' . $sum . ' điểm)', 'ok', 'tool', null, $gameCode);
    }

    // 9. Hành động của Admin (Super Admin & Sub Admin đã mở khóa)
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
                    'phone'        => '0900000001',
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
$selectedGame  = (isset($_GET['game']) && in_array($_GET['game'], ['lc79', 'betvip'], true)) ? $_GET['game'] : '';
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
<title>Sảnh Tool Tài Xỉu VIP</title>
<style>
  * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
  body {
    margin: 0;
    min-height: 100vh;
    background:
      radial-gradient(circle at 15% 12%, rgba(251, 191, 36, 0.16), transparent 40%),
      radial-gradient(circle at 86% 18%, rgba(192, 132, 252, 0.18), transparent 44%),
      radial-gradient(circle at 50% 92%, rgba(56, 189, 248, 0.14), transparent 46%),
      #060812;
    color: #f8fafc;
    padding: 16px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow-x: hidden;
  }

  /* Quầng sáng hoàng gia & hạt sao lấp lánh hoạt hình */
  .aurora-bg {
    position: fixed;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    z-index: 0;
  }
  .orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.38;
    animation: orbFloat 11s infinite ease-in-out alternate;
  }
  .orb-1 { width: 240px; height: 240px; top: -55px; left: -55px; background: radial-gradient(circle, #f59e0b, #a855f7); }
  .orb-2 { width: 260px; height: 260px; top: 16%; right: -70px; background: radial-gradient(circle, #c084fc, #38bdf8); animation-delay: -3.5s; }
  .orb-3 { width: 220px; height: 220px; bottom: -60px; left: 22%; background: radial-gradient(circle, #fde047, #10b981); animation-delay: -7s; }
  @keyframes orbFloat {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(22px, -24px) scale(1.1); }
    100% { transform: translate(-18px, 16px) scale(0.95); }
  }

  .sparkles span {
    position: absolute;
    width: 4px; height: 4px; border-radius: 50%;
    background: #fff;
    box-shadow: 0 0 8px 2px rgba(253, 224, 71, 0.92), 0 0 16px 4px rgba(192, 132, 252, 0.7);
    animation: twinkle 3.1s infinite ease-in-out;
  }
  .sparkles span:nth-child(1)  { top: 9%;  left: 16%; animation-delay: 0s; }
  .sparkles span:nth-child(2)  { top: 19%; left: 84%; animation-delay: 0.5s; }
  .sparkles span:nth-child(3)  { top: 36%; left: 10%; animation-delay: 1.1s; }
  .sparkles span:nth-child(4)  { top: 12%; left: 56%; animation-delay: 1.7s; }
  .sparkles span:nth-child(5)  { top: 66%; left: 89%; animation-delay: 0.8s; }
  .sparkles span:nth-child(6)  { top: 78%; left: 18%; animation-delay: 2.0s; }
  .sparkles span:nth-child(7)  { top: 49%; left: 93%; animation-delay: 1.4s; }
  .sparkles span:nth-child(8)  { top: 87%; left: 62%; animation-delay: 0.2s; }
  .sparkles span:nth-child(9)  { top: 28%; left: 30%; animation-delay: 2.4s; }
  .sparkles span:nth-child(10) { top: 61%; left: 7%;  animation-delay: 1.0s; }
  .sparkles span:nth-child(11) { top: 44%; left: 76%; animation-delay: 1.9s; }
  .sparkles span:nth-child(12) { top: 83%; left: 38%; animation-delay: 0.7s; }
  @keyframes twinkle {
    0%, 100% { opacity: 0.15; transform: scale(0.65) rotate(0deg); }
    50%      { opacity: 1;    transform: scale(1.7)  rotate(45deg); }
  }

  .floating-icons { position: fixed; inset: 0; pointer-events: none; overflow: hidden; z-index: 0; }
  .float-item { position: absolute; opacity: 0.28; filter: drop-shadow(0 0 12px rgba(250, 204, 21, 0.5)); animation: itemDrift 7.5s infinite ease-in-out; }
  .f-1 { top: 13%; left: 8%;  font-size: 22px; animation-delay: 0s; }
  .f-2 { top: 24%; right: 8%; font-size: 20px; animation-delay: -2s; }
  .f-3 { bottom: 18%; left: 9%; font-size: 19px; animation-delay: -4s; }
  .f-4 { bottom: 14%; right: 9%; font-size: 24px; animation-delay: -6s; }
  @keyframes itemDrift {
    0%, 100% { transform: translateY(0px) rotate(-8deg) scale(1); }
    50%      { transform: translateY(-15px) rotate(10deg) scale(1.1); }
  }

  .wrap { width: 100%; max-width: 500px; position: relative; z-index: 1; }

  .brand-header { text-align: center; margin-bottom: 16px; }
  .live-pill {
    display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 999px;
    font-size: 11px; font-weight: 800; letter-spacing: 0.8px;
    background: linear-gradient(180deg, rgba(250, 204, 21, 0.22), rgba(180, 83, 9, 0.16));
    border: 1px solid rgba(253, 224, 71, 0.45); color: #fef08a; margin-bottom: 8px;
    box-shadow: 0 3px 0 #78350f, 0 8px 20px rgba(250, 204, 21, 0.25);
  }
  .pulse-dot {
    width: 7px; height: 7px; border-radius: 50%; background: #4ade80;
    box-shadow: 0 0 10px #4ade80; animation: pulseDot 1.6s infinite;
  }
  @keyframes pulseDot {
    0%, 100% { transform: scale(0.9); opacity: 0.7; }
    50%      { transform: scale(1.35); opacity: 1; }
  }

  h1 {
    margin: 0; font-size: 24px; font-weight: 900; letter-spacing: 1.2px; text-transform: uppercase;
    background: linear-gradient(90deg, #fef08a, #f59e0b, #e879f9, #38bdf8, #fef08a);
    background-size: 260% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    animation: shineText 4.5s linear infinite;
    filter: drop-shadow(0 2px 0 rgba(0, 0, 0, 0.95)) drop-shadow(0 5px 14px rgba(245, 158, 11, 0.45));
    user-select: none; cursor: pointer;
  }
  .brand-sub {
    font-size: 12.5px; font-weight: 600; color: #e2e8f0; margin-top: 6px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.95);
  }
  @keyframes shineText { to { background-position: 260% center; } }

  /* Khung Auth 1 ô duy nhất viền sáng hoàng gia */
  .auth-shell {
    position: relative; border-radius: 24px; padding: 2.5px;
    background: linear-gradient(135deg, #fde047, #c084fc, #38bdf8, #f59e0b, #fde047);
    background-size: 320% 320%; animation: borderGlow 6s ease infinite;
    box-shadow: 0 24px 55px rgba(0, 0, 0, 0.78), 0 0 36px rgba(250, 204, 21, 0.24), 0 0 54px rgba(192, 132, 252, 0.2);
  }
  @keyframes borderGlow {
    0%   { background-position: 0% 50%; }
    50%  { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .auth-box {
    background: linear-gradient(180deg, rgba(22, 27, 51, 0.97) 0%, rgba(10, 13, 27, 0.99) 100%);
    backdrop-filter: blur(18px); border-radius: 21.5px; padding: 24px 20px 18px;
    position: relative; overflow: hidden; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
  }
  .auth-badge {
    display: inline-flex; align-items: center; gap: 6px; padding: 5px 13px; border-radius: 999px;
    font-size: 11px; font-weight: 800; letter-spacing: 0.7px; text-transform: uppercase;
    background: linear-gradient(180deg, rgba(250, 204, 21, 0.2), rgba(146, 64, 14, 0.22));
    border: 1px solid rgba(253, 224, 71, 0.42); color: #fde68a;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9); box-shadow: 0 2px 0 rgba(0, 0, 0, 0.7); margin-bottom: 10px;
  }
  .auth-title {
    font-size: 22px; font-weight: 900; margin: 0 0 5px; letter-spacing: 0.3px;
    background: linear-gradient(180deg, #ffffff 0%, #fde68a 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.9));
  }
  .auth-desc { font-size: 13px; color: #cbd5e1; margin: 0 0 16px; text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9); }

  .field-group { position: relative; margin-bottom: 12px; }
  .field-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; pointer-events: none; }
  .auth-input {
    width: 100%; padding: 12.5px 14px 12.5px 40px; margin: 0; border-radius: 12px;
    border: 1px solid rgba(253, 224, 71, 0.22);
    background: linear-gradient(180deg, rgba(6, 9, 20, 0.92), rgba(13, 18, 36, 0.92));
    color: #f8fafc; font-size: 14px; font-weight: 500;
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.65), 0 1px 0 rgba(255, 255, 255, 0.06);
    transition: all 0.22s ease;
  }
  .auth-input::placeholder { color: #94a3b8; }
  .auth-input:focus {
    outline: none; border-color: #facc15;
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.65), 0 0 0 3px rgba(250, 204, 21, 0.22), 0 0 18px rgba(250, 204, 21, 0.25);
  }

  .btn-luxury {
    position: relative; overflow: hidden; width: 100%; padding: 13.5px 16px; margin-top: 6px;
    border: 1px solid rgba(255, 255, 255, 0.35); border-radius: 13px;
    font-weight: 900; font-size: 14.5px; letter-spacing: 0.8px; text-transform: uppercase; cursor: pointer;
    color: #1c1102; text-shadow: 0 1px 0 rgba(255, 255, 255, 0.55);
    background: linear-gradient(180deg, #fef08a 0%, #f59e0b 55%, #d97706 100%);
    box-shadow: 0 5px 0 #78350f, 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.75);
    transition: transform 0.14s ease, box-shadow 0.14s ease, filter 0.2s ease;
  }
  .btn-luxury.register-btn {
    color: #041e14; text-shadow: 0 1px 0 rgba(255, 255, 255, 0.5);
    background: linear-gradient(180deg, #6ee7b7 0%, #10b981 55%, #059669 100%);
    box-shadow: 0 5px 0 #064e3b, 0 12px 26px rgba(16, 185, 129, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.75);
  }
  .btn-luxury:hover { filter: brightness(1.06); transform: translateY(-1px); }
  .btn-luxury:active { transform: translateY(4px); }
  .btn-luxury::after {
    content: ""; position: absolute; top: 0; left: -130%; width: 65%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.65), transparent);
    transform: skewX(-24deg); animation: btnSweep 3.4s infinite;
  }
  @keyframes btnSweep { 0% { left: -130%; } 45% { left: 160%; } 100% { left: 160%; } }

  .auth-switch {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 16px; padding: 6px;
    background: linear-gradient(180deg, rgba(5, 8, 18, 0.95), rgba(14, 19, 38, 0.95));
    border: 1px solid rgba(253, 224, 71, 0.24); border-radius: 15px;
    box-shadow: inset 0 2px 7px rgba(0, 0, 0, 0.75);
  }
  .switch-tab {
    border: 1px solid rgba(255, 255, 255, 0.08); padding: 10.5px 8px; border-radius: 11px;
    font-size: 13px; font-weight: 800; letter-spacing: 0.4px; cursor: pointer;
    background: linear-gradient(180deg, #1e293b, #0f172a); color: #cbd5e1;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.9);
    box-shadow: 0 3px 0 #020617, inset 0 1px 0 rgba(255, 255, 255, 0.12);
    transition: all 0.2s ease;
  }
  .switch-tab.active-login {
    background: linear-gradient(180deg, #fde047 0%, #eab308 65%, #ca8a04 100%);
    color: #1e1302; border-color: rgba(255, 255, 255, 0.45);
    box-shadow: 0 4px 0 #713f12, 0 8px 18px rgba(234, 179, 8, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.75);
  }
  .switch-tab.active-register {
    background: linear-gradient(180deg, #e879f9 0%, #a855f7 65%, #7e22ce 100%);
    color: #ffffff; border-color: rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 0 #4c1d95, 0 8px 18px rgba(168, 85, 247, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.65);
  }

  .forgot-footer { margin-top: 13px; padding-top: 12px; border-top: 1px solid rgba(253, 224, 71, 0.18); text-align: center; }
  .forgot-btn-text {
    display: inline-block; background: none; border: 0; padding: 4px 8px; width: auto;
    font-size: 13.5px; font-weight: 800; letter-spacing: 0.4px; cursor: pointer;
    background-image: linear-gradient(90deg, #fef08a, #f59e0b, #e879f9);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.95));
  }
  .tele-notice {
    display: none; margin-top: 8px; padding: 10px 12px; border-radius: 12px;
    background: linear-gradient(180deg, rgba(30, 27, 75, 0.92), rgba(15, 23, 42, 0.96));
    border: 1px solid rgba(250, 204, 21, 0.4);
    box-shadow: 0 4px 0 rgba(0, 0, 0, 0.7), 0 8px 20px rgba(0, 0, 0, 0.5);
    font-size: 13px; font-weight: 700; color: #f8fafc;
  }
  .tele-notice.show { display: block; }
  .tele-notice a { color: #fde047; text-decoration: underline; font-weight: 900; }

  .auth-panel { display: none; animation: fadeSlide 0.28s ease; }
  .auth-panel.active { display: block; }
  @keyframes fadeSlide { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

  /* SẢNH BÊN TRONG NỔI BẬT QUÝ PHÁI */
  .lobby-banner {
    background: linear-gradient(135deg, rgba(250, 204, 21, 0.16), rgba(168, 85, 247, 0.16), rgba(15, 23, 42, 0.96));
    border: 1px solid rgba(253, 224, 71, 0.35);
    border-radius: 18px; padding: 14px 16px; margin-bottom: 12px;
    box-shadow: 0 6px 0 rgba(0, 0, 0, 0.65), 0 14px 30px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.15);
  }
  .card {
    background: linear-gradient(180deg, rgba(21, 28, 50, 0.96), rgba(11, 16, 31, 0.98));
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 18px; padding: 18px; margin-bottom: 14px;
    box-shadow: 0 5px 0 rgba(2, 6, 23, 0.8), 0 14px 32px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
  }
  h2, h3 {
    margin: 0 0 12px; font-weight: 900; letter-spacing: 0.3px;
    background: linear-gradient(180deg, #ffffff 0%, #fde68a 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.9));
  }
  h2 { font-size: 18px; }
  h3 { font-size: 15px; }

  .alert {
    padding: 11px 14px; border-radius: 13px; margin-bottom: 12px; font-size: 13.5px; font-weight: 700;
    box-shadow: 0 4px 0 rgba(0, 0, 0, 0.6);
  }
  .alert.ok { background: rgba(6, 78, 59, 0.94); color: #6ee7b7; border: 1px solid #10b981; }
  .alert.err { background: rgba(127, 29, 29, 0.94); color: #fca5a5; border: 1px solid #ef4444; }

  input, select {
    width: 100%; padding: 11.5px 13px; margin-bottom: 10px; border-radius: 12px;
    border: 1px solid rgba(253, 224, 71, 0.22);
    background: linear-gradient(180deg, #070b17, #0e1529);
    color: #f8fafc; font-size: 14px;
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.65);
  }
  button {
    width: 100%; padding: 11.5px 14px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 12px;
    font-weight: 800; font-size: 14px; cursor: pointer; transition: transform 0.12s ease, filter 0.15s ease;
  }
  button:hover { filter: brightness(1.06); }
  button:active { transform: translateY(3px); }

  .btn-primary {
    background: linear-gradient(180deg, #7dd3fc, #0284c7); color: #041926;
    box-shadow: 0 4px 0 #0c4a6e, 0 8px 18px rgba(2, 132, 199, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.65);
  }
  .btn-green {
    background: linear-gradient(180deg, #6ee7b7, #10b981); color: #042216;
    box-shadow: 0 4px 0 #064e3b, 0 8px 18px rgba(16, 185, 129, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.65);
  }
  .btn-gold {
    background: linear-gradient(180deg, #fef08a, #f59e0b); color: #1f1302;
    box-shadow: 0 4px 0 #78350f, 0 8px 18px rgba(245, 158, 11, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.75);
  }
  .btn-red {
    background: linear-gradient(180deg, #f87171, #dc2626); color: #fff;
    box-shadow: 0 4px 0 #7f1d1d;
  }
  .btn-gray {
    background: linear-gradient(180deg, #475569, #1e293b); color: #f8fafc;
    box-shadow: 0 3px 0 #020617, inset 0 1px 0 rgba(255, 255, 255, 0.2);
  }

  .topbar { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
  .pill {
    background: linear-gradient(180deg, #0f172a, #070b17);
    border: 1px solid rgba(253, 224, 71, 0.25); padding: 6px 12px; border-radius: 999px; font-size: 13px;
    box-shadow: 0 2px 0 rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.08);
  }

  .nav { display: grid; grid-template-columns: repeat(auto-fit, minmax(92px, 1fr)); gap: 8px; margin-bottom: 14px; }
  .nav a {
    text-align: center; text-decoration: none; padding: 11px 6px; border-radius: 12px;
    background: linear-gradient(180deg, #1e293b, #0f172a); color: #cbd5e1;
    font-weight: 800; font-size: 13px; border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 3px 0 #020617, inset 0 1px 0 rgba(255, 255, 255, 0.12);
    transition: all 0.15s ease;
  }
  .nav a.active {
    background: linear-gradient(180deg, #fde047, #eab308); color: #1e1302;
    border-color: rgba(255, 255, 255, 0.5);
    box-shadow: 0 4px 0 #713f12, 0 8px 18px rgba(234, 179, 8, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.75);
  }

  /* 2 Ô CHỌN GAME: LC79 & BETVIP */
  .game-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 8px;
  }
  .game-card {
    display: block; text-decoration: none; color: #f8fafc; text-align: center;
    padding: 14px 10px; border-radius: 16px;
    background: linear-gradient(180deg, rgba(30, 41, 69, 0.95), rgba(10, 15, 29, 0.98));
    border: 1.5px solid rgba(253, 224, 71, 0.32);
    box-shadow: 0 5px 0 #020617, 0 12px 24px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.14);
    transition: transform 0.16s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .game-card:hover {
    transform: translateY(-3px); border-color: #fde047;
    box-shadow: 0 7px 0 #020617, 0 16px 28px rgba(250, 204, 21, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.25);
  }
  .game-card.selected {
    border-color: #4ade80;
    box-shadow: 0 5px 0 #064e3b, 0 0 24px rgba(74, 222, 128, 0.28);
  }
  .game-thumb {
    width: 116px; height: 116px; object-fit: cover; border-radius: 50%; background: #0f172a;
    margin: 0 auto 10px; display: block;
    border: 2.5px solid #facc15;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.65), 0 0 16px rgba(250, 204, 21, 0.35);
  }
  .game-name {
    font-size: 16px; font-weight: 900; letter-spacing: 0.6px;
    background: linear-gradient(180deg, #ffffff, #fde047);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .game-tag {
    display: inline-block; margin-top: 6px; padding: 3px 10px; border-radius: 999px;
    font-size: 11px; font-weight: 800; background: rgba(250, 204, 21, 0.16); color: #fef08a;
    border: 1px solid rgba(250, 204, 21, 0.35);
  }

  .dice-row { display: flex; justify-content: center; gap: 12px; margin: 14px 0; }
  .die {
    width: 62px; height: 62px; border-radius: 14px;
    background: linear-gradient(180deg, #ffffff, #e2e8f0); color: #0f172a;
    font-size: 28px; font-weight: 900; display: flex; align-items: center; justify-content: center;
    box-shadow: 0 5px 0 #94a3b8, 0 10px 20px rgba(0,0,0,0.45);
  }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; }
  .T { background: #dc2626; color: #fff; }
  .X { background: #2563eb; color: #fff; }
  .B { background: #d97706; color: #fff; }
  .row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 0; border-bottom: 1px solid rgba(148, 163, 184, 0.14); font-size: 13px; gap: 8px;
  }
  .row:last-child { border-bottom: 0; }

  .qr-box {
    text-align: center; background: #fff; color: #0f172a; padding: 14px; border-radius: 16px;
    margin: 10px 0 14px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.45);
  }
  .qr-box img { max-width: 220px; width: 100%; height: auto; border-radius: 12px; border: 2px solid #e2e8f0; display: block; margin: 0 auto; }
  .qr-summary {
    margin-top: 10px; background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 12px;
    padding: 10px 12px; font-size: 13.5px; text-align: left; line-height: 1.55;
  }

  .pkg {
    border: 1px solid rgba(253, 224, 71, 0.24);
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.96), rgba(8, 13, 26, 0.98));
    border-radius: 14px; padding: 12px 14px; margin-bottom: 10px;
    display: flex; justify-content: space-between; align-items: center; gap: 10px;
    box-shadow: 0 3px 0 #020617;
  }
  .pkg button { width: auto; padding: 9px 15px; white-space: nowrap; }
  small { color: #94a3b8; }
</style>
</head>
<body>
<div class="aurora-bg" aria-hidden="true">
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>
</div>

<div class="sparkles" aria-hidden="true">
  <span></span><span></span><span></span><span></span><span></span><span></span>
  <span></span><span></span><span></span><span></span><span></span><span></span>
</div>

<div class="floating-icons" aria-hidden="true">
  <div class="float-item f-1">🎲</div>
  <div class="float-item f-2">👑</div>
  <div class="float-item f-3">💎</div>
  <div class="float-item f-4">✨</div>
</div>

<div class="wrap">
  <div class="brand-header">
    <div class="live-pill"><span class="pulse-dot"></span> ROYAL VIP 24/7</div>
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
    <!-- 1 Ô DUY NHẤT SANG TRỌNG: ĐĂNG NHẬP | ĐĂNG KÝ | QUÊN MẬT KHẨU -->
    <div class="auth-shell">
      <div class="auth-box">
        <!-- PANEL ĐĂNG NHẬP -->
        <div id="panelLogin" class="auth-panel <?= $authMode === 'login' ? 'active' : '' ?>">
          <div class="auth-badge">👑 Cổng Thành Viên VIP</div>
          <h2 class="auth-title">Đăng Nhập Sảnh</h2>
          <p class="auth-desc">Vào sảnh chọn game LC79 / BETVIP, nạp tiền & mua Key.</p>

          <form method="post">
            <input type="hidden" name="action" value="login">
            <div class="field-group">
              <span class="field-icon">👤</span>
              <input class="auth-input" type="text" name="username" placeholder="Tên đăng nhập" required>
            </div>
            <div class="field-group">
              <span class="field-icon">🔒</span>
              <input class="auth-input" type="password" name="password" placeholder="Mật khẩu" required>
            </div>
            <button type="submit" class="btn-luxury">👑 ĐĂNG NHẬP NGAY</button>
          </form>
        </div>

        <!-- PANEL ĐĂNG KÝ (TÊN ĐĂNG NHẬP, MK, NHẬP LẠI MK, SDT) -->
        <div id="panelRegister" class="auth-panel <?= $authMode === 'register' ? 'active' : '' ?>">
          <div class="auth-badge">💎 Tạo Tài Khoản VIP</div>
          <h2 class="auth-title">Đăng Ký Thành Viên</h2>
          <p class="auth-desc">Nhập đủ thông tin để tạo tài khoản riêng & vào sảnh.</p>

          <form method="post">
            <input type="hidden" name="action" value="register">
            <div class="field-group">
              <span class="field-icon">🪪</span>
              <input class="auth-input" type="text" name="username" placeholder="Tên đăng nhập" required>
            </div>
            <div class="field-group">
              <span class="field-icon">🔐</span>
              <input class="auth-input" type="password" name="password" placeholder="Mật khẩu (tối thiểu 4 ký tự)" required>
            </div>
            <div class="field-group">
              <span class="field-icon">✅</span>
              <input class="auth-input" type="password" name="password_confirm" placeholder="Nhập lại mật khẩu" required>
            </div>
            <div class="field-group">
              <span class="field-icon">📱</span>
              <input class="auth-input" type="tel" name="phone" placeholder="Số điện thoại (VD: 0912345678)" required>
            </div>
            <button type="submit" class="btn-luxury register-btn">✨ TẠO TÀI KHOẢN NGAY</button>
          </form>
        </div>

        <!-- THANH CHUYỂN 2 BÊN: 1 BÊN ĐĂNG NHẬP | 1 BÊN ĐĂNG KÝ -->
        <div class="auth-switch">
          <button type="button" id="btnShowLogin" class="switch-tab <?= $authMode === 'login' ? 'active-login' : '' ?>">🔑 Đăng Nhập</button>
          <button type="button" id="btnShowRegister" class="switch-tab <?= $authMode === 'register' ? 'active-register' : '' ?>">✨ Đăng Ký</button>
        </div>

        <!-- PHẦN QUÊN MẬT KHẨU Ở CUỐI CÙNG -->
        <div class="forgot-footer">
          <button type="button" id="btnForgotMsg" class="forgot-btn-text">Quên mật khẩu</button>
          <div id="teleNotice" class="tele-notice">
            Vui lòng liên hệ Admin Tele <a href="<?= htmlspecialchars(ADMIN_TELE_LINK) ?>" target="_blank" rel="noopener"><?= htmlspecialchars(ADMIN_TELE_HANDLE) ?></a> để được hỗ trợ cấp lại mật khẩu.
          </div>
        </div>
      </div>
    </div>

  <?php else: ?>
    <!-- SẢNH CHÍNH NỔI BẬT QUÝ PHÁI -->
    <div class="lobby-banner">
      <div class="topbar">
        <div>
          <div class="pill">👑 <b><?= htmlspecialchars($userData['display_name'] ?? $currentUser) ?></b></div>
        </div>
        <div>
          <div class="pill">💰 Số dư: <b style="color:#4ade80;"><?= number_format($userData['balance']) ?>đ</b></div>
        </div>
        <form method="post" style="margin:0;">
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="btn-gray" style="padding:6px 12px;font-size:12px;">Thoát</button>
        </form>
      </div>

      <div style="margin-top:10px;font-size:12.5px;color:#e2e8f0;">
        <?php if ($hasValidKey): ?>
          🔑 Key hiện tại: <b style="color:#fde047;"><?= htmlspecialchars($userData['active_key']) ?></b> · Hạn: <b><?= date('H:i d/m/Y', (int)$userData['key_expire']) ?></b>
        <?php else: ?>
          💡 Vào <b>Sảnh Tool</b> chọn <b>LC79</b> hoặc <b>BETVIP</b> — khi bấm vào game mới cần nhập Key.
        <?php endif; ?>
      </div>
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
      <!-- BƯỚC 1: LUÔN HIỆN 2 Ô CHỌN GAME LC79 & BETVIP (KHÔNG BẮT NHẬP KEY KHI MỚI VÀO SẢNH TOOL) -->
      <div class="card">
        <h2>Chọn Game Trong Sảnh Tool</h2>
        <p style="font-size:13px;color:#cbd5e1;margin-top:0;">Bấm vào game <b>LC79</b> hoặc <b>BETVIP</b> bên dưới để mở ô nhập Key và vào Tool.</p>

        <div class="game-grid">
          <a href="?tab=tool&game=lc79" class="game-card <?= $selectedGame === 'lc79' ? 'selected' : '' ?>">
            <img class="game-thumb" src="<?= htmlspecialchars(IMG_GAME_LC79) ?>" alt="Game LC79">
            <div class="game-name">GAME LC79</div>
            <span class="game-tag">Phân tích cầu LC79</span>
          </a>

          <a href="?tab=tool&game=betvip" class="game-card <?= $selectedGame === 'betvip' ? 'selected' : '' ?>">
            <img class="game-thumb" src="<?= htmlspecialchars(IMG_GAME_BETVIP) ?>" alt="Game BETVIP">
            <div class="game-name">GAME BETVIP</div>
            <span class="game-tag">Phân tích cầu BETVIP</span>
          </a>
        </div>
      </div>

      <!-- BƯỚC 2: CHỈ KHI BẤM VÀO LC79 HOẶC BETVIP MỚI HIỆN Ô NHẬP KEY -->
      <?php if ($selectedGame !== ''): ?>
        <?php
          $gameLabel = strtoupper($selectedGame);
          $gameImg = $selectedGame === 'betvip' ? IMG_GAME_BETVIP : IMG_GAME_LC79;
          $gameUnlocked = $hasValidKey && !empty($_SESSION['unlocked_games'][$selectedGame]);
        ?>
        <div class="card">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <img src="<?= htmlspecialchars($gameImg) ?>" alt="<?= htmlspecialchars($gameLabel) ?>" style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid #facc15;background:#0f172a;">
            <div>
              <h2 style="margin:0;">Tool <?= htmlspecialchars($gameLabel) ?></h2>
              <small><?= $gameUnlocked ? 'Key đã xác thực — Sẵn sàng sử dụng' : 'Vui lòng nhập Key để mở khóa Tool ' . htmlspecialchars($gameLabel) ?></small>
            </div>
          </div>

          <?php if (!$gameUnlocked): ?>
            <form method="post">
              <input type="hidden" name="action" value="verify_game_key">
              <input type="hidden" name="game" value="<?= htmlspecialchars($selectedGame) ?>">
              <input type="text" name="key_code" placeholder="Nhập mã Key (VD: TX-XXXXXX-XXXXXX)" required>
              <button type="submit" class="btn-gold">🔓 Xác Nhận Key & Mở Tool <?= htmlspecialchars($gameLabel) ?></button>
            </form>
            <?php if (!$hasValidKey): ?>
              <div style="margin-top:10px;text-align:center;">
                <a href="?tab=shop" style="color:#fde047;font-size:13px;font-weight:700;">Chưa có Key? Bấm vào đây để Mua Key ngay</a>
              </div>
            <?php endif; ?>
          <?php else: ?>
            <?php
              $gameHistory = array_values(array_filter($history, fn($h) => ($h['game'] ?? 'lc79') === $selectedGame));
              $latest = $gameHistory[0] ?? null;
            ?>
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
                <small>Bấm nút bên dưới để lấy kết quả phiên <?= htmlspecialchars($gameLabel) ?></small>
              <?php endif; ?>
            </div>

            <form method="post" style="display:flex;gap:8px;">
              <input type="hidden" name="action" value="roll_tool">
              <input type="hidden" name="game" value="<?= htmlspecialchars($selectedGame) ?>">
              <button type="submit" name="sub_action" value="roll" class="btn-green">🎲 Lấy Kết Quả <?= htmlspecialchars($gameLabel) ?></button>
              <?php if ($adminUnlocked): ?>
                <button type="submit" name="sub_action" value="reset" class="btn-gray" style="width:auto;padding:0 14px;">Xóa</button>
              <?php endif; ?>
            </form>

            <div style="margin-top:16px;">
              <h3>Lịch sử cầu <?= htmlspecialchars($gameLabel) ?></h3>
              <?php if (!$gameHistory): ?>
                <small>Chưa có dữ liệu phiên.</small>
              <?php else: ?>
                <?php foreach (array_slice($gameHistory, 0, 15) as $idx => $h): ?>
                  <div class="row">
                    <span>#<?= count($gameHistory) - $idx ?> [<?= implode('-', $h['dice']) ?>] = <b><?= $h['sum'] ?></b></span>
                    <span><span class="badge <?= $h['code'] ?>"><?= $h['result'] ?></span> <small><?= $h['time'] ?></small></span>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    <?php elseif ($tab === 'deposit'): ?>
      <?php
        $lastPending = null;
        foreach ($deposits as $d) {
            if ($d['username'] === $currentUser) {
                $lastPending = $d;
                break;
            }
        }
        $transferNote = ($lastPending && $lastPending['status'] === 'pending' && preg_match('/^[A-Z0-9]{10}$/', (string)$lastPending['content']))
            ? (string)$lastPending['content']
            : gen_rand_note_10();
        $displayAmount = $lastPending ? (int)$lastPending['amount'] : 35000;
      ?>
      <div class="card">
        <h2>Nạp tiền vào tài khoản</h2>
        <div class="qr-box">
          <img src="<?= htmlspecialchars(IMG_SEPAY_QR) ?>" alt="Mã QR SePay MB">
          <div class="qr-summary">
            <div>Ngân hàng: <b><?= htmlspecialchars($BANK_INFO['bank_id']) ?> (TMCP Quân đội)</b></div>
            <div>Số TK: <b><?= htmlspecialchars($BANK_INFO['account_no']) ?></b> <small style="color:#64748b;">(<?= htmlspecialchars($BANK_INFO['account_display']) ?>)</small></div>
            <div>Số tiền chuyển: <b id="qrLiveAmount" style="color:#16a34a;font-size:15px;"><?= number_format($displayAmount) ?>đ</b></div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
              <span>Nội dung CK (10 ký tự): <b id="qrLiveNote" style="color:#dc2626;font-size:15px;letter-spacing:0.6px;"><?= htmlspecialchars($transferNote) ?></b></span>
              <button type="button" id="btnGenNote10" style="width:auto;padding:4px 10px;font-size:11.5px;border-radius:8px;background:#e2e8f0;color:#0f172a;border:1px solid #94a3b8;box-shadow:none;">Đổi mã 10 ký tự</button>
            </div>
          </div>
        </div>

        <form method="post">
          <input type="hidden" name="action" value="create_deposit">
          <input id="depositNoteInput" type="hidden" name="note_10" value="<?= htmlspecialchars($transferNote) ?>">
          <input id="depositAmountInput" type="number" name="amount" min="10000" step="1000" value="<?= $displayAmount ?>" placeholder="Nhập số tiền chuyển (VD: 35000)" required>
          <button type="submit" class="btn-gold">💳 Xác nhận tạo phiếu nạp & hiện ND/Số tiền</button>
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
                <small>ND: <b style="color:#fde047;"><?= htmlspecialchars($d['content']) ?></b> · <?= $d['created_at'] ?></small>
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
        <h2>Bảng Giá Key Tool VIP</h2>
        <p style="font-size:13px;color:#cbd5e1;margin-top:0;">Mua Key bằng số dư tài khoản, nhận mã Key ngay và nhập khi bấm vào LC79 hoặc BETVIP.</p>

        <?php foreach ($KEY_PACKAGES as $id => $pkg): ?>
          <div class="pkg">
            <div>
              <div style="font-weight:800;font-size:15px;color:#f8fafc;"><?= htmlspecialchars($pkg['name']) ?></div>
              <div style="color:#fde047;font-weight:900;font-size:15px;margin-top:2px;"><?= number_format($pkg['price']) ?>đ</div>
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
                <b style="color:#fde047;"><?= htmlspecialchars($k['key']) ?></b><br>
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
              <small>SĐT: <?= htmlspecialchars($uinfo['phone'] ?? '-') ?> · Key: <?= $uinfo['active_key'] ?: 'Chưa có' ?></small>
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
  const btnLogin     = document.getElementById('btnShowLogin');
  const btnReg       = document.getElementById('btnShowRegister');
  const pLogin       = document.getElementById('panelLogin');
  const pReg         = document.getElementById('panelRegister');
  const btnForgotMsg = document.getElementById('btnForgotMsg');
  const teleNotice   = document.getElementById('teleNotice');

  function setAuthView(mode) {
    if (!pLogin || !pReg || !btnLogin || !btnReg) return;
    pLogin.classList.remove('active');
    pReg.classList.remove('active');
    btnLogin.classList.remove('active-login');
    btnReg.classList.remove('active-register');

    if (mode === 'register') {
      pReg.classList.add('active');
      btnReg.classList.add('active-register');
    } else {
      pLogin.classList.add('active');
      btnLogin.classList.add('active-login');
    }
  }

  if (btnLogin) btnLogin.addEventListener('click', () => setAuthView('login'));
  if (btnReg)   btnReg.addEventListener('click', () => setAuthView('register'));

  if (btnForgotMsg && teleNotice) {
    btnForgotMsg.addEventListener('click', function() {
      teleNotice.classList.toggle('show');
    });
  }

  // Cập nhật số tiền hiển thị ngay dưới mã QR khi người dùng gõ số tiền nạp
  const amtInput = document.getElementById('depositAmountInput');
  const qrLiveAmt = document.getElementById('qrLiveAmount');
  if (amtInput && qrLiveAmt) {
    amtInput.addEventListener('input', function() {
      const val = parseInt(this.value || '0', 10);
      qrLiveAmt.textContent = (isNaN(val) ? 0 : val).toLocaleString('vi-VN') + 'đ';
    });
  }

  // Tạo/đổi nội dung chuyển khoản ngẫu nhiên 10 ký tự bất kỳ
  const btnGenNote = document.getElementById('btnGenNote10');
  const qrLiveNote = document.getElementById('qrLiveNote');
  const noteInput  = document.getElementById('depositNoteInput');
  function makeRand10() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let s = '';
    for (let i = 0; i < 10; i++) {
      s += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return s;
  }
  if (btnGenNote && qrLiveNote && noteInput) {
    btnGenNote.addEventListener('click', function() {
      const n10 = makeRand10();
      qrLiveNote.textContent = n10;
      noteInput.value = n10;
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
