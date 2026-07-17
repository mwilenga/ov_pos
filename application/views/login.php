<html lang="<?php echo current_language_code(); ?>">

<head>
  <meta charset="utf-8">
  <base href="<?php echo base_url(); ?>">
  <title><?php echo $this->config->item('company') . '&nbsp;|&nbsp;' . $this->lang->line('common_software_short')  . '&nbsp;|&nbsp;' .  $this->lang->line('login_login'); ?></title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <meta content="noindex, nofollow" name="robots">
  <link href="images/favicon.ico" rel="shortcut icon" type="image/x-icon">
  <link href="<?php echo 'dist/bootswatch-5/' . (empty($this->config->item('theme')) || 'paper' == $this->config->item('theme') || 'readable' == $this->config->item('theme') ? 'flatly' : $this->config->item('theme')) . '/bootstrap.min.css'; ?>" rel="stylesheet" type="text/css">
  <link rel="stylesheet" type="text/css" href="css/login.min.css"/>
  <meta content="#2c3e50" name="theme-color">
  <style>
    :root {
      --primary-color: #e61010;
      --secondary-color: #f8f9fa;
      --card-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      background: #f5f5f5;
      font-family: 'Segoe UI', Roboto, sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    /* Main Login Card */
    .login-card {
      width: 100%;
      max-width: 1000px;
      background: white;
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      overflow: hidden;
      display: flex;
      flex-direction: row;
    }

    /* Logo Section */
    .logo-section {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: var(--secondary-color);
      text-align: center;
    }
    
    .company-logo {
      max-width: 80%;
      max-height: 120px;
      margin-bottom: 30px;
      object-fit: contain;
    }

    /* User Section */
    .user-section {
      flex: 1;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }
    
    .user-section h3 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-size: 1.5rem;
    }

    /* User Grid */
    .user-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 15px;
      width: 100%;
    }
    
    .user-card {
      padding: 20px;
      border-radius: 12px;
      background: white;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
      border: 2px solid #eee;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    
    .user-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--card-shadow);
    }
    
    .user-card.selected {
      border-color: var(--primary-color);
      background: #f0f7ff;
    }
    
    .user-avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: bold;
      margin-bottom: 15px;
    }

    /* PIN Modal */
    .pin-modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(5px);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 100;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }
    
    .pin-modal.active {
      opacity: 1;
      pointer-events: all;
    }
    
    .pin-dialog {
      background: white;
      border-radius: 16px;
      width: 100%;
      max-width: 350px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--card-shadow);
      margin: 20px;
    }
    
    .pin-display {
      font-size: 2rem;
      letter-spacing: 10px;
      margin: 25px 0;
      padding: 15px;
      background: var(--secondary-color);
      border-radius: 10px;
      min-height: 60px;
    }
    
    .keypad {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }
    
    .keypad-btn {
      height: 70px;
      font-size: 1.5rem;
      border-radius: 10px;
      border: none;
      background: #f1f1f1;
      cursor: pointer;
      transition: all 0.1s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .keypad-btn:active {
      transform: scale(0.95);
    }
    
    .keypad-btn.clear {
      background: #ffc107;
    }
    
    .keypad-btn.backspace {
      background: #dc3545;
      color: white;
    }

    /* Hidden Form */
    #pin-login-form {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }

    /* Responsive Breakpoints */
    @media (max-width: 768px) {
      .login-card {
        flex-direction: column;
        max-width: 500px;
      }
      
      .logo-section, .user-section {
        padding: 30px;
      }
      
      .user-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    
    @media (max-width: 480px) {
      body {
        padding: 10px;
      }
      
      .login-card {
        border-radius: 12px;
      }
      
      .user-grid {
        grid-template-columns: 1fr;
      }
      
      .keypad-btn {
        height: 60px;
        font-size: 1.3rem;
      }
      
      .pin-dialog {
        padding: 20px;
      }
    }
    /* Toast Notification Styles */
    .toast-notification {
        position: fixed;
        top: 30px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #ff4444; /* Red color for error */
        color: white;
        padding: 12px 24px;
        border-radius: 4px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.16);
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease;
        max-width: 80%;
        text-align: center;
    }

    .toast-notification.show {
        opacity: 1;
    }
    .login-logo{
      justify-content: end;
    }

  </style>
</head>

<body class="bg-light d-flex">
  <main class="d-flex justify-content-around align-items-center flex-grow-1">
    <?php if ($this->config->item('login_form') == 'pin_code'): ?>
      <!-- PIN Code Login - Keep your existing style exactly as is -->
      <div class="login-card">
        <!-- Your existing pin-code login HTML here -->
        <div class="logo-section">
        
          <?php if ($this->Appconfig->get('company_logo')): ?>
            <img class="company-logo" src="<?php echo base_url('uploads/' . $this->Appconfig->get('company_logo')); ?>" alt="Company Logo">
          <?php else: ?>
            <img class="company-logo" src="images/logo.png" alt="Company Logo">
          <?php endif; ?>
          <h2>Welcome</h2>
          <p>Select your account to continue</p>
          <span class="login-logo">
            <img src="images/vendbox_logo.png" alt="VENDBOX" width="140" height="50">
          </span>
        </div>
        <div>
        </div>
        <?php if (isset($employees)): ?>
          <div class="user-section">
            <h3>Available Users</h3>
            <div class="user-grid">
              <?php foreach ($employees as $user): ?>
                <div class="user-card" 
                     data-user-id="<?php echo $user['person_id']; ?>"
                     data-username="<?php echo $user['username']; ?>">
                  <div class="user-avatar">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                  </div>
                  <div>
                    <strong><?php echo $user['username']; ?></strong>
                    <div class="text-muted">
                      <?php echo trim($user['first_name'] . ' ' . $user['last_name']); ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
        
        <!-- Rest of your pin-code HTML -->
      </div>
    <?php else: ?>
      <!-- Original Username/Password Login Form -->
      <div class="container-login container-fluid d-flex flex-column flex-md-row bg-body shadow rounded m-3 p-4 p-md-0">
        <div class="box-logo d-flex flex-column justify-content-center align-items-center border-end px-4 pb-3 p-md-4">
          <?php if ($this->Appconfig->get('company_logo')): ?>
            <img class="logo w-100" src="<?php echo base_url('uploads/' . $this->Appconfig->get('company_logo')); ?>" alt="<?php echo $this->lang->line('common_logo') . '&nbsp;' . $this->config->item('company'); ?>">
          <?php else: ?>
            <img src="images/logo.png" alt="VENDBOX" width="300" height="300">
          <?php endif; ?>
        </div>
        
        <section class="box-login d-flex flex-column justify-content-center align-items-center p-md-4">
          <h3 class="text-center m-0"><?php echo $this->lang->line('login_welcome', $this->lang->line('common_software_short')); ?></h3>
          
          <?php if (validation_errors()): ?>
            <div class="alert alert-danger mt-3">
              <?php echo validation_errors(); ?>
            </div>
          <?php endif; ?>
          
          <?php if (!$this->migration->is_latest()): ?>
            <div class="alert alert-info mt-3">
              <?php echo $this->lang->line('login_migration_needed', $this->config->item('application_version')); ?>
            </div>
          <?php endif; ?>
          
          <?php echo form_open('login'); ?>
            <?php if (empty($this->config->item('login_form')) || 'floating_labels'==($this->config->item('login_form'))): ?>
              <div class="form-floating mt-3">
                <input class="form-control" id="input-username" name="username" type="text" placeholder="<?php echo $this->lang->line('login_username'); ?>">
                <label for="input-username"><?php echo $this->lang->line('login_username'); ?></label>
              </div>
              <div class="form-floating mb-3">
                <input class="form-control" id="input-password" name="password" type="password" placeholder="<?php echo $this->lang->line('login_password'); ?>">
                <label for="input-password"><?php echo $this->lang->line('login_password'); ?></label>
              </div>
            <?php elseif ('input_groups'==($this->config->item('login_form'))): ?>
              <div class="input-group mt-3">
                <span class="input-group-text" id="input-username">
                  <svg class="bi" fill="currentColor" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                    <title><?php echo $this->lang->line('common_icon') . '&nbsp;' . $this->lang->line('login_username'); ?></title>
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                  </svg>
                </span>
                <input class="form-control" name="username" type="text" placeholder="<?php echo $this->lang->line('login_username'); ?>" aria-label="<?php echo $this->lang->line('login_username'); ?>" aria-describedby="input-username">
              </div>
              <div class="input-group mb-3">
                <span class="input-group-text" id="input-password">
                  <svg class="bi" fill="currentColor" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                    <title><?php echo $this->lang->line('common_icon') . '&nbsp;' . $this->lang->line('login_password'); ?></title>
                    <path d="M3.5 11.5a3.5 3.5 0 1 1 3.163-5H14L15.5 8 14 9.5l-1-1-1 1-1-1-1 1-1-1-1 1H6.663a3.5 3.5 0 0 1-3.163 2zM2.5 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                  </svg>
                </span>
                <input class="form-control" name="password" type="password" placeholder="<?php echo $this->lang->line('login_password'); ?>" aria-label="<?php echo $this->lang->line('login_password'); ?>" aria-describedby="input-password">
              </div>
            <?php endif; ?>
            
            <?php if($this->config->item('gcaptcha_enable')): ?>
              <script src="https://www.google.com/recaptcha/api.js"></script>
              <div class="g-recaptcha mb-3" align="center" data-sitekey="<?php echo $this->config->item('gcaptcha_site_key'); ?>"></div>
            <?php endif; ?>
            
            <div class="d-grid">
              <button class="btn btn-lg btn-primary" name="login-button" type="submit"><?php echo $this->lang->line('login_go'); ?></button>
            </div>
          <?php echo form_close(); ?>
        </section>
      </div>
    <?php endif; ?>
  </main>
  
  <!--footer class="d-flex justify-content-center flex-shrink-0 text-center">
    <div class="footer container-fluid bg-body rounded shadow p-3 mb-md-4 mx-md-3">
      <span class="text-muted">
        <img src="images/vendbox_logo.png" alt="VENDBOX" width="140" height="50">
      </span>
    </div>
  </footer-->

  <?php if ($this->config->item('login_form') == 'pin_code'): ?>
    <!-- PIN Entry Modal (only for pin-code login) -->
    <div class="pin-modal" id="pinModal">
      <div class="pin-dialog">
        <h3>Enter Your PIN</h3>
        <p>For: <span id="selectedUserName"></span></p>
        <div id="pinDisplay" class="pin-display"></div>
        <div class="keypad">
          <button class="keypad-btn" data-number="1">1</button>
          <button class="keypad-btn" data-number="2">2</button>
          <button class="keypad-btn" data-number="3">3</button>
          <button class="keypad-btn" data-number="4">4</button>
          <button class="keypad-btn" data-number="5">5</button>
          <button class="keypad-btn" data-number="6">6</button>
          <button class="keypad-btn" data-number="7">7</button>
          <button class="keypad-btn" data-number="8">8</button>
          <button class="keypad-btn" data-number="9">9</button>
          <button class="keypad-btn clear" data-action="clear">Clear</button>
          <button class="keypad-btn" data-number="0">0</button>
          <button class="keypad-btn backspace" data-action="backspace">⌫</button>
        </div>
      </div>
    </div>

    <!-- Hidden Login Form (only for pin-code login) -->
    <?php echo form_open('login', ['id' => 'pin-login-form']); ?>
      <input type="hidden" id="selectedUsername" name="username">
      <input type="password" id="pinCode" name="password" maxlength="4" autocomplete="off">
    <?php echo form_close(); ?>
    
    <div id="toast" class="toast-notification"></div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Your existing pin-code JavaScript here
        const userCards = document.querySelectorAll('.user-card');
        const pinModal = document.getElementById('pinModal');
        const pinDisplay = document.getElementById('pinDisplay');
        const selectedUserName = document.getElementById('selectedUserName');
        const pinCodeInput = document.getElementById('pinCode');
        const usernameInput = document.getElementById('selectedUsername');
        const loginForm = document.getElementById('pin-login-form');
        const keypadButtons = document.querySelectorAll('.keypad-btn');
        
        // Create toast element
        const toast = document.createElement('div');
        toast.id = 'toast-notification';
        toast.className = 'toast-notification';
        document.body.appendChild(toast);

        // Toast notification function
        function showToast(message, isError = true) {
            toast.textContent = message;
            toast.style.backgroundColor = isError ? '#ff4444' : '#4CAF50';
            toast.classList.add('show');
            
            // Haptic feedback on mobile for errors
            if (isError && navigator.vibrate) {
                navigator.vibrate(200);
            }
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // User selection
        userCards.forEach(card => {
          card.addEventListener('click', function() {
            // Update selected user
            userCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            
            // Set username
            const username = this.dataset.username;
            usernameInput.value = username;
            selectedUserName.textContent = username;
            
            // Reset PIN
            pinCodeInput.value = '';
            pinDisplay.textContent = '';
            
            // Show modal
            pinModal.classList.add('active');
          });
        });
        
        // Keypad functionality
        keypadButtons.forEach(button => {
          button.addEventListener('click', function() {
            const number = this.dataset.number;
            const action = this.dataset.action;
            
            if (number) {
              if (pinCodeInput.value.length < 4) {
                pinCodeInput.value += number;
                pinDisplay.textContent = '*'.repeat(pinCodeInput.value.length);
                
                // Auto-submit when 4 digits entered
                if (pinCodeInput.value.length === 4) {
                  verifyPin();
                }
              }
            } 
            else if (action === 'clear') {
              pinCodeInput.value = '';
              pinDisplay.textContent = '';
            } 
            else if (action === 'backspace') {
              pinCodeInput.value = pinCodeInput.value.slice(0, -1);
              pinDisplay.textContent = '*'.repeat(pinCodeInput.value.length);
            }
          });
        });
        
        function verifyPin() {
          showToast('Verifying...', false);

          fetch(loginForm.action, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/x-www-form-urlencoded',
                  'X-Requested-With': 'XMLHttpRequest'
              },
              body: new URLSearchParams(new FormData(loginForm))
          })
          .then(response => response.json())
          .then(data => {
              if (data.success) {
                  window.location.href = data.redirect || '/home';
              } else {
                  showToast(data.message || 'Invalid PIN');
                  pinCodeInput.value = '';
                  pinDisplay.textContent = '';
              }
          })
          .catch(() => {
              showToast('Connection error. Please try again.');
              pinCodeInput.value = '';
              pinDisplay.textContent = '';
          });
        }

        // Close modal when clicking outside
        pinModal.addEventListener('click', function(e) {
          if (e.target === pinModal) {
            pinModal.classList.remove('active');
          }
        });
      });
    </script>
  <?php endif; ?>
</body>
</html>