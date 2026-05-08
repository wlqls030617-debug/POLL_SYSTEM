<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백 | POLL</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 700px;">
        <header>
            <div class="logo">POLL<span>_</span></div>
            <h1>홈페이지 방문 피드백</h1>
            <p>소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST" class="survey-form">
            <!-- Question 1: Visit Path -->
            <div class="question-card">
                <label>1. 어떤 경로로 이 사이트를 방문하셨나요?</label>
                <div class="radio-list">
                    <div class="option-item"><input type="radio" id="q1-1" name="q1" value="검색 엔진" required><label for="q1-1">검색 엔진 (Google, Naver 등)</label></div>
                    <div class="option-item"><input type="radio" id="q1-2" name="q1" value="SNS"><label for="q1-2">SNS (Instagram, Facebook, Threads 등)</label></div>
                    <div class="option-item"><input type="radio" id="q1-3" name="q1" value="지인 추천"><label for="q1-3">지인 추천</label></div>
                    <div class="option-item"><input type="radio" id="q1-4" name="q1" value="포트폴리오/작품 링크"><label for="q1-4">포트폴리오/작품 링크</label></div>
                    <div class="option-item"><input type="radio" id="q1-5" name="q1" value="우연히 발견"><label for="q1-5">우연히 발견</label></div>
                    <div class="option-item" style="display:flex; align-items:center;">
                        <input type="radio" id="q1-6" name="q1" value="기타"><label for="q1-6" style="margin-right:10px;">기타:</label>
                        <input type="text" name="q1_other" placeholder="직접 입력..." style="flex:1; padding: 0.5rem; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Question 2: Information Purpose -->
            <div class="question-card">
                <label>2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</label>
                <div class="checkbox-list">
                    <div class="option-item"><input type="checkbox" id="q2-1" name="q2[]" value="바이브 코딩 학습 자료"><label for="q2-1">바이브 코딩 학습 자료</label></div>
                    <div class="option-item"><input type="checkbox" id="q2-2" name="q2[]" value="디자인/일러스트 작품"><label for="q2-2">디자인/일러스트 작품</label></div>
                    <div class="option-item"><input type="checkbox" id="q2-3" name="q2[]" value="강의/워크샵 정보"><label for="q2-3">강의/워크샵 정보</label></div>
                    <div class="option-item"><input type="checkbox" id="q2-4" name="q2[]" value="교수/전문가 프로필"><label for="q2-4">교수/전문가 프로필</label></div>
                    <div class="option-item"><input type="checkbox" id="q2-5" name="q2[]" value="프로젝트 협업 문의"><label for="q2-5">프로젝트 협업 문의</label></div>
                    <div class="option-item"><input type="checkbox" id="q2-6" name="q2[]" value="그냥 둘러보기"><label for="q2-6">그냥 둘러보기</label></div>
                </div>
            </div>

            <!-- Question 3: First Impression -->
            <div class="question-card">
                <label>3. 사이트의 첫인상은 어떠셨나요?</label>
                <div class="radio-list">
                    <div class="option-item"><input type="radio" id="q3-1" name="q3" value="매우 인상적이고 독창적" required><label for="q3-1">매우 인상적이고 독창적</label></div>
                    <div class="option-item"><input type="radio" id="q3-2" name="q3" value="깔끔하고 전문적"><label for="q3-2">깔끔하고 전문적</label></div>
                    <div class="option-item"><input type="radio" id="q3-3" name="q3" value="평범하지만 무난함"><label for="q3-3">평범하지만 무난함</label></div>
                    <div class="option-item"><input type="radio" id="q3-4" name="q3" value="약간 혼란스러움"><label for="q3-4">약간 혼란스러움</label></div>
                    <div class="option-item"><input type="radio" id="q3-5" name="q3" value="개선이 많이 필요함"><label for="q3-5">개선이 많이 필요함</label></div>
                </div>
            </div>

            <!-- Question 4: Ease of Use -->
            <div class="question-card">
                <label>4. 원하는 정보를 찾기 쉬웠나요?</label>
                <div class="radio-list">
                    <div class="option-item"><input type="radio" id="q4-1" name="q4" value="매우 쉬웠다" required><label for="q4-1">매우 쉬웠다 (직관적)</label></div>
                    <div class="option-item"><input type="radio" id="q4-2" name="q4" value="쉬웠다"><label for="q4-2">쉬웠다 (조금 탐색 필요)</label></div>
                    <div class="option-item"><input type="radio" id="q4-3" name="q4" value="보통이다"><label for="q4-3">보통이다</label></div>
                    <div class="option-item"><input type="radio" id="q4-4" name="q4" value="어려웠다"><label for="q4-4">어려웠다 (구조 파악 힘듦)</label></div>
                    <div class="option-item"><input type="radio" id="q4-5" name="q4" value="찾지 못했다"><label for="q4-5">찾지 못했다</label></div>
                </div>
            </div>

            <!-- Question 5: Favorite Content -->
            <div class="question-card">
                <label>5. 가장 인상 깊었거나 유용했던 콘텐츠는?</label>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.5rem;">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.</p>
                <textarea name="q5" placeholder="답변을 입력해주세요..."></textarea>
            </div>

            <!-- Question 6: Desired Features -->
            <div class="question-card">
                <label>6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</label>
                <div class="checkbox-list">
                    <div class="option-item"><input type="checkbox" id="q6-1" name="q6[]" value="온라인 코딩 에디터"><label for="q6-1">온라인 코딩 에디터/플레이그라운드</label></div>
                    <div class="option-item"><input type="checkbox" id="q6-2" name="q6[]" value="강의 일정 시스템"><label for="q6-2">강의 일정/신청 시스템</label></div>
                    <div class="option-item"><input type="checkbox" id="q6-3" name="q6[]" value="커뮤니티 기능"><label for="q6-3">커뮤니티/댓글 기능</label></div>
                    <div class="option-item"><input type="checkbox" id="q6-4" name="q6[]" value="다운로드 기능"><label for="q6-4">작품 다운로드/공유 기능</label></div>
                    <div class="option-item"><input type="checkbox" id="q6-5" name="q6[]" value="뉴스레터 구독"><label for="q6-5">뉴스레터 구독</label></div>
                    <div class="option-item" style="display:flex; align-items:center;">
                        <span style="margin-right:10px;">기타:</span>
                        <input type="text" name="q6_other" placeholder="직접 입력..." style="flex:1; padding: 0.5rem; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Question 7: NPS Score -->
            <div class="question-card">
                <label>7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</label>
                <div class="score-container">
                    <div class="score-labels">
                        <span>절대 아니다</span>
                        <span>보통</span>
                        <span>적극 추천</span>
                    </div>
                    <div class="score-buttons">
                        <?php for($i=0; $i<=10; $i++): ?>
                            <input type="radio" id="score-<?php echo $i; ?>" name="q7" value="<?php echo $i; ?>" required>
                            <label for="score-<?php echo $i; ?>"><?php echo $i; ?></label>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="submit-btn">소중한 피드백 제출하기</button>
            </div>
        </form>
    </div>
</body>
</html>
