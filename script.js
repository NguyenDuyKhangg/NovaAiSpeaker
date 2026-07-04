(() => {
	const root = document.body;
	const themeToggle = document.getElementById('themeToggle');
	const storedTheme = localStorage.getItem('nova-theme') || 'light';

	function setTheme(theme) {
		root.dataset.theme = theme;
		localStorage.setItem('nova-theme', theme);
		themeToggle.textContent = theme === 'dark' ? '☀️ Light Mode' : '🌙 Dark Mode';
		themeToggle.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
	}

	setTheme(storedTheme);
	themeToggle.addEventListener('click', () => setTheme(root.dataset.theme === 'dark' ? 'light' : 'dark'));

	const revealTargets = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window) {
		const observer = new IntersectionObserver((entries, obs) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					obs.unobserve(entry.target);
				}
			});
		}, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });
		revealTargets.forEach((target) => observer.observe(target));

			const carousel = document.querySelector('[data-carousel]');
			if (carousel) {
				const track = carousel.querySelector('.product-track');
				const slides = Array.from(carousel.querySelectorAll('.product-slide'));
				const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
				let activeIndex = 0;
				let intervalId = null;

				function renderCarousel() {
					track.style.transform = `translateX(-${activeIndex * 100}%)`;
				}

				function startCarousel() {
					if (!track || slides.length <= 1 || reducedMotion.matches) return;
					intervalId = window.setInterval(() => {
						activeIndex = (activeIndex + 1) % slides.length;
						renderCarousel();
					}, 3600);
				}

				renderCarousel();
				startCarousel();

				reducedMotion.addEventListener?.('change', () => {
					if (intervalId) {
						window.clearInterval(intervalId);
						intervalId = null;
					}
					activeIndex = 0;
					renderCarousel();
					startCarousel();
				});
			}
	} else {
		revealTargets.forEach((target) => target.classList.add('is-visible'));
	}

	const chatToggle = document.getElementById('chatToggle');
	const chatClose = document.getElementById('chatClose');
	const chatbotPanel = document.getElementById('chatbotPanel');
	const chatForm = document.getElementById('chatForm');
	const chatInput = document.getElementById('chatInput');
	const chatlog = document.getElementById('chatlog');

	function setChatOpen(isOpen) {
		chatbotPanel.classList.toggle('open', isOpen);
		chatbotPanel.setAttribute('aria-hidden', String(!isOpen));
		chatToggle.setAttribute('aria-expanded', String(isOpen));
	}

	chatToggle.addEventListener('click', () => setChatOpen(!chatbotPanel.classList.contains('open')));
	chatClose.addEventListener('click', () => setChatOpen(false));

	document.querySelectorAll('[data-prompt]').forEach((button) => {
		button.addEventListener('click', () => {
			chatInput.value = button.getAttribute('data-prompt') || '';
			chatInput.focus();
		});
	});

	function appendBubble(text, type) {
		const bubble = document.createElement('div');
		bubble.className = `bubble ${type}`;
		bubble.textContent = text;
		chatlog.appendChild(bubble);
		chatlog.scrollTop = chatlog.scrollHeight;
	}

	chatForm.addEventListener('submit', async (event) => {
		event.preventDefault();
		const message = chatInput.value.trim();
		if (!message) return;
		appendBubble(message, 'user');
		chatInput.value = '';

		try {
			const response = await fetch('?chatbot=1', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ message })
			});
			const data = await response.json();
			appendBubble(data.reply || 'Mình chưa có câu trả lời phù hợp.', 'bot');
		} catch (error) {
			appendBubble('Không kết nối được chatbot. Hãy thử lại sau.', 'bot');
		}
	});

	
})();
