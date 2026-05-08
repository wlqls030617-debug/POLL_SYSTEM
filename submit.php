<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo) {
        die("Database connection failed. Please run setup.php first.");
    }

    try {
        $pdo->beginTransaction();

        // Insert into responses
        $stmt = $pdo->prepare("INSERT INTO responses (ip_address, user_agent) VALUES (?, ?)");
        $stmt->execute([$_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
        $response_id = $pdo->lastInsertId();

        // Mapping questions and processing data
        $answers = [];

        // Q1: Visit Path
        $q1 = $_POST['q1'] ?? '';
        if ($q1 === '기타' && !empty($_POST['q1_other'])) {
            $q1 = "기타: " . $_POST['q1_other'];
        }
        $answers['1. 방문 경로'] = $q1;

        // Q2: Purpose (Multiple)
        if (isset($_POST['q2']) && is_array($_POST['q2'])) {
            $answers['2. 방문 목적'] = implode(', ', $_POST['q2']);
        } else {
            $answers['2. 방문 목적'] = '';
        }

        // Q3: First Impression
        $answers['3. 첫인상'] = $_POST['q3'] ?? '';

        // Q4: Ease of Use
        $answers['4. 정보 찾기 난이도'] = $_POST['q4'] ?? '';

        // Q5: Favorite Content
        $answers['5. 유용한 콘텐츠'] = $_POST['q5'] ?? '';

        // Q6: Desired Features (Multiple)
        $q6_val = '';
        if (isset($_POST['q6']) && is_array($_POST['q6'])) {
            $q6_val = implode(', ', $_POST['q6']);
        }
        if (!empty($_POST['q6_other'])) {
            $q6_val .= ($q6_val ? ', 기타: ' : '기타: ') . $_POST['q6_other'];
        }
        $answers['6. 추가 희망 기능'] = $q6_val;

        // Q7: NPS Score
        $answers['7. 추천 의향 점수'] = $_POST['q7'] ?? '';

        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO answers (response_id, question_label, answer_value) VALUES (?, ?, ?)");
        foreach ($answers as $label => $value) {
            $stmt->execute([$response_id, $label, $value]);
        }

        $pdo->commit();
        
        // Success message
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><link rel='stylesheet' href='style.css'></head><body>";
        echo "<div class='container' style='text-align:center;'>";
        echo "<h1>감사합니다!</h1>";
        echo "<p>소중한 피드백이 성공적으로 제출되었습니다.</p>";
        echo "<a href='index.php' class='submit-btn' style='display:inline-block; text-decoration:none; margin-top:2rem;'>홈으로 돌아가기</a>";
        echo "</div></body></html>";

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>
