<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- <meta http-equiv="refresh" content="8"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle ?></title>
  <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT"/>
  <meta http-equiv="pragma" content="no-cache" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    :root {
      --bg-color: #ffffff;
      --text-color: #333333;
      --card-bg: #f5f5f5;
      --sidebar-bg: #ededed;
      --button-bg: #007bff;
      --button-hover: #0056b3;
    }
    body.dark {
      --bg-color: #121212;
      --text-color: #f0f0f0;
      --card-bg: #1f1f1f;
      --sidebar-bg: #222222;
      --button-bg: #1e90ff;
      --button-hover: #4682b4;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      transition: background 0.3s, color 0.3s;
    }

    body {
      display: flex;
      background-color: var(--bg-color);
      color: var(--text-color);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background-color: var(--sidebar-bg);
      padding: 20px;
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      overflow-y: auto;
      transition: transform 0.3s ease-in-out;
    }

    .sidebar h2 {
      margin-bottom: 20px;
    }

    .sidebar a {
      display: block;
      color: var(--text-color);
      text-decoration: none;
      padding: 10px 0;
      border-bottom: 1.5px solid lightgrey;
    }

    .sidebar a:hover {
      color: var(--button-bg);
    }

    .sidebar-logo{
      display: block;
      position: relative;
      width: 100%;
      border-radius: 30px;
    }

    .copyright{
      color: var(--text-color);
      margin-top: 10px;
      text-align: center;
    }

    #close-btn {
      position: absolute;
      /* top: 55px; */
      right: 15px;
      background: none;
      border: none;
      font-size: 1.3rem;
      cursor: pointer;
      color: inherit;
      display: none;
    }

    /* Content */
    .content {
      flex: 1;
      margin-left: 220px;
      padding: 20px;
      margin-top: 50px
    }

    .items-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .item-card {
      background-color: var(--card-bg);
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .item-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .item-card h3 {
      font-size: 18px;
      margin-bottom: 5px;
    }

    .item-card p {
      font-size: 14px;
      margin-bottom: 10px;
    }

    .item-card .price {
      font-weight: bold;
      color: var(--button-bg);
      margin-bottom: 10px;
    }

    .item-card button {
      background-color: var(--button-bg);
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
      margin-right: 5px;
      transition: background 0.3s;
    }

    .item-card button:hover {
      background-color: var(--button-hover);
    }

    /* Topbar */
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      position: fixed;
      top: 0;
      padding: 10px;
      width: 100%;
      left: 0;
      box-sizing: border-box;
      transition: top 0.4s, background 0.3s;
      background-color: var(--sidebar-bg);
      background: transparent;
    }

    .topbar h1{
      margin-left: 30%;
    }

    .menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 22px;
      cursor: pointer;
    }

    body.dark .menu-btn{
      color: var(--text-white);
    }

    .toggle-mode {
      background-color: var(--button-bg);
      color: #fff;
      border: none;
      padding: 8px 14px;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 50px;
      margin-top: 15vh;
    }

    /* Responsive */
    @media (max-width: 768px) {
      /* .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.active {
        transform: translateX(0);
      } */
      .menu-btn {
        display: block;
      }
      .content {
        margin-left: 0;
      }
      #close-btn {
        display: block;
      }
      .topbar h1{
        margin-right: 10px;
        font-size: 22px;
        
      }
    }
</style>
<body>
  <div class="sidebar hidden" id="sidebar">
    <img class="sidebar-logo" id="siteLogo" src="../assets/logo/myzaria-small-white-logo1-1.png" alt="gozaria logo">
    <button id="close-btn">✕</button>
    <br><br>
    <!-- <h2>Menu</h2> -->
    <a href="../index.php">Home</a>
    <a href="gz-groceries.php">Groceries</a>
    <a href="gz-fastfood.php">Fast Food</a>
    <a href="gz-fish_and_meat.php">Meat & Fish</a>
    <a href="gz-sender.php">Send me</a>
    <a href="gz-rider.php">Order a ride</a>
    <a href="gozaria/gz-contact_us.php">Contact Us</a>
    <a href="gozaria/gz-report_page.php">Report</a>
    <button class="toggle-mode" id="modeToggle" onclick="toggleTheme()">🌙</button>
    
    <p class="copyright">&copy; <?php echo date('Y'); ?> myZaria. <br> All rights reserved.</p>
  </div>
    
  <div class="content">
    <div class="topbar">
      <button class="menu-btn sidebar-toggle" id="menuBtn" onclick="toggleSidebar()">☰</button>
      <h1><?php echo $page; ?></h1>
    </div>