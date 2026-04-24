<?php include_once 'incl/no_cache.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>goZaria | Privacy Policy</title>
  <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT"/>
  <meta http-equiv="pragma" content="no-cache" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <?php include_once '../../contrl/no_cache.php'; ?>
</head>
<style>
    :root {
      --bg-light: #ffffff;
      --text-light: #222222;
      --bg-dark: #121212;
      --text-dark: #e5e5e5;
      --accent: #00a86b;
      --card-light: #f8f8f8;
      --card-dark: #1e1e1e;
      --transition: 0.3s ease;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-light);
      transition: background-color var(--transition), color var(--transition);
      line-height: 1.6;
    }

    body.dark {
      background-color: var(--bg-dark);
      color: var(--text-dark);
    }

    header {
      text-align: center;
      padding: 2rem 1rem;
      border-bottom: 2px solid var(--accent);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
    }

    .logo {
      height: 60px;
      width: auto;
      transition: opacity var(--transition);
      border-radius: 20px;
    }

    .toggle-mode {
      background: transparent;
      border: 1px solid var(--accent);
      color: var(--accent);
      border-radius: 15px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
      margin: 10px;
    }

    main {
      max-width: 900px;
      margin: 2rem auto;
      padding: 2rem;
      background-color: var(--card-light);
      border-radius: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: background-color var(--transition);
    }

    body.dark main {
      background-color: var(--card-dark);
      box-shadow: 0 2px 8px rgba(255,255,255,0.05);
    }

    h1, h2 {
      color: var(--accent);
      margin-bottom: 1rem;
    }

    section {
      margin-bottom: 2rem;
    }


    @media (max-width: 600px) {
      main {
        padding: 1.2rem;
      }
    }
</style>
<body>
  <header>
    <!-- ✅ Theme-sensitive logo -->
    <img src="../../assets/logo/gozaria-small-white-logo1-1.png" alt="goZaria Logo" class="logo" id="siteLogo">
    <h1>Privacy Policy</h1>
    <p>Your privacy is important to us at goZaria</p>
  </header>
    <button class="toggle-mode" onclick="history.back()">Back</button>

  <main>
    <section>
      <h2>1. Information We Collect</h2>
      <p>We collect information you provide directly to us when placing an order or reservation. This includes your name, phone number, location, and other relevant details necessary to complete your request.</p>
    </section>

    <section>
      <h2>2. How We Use Your Information</h2>
      <p>Information collected is used solely for order processing, improving our services, and customer communication. We do not sell or share your personal information with third parties.</p>
    </section>

    <section>
      <h2>3. Data Security</h2>
      <p>We implement secure database connections and encrypted data handling to ensure your personal data remains safe and private.</p>
    </section>

    <section>
      <h2>4. Cookies</h2>
      <p>Our website may use cookies to enhance user experience and remember your preferences, including your preferred theme mode (light or dark).</p>
    </section>

    <section>
      <h2>5. Your Consent</h2>
      <p>By using our website, you consent to this privacy policy and our use of your information as described.</p>
    </section>

    <section>
      <h2>6. Changes to This Policy</h2>
      <p>Fresh Market reserves the right to modify this policy at any time. Updates will be reflected on this page with a new revision date.</p>
    </section>

    <section>
      <h2>7. Contact Us</h2>
      <p>If you have questions about this policy or wish to request data deletion, please <a href="gz-contact_us.php">contact us here</a>.</p>
    </section>
  </main>

 <?php include_once 'gz-footer.php'; ?>