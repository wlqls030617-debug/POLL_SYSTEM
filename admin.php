<?php
session_start();
require_once 'db.php';

// Password protection
$admin_password = '2026';

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['poll_admin_logged_in'] = true;
    } else {
        $error = "비밀번호가 올바르지 않습니다.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

if (!isset($_SESSION['poll_admin_logged_in']) || $_SESSION['poll_admin_logged_in'] !== true) {
    // Login form (same as before)
    ?>
    <!DOCTYPE html>
    <html lang="ko">
    <head>
        <meta charset="UTF-8">
        <title>관리자 로그인 | POLL_</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .login-card { max-width: 400px; margin: 100px auto; padding: 2rem; background: white; border-radius: 20px; box-shadow: var(--shadow); text-align: center; }
            input[type="password"] { width: 100%; padding: 1rem; border-radius: 12px; border: 2px solid #e2e8f0; margin: 1rem 0; font-size: 1.1rem; text-align: center; }
            .error { color: #ef4444; margin-bottom: 1rem; font-size: 0.9rem; }
        </style>
    </head>
    <body style="display: block;">
        <div class="login-card">
            <div class="logo">POLL<span>_</span> Admin</div>
            <h1>관리자 로그인</h1>
            <?php if (isset($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
            <form method="POST">
                <input type="password" name="password" placeholder="비밀번호 입력" required autofocus>
                <button type="submit" class="submit-btn">로그인</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit();
}

if (!$pdo) {
    die("Database connection failed.");
}

// 1. Fetch all responses for the table
$stmt = $pdo->query("SELECT r.id, r.submitted_at, r.ip_address, a.question_label, a.answer_value 
                     FROM responses r 
                     JOIN answers a ON r.id = a.response_id 
                     ORDER BY r.submitted_at DESC, a.id ASC");
$results = $stmt->fetchAll();

$grouped = [];
$labels = [];
foreach ($results as $row) {
    $grouped[$row['id']]['submitted_at'] = $row['submitted_at'];
    $grouped[$row['id']]['ip_address'] = $row['ip_address'];
    $grouped[$row['id']]['answers'][$row['question_label']] = $row['answer_value'];
    if (!in_array($row['question_label'], $labels)) {
        $labels[] = $row['question_label'];
    }
}

// 2. Fetch Aggregated Stats for Graphs
$stats = [];

// Helper to count occurrences
function getCounts($pdo, $label) {
    $stmt = $pdo->prepare("SELECT answer_value, COUNT(*) as count FROM answers WHERE question_label = ? GROUP BY answer_value");
    $stmt->execute([$label]);
    return $stmt->fetchAll();
}

// Satisfaction (for old data) or NPS (for new data)
$stats['path'] = getCounts($pdo, '1. 방문 경로');
$stats['impression'] = getCounts($pdo, '3. 첫인상');
$stats['ease'] = getCounts($pdo, '4. 정보 찾기 난이도');

// Purpose (needs splitting because it's multiple choice)
$purpose_counts = [];
$stmt = $pdo->prepare("SELECT answer_value FROM answers WHERE question_label = '2. 방문 목적'");
$stmt->execute();
while($row = $stmt->fetch()) {
    $items = explode(', ', $row['answer_value']);
    foreach($items as $item) {
        if(!$item) continue;
        $purpose_counts[$item] = ($purpose_counts[$item] ?? 0) + 1;
    }
}

// Score Distribution
$score_counts = array_fill(0, 11, 0);
$stmt = $pdo->prepare("SELECT answer_value FROM answers WHERE question_label = '7. 추천 의향 점수'");
$stmt->execute();
while($row = $stmt->fetch()) {
    $val = (int)$row['answer_value'];
    if(isset($score_counts[$val])) $score_counts[$val]++;
}

?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>설문 통계 대시보드 | POLL_ Admin v2.0</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&family=Noto+Sans+KR:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); }
        .stat-card h3 { margin-bottom: 1rem; font-size: 1rem; color: var(--text-muted); }
        canvas { max-width: 100%; height: 250px !important; }
        .summary-banner { display: flex; gap: 2rem; background: var(--primary-color); color: white; padding: 2rem; border-radius: 24px; margin-bottom: 2rem; align-items: center; }
        .summary-item { text-align: center; }
        .summary-item .value { font-size: 2.5rem; font-weight: 700; display: block; }
        .summary-item .label { font-size: 0.9rem; opacity: 0.8; }
    </style>
</head>
<body style="display: block; padding: 2rem; background: #f1f5f9;">
    <div style="max-width: 1400px; margin: 0 auto;">
        <header style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
            <div>
                <div class="logo">POLL<span>_</span> Admin <small>v2.0</small></div>
                <h1>실시간 설문 통계</h1>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <a href="download.php" style="background: var(--primary-color); padding: 0.5rem 1.2rem; border-radius: 10px; box-shadow: var(--shadow); color: white; text-decoration: none; font-size: 0.9rem; font-weight: 600;">CSV 다운로드</a>
                <a href="?logout=1" style="background: #fff; padding: 0.5rem 1rem; border-radius: 10px; box-shadow: var(--shadow); color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">로그아웃</a>
            </div>
        </header>

        <div class="summary-banner">
            <div class="summary-item">
                <span class="value"><?php echo count($grouped); ?></span>
                <span class="label">총 응답 수</span>
            </div>
            <div style="width: 1px; height: 40px; background: rgba(255,255,255,0.2);"></div>
            <div class="summary-item">
                <span class="value"><?php 
                    $total_score = array_sum(array_map(function($i, $c){ return $i*$c; }, array_keys($score_counts), $score_counts));
                    $count_score = array_sum($score_counts);
                    echo $count_score > 0 ? round($total_score / $count_score, 1) : '0';
                ?></span>
                <span class="label">평균 추천 점수</span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>방문 경로</h3>
                <canvas id="chartPath"></canvas>
            </div>
            <div class="stat-card">
                <h3>첫인상 평가</h3>
                <canvas id="chartImpression"></canvas>
            </div>
            <div class="stat-card">
                <h3>정보 찾기 난이도</h3>
                <canvas id="chartEase"></canvas>
            </div>
            <div class="stat-card">
                <h3>방문 목적 (중복 포함)</h3>
                <canvas id="chartPurpose"></canvas>
            </div>
            <div class="stat-card" style="grid-column: span 2;">
                <h3>추천 의향 점수 분포 (0-10)</h3>
                <canvas id="chartScore"></canvas>
            </div>
        </div>

        <div class="admin-container">
            <h3>상세 응답 목록</h3>
            <table>
                <thead>
                    <tr>
                        <th>제출 시간</th>
                        <?php foreach ($labels as $label): ?>
                            <th><?php echo htmlspecialchars($label); ?></th>
                        <?php endforeach; ?>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grouped as $id => $data): ?>
                    <tr>
                        <td><?php echo $data['submitted_at']; ?></td>
                        <?php foreach ($labels as $label): ?>
                            <td><?php echo nl2br(htmlspecialchars($data['answers'][$label] ?? '-')); ?></td>
                        <?php endforeach; ?>
                        <td style="font-size: 0.8rem; color: #94a3b8;"><?php echo $data['ip_address']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const colors = ['#6366f1', '#f43f5e', '#10b981', '#f59e0b', '#8b5cf6', '#3b82f6'];

        function createChart(id, type, labels, data) {
            new Chart(document.getElementById(id), {
                type: type,
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: type === 'pie' || type === 'doughnut' ? colors : colors[0],
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: type !== 'bar' } },
                    scales: type === 'bar' ? { y: { beginAtZero: true, ticks: { stepSize: 1 } } } : {}
                }
            });
        }

        // Data from PHP
        const pathData = <?php echo json_encode($stats['path']); ?>;
        createChart('chartPath', 'pie', pathData.map(d => d.answer_value), pathData.map(d => d.count));

        const impressionData = <?php echo json_encode($stats['impression']); ?>;
        createChart('chartImpression', 'doughnut', impressionData.map(d => d.answer_value), impressionData.map(d => d.count));

        const easeData = <?php echo json_encode($stats['ease']); ?>;
        createChart('chartEase', 'bar', easeData.map(d => d.answer_value), easeData.map(d => d.count));

        const purposeLabels = <?php echo json_encode(array_keys($purpose_counts)); ?>;
        const purposeValues = <?php echo json_encode(array_values($purpose_counts)); ?>;
        createChart('chartPurpose', 'bar', purposeLabels, purposeValues);

        const scoreLabels = Array.from({length: 11}, (_, i) => i);
        const scoreValues = <?php echo json_encode(array_values($score_counts)); ?>;
        createChart('chartScore', 'line', scoreLabels, scoreValues);
    </script>
</body>
</html>
