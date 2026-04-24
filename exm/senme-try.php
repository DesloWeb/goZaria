<?php
// include_once 'incl/no_cache.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Me</title>

<style>
    :root {
        --bg: #fafafa;
        --card-bg: #fff;
        --text-dark: #222;
        --text-light: #fff;
        --overlay: rgba(0,0,0,0.55);
        --accent: #e63946;
        --radius: 12px;
        --shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --bg: #111;
            --card-bg: #1a1a1a;
            --text-dark: #eaeaea;
            --overlay: rgba(0,0,0,0.6);
            --shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
    }

    body {
        margin: 0;
        background: var(--bg);
        font-family: Arial, sans-serif;
    }

    .container {
        max-width: 900px;
        margin: 30px auto;
        padding: 15px;
    }

    /* GRID FOR CARDS */
    .grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }

    .profile-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow);
    }

    .profile-card img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        display: block;
    }

    .intro-box {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 15px;
        box-sizing: border-box;
        background: var(--overlay);
        color: var(--text-light);
    }

    .intro-box h3 {
        margin: 0 0 5px;
        font-size: 1.3em;
    }

    .intro-box p {
        margin: 0;
        font-size: 0.9em;
        line-height: 1.4em;
    }
</style>
</head>

<body>

<div class="container">

    <h2 style="text-align:center; color:var(--text-dark); margin-bottom:25px;">
        Choose Your Preferred Delivery Partner
    </h2>

    <div class="grid">

        <!-- MALE 1 -->
        <div class="profile-card">
            <img src="../assets/images/male1.jpeg" alt="goZaria senders">
            <div class="intro-box">
                <h3>Michael – 29yrs</h3>
                <p>Lekki, Lagos<br>
                   Calm, punctual, and service-focused.  
                   Loves timely deliveries and customer satisfaction.</p>
            </div>
        </div>

        <!-- FEMALE 1 -->
        <a href="#">
            <div class="profile-card">
                <img src="../assets/images/female1.jpeg" alt="goZaria senders">
                <div class="intro-box">
                    <h3>Amara – 26yrs</h3>
                    <p>Gwarimpa, Abuja<br>
                    Friendly and detail-oriented.  
                    Ensures every delivery is handled with care.</p>
                </div>
            </div>
        </a>

        <!-- MALE 2 -->
        <div class="profile-card">
            <img src="../assets/images/male2.jpeg" alt="goZaria senders">
            <div class="intro-box">
                <h3>Tobi – 32yrs</h3>
                <p>Yaba, Lagos<br>
                   Energetic and reliable.  
                   Known for fast, safe, and efficient drop-offs.</p>
            </div>
        </div>

        <!-- FEMALE 2 -->
        <div class="profile-card">
            <img src="../assets/images/female2.jpg" alt="goZaria senders">
            <div class="intro-box">
                <h3>Fiona – 24yrs</h3>
                <p>Port Harcourt<br>
                   Warm personality with excellent communication.  
                   Always professional, always on time.</p>
            </div>
        </div>

    </div>

</div>


<script>
     // Theme handling (keep existing)
    window.addEventListener('load', () => {
      if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    });
</script>
</body>
</html>
