<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>goZaria | Terms and Condition</title>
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
      .logo {
        height: 50px;
      }
    }
  </style>
<body>
  <header>
    <!-- ✅ Theme-sensitive logo -->
    <img src="../../assets/logo/gozaria-small-white-logo1-1.png" alt="goZaria Logo" class="logo" id="siteLogo">
    <h1>Terms and Conditions</h1>
  </header>

    <button class="toggle-mode" onclick="history.back()">Back</button>

  <main>
    <section>
      <h2>1. Introduction</h2>
      <p>By accessing and using Fresh Market’s website, you agree to abide by these terms and all applicable laws. If you disagree with any part of the terms, you may not access our services.</p>
    </section>

    <section>
      <h2>2. Service Use</h2>
      <p>You agree to use this website for lawful purposes only. Any attempt to disrupt or misuse our systems may result in account suspension or legal action.</p>
    </section>

    <section>
      <h2>3. Orders and Reservations</h2>
      <p>When placing an order or reservation, you agree to provide accurate and up-to-date information. Fresh Market reserves the right to cancel or reject requests if information provided is incomplete or misleading.</p>
    </section>

    <section>
      <h2>4. Payment</h2>
      <p>Payments made through our platform are processed securely. Once confirmed, payments are final and non-refundable except in cases of verified service errors or unavailability.</p>
    </section>

    <section>
      <h2>5. Intellectual Property</h2>
      <p>All text, logos, and images on this website are property of Fresh Market. Unauthorized copying or redistribution is strictly prohibited.</p>
    </section>

    <section>
      <h2>6. Limitation of Liability</h2>
      <p>Fresh Market shall not be liable for any indirect or consequential damages resulting from the use or inability to use our services, including data loss or delays.</p>
    </section>

    <section>
      <h2>7. Changes to Terms</h2>
      <p>We reserve the right to modify these terms at any time. Updates will take effect immediately upon posting on this page.</p>
    </section>

    <section>
      <h2>8. Contact</h2>
      <p>If you have any questions about these Terms and Conditions, please <a href="gz-contact_us.php">contact us here</a>.</p>
    </section>
  </main>

<?php include_once 'gz-footer.php'; ?>
