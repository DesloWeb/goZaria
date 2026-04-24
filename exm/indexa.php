<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Progressive Input Reveal</title>
</head>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    form {
      background: white;
      padding: 20px 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      transition: all 0.3s ease;
    }

    input, textarea {
      width: 100%;
      margin-bottom: 12px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    /* Hide all input boxes (except phone) on load */
    .hidden {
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

    button {
      background: #28a745;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: background 0.3s;
    }

    button:hover {
      background: #218838;
    }
  </style>
<body>

  <form id="userForm">
    <input type="text" id="phone" placeholder="Enter your phone number" required>

    <div id="extraFields" class="hidden">
      <input type="text" placeholder="Full Name">
      <input type="text" placeholder="Location">
      <textarea placeholder="Additional Details"></textarea>
      <button type="submit">Submit</button>
    </div>
  </form>

  <!-- <script>
    const phoneInput = document.getElementById('phone');
    const extraFields = document.getElementById('extraFields');

    // Listen for user typing in phone input
    phoneInput.addEventListener('input', () => {
      if (phoneInput.value.trim().length > 0) {
        // Reveal with animation
        extraFields.classList.remove('hidden');
        extraFields.classList.add('visible');
      } else {
        // Hide again if phone input is cleared
        extraFields.classList.remove('visible');
        extraFields.classList.add('hidden');
      }
    });
  </script> -->

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  const phoneInput = $('#phone');
  const extraFields = $('#extraFields');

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
      extraFields.removeClass('visible').addClass('hidden');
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
          $('#extraFields').removeClass('hidden').addClass('visible');
          $('input[placeholder="Full Name"]').val(response.data.full_name);
          $('input[placeholder="Location"]').val(response.data.location);
          $('textarea').val(response.data.location || '');
          console.log('Existing user found.');
        } else {
          // Show empty form for new user
          $('#extraFields').removeClass('hidden').addClass('visible');
          $('input[placeholder="Full Name"]').val('');
          $('input[placeholder="Location"]').val('');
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
</script>


</body>
</html>
