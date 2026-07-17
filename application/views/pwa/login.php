<!doctype html>
<html lang="<?php echo current_language_code(); ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#e61010">
  <title><?php echo $this->config->item('company') . ' | Login'; ?></title>
  <link rel="manifest" href="<?php echo base_url('pwa/manifest.json'); ?>">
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
      -webkit-tap-highlight-color: transparent;
    }

    /* Main Login Card */
    .login-card {
      width: 100%;
      max-width: 100%;
      background: white;
      border-radius: 16px;
      box-shadow: var(--card-shadow);
      overflow: hidden;
    }

    /* Logo Section */
    .logo-section {
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: var(--secondary-color);
      text-align: center;
    }
    
    .company-logo {
      max-width: 80%;
      max-height: 100px;
      margin-bottom: 20px;
      object-fit: contain;
    }

    /* User Section */
    .user-section {
      padding: 20px;
      display: flex;
      flex-direction: column;
    }
    
    .user-section h3 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
      font-size: 1.3rem;
    }

    /* User Grid */
    .user-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 12px;
      width: 100%;
    }
    
    .user-card {
      padding: 15px;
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
    
    .user-card:active {
      transform: translateY(-3px);
    }
    
    .user-card.selected {
      border-color: var(--primary-color);
      background: #f0f7ff;
    }
    
    .user-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      font-weight: bold;
      margin-bottom: 10px;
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
      max-width: 320px;
      padding: 25px;
      text-align: center;
      box-shadow: var(--card-shadow);
      margin: 20px;
    }
    
    .pin-display {
      font-size: 1.8rem;
      letter-spacing: 8px;
      margin: 20px 0;
      padding: 12px;
      background: var(--secondary-color);
      border-radius: 10px;
      min-height: 55px;
    }
    
    .keypad {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
    }
    
    .keypad-btn {
      height: 60px;
      font-size: 1.3rem;
      border-radius: 10px;
      border: none;
      background: #f1f1f1;
      cursor: pointer;
      transition: all 0.1s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      -webkit-user-select: none;
      user-select: none;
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

    /* Install Prompt */
    .install-prompt {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 15px;
      z-index: 1000;
      max-width: 90%;
    }
    
    .install-prompt button {
      background: var(--primary-color);
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
    }

    /* Ensure full viewport coverage */
    html, body {
    height: 100%;
    width: 100%;
    overflow: hidden;
    margin: 0;
    padding: 0;
    }

    /* Prevent address bar showing on mobile */
    @media (display-mode: standalone) {
    body {
        overscroll-behavior-y: contain;
    }
    }

    /* Prevent pull-to-refresh */
    body {
    overscroll-behavior-y: none;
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
  </style>
</head>

<body>
  <!-- Main Login Card -->
  <div class="login-card">
    <!-- Logo Section -->
    <div class="logo-section">
      <?php if ($this->Appconfig->get('company_logo')): ?>
        <img class="company-logo" src="<?php echo base_url('uploads/' . $this->Appconfig->get('company_logo')); ?>" alt="Company Logo">
      <?php else: ?>
        <img class="company-logo" src="images/logo.png" alt="Company Logo">
      <?php endif; ?>
      <h2>Welcome</h2>
      <p>Select your account to continue</p>
    </div>
    
    <!-- User Selection -->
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
  </div>
  
  <!-- PIN Entry Modal -->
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
  
  <!--set a session flash message on error:-->
  <?php $this->session->set_flashdata('error', $this->lang->line('login_invalid_pin')); ?>          

  <!-- Hidden Login Form -->
  <?php echo form_open('login', ['id' => 'pin-login-form']); ?>
    <input type="hidden" id="selectedUsername" name="username">
    <input type="password" id="pinCode" name="password" maxlength="4" autocomplete="off">
  <?php echo form_close(); ?>

  <!-- Install Prompt (will be shown by JS) -->
  <div class="install-prompt" id="installPrompt" style="display: none;">
    <span>Install app for better experience</span>
    <button id="installButton">Install</button>
  </div>

  <div id="toast" class="toast-notification"></div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const userCards = document.querySelectorAll('.user-card');
    const pinModal = document.getElementById('pinModal');
    const pinDisplay = document.getElementById('pinDisplay');
    const selectedUserName = document.getElementById('selectedUserName');
    const pinCodeInput = document.getElementById('pinCode');
    const usernameInput = document.getElementById('selectedUsername');
    const loginForm = document.getElementById('pin-login-form');
    const keypadButtons = document.querySelectorAll('.keypad-btn');
    const installPrompt = document.getElementById('installPrompt');
    const installButton = document.getElementById('installButton');
    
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
        button.addEventListener('click', () => {
            const number = button.dataset.number;
            const action = button.dataset.action;

            if (number) {
                handleNumberInput(number);
            } else if (action) {
                handleAction(action);
            }
        });
    });

    function handleNumberInput(number) {
        if (pinCodeInput.value.length >= 4) return;

        pinCodeInput.value += number;
        pinDisplay.textContent = '*'.repeat(pinCodeInput.value.length);

        if (pinCodeInput.value.length === 4) {
            verifyPin();
        }
    }

    function handleAction(action) {
        if (action === 'clear') {
            pinCodeInput.value = '';
            pinDisplay.textContent = '';
        } else if (action === 'backspace') {
            pinCodeInput.value = pinCodeInput.value.slice(0, -1);
            pinDisplay.textContent = '*'.repeat(pinCodeInput.value.length);
        }
    }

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

    // PWA Installation Prompt
    let deferredPrompt;
    
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        installPrompt.style.display = 'flex';
    });
    
    installButton.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        installPrompt.style.display = 'none';
        deferredPrompt = null;
    });
    
    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('<?php echo base_url('pwa/service-worker.js'); ?>')
                .then(registration => {
                    console.log('ServiceWorker registration successful');
                })
                .catch(err => {
                    console.log('ServiceWorker registration failed: ', err);
                });
        });
    }
});
</script>

</body>
</html>