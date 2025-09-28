<script>
  // Smooth scrolling for navigation links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // Add click animations to buttons
  document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('click', function(e) {
      let ripple = document.createElement('span');
      ripple.classList.add('ripple');
      this.appendChild(ripple);

      let x = e.clientX - e.target.offsetLeft;
      let y = e.clientY - e.target.offsetTop;

      ripple.style.left = `${x}px`;
      ripple.style.top = `${y}px`;

      setTimeout(() => {
        ripple.remove();
      }, 600);
    });
  });

  // Floating icons random movement
  setInterval(() => {
    document.querySelectorAll('.floating-icon').forEach(icon => {
      const randomX = Math.random() * 20 - 10;
      const randomY = Math.random() * 20 - 10;
      icon.style.transform = `translate(${randomX}px, ${randomY}px) rotate(${Math.random() * 10 - 5}deg)`;
    });
  }, 5000);

  // Feature cards entrance animation
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  document.querySelectorAll('.feature-card, .game-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease';
    observer.observe(card);
  });

  // Mobile footer navigation
  document.querySelectorAll('.footer-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      // Remove active class from all buttons
      document.querySelectorAll('.footer-btn').forEach(b => b.classList.remove('active'));
      // Add active class to clicked button
      this.classList.add('active');

      // Add click animation
      this.style.transform = 'translateY(0) scale(0.95)';
      setTimeout(() => {
        this.style.transform = 'translateY(-2px) scale(1)';
      }, 150);
    });
  });

  // Set active footer button based on scroll position
  window.addEventListener('scroll', function() {
    const sections = ['home', 'games', 'promo', 'deposit', 'profile'];
    const scrollPos = window.scrollY + 200;

    sections.forEach(section => {
      const element = document.getElementById(section);
      const footerBtn = document.querySelector(`[data-page="${section}"]`);

      if (element && footerBtn) {
        const offsetTop = element.offsetTop;
        const offsetBottom = offsetTop + element.offsetHeight;

        if (scrollPos >= offsetTop && scrollPos < offsetBottom) {
          document.querySelectorAll('.footer-btn').forEach(b =>
            b.classList.remove('active'));
          footerBtn.classList.add('active');
        }
      }
    });
  });
</script>
