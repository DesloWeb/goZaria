<script>
    // Navbar hide/show on scroll
    let prevScroll = window.pageYOffset;
    const topbar = document.querySelector(".topbar");
    window.onscroll = function() {
      let currentScroll = window.pageYOffset;
      if (prevScroll > currentScroll) {
        topbar.style.top = "0";
      } else {
        topbar.style.top = "-80px";
      }
      prevScroll = currentScroll;
    };

    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    const modeToggle = document.getElementById('modeToggle');
    const closeBtn = document.getElementById('close-btn');

    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
    });

    closeBtn.addEventListener('click', () => {
      sidebar.classList.remove('active');
    });

    // document.getElementById('close-btn').onclick = () => sidebar.classList.remove('active');

    modeToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      const isDark = document.body.classList.contains('dark');
      modeToggle.textContent = isDark ? '☀️' : '🌙';
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    // Keep theme persistent
     document.addEventListener('DOMContentLoaded', () => {
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const body = document.body;
      const logo = document.getElementById('siteLogo');

      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        body.classList.add('dark');
        logo.src = '../assets/logo/myzaria-small-black-logo1-1.png';
      } else {
        logo.src = '../assets/logo/myzaria-small-white-logo1-1.png';
      }
    });
  </script>

<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
  }
</script>
</body>
</html>
