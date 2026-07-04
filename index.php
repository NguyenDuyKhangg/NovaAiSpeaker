<?php
$baseUrl = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$pageUrl = $baseUrl . '/index.php';
$imageUrl = $baseUrl . '/assets/nova-speaker.svg';

$newsletterMessage = '';
$newsletterStatus = 'idle';
$submittedEmail = '';

function saveSubscriber(string $email): void
{
	$dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
	if (!is_dir($dataDir)) {
		mkdir($dataDir, 0775, true);
	}

	$filePath = $dataDir . DIRECTORY_SEPARATOR . 'subscribers.csv';
	$row = [date('c'), $email, $_SERVER['REMOTE_ADDR'] ?? 'unknown'];
	$fileHandle = fopen($filePath, 'ab');

	if ($fileHandle !== false) {
		fputcsv($fileHandle, $row);
		fclose($fileHandle);
	}
}

function chatbotReply(string $message): string
{
	$normalized = mb_strtolower(trim($message));
	$normalized = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $normalized) ?: $normalized;

	if ($normalized === '') {
		return 'Bạn có thể hỏi về tính năng, giá bán, pin hoặc kết nối của Nova AI Speaker.';
	}

	if (preg_match('/(gia|price|ban)/', $normalized)) {
		return 'Nova AI Speaker là sản phẩm concept, bạn có thể dùng chatbot này để tư vấn tính năng và thu thập lead trước khi ra mắt.';
	}

	if (preg_match('/(pin|battery|sac|thoi gian)/', $normalized)) {
		return 'Phiên bản demo đang mô tả thời lượng pin khoảng 24 giờ, phù hợp cho một ngày sử dụng tiêu chuẩn.';
	}

	if (preg_match('/(ket noi|bluetooth|wifi|wi-fi|matter)/', $normalized)) {
		return 'Sản phẩm hỗ trợ Bluetooth 5.3, Wi-Fi dual-band và sẵn sàng tích hợp nhà thông minh.';
	}

	if (preg_match('/(cong nghe|tinh nang|feature|tro ly)/', $normalized)) {
		return 'Điểm mạnh chính là âm thanh 360°, điều khiển giọng nói và phần form đăng ký để thu lead.';
	}

	return 'Mình có thể trả lời về pin, kết nối, tính năng hoặc gợi ý triển khai GitHub/Vercel/Netlify cho trang này.';
}

if (isset($_GET['chatbot']) && $_GET['chatbot'] === '1') {
	header('Content-Type: application/json; charset=utf-8');
	$payload = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];
	$message = trim((string) ($payload['message'] ?? ''));
	echo json_encode(['reply' => chatbotReply($message)], JSON_UNESCAPED_UNICODE);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
	$submittedEmail = trim((string) ($_POST['email'] ?? ''));
	if (filter_var($submittedEmail, FILTER_VALIDATE_EMAIL)) {
		saveSubscriber($submittedEmail);
		$newsletterMessage = 'Cảm ơn bạn. Email đã được lưu để nhận thông tin ra mắt.';
		$newsletterStatus = 'success';
		$submittedEmail = '';
	} else {
		$newsletterMessage = 'Vui lòng nhập email hợp lệ.';
		$newsletterStatus = 'error';
	}
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Nova AI Speaker | Loa AI thông minh cho ngôi nhà hiện đại</title>
	<meta name="description" content="Nova AI Speaker là loa AI thế hệ mới với âm thanh 360°, điều khiển giọng nói, kết nối đa thiết bị và thiết kế tối giản cho không gian hiện đại.">
	<meta name="robots" content="index, follow">
	<link rel="canonical" href="<?php echo htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8'); ?>">
	<link rel="stylesheet" href="main.css">
	<meta property="og:type" content="website">
	<meta property="og:title" content="Nova AI Speaker | Loa AI thông minh">
	<meta property="og:description" content="Khám phá loa AI thông minh với âm thanh 360°, điều khiển giọng nói và trải nghiệm nhà thông minh mượt mà.">
	<meta property="og:locale" content="vi_VN">
	<meta property="og:url" content="<?php echo htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8'); ?>">
	<meta property="og:image" content="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="theme-color" content="#0f172a">
</head>

<body>
	<a class="skip-link" href="#main-content">Bỏ qua đến nội dung chính</a>
	<header class="site-header">
		<div class="container header-inner">
			<a class="brand" href="#hero" aria-label="Nova AI Speaker">
				<span class="brand-mark" aria-hidden="true">
					<img src="assets/avt.png" alt="Logo Nova AI Speaker" height="35">
				</span>
				<span style="color: #fff;"> NOVA AI SPEAKER</span>
			</a>
			<div class="header-actions">
				<nav class="nav" aria-label="Điều hướng chính">
					<a href="#feature">Tính năng</a>
					<a href="#spec">Thông số</a>
					<a href="#newsletter">Đăng ký</a>
				</nav>
				<button class="theme-toggle" id="themeToggle" type="button" aria-pressed="false">🌙 Dark Mode</button>
			</div>
		</div>
	</header>
	<!-- Giao diện chính -->
	<main id="main-content">
		<section id="hero" class="hero">
			<div class="container hero-grid">
				<div class="reveal">
					<div class="eyebrow"> Loa AI thế hệ mới</div>
					<h1>Nova AI Speaker</h1>
					<p class="hero-copy">Nova AI Speaker mang đến trải nghiệm nghe nhạc, điều khiển thiết bị và hỏi đáp bằng giọng nói mượt mà. Tất cả gói gọn trong một sản phẩm phù hợp phòng khách, bàn làm việc và góc học tập hiện đại.</p>
					<div class="hero-actions">
						<a class="btn btn-primary" href="#newsletter">Nhận thông tin ra mắt</a>
						<a class="btn btn-secondary" href="#spec">Xem thông số</a>
					</div>
				</div>

				<div class="hero-visual reveal" aria-label="Hình minh họa sản phẩm Nova AI Speaker">
					<!-- Hình loa -->
					<div class="product-frame">
						<div class="product-image">
							<img class="speaker-img" src="assets/main.png" alt="Ảnh sản phẩm Nova AI Speaker" loading="eager" decoding="async">
						</div>
						<div class="speaker-rings">
							<span class="ring ring1"></span>
							<span class="ring ring2"></span>
							<span class="ring ring3"></span>
							<span class="ring ring4"></span>
						</div>


						<div class="speaker-light">
							<!-- Đường cong -->
							<div class="orbit"></div>
							<!-- Feature 1 -->
							<div class="feature-point fp1">
								<div class="feature-icon">
									<i class="fa-solid fa-microphone">
										<img src="assets/icon_mic.png" height="45px" alt="">
									</i>
								</div>

								<div>
									<h4>AI VOICE</h4>
									<p>Trợ lý giọng nói thông minh</p>
								</div>
							</div>

							<!-- Feature 2 -->
							<div class="feature-point fp2">
								<div class="feature-icon">
									<i class="fa-solid fa-compact-disc">
										<img src="assets/icon_360.png" height="45px" alt="">
									</i>
								</div>

								<div>
									<h4>360° AUDIO</h4>
									<p>Âm thanh vòm sống động</p>
								</div>
							</div>

							<!-- Feature 3 -->
							<div class="feature-point fp3">
								<div class="feature-icon">
									<i class="fa-solid fa-house">
										<img src="assets/icon_home.png" height="45px" alt="">
									</i>
								</div>

								<div>
									<h4>SMART HOME</h4>
									<p>Kết nối và điều khiển thiết bị</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="hero-stats" style="margin-top: 100px; margin-left: auto; margin-right: auto; max-width: 1200px;">
				<div class="stat-card">
					<strong>AI Voice</strong>
					<span>Điều khiển thiết bị bằng giọng nói thông minh.</span>
				</div>

				<div class="stat-card">
					<strong>Wi-Fi 6</strong>
					<span>Kết nối nhanh, ổn định và độ trễ thấp.</span>
				</div>

				<div class="stat-card">
					<strong>Bluetooth 5.3</strong>
					<span>Ghép nối tức thì với điện thoại và laptop.</span>
				</div>

				<div class="stat-card">
					<strong>Dolby Audio</strong>
					<span>Âm thanh vòm sống động, chất lượng cao.</span>
				</div>

				<div class="stat-card">
					<strong>24h Battery</strong>
					<span>Phát nhạc liên tục suốt cả ngày.</span>
				</div>

				<div class="stat-card">
					<strong>USB-C PD</strong>
					<span>Sạc nhanh, tương thích nhiều thiết bị.</span>
				</div>
			</div>
		</section>

		<section id="feature" class="section">
			<div class="container">
				<div class="section-head reveal">
					<h2 class="section-title">Tính năng nổi bật</h2>
					<p class="section-note">Thiết kế theo hướng premium, gọn gàng và tập trung vào các giá trị dễ hiểu cho người dùng: âm thanh, trợ lý AI và khả năng kết nối.</p>
				</div>

				<div class="feature-grid">
					<article class="feature-card reveal">
						<div class="feature-icon" aria-hidden="true">🎵</div>
						<h3>Âm thanh phòng rộng</h3>
						<p>Driver tùy chỉnh kết hợp khoang âm học cho tiếng bass chắc, vocal rõ và độ phủ đồng đều.</p>
					</article>
					<article class="feature-card reveal">
						<div class="feature-icon" aria-hidden="true">🗣️</div>
						<h3>Điều khiển bằng giọng nói</h3>
						<p>Ra lệnh nhanh để phát nhạc, hẹn giờ, tra thông tin hoặc điều khiển thiết bị nhà thông minh.</p>
					</article>
					<article class="feature-card reveal">
						<div class="feature-icon" aria-hidden="true">⚡</div>
						<h3>Kết nối đa nền tảng</h3>
						<p>Hỗ trợ Bluetooth, Wi-Fi và đồng bộ với hệ sinh thái smartphone phổ biến.</p>
					</article>
				</div>
			</div>
		</section>

		<section id="lineup" class="section lineup">
			<div class="container">
				<div class="section-head reveal">
					<h2 class="section-title">3 mẫu loa theo đúng bảng màu bạn chọn</h2>
					<p class="section-note">Border và spacing đã được làm lại để card nhìn cân hơn, rõ khung hơn và giống bộ sản phẩm mẫu.</p>
				</div>

				<div class="lineup-grid">
					<article class="model-card model-card--black reveal">
						<div class="model-card__media">
							<img src="assets/loa_1.png" alt="Nova Black" width="900" height="900" loading="eager" decoding="async">
						</div>
					</article>
					<article class="model-card model-card--white reveal">
						<div class="model-card__media">
							<img src="assets/loa_2.png" alt="Nova White" width="900" height="900" loading="eager" decoding="async">
						</div>
					</article>
					<article class="model-card model-card--white reveal">
						<div class="model-card__media">
							<img src="assets/loa_3.png" alt="Nova White" width="900" height="900" loading="eager" decoding="async">
						</div>
					</article>
				</div>
			</div>
		</section>

		<section id="spec" class="section">
			<div class="container spec-layout">
				<div class="spec-card reveal">
					<div class="section-head" style="margin-bottom: 18px;">
						<h2 class="section-title">Thông số kỹ thuật</h2>
					</div>
					<ul class="spec-list">
						<li class="spec-item">
							<div><strong>Kết nối</strong><span>Bluetooth 5.3, Wi-Fi dual-band, USB-C</span></div>
							<div class="spec-value">Không dây</div>
						</li>
						<li class="spec-item">
							<div><strong>Âm thanh</strong><span>2 driver toàn dải, 1 bass passively tuned</span></div>
							<div class="spec-value">360°</div>
						</li>
						<li class="spec-item">
							<div><strong>Pin</strong><span>Dung lượng tối ưu cho cả ngày sử dụng</span></div>
							<div class="spec-value">24 giờ</div>
						</li>
						<li class="spec-item">
							<div><strong>Trợ lý AI</strong><span>Nhận diện giọng nói đa ngữ cảnh, phản hồi nhanh</span></div>
							<div class="spec-value">Có</div>
						</li>
					</ul>
				</div>

				<aside class="spec-highlight spec-card reveal">

					<div class="spec-image">
						<img src="assets/thongso1.png" alt="Nova AI Speaker">
						<img src="assets/thongso2.png" alt="Nova AI Speaker">
					</div>

					<div class="metric">
						<strong>Nova</strong>
						<p>Nova AI Speaker mang đến trải nghiệm giải trí và điều khiển thông minh trong một thiết bị duy nhất. Từ phát nhạc chất lượng cao, trả lời câu hỏi, quản lý lịch trình đến kết nối và điều khiển hệ sinh thái nhà thông minh, tất cả đều được thực hiện bằng giọng nói tự nhiên. Thiết kế hiện đại cùng hiệu suất mạnh mẽ giúp Nova AI Speaker trở thành người bạn đồng hành lý tưởng cho mọi không gian sống.</p>
					</div>

				</aside>
			</div>
		</section>

		<section id="newsletter" class="section newsletter">
			<div class="container">
				<div class="newsletter-card reveal">
					<div class="newsletter-copy">
						<h3>Đăng ký nhận tin ra mắt</h3>
						<p>Nhận email cập nhật khi Nova AI Speaker mở bán, kèm ưu đãi đặt trước và thông tin cấu hình chi tiết.</p>
						<p class="message <?php echo htmlspecialchars($newsletterStatus, ENT_QUOTES, 'UTF-8'); ?>" aria-live="polite"><?php echo htmlspecialchars($newsletterMessage, ENT_QUOTES, 'UTF-8'); ?></p>
					</div>

					<form class="newsletter-form" method="post" action="#newsletter">
						<div class="field">
							<label for="email">Email của bạn</label>
							<input id="email" name="email" type="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($submittedEmail, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="email" required>
						</div>
						<button class="btn btn-primary" type="submit">Đăng ký ngay</button>
					</form>
				</div>
			</div>
		</section>
	</main>
	<footer class="footer">
		<div class="container footer-inner">
			<div>
				<strong>Nova AI Speaker</strong><br>
				<span>Landing page tối ưu cho SEO, mobile và tốc độ tải.</span>
			</div>
			<div class="footer-links" aria-label="Liên kết mạng xã hội">
				<a href="https://github.com/" target="_blank" rel="noreferrer">GitHub</a>
				<a href="https://facebook.com/" target="_blank" rel="noreferrer">Facebook</a>
				<a href="https://linkedin.com/" target="_blank" rel="noreferrer">LinkedIn</a>
			</div>
			<div>Copyright © <?php echo date('Y'); ?> Nova AI Speaker</div>
		</div>
	</footer>

	<div class="chatbot">
		<button class="chat-toggle" id="chatToggle" type="button" aria-expanded="false">💬 Chatbot</button>
		<div class="chatbot-panel" id="chatbotPanel" aria-hidden="true">
			<div class="chatbot-head">
				<h3 class="chatbot-title">Nova Assistant</h3>
				<button class="chat-close" id="chatClose" type="button">Đóng</button>
			</div>
			<div class="chatbot-body">
				<div class="chatlog" id="chatlog" aria-live="polite">
					<div class="bubble bot">Chào bạn. Hãy hỏi tôi về pin, tính năng, kết nối hoặc triển khai landing page.</div>
				</div>
				<div class="quick-replies">
					<button type="button" data-prompt="Sản phẩm có pin bao lâu?">Pin</button>
					<button type="button" data-prompt="Có hỗ trợ Bluetooth và Wi-Fi không?">Kết nối</button>
					<button type="button" data-prompt="Lưu email ở đâu?">Form</button>
				</div>
				<form class="chat-form" id="chatForm">
					<input type="text" id="chatInput" placeholder="Nhập câu hỏi..." autocomplete="off">
					<button class="btn btn-primary" type="submit">Gửi</button>
				</form>
			</div>
		</div>
	</div>

	<script type="application/ld+json">
		{
			"@context": "https://schema.org",
			"@type": "Product",
			"name": "Nova AI Speaker",
			"description": "Loa AI thông minh với âm thanh 360 độ, điều khiển giọng nói và kết nối đa thiết bị.",
			"brand": {
				"@type": "Brand",
				"name": "Nova"
			},
			"category": "Smart Speaker"
		}
	</script>

	<script src="script.js" defer></script>
</body>

</html>