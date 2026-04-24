 <style>
    
    footer {
      text-align: center;
      font-size: 0.9rem;
      padding: 1.5rem;
      color: var(--text-light);
    }
    
    footer a {
      color: #16a34a;
      text-decoration: none;
      margin: 0 10px;
    }

    body.dark footer p{
        color: #f8f8f8;
    }
    
    footer a:hover {
      text-decoration: underline;
    }

    body.dark footer {
      color: var(--text-dark);
      border-top: 1px solid rgba(255,255,255,0.1);
    }
 </style>
 <footer>
    <p>&copy; <?php echo date('Y'); ?> myZaria. All rights reserved.</p>
    <div>
      <a href="../../">Home</a> |
      <a href="gz-privacy_policy.php">Privacy Policy</a> |
      <a href="gz-terms_and_conditions.php">Terms</a> |
      <a href="gz-contact_us.php">Contact us</a>
    </div>
  </footer>

  <script>
      // ✅ Automatically apply saved theme or system preference
    document.addEventListener('DOMContentLoaded', () => {
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const body = document.body;
      const logo = document.getElementById('siteLogo');

      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        body.classList.add('dark');
        logo.src = '../../assets/logo/myzaria-small-black-logo1-1.png';
      } else {
        logo.src = '../../assets/logo/myzaria-small-white-logo1-1.png';
      }
    });
  </script>
</body>
</html>
