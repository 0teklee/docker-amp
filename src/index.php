<?php
// DB 연결 설정
$servername = "db";
$username = "root";
$password = "root";
$dbname = "portal";

// DB 연결
$conn = new mysqli($servername, $username, $password, $dbname);

// 상태 체크
$db_status = $conn->connect_error ? "[DB_ERROR]: " . $conn->connect_error : "✅ 연결 성공";

// 서버/환경 정보
$php_version = phpversion();
$server_ip = $_SERVER['SERVER_ADDR'] ?? 'Unknown';
$client_ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$server_port = $_SERVER['SERVER_PORT'] ?? 'Unknown';
$document_root = $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown';
?>

<html lang="ko">
<head>
    <meta charset="UTF-8" />
    <title>LOCAL AMP SERVER</title>
    <link rel="stylesheet" href="./index.css" />
</head>
<body>
    <main>
        <header>
            <h1>LOCAL AMP SERVER</h1>
            <p>Apache + MySQL + PHP 환경 (Docker)</p>
        </header>

        <section class="containers">
            <h2>DB CONNECTION</h2>
            <div class="status-card <?php echo $conn->connect_error ? 'error' : 'ok'; ?>">
                <p><strong>상태:</strong> <?php echo $db_status; ?></p>
                <?php if (!$conn->connect_error): ?>
                <ul>
                    <li><strong>DB 호스트:</strong> <?php echo $servername; ?></li>
                    <li><strong>DB 이름:</strong> <?php echo $dbname; ?></li>
                    <li><strong>사용자:</strong> <?php echo $username; ?></li>
                </ul>
                <?php endif; ?>
            </div>
        </section>

        <section class="containers">
            <h2>서버 환경 정보</h2>
            <div class="info-card">
                <ul>
                    <li><strong>PHP 버전:</strong> <?php echo $php_version; ?></li>
                    <li><strong>서버 IP:</strong> <?php echo $server_ip; ?></li>
                    <li><strong>클라이언트 IP:</strong> <?php echo $client_ip; ?></li>
                    <li><strong>서버 포트:</strong> <?php echo $server_port; ?></li>
                    <li><strong>Document Root:</strong> <?php echo $document_root; ?></li>
                </ul>
            </div>
        </section>

        <section class="containers">
            <h2>Links</h2>
            <ul class="links">
                <li><a href="http://localhost:8081" target="_blank">phpMyAdmin</a></li>
                <li><a href="phpinfo.php" target="_blank">PHP Info 보기</a></li>
            </ul>
        </section>

        <footer>
            <p>AMP Local Dev Environment © <?php echo date('Y'); ?></p>
        </footer>
    </main>
</body>
</html>