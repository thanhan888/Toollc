<?php
// okz-v2.php - Sảnh OKZ hoàn thiện luồng vào Sảnh BetVip cùng cầu báo MD5 / Hũ

$lobby = $_GET['lobby'] ?? '';
$mode  = $_GET['mode'] ?? '';

if ($lobby === 'betvip_feed' && ($mode === 'md5' || $mode === 'hu')) {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');

    $API_MD5 = 'https://api.betvip.example/md5';
    $API_HU  = 'https://api.betvip.example/hu';
    $url = ($mode === 'md5') ? $API_MD5 : $API_HU;

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15'
    ]);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $httpCode >= 400) {
        $sample = ($mode === 'md5') ? [
            ['session' => '20945', 'dice' => [5, 4, 3], 'total' => 12, 'result' => 'TÀI', 'md5' => '9f86d081884c7d659a2feaa0c55ad015'],
            ['session' => '20944', 'dice' => [2, 1, 5], 'total' => 8,  'result' => 'XỈU', 'md5' => '7694f4a66316e53c8cdd9d9954bd611d'],
            ['session' => '20943', 'dice' => [6, 4, 2], 'total' => 12, 'result' => 'TÀI', 'md5' => '5d41402abc4b2a76b9719d911017c592'],
            ['session' => '20942', 'dice' => [1, 4, 2], 'total' => 7,  'result' => 'XỈU', 'md5' => '098f6bcd4621d373cade4e832627b4f6'],
            ['session' => '20941', 'dice' => [4, 5, 4], 'total' => 13, 'result' => 'TÀI', 'md5' => 'ad0234829205b9033196ba818f7a872b'],
            ['session' => '20940', 'dice' => [3, 2, 4], 'total' => 9,  'result' => 'XỈU', 'md5' => '8ad8757baa8564dc136c1e07507f4a98']
        ] : [
            ['session' => '99420', 'dice' => [6, 5, 3], 'total' => 14, 'result' => 'TÀI', 'hu' => '18.600.000'],
            ['session' => '99419', 'dice' => [2, 3, 4], 'total' => 9,  'result' => 'XỈU', 'hu' => '17.920.000'],
            ['session' => '99418', 'dice' => [1, 2, 3], 'total' => 6,  'result' => 'XỈU', 'hu' => '17.150.000'],
            ['session' => '99417', 'dice' => [5, 4, 2], 'total' => 11, 'result' => 'TÀI', 'hu' => '16.800.000'],
            ['session' => '99416', 'dice' => [4, 6, 3], 'total' => 13, 'result' => 'TÀI', 'hu' => '16.100.000'],
            ['session' => '99415', 'dice' => [2, 1, 6], 'total' => 9,  'result' => 'XỈU', 'hu' => '15.540.000']
        ];
        echo json_encode([
            'ok' => true,
            'source' => 'fallback',
            'curl_error' => $err ?: null,
            'items' => $sample
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'ok' => true,
        'source' => 'live',
        'raw' => json_decode($raw, true) ?? $raw
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>OKZ - Sảnh Game &amp; Cầu Báo BetVip</title>
<style>
  :root {
    --bg: #090d16;
    --surface: #111827;
    --surface-2: #182234;
    --border: rgba(255, 255, 255, 0.08);
    --text: #f8fafc;
    --muted: #94a3b8;
    --accent: #f59e0b;
    --tai: #ef4444;
    --xiu: #3b82f6;
    --win: #10b981;
  }

  * {
    box-sizing: border-box;
    -webkit-tap-highlight-color: transparent;
  }

  body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    min-height: 100vh;
  }

  .header {
    position: sticky;
    top: 0;
    z-index: 25;
    background: rgba(9, 13, 22, 0.92);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border);
    padding: 12px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .logo {
    font-weight: 900;
    font-size: 16px;
    color: var(--accent);
    letter-spacing: 0.5px;
  }

  .wrap {
    max-width: 960px;
    margin: 0 auto;
    padding: 14px;
    display: grid;
    gap: 14px;
  }

  .lobby-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
  }

  .lobby-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
  }

  .lobby-card.active-lobby {
    border-color: var(--accent);
    box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.35);
  }

  .lobby-name {
    font-size: 15px;
    font-weight: 800;
  }

  .lobby-desc {
    font-size: 12px;
    color: var(--muted);
  }

  .btn-play {
    background: var(--accent);
    color: #090d16;
    border: none;
    border-radius: 10px;
    padding: 9px 12px;
    font-weight: 800;
    font-size: 12px;
    cursor: pointer;
    width: 100%;
  }

  #betvip-play-stage {
    display: none;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 14px;
  }

  #betvip-play-stage.active {
    display: block;
  }

  .stage-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }

  .stage-title {
    font-size: 15px;
    font-weight: 800;
  }

  .btn-sub {
    background: var(--surface-2);
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 7px 11px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
  }

  .btn-sub.active {
    background: var(--accent);
    color: #090d16;
    border-color: var(--accent);
  }

  .cau-report-box {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 12px;
  }

  .report-top {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
  }

  .report-pick {
    font-size: 20px;
    font-weight: 900;
  }

  .report-pick.tai {
    color: var(--tai);
  }

  .report-pick.xiu {
    color: var(--xiu);
  }

  .report-status {
    font-size: 12px;
    color: var(--muted);
  }

  .report-status strong.win {
    color: var(--win);
  }

  .report-status strong.lose {
    color: var(--tai);
  }

  .cau-balls {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 10px;
  }

  .cau-ball {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    font-size: 11px;
    font-weight: 800;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .cau-ball.T {
    background: var(--tai);
  }

  .cau-ball.X {
    background: var(--xiu);
  }

  .recent-table {
    margin-top: 10px;
    display: grid;
    gap: 6px;
    max-height: 170px;
    overflow-y: auto;
  }

  .recent-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 12px;
  }

  .url-bar {
    display: flex;
    gap: 8px;
    margin-bottom: 10px;
  }

  .url-input {
    flex: 1;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text);
    border-radius: 10px;
    padding: 8px 10px;
    font-size: 12px;
  }

  .iframe-box {
    width: 100%;
    height: 460px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: #05080f;
  }

  .iframe-box iframe {
    width: 100%;
    height: 100%;
    border: 0;
  }
</style>
</head>
<body>

<div class="header">
  <div class="logo">OKZ LOBBY</div>
  <span id="feed-status" style="font-size:12px;color:var(--muted);">Sẵn sàng</span>
</div>

<div class="wrap">
  <div class="lobby-grid">
    <div class="lobby-card" id="card-betvip">
      <div>
        <div class="lobby-name">Sảnh BetVip</div>
        <div class="lobby-desc">Kèm cầu báo kết quả Tài Xỉu MD5 &amp; Hũ trực tiếp khi vào sảnh.</div>
      </div>
      <button class="btn-play" onclick="openBetVipLobby()">Chơi Sảnh BetVip</button>
    </div>

    <div class="lobby-card">
      <div>
        <div class="lobby-name">Sảnh Khác (Tuỳ chọn)</div>
        <div class="lobby-desc">Ẩn cầu báo BetVip và chuyển sang sảnh khác khi cần.</div>
      </div>
      <button class="btn-play" style="background:#334155;color:#fff;" onclick="closeBetVipLobby()">Đóng Sảnh BetVip</button>
    </div>
  </div>

  <section id="betvip-play-stage">
    <div class="stage-bar">
      <div class="stage-title">Đang chơi: Sảnh BetVip</div>
      <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <button class="btn-sub active" id="btn-mode-md5" onclick="switchBetVipMode('md5')">Cầu MD5</button>
        <button class="btn-sub" id="btn-mode-hu" onclick="switchBetVipMode('hu')">Cầu Hũ</button>
        <button class="btn-sub" onclick="syncBetVipCau()">Làm mới cầu</button>
        <button class="btn-sub" onclick="closeBetVipLobby()">Thoát sảnh</button>
      </div>
    </div>

    <div class="cau-report-box">
      <div class="report-top">
        <div>
          <div class="report-pick tai" id="bv-pick">Đang phân tích cầu...</div>
          <div class="report-status" id="bv-outcome">Chờ dữ liệu cầu từ BetVip</div>
        </div>
        <span id="bv-session-tag" style="font-size:12px;font-weight:700;color:var(--accent);">Phiên #--</span>
      </div>

      <div class="cau-balls" id="bv-cau-balls"></div>
      <div class="recent-table" id="bv-recent-list"></div>
    </div>

    <div class="url-bar">
      <input type="text" class="url-input" id="bv-game-url" placeholder="Nhập link sảnh game BetVip (https://...)" value="about:blank">
      <button class="btn-sub active" onclick="loadBetVipGame()">Tải sảnh</button>
    </div>
    <div class="iframe-box">
      <iframe id="bv-game-frame" src="about:blank" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"></iframe>
    </div>
  </section>
</div>

<script>
let betVipOpen = false;
let betVipMode = 'md5';
let betVipTimer = null;

const bvStore = {
  md5: { items: [], lastPred: null, logs: [] },
  hu:  { items: [], lastPred: null, logs: [] }
};

function normalizeBetVipItems(payload) {
  if (!payload) return [];
  const arr = Array.isArray(payload.items) ? payload.items : (Array.isArray(payload.raw) ? payload.raw : []);
  return arr.map((row, i) => {
    const dice = Array.isArray(row.dice) ? row.dice.map(Number) : [3, 3, 3];
    const total = Number(row.total ?? dice.reduce((a, b) => a + b, 0));
    let res = String(row.result || '').toUpperCase();
    if (res !== 'TÀI' && res !== 'XỈU') {
      res = total >= 11 ? 'TÀI' : 'XỈU';
    }
    return {
      session: String(row.session ?? (20000 - i)),
      dice,
      total,
      result: res,
      extra: row.md5 || row.hu || ''
    };
  });
}

function calcCauPrediction(items) {
  if (!items.length) {
    return { pick: 'TÀI', confidence: 50, note: 'Chưa có phiên' };
  }

  const windowItems = items.slice(0, 10);
  let tai = 0;
  let xiu = 0;
  for (const it of windowItems) {
    if (it.result === 'TÀI') tai++;
    else xiu++;
  }

  const head = items[0].result;
  let streak = 1;
  for (let i = 1; i < items.length; i++) {
    if (items[i].result === head) streak++;
    else break;
  }

  let score = (xiu - tai) * 0.65;
  const notes = [];

  if (streak >= 3) {
    const opposite = head === 'TÀI' ? 'XỈU' : 'TÀI';
    score += (opposite === 'TÀI' ? 2.1 : -2.1);
    notes.push(`Cầu bệt ${head} x${streak}`);
  } else {
    score += (head === 'TÀI' ? 1.0 : -1.0);
    notes.push(`Theo cầu ${head} (${streak})`);
  }

  const extra = String(items[0].extra || '');
  if (extra) {
    const hexVal = parseInt(extra.slice(-1).toLowerCase(), 16);
    if (!Number.isNaN(hexVal)) {
      score += (hexVal >= 8 ? 0.7 : -0.7);
      notes.push(`Hex:${extra.slice(-1)}`);
    }
  }

  const pick = score >= 0 ? 'TÀI' : 'XỈU';
  const confidence = Math.min(86, Math.max(52, Math.round(56 + Math.abs(score) * 5.5)));

  return {
    pick,
    confidence,
    note: notes.join(' • ')
  };
}

function checkCauOutcome(mode, items) {
  const bucket = bvStore[mode];
  if (!items.length || !bucket.lastPred) return null;

  const latest = items[0];
  if (bucket.lastPred.targetSession === latest.session) {
    const win = bucket.lastPred.pick === latest.result;
    if (!bucket.logs.some(x => x.session === latest.session)) {
      bucket.logs.unshift({
        session: latest.session,
        pick: bucket.lastPred.pick,
        result: latest.result,
        total: latest.total,
        win
      });
      bucket.logs = bucket.logs.slice(0, 25);
    }
    return {
      session: latest.session,
      pick: bucket.lastPred.pick,
      result: latest.result,
      win
    };
  }
  return null;
}

async function syncBetVipCau() {
  if (!betVipOpen) return;
  const statusEl = document.getElementById('feed-status');
  statusEl.textContent = 'Đang đồng bộ cầu BetVip...';

  try {
    const res = await fetch(`?lobby=betvip_feed&mode=${betVipMode}&t=${Date.now()}`);
    const data = await res.json();
    const items = normalizeBetVipItems(data);
    const outcome = checkCauOutcome(betVipMode, items);
    const pred = calcCauPrediction(items);

    const latestNum = Number(items[0]?.session);
    const targetSession = !Number.isNaN(latestNum) ? String(latestNum + 1) : 'NEXT';

    bvStore[betVipMode].items = items;
    bvStore[betVipMode].lastPred = {
      ...pred,
      targetSession,
      outcome
    };

    renderBetVipCau();
    statusEl.textContent = `Cầu ${betVipMode.toUpperCase()} đã cập nhật`;
  } catch (err) {
    statusEl.textContent = 'Lỗi cập nhật cầu';
  }
}

function renderBetVipCau() {
  const bucket = bvStore[betVipMode];
  const pred = bucket.lastPred;
  if (!pred) return;

  const pickEl = document.getElementById('bv-pick');
  pickEl.textContent = `Báo cầu: ${pred.pick} (${pred.confidence}%)`;
  pickEl.className = `report-pick ${pred.pick === 'TÀI' ? 'tai' : 'xiu'}`;

  document.getElementById('bv-session-tag').textContent = `Phiên #${pred.targetSession}`;

  let statusText = `${pred.note} • `;
  if (pred.outcome) {
    const cls = pred.outcome.win ? 'win' : 'lose';
    const label = pred.outcome.win ? 'THẮNG CẦU' : 'THUA CẦU';
    statusText += `Phiên #${pred.outcome.session} (Báo ${pred.outcome.pick} / Ra ${pred.outcome.result}): <strong class="${cls}">${label}</strong>`;
  } else {
    statusText += `Chờ kết quả phiên #${pred.targetSession}`;
  }
  document.getElementById('bv-outcome').innerHTML = statusText;

  const ballsEl = document.getElementById('bv-cau-balls');
  ballsEl.innerHTML = bucket.items.slice(0, 18).reverse().map(it => {
    const code = it.result === 'TÀI' ? 'T' : 'X';
    return `<span class="cau-ball ${code}" title="#${it.session}: ${it.result} (${it.total})">${code}</span>`;
  }).join('');

  const recentEl = document.getElementById('bv-recent-list');
  recentEl.innerHTML = bucket.items.map(it => {
    const logged = bucket.logs.find(l => l.session === it.session);
    const rightHtml = logged
      ? (logged.win
          ? `<span style="color:var(--win);font-weight:800;">TRÚNG (${logged.pick})</span>`
          : `<span style="color:var(--tai);font-weight:800;">TRƯỢT (${logged.pick})</span>`)
      : `<span style="color:var(--muted);">Tổng ${it.total} [${it.dice.join('-')}]</span>`;

    return `
      <div class="recent-row">
        <div>
          <strong>#${it.session}</strong> •
          <span style="color:${it.result === 'TÀI' ? 'var(--tai)' : 'var(--xiu)'};font-weight:800;">${it.result}</span>
        </div>
        <div>${rightHtml}</div>
      </div>
    `;
  }).join('');
}

function openBetVipLobby() {
  betVipOpen = true;
  document.getElementById('card-betvip').classList.add('active-lobby');
  document.getElementById('betvip-play-stage').classList.add('active');
  syncBetVipCau();
  if (betVipTimer) clearInterval(betVipTimer);
  betVipTimer = setInterval(syncBetVipCau, 5000);
}

function closeBetVipLobby() {
  betVipOpen = false;
  document.getElementById('card-betvip').classList.remove('active-lobby');
  document.getElementById('betvip-play-stage').classList.remove('active');
  document.getElementById('feed-status').textContent = 'Đã thoát sảnh BetVip';
  if (betVipTimer) {
    clearInterval(betVipTimer);
    betVipTimer = null;
  }
}

function switchBetVipMode(mode) {
  betVipMode = mode;
  document.getElementById('btn-mode-md5').classList.toggle('active', mode === 'md5');
  document.getElementById('btn-mode-hu').classList.toggle('active', mode === 'hu');
  syncBetVipCau();
}

function loadBetVipGame() {
  const rawUrl = document.getElementById('bv-game-url').value.trim();
  if (!rawUrl) return;
  const url = /^https?:\/\//i.test(rawUrl) || rawUrl === 'about:blank' ? rawUrl : 'https://' + rawUrl;
  document.getElementById('bv-game-frame').src = url;
}
</script>
</body>
</html>
