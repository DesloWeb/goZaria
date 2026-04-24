<?php
 /*  ini_set('display_errors', 1);
  error_reporting(E_ALL); */

  require_once '../incl/contrl/conn.php';
  require_once '../incl/contrl/middleware/csrf.php';
  
  $csrf_token = generate_csrf_token(); // your PDO connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>myZaria | Order a ride</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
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
        --sidebar-bg: #ffffff;
    }

    body.dark {
        --bg: #111;
        --card-bg: #1a1a1a;
        --text-dark: #eaeaea;
        --overlay: rgba(0,0,0,0.6);
        --shadow: 0 4px 12px rgba(0,0,0,0.4);
        --sidebar-bg: #151515;
    }

    body {
        margin: 0;
        background: var(--bg);
        font-family: Arial, sans-serif;
        transition: 0.3s ease;
    }

    /* SIDEBAR */
    .sidebar {
        width: 20px;
        height: 100vh;
        background: var(--sidebar-bg);
        color: var(--text-dark);
        padding: 20px;
        box-shadow: var(--shadow);
        position: fixed;
        left: 0;
        top: 0;
        transition: transform .3s ease;
        z-index: 999;
    }

    

    /* CONTENT WRAPPER */
    /* .content {
        margin-left: 260px;
        padding: 20px;
        transition: .3s ease;
        background-color: tan;
        box-sizing: border-box;
        overflow: hidden;
        margin-top: -30px;
    } */

    @media (max-width: 652px){
        .content{
            padding: 3px;
            /* background-color: orange; */
        }
    }

    @media (max-width: 900px) {
        .sidebar {
            transform: translateX(-220px);
        }
        .sidebar-toggle {
            display: block;
        }
        .content {
            margin-left: 0;
            width: 70%;
            float: right;
        }
    }
    @media (max-width: 835px) {
        /* .sidebar {
            transform: translateX(0);
            width: 25%;
        } */
    }

    .expand{
        width: 100%;
        transition: .3s ease-in-out;
    }

    h2 {
        text-align:center; 
        color:var(--text-dark); 
        margin-bottom:25px;
    }

    
    .profile-card {
        background: var(--card-bg);
        border-radius: var(--radius);
        overflow: hidden;
        position: relative;
        box-shadow: var(--shadow);
        transition: transform .35s ease, opacity .3s ease;
        cursor: pointer;
    }

    .profile-card.enlarged {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 350px;
        height: 500px;
        transform: translate(-50%, -50%) scale(1.05);
        z-index: 999;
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
        padding: 10px;
        box-sizing: border-box;
        background: var(--overlay);
        color: var(--text-light);
        font-size: 15px;
    }

    /* FORM POPUP */
    .form-box {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        width: 320px;
        transform: translate(-50%, -50%);
        background: var(--card-bg);
        padding: 20px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        z-index: 1000;
        animation: fadeIn .4s ease;
        opacity: .8;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translate(-50%, -45%);}
        to {opacity: 1; transform: translate(-50%, -50%);}
    }

    .form-box h3 {
        margin-top: 0;
    }

    .form-box input, textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .cancel-btn {
        background: #444;
        color: white;
        padding: 10px;
        width: 100%;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 10px;
    }

    /* THEME SWITCHER */
    .theme-btn {
        position: fixed;
        right: 20px;
        bottom: 20px;
        background: var(--accent);
        color: white;
        padding: 12px 15px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        box-shadow: var(--shadow);
    }
    .active{
        transform: translateX(0);
    }
    span{
        color: red;
        display: none;
    }
</style>
<body>

<div class="content expand" id="content">
    
    <?php include_once 'sidebar.php'; ?>

    <h2>Choose Your Preferred Rider</h2>

    <div class="grid" id="profileGrid" onclick="">

        <!-- CARDS -->

       <?php

            try {
                $stmt = $pdo->prepare("SELECT * FROM rider_profile ORDER BY rider_name ASC");
                $stmt->execute();
                $riders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                echo "Database Error: " . $e->getMessage();
                exit;
            }
            ?>

            <!-- Rider Profile Cards -->
            <?php foreach ($riders as $rider): ?>

                <?php
                    // Prepare values
                    $name      = htmlspecialchars($rider['rider_name']);
                    $age       = htmlspecialchars($rider['rider_age']);
                    $location  = htmlspecialchars($rider['rider_location']);
                    $vehicle  = htmlspecialchars($rider['rider_vehicle']);
                    $phone     = htmlspecialchars($rider['rider_phone']);
                    $email     = htmlspecialchars($rider['rider_email']);
                    $photo     = htmlspecialchars($rider['rider_photo']);
                    $desc      = htmlspecialchars($rider['rider_description']);

                    // For data-name attribute format: "Name – Location"
                    $dataName  = $name . " – " . $location ." " .$vehicle;
                ?>

                <div class="profile-card" data-name="<?php echo $dataName; ?>">
                    <img src="<?php echo $photo; ?>" alt="<?php echo $name; ?>">

                    <div class="intro-box">
                        <h3><?php echo $name . " – " . $vehicle . " Rider"; ?></h3>
                        <h5><?php echo $location; ?></h5>
                        <span><?php echo $phone; ?></span>
                        <span><?php echo $email; ?></span>
                        <span><?php echo $vehicle; ?></span>
                        <br>
                        <p><?php echo $desc; ?></p>
                    </div>
                </div>

            <?php endforeach; ?>

    </div>
</div>

<!-- POPUP FORM -->
<div class="form-box" id="formBox">
    <h3 id="formTitle"></h3>

    <form id="sendMeForm">
        <input type="text" name="sender_phone" id="phone" placeholder="Phone Number" required>
        <div id="extraFields" class="hidden">
            <input type="text" name="sender_name" id="full_name" placeholder="Full Name" required>
            <input type="text" name="sender_address" placeholder="Pick up address" required>
            <!-- <textarea name="errand" id="errand" placeholder="pick up location" required></textarea> -->
        </div>
        <input type="hidden" name="partner" id="partnerField">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
        <input type="hidden" name="partner_name" id="partner_name">
        <input type="hidden" name="partner_phone" id="partner_phone">
        <input type="text" name="website" value="" style="display:none">
        <input type="hidden" name="partner_email" id="partner_email">
        <input type="hidden" name="partner_location" id="partner_location">
        <input type="hidden" name="partner_vehicle" id="partner_vehicle">
        <input type="hidden" name="partner_description" id="partner_description">
        <input type="hidden" name="partner_photo" id="partner_photo">
        <button class="cancel-btn" type="button" onclick="cancelForm()">Cancel</button>
        <button type="submit" style="margin-top:10px; width:100%; padding:10px; background:var(--accent); border:none; border-radius:8px; color:white; cursor:pointer;">Submit</button>
    </form>
</div>


<!-- THEME SWITCH BUTTON -->
<!-- <div class="theme-btn" onclick="toggleTheme()">🌓</div> -->

<style>
    .content {
        margin-left: 10%;
        padding: 20px;
        transition: .3s ease;
        /* background-color: tan; */
        box-sizing: border-box;
        /* overflow: hidden; */
        margin-top: 0;
    }
    /* GRID FOR CARDS */
    .grid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        transition: .3s ease;
        box-sizing: border-box;
        padding: 10px;
        overflow: hidden;
        /* background-color: antiquewhite; */
    }
    @media (max-width: 900px) {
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
        margin-top: -100px;
        margin-right: -5px;
      }
    }

    @media (max-width: 640px) {
        .grid{
            /* display: block; */
            margin-left: -150px;
            margin-right: -50px;
        }
        h2{
            font-size: 15px;
            display: block;
            margin-left: -120px;
        }
    }

    .hide {
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: all 0.6s ease;
    }
    
    .visible {
      opacity: 1;
      max-height: 500px;
      transition: all 0.6s ease;
    }

    .visible input, .visible textarea{
      opacity: 1;
      max-height: 500px;
      transition: all 0.6s ease;
      padding: 10px;
      border: 1px solid var(--border);
      border-radius: 6px;
      background: transparent;
      color: inherit;
      font-size: 1rem;
      width: 97%;
      margin: 10px 0;
    }

    .hidefast{
      visibility: hidden;
    }
</style>

<script>
    
    const menuBtn = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('close-btn');

    menuBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
    });

    closeBtn.addEventListener('click', () => {
      sidebar.classList.remove('active');
      document.getElementById('content').classList.remove('expand');
    });

    /* SIDEBAR TOGGLE */
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('hidden');
        document.getElementById('content').classList.toggle('expand');
    }

    /* THEME SWITCHER */
    function toggleTheme() {
        document.body.classList.toggle('dark');
        localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
    }

    window.onload = () => {
        if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    };

    /* PROFILE CLICK LOGIC */
    const cards = document.querySelectorAll('.profile-card');
    const formBox = document.getElementById('formBox');
    const formTitle = document.getElementById('formTitle');

    cards.forEach(card => {
        card.addEventListener('click', () => {
            cards.forEach(c => c.style.opacity = '0');   // hide other cards
            card.style.opacity = '1';

            card.classList.add('enlarged');
            formTitle.textContent = card.dataset.name;
            formBox.style.display = 'block';
    
            senderNme = card.childNodes[3].childNodes[1].innerHTML;
            senderPhn = card.childNodes[3].childNodes[5].innerHTML;
            senderEml = card.childNodes[3].childNodes[7].innerHTML;
            senderLoc = card.childNodes[3].childNodes[3].innerHTML;
            senderNote = card.childNodes[3].childNodes[13].innerHTML;
            senderVhcl = card.childNodes[3].childNodes[9].innerHTML;
            senderImg = card.childNodes[1].getAttribute('src');
            // alert(senderVhcl);
            document.getElementById('partner_name').setAttribute('value', senderNme);
            document.getElementById('partner_phone').setAttribute('value', senderPhn);
            document.getElementById('partner_email').setAttribute('value', senderEml);
            document.getElementById('partner_location').setAttribute('value', senderLoc);
            document.getElementById('partner_vehicle').setAttribute('value', senderVhcl);
            document.getElementById('partner_description').setAttribute('value', senderNote);
            document.getElementById('partner_photo').setAttribute('value', senderImg);
            // document.getElementById('').setAttribute('value', '');
        });
    });

    /* CANCEL ACTION */
    function cancelForm() {
        formBox.style.display = 'none';
        cards.forEach(c => {
            c.classList.remove('enlarged');
            c.style.opacity = '1';
        });
    }


    document.getElementById("sendMeForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
        const response = await fetch("../incl/contrl/riderorder_handler.php", {
            method: "POST",
            body: formData
        });

        const res = await response.json();

        if (res.status === "success") {

            Swal.fire({
                icon: "success",
                title: "Request Submitted",
                html: `
                    <strong>${res.details.sender}</strong>, your request was received.<br><br>
                    <b>Phone:</b> ${res.details.phone}<br>
                    <b>Summary:</b> ${res.details.summary}
                `,
                confirmButtonColor: "#00a65a",
                timer: 5000,
                timerProgressBar: true
            });

            form.reset();

             // 🔁 Reload page after 4 seconds
            setTimeout(() => {
                window.location.reload();
            }, 4000);


        } else {
            Swal.fire("Oops!", res.message, "error");
        }

    } catch (error) {
        Swal.fire("Network Error", "Please try again later.", "error");
    }
});

//code for auto-fill data
  $(document).ready(function () {
  const phoneInput = $('#phone');
  const extraFields = $('#extraFields');
  extraFields.addClass('hide');

  // Trigger AJAX when user finishes typing or leaves the field
  let typingTimer;
  const doneTypingInterval = 600;

  phoneInput.on('input', function () {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(checkUser, doneTypingInterval);
  });

  function checkUser() {
    const phone = phoneInput.val().trim();
    if (phone.length === 0) {
      extraFields.removeClass('visible').addClass('hide');
      return;
    }

    $.ajax({
      url: '../incl/contrl/check_user.php',
      type: 'POST',
      data: { phone },
      dataType: 'json',
      success: function (response) {
        if (response.status === 'found') {
          // Prefill user data if found
          $('#extraFields').removeClass('hide').addClass('visible');
          $('input[name="sender_name"]').val(response.data.full_name);
          $('input[name="sender_address"]').val(response.data.location || '');
        //   $('textarea').val(response.data.location || '');
          console.log('Existing user found.');
        } else {
          // Show empty form for new user
          $('#extraFields').removeClass('hide').addClass('visible');
          $('input[placeholder="Full Name"]').val('');
          // $('input[placeholder="Location"]').val('');
          $('textarea').val('');
          console.log('New user — please fill in details.');
        }
      },
      error: function () {
        alert('Error checking user. Please try again.');
      }
    });
  }
});

 // Keep theme persistent
     document.addEventListener('DOMContentLoaded', () => {
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const body = document.body;
      const logo = document.getElementById('siteLogo');

      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        body.classList.add('dark');
        logo.src = '../assets/logo/gozaria-small-black-logo1-1.png';
      } else {
        logo.src = '../assets/logo/gozaria-small-white-logo1-1.png';
      }
    });
</script>
</body>
</html>
