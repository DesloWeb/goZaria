<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- <meta http-equiv="refresh" content="8"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>myZaria - Home</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <meta name="theme-color" content="#16a34a">
  <?php include_once 'incl/no_cache.php'; ?>
</head>
  <style>
    :root {
      --bg-light: #ffffff;
      --bg-dark: #111827;
      --text-light: #111827;
      --text-dark: #f9fafb;
      --accent: #16a34a;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: var(--bg-light);
      color: var(--text-light);
      transition: background 0.3s, color 0.3s;
    }

    body.dark {
      background-color: var(--bg-dark);
      color: var(--text-dark);
    }

    /* Navbar */
    nav {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      z-index: 500;
      transition: top 0.4s, background 0.3s;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      box-sizing: border-box;
    }

    body.dark nav {
      background: rgba(17, 24, 39, 0.9);
    }

    .logo {
      font-size: 1.6rem;
      font-weight: bold;
      color: var(--accent);
    }

    .logo a{
      text-decoration: none;
      color: var(--accent);
    }

    .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-links a {
      text-decoration: none;
      color: inherit;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: var(--accent);
    }

    .nav-buttons button {
      background: var(--accent);
      border: none;
      color: white;
      padding: 8px 16px;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 10px;
      transition: opacity 0.3s;
    }

    .nav-buttons button a {
      text-decoration: none;
      color: snow;
    }

    .nav-buttons button:hover {
      opacity: 0.9;
    }

    #menu-btn {
      display: none;
      font-size: 1.5rem;
      background: none;
      border: none;
      cursor: pointer;
      color: inherit;
    }

    /* Sidebar */
    #sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      height: 100%;
      background-color: var(--bg-light);
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      transform: translateX(-100%);
      transition: transform 0.3s ease;
      z-index: 999;
      padding: 20px;
      box-sizing: border-box;
      overflow: hidden;
    }

    body.dark #sidebar {
      background-color: var(--bg-dark);
    }

    #sidebar.active {
      transform: translateX(0);
    }

    #sidebar h2 {
      color: var(--accent);
      margin-bottom: 20px;
    }

    #sidebar a {
      display: block;
      text-decoration: none;
      color: inherit;
      margin: 10px 0;
      transition: color 0.3s;
      border-bottom: 1.5px solid lightgrey;
      margin-bottom: 15px;
      padding-bottom: 5px;
    }

    #sidebar a:hover {
      color: var(--accent);
    }

    .sidebar-logo{
      display: block;
      position: relative;
      width: 100%;
      border-radius: 30px;
    }

    #close-btn {
      position: absolute;
      top: 110px;
      right: 15px;
      background: none;
      border: none;
      font-size: 1.3rem;
      cursor: pointer;
      color: inherit;
    }

    /* Sections */
    section {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      color: white;
      text-align: center;
      background-size: cover;
      background-position: center;
      transition: background-image 1s ease-in-out;
    }

    section::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
    }

    .ordernow {
      position: relative;
      z-index: 2;
      display: inline-block;
      margin-top: 20px;
      background-color: var(--accent);
      color: #fff;
      text-decoration: none;
      padding: 12px 28px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 1.1rem;
      transition: background 0.3s, transform 0.3s;
    }

    .ordernow:hover {
      background-color: #15803d;
      transform: scale(1.05);
    }

    /* Ensure the content inside section (text + button) is centered */
    section > div {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    /* Center Order Now button if it’s outside a div (like groceries section) */
    section .ordernow {
      display: inline-block;
      margin: 20px auto 0;
    }

    section h1, section p {
      position: relative;
      z-index: 1;
    }

    /* Footer */
    footer {
      background-color: #f3f4f6;
      color: #333;
      text-align: center;
      padding: 30px 10px;
    }

    body.dark footer {
      background-color: #1f2937;
      color: #ddd;
    }

    footer a {
      color: var(--accent);
      text-decoration: none;
      margin: 0 10px;
    }

    footer a:hover {
      text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .nav-links {
        display: none;
      }
      #menu-btn {
        display: block;
      }
      nav{
        padding: 10px;
      }

      #toptheme-toggle{
        display: none;
      }
    }

    /* Dark Mode Toggle Button */
    #sidebar #theme-toggle {
      background: none;
      border: 2px solid var(--accent);
      color: var(--accent);
      border-radius: 20px;
      padding: 5px 10px;
      cursor: pointer;
      transition: background 0.3s;
      position: fixed;
      bottom: 70px;
      right: 15px;
    }

    #sidebar  #theme-toggle:hover {
      background: var(--accent);
      color: white;
    }
</style>
<body>
    
  <!-- Navbar -->
  <nav id="navbar">
    <button id="menu-btn">☰</button>
    <div class="logo">
      <a href="#">myZaria</a>
      <button id="toptheme-toggle">🌙</button>
    </div>
    <div class="nav-links">
      <a href="#groceries">Groceries</a>
      <a href="#fastfood">Fast Food</a>
      <a href="#meatfish">Meat & Fish</a>
      <a href="users/gz-contact.php">Contact</a>
    </div>
    
    <div class="nav-buttons">
      <button><a href="users/gz-sender.php">Send Me</a></button>
      <button><a href="users/gz-rider.php">Get a ride</a></button>
    </div>
  </nav>
    
  <!-- Sidebar -->
  <aside id="sidebar">
    <img class="sidebar-logo" src="assets/logo/gozaria-small-white-logo1-1.png" alt="gozaria logo">
    <br>
    <button id="close-btn">✕</button>
    <!-- <h2>Menu</h2> -->
    <a href="users/gz-groceries.php">Groceries</a>
    <a href="users/gz-fastfood.php">Fast Food</a>
    <a href="users/gz-fish_and_meat.php">Meat & Fish</a>
    <a href="users/gz-contact.php">Contact</a>
    <a href="#">send me</a>
    <a href="#">get a ride</a>
    <a href="#">Report</a>

    <button id="theme-toggle">🌙</button>
  </aside>

  <!-- Sections -->
  <section id="groceries" data-images="assets/images/groceries.jpeg,assets/images/groceries1.jpg,assets/images/groceries2.jpg">
    <div>
      <h1>Fresh Groceries, Every Day</h1>
      <p>Handpicked produce and essentials, delivered to your door.</p>
      <a href="users/gz-groceries.php" class="ordernow">Order Now</a>
    </div>
  </section>

  <section id="fastfood" data-images="assets/images/fastfood1.jpg,assets/images/fastfood2.jpg,assets/images/fastfood3.jpg">
    <div>
      <h1>Fast Food, Faster Smiles</h1>
      <p>Hot, tasty meals — ready when you are!</p>
      <a href="users/gz-fastfood.php" class="ordernow">Order Now</a>
    </div>
  </section>

  <section id="meatfish" data-images="assets/images/meat1.jpg,assets/images/meat2.jpg,assets/images/meat3.jpg">
    <div>
      <h1>Fresh Meat & Fish Delights</h1>
      <p>Quality cuts and ocean-fresh seafood for your best meals.</p>
      <a href="users/gz-fish_and_meat.php" class="ordernow">Order Now</a>
    </div>
  </section>
  
  <!-- Footer -->
  <footer id="footer">
    <p><strong>myZaria.com</strong></p>
    <p>&copy; <?php echo date("Y"); ?> myZaria. All rights reserved.</p>
    <div>
      <a href="users/gozaria/gz-privacy_policy.php">Privacy Policy</a> |
      <a href="users/gozaria/gz-terms_and_conditions.php">Terms</a> |
      <a href="users/gozaria/gz-contact_us.php">Contact us</a>
    </div>
  </footer>

  <script>
    // Navbar hide/show on scroll
    let prevScroll = window.pageYOffset;
    const navbar = document.getElementById("navbar");
    window.onscroll = function() {
      let currentScroll = window.pageYOffset;
      if (prevScroll > currentScroll) {
        navbar.style.top = "0";
      } else {
        navbar.style.top = "-80px";
      }
      prevScroll = currentScroll;
    };

    // Sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const logo = document.getElementsByClassName('logo');

    document.getElementById('menu-btn').onclick = () => sidebar.classList.add('active');
    document.getElementById('close-btn').onclick = () => sidebar.classList.remove('active');

    // === Theme toggle with localStorage ===
    const themeToggle = document.getElementById('theme-toggle');
    const topThemeToggle = document.getElementById('toptheme-toggle');
    const userTheme = localStorage.getItem('theme');

    if (userTheme === 'dark') {
      document.body.classList.add('dark');
      themeToggle.textContent = '☀️';
    }

    themeToggle.onclick = () => {
      document.body.classList.toggle('dark');
      const isDark = document.body.classList.contains('dark');
      themeToggle.textContent = isDark ? '☀️' : '🌙';
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      logo.src = 'assets/logo/gozaria-small-black-logo1-1.png';
    };

    topThemeToggle.onclick = () => {
      document.body.classList.toggle('dark');
      const isDark = document.body.classList.contains('dark');
      themeToggle.textContent = isDark ? '☀️' : '🌙';
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    };

    // Select all sections with data-images attribute
    const sections = document.querySelectorAll("section[data-images]");

    // Preload all slideshow images for each section
    sections.forEach(sec => {
      const imgs = sec.dataset.images.split(",");
      sec.preloadedImages = imgs.map(src => {
        const img = new Image();
        img.src = src.trim();
        return img;
      });

      // Initialize the first image
      sec.style.backgroundImage = `url(${sec.preloadedImages[0].src})`;
    });

    // Intersection Observer setup
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        const imgs = entry.target.preloadedImages.map(img => img.src);
        let i = 0;

        if (entry.isIntersecting) {
          // Set first background immediately
          entry.target.style.backgroundImage = `url(${imgs[i]})`;

          entry.target.interval = setInterval(() => {
            i = (i + 1) % imgs.length;
            // Apply fade transition via opacity swap
            entry.target.classList.remove("fade-in");
            void entry.target.offsetWidth; // Trigger reflow
            entry.target.style.backgroundImage = `url(${imgs[i]})`;
            entry.target.classList.add("fade-in");
          }, 5000);
        } else {
          clearInterval(entry.target.interval);
        }
      });
    }, { threshold: 0.5 });

    // Observe each section
    sections.forEach(sec => observer.observe(sec));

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
