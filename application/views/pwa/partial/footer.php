</main>
  <!-- App Footer -->
        <!-- Updated App Footer with Image Icons -->
        <footer class="app-footer">
            <a href="<?php echo site_url('home'); ?>" class="footer-button">
                <img src="/vendbox.app/public/images/pwa/footer/home.png" 
                    alt="Home" class="footer-icon-img"
                    onerror="this.onerror=null;this.src='/vendbox.app/public/images/menubar/home.png'">
                <span>Home</span>
            </a>
            <a href="<?php echo site_url('items'); ?>" class="footer-button">
                <img src="/vendbox.app/public/images/pwa/footer/items.png" 
                    alt="Items" class="footer-icon-img"
                    onerror="this.onerror=null;this.src='/vendbox.app/public/images/menubar/items.png'">
                <span>Items</span>
            </a>
            <a href="<?php echo site_url('sales'); ?>" class="footer-button">
                <img src="/vendbox.app/public/images/pwa/footer/sales.png" 
                    alt="Sales" class="footer-icon-img"
                    onerror="this.onerror=null;this.src='/vendbox.app/public/images/menubar/sales.png'">
                <span>Sales</span>
            </a>

            <a href="javascript:void(0);" id="logout" class="footer-button logout">
                <img src="/vendbox.app/public/images/pwa/footer/logout.png" 
                alt="Logout" class="footer-icon-img"
                onerror="this.onerror=null;this.src='/vendbox.app/public/images/menubar/logout.png'">
                <span>Logout</span>
            </a>
        </footer>
    </div>

<!-- PWA Handler -->
<script src="/vendbox.app/public/pwa/js/pwa-handler.js"></script>

<!-- Install Button (will be shown/hidden by pwa-handler.js) -->
<button id="install-button" class="install-button">
  Install App
</button>

<!-- Custom Modal Dialog Styles -->
<style>
/* Modal Overlay */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}

.modal-overlay.active {
  opacity: 1;
  visibility: visible;
}

/* Modal Dialog */
.modal-dialog {
  background: white;
  border-radius: 16px;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  transform: translateY(20px);
  transition: transform 0.3s ease;
  overflow: hidden;
}

.modal-overlay.active .modal-dialog {
  transform: translateY(0);
}

/* Modal Header */
.modal-header {
  padding: 20px 20px 10px;
  text-align: center;
  border-bottom: 1px solid #f0f0f0;
}

.modal-title {
  margin: 0;
  font-size: 1.2rem;
  font-weight: 600;
  color: #333;
}

/* Modal Body */
.modal-body {
  
  text-align: center;
  color: #666;
  font-size: 1rem;
  line-height: 1.5;
}

/* Modal Footer */
.modal-footer {
  display: flex;
  border-top: 1px solid #f0f0f0;
}

.modal-button {
  flex: 1;
  padding: 15px;
  border: none;
  background: none;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.2s;
}

.modal-button:focus {
  outline: none;
}

.modal-button.cancel {
  color: #666;
  border-right: 1px solid #f0f0f0;
}

.modal-button.cancel:active {
  background-color: #f9f9f9;
}

.modal-button.logout {
  color: #e74c3c;
  font-weight: 700;
}

.modal-button.logout:active {
  background-color: #fde8e6;
}


/* Online/Offline Indicator */
#online-status {
  position: fixed;
  top: 10px;
  right: 10px;
  padding: 5px 10px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: bold;
  z-index: 1000;
}

#online-status.online {
  background-color: #28a745;
  color: white;
}

#online-status.offline {
  background-color: #dc3545;
  color: white;
}
</style>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="modal-overlay">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 class="modal-title">Logout</h3>
    </div>
    <div class="modal-body">
      <p>Are you sure you want to log out?</p>
    </div>
    <div class="modal-footer">
      <button type="button" class="modal-button cancel">Cancel</button>
      <button type="button" class="modal-button logout">Logout</button>
    </div>
  </div>
</div>

<script>
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get modal elements
    const modal = document.getElementById('logoutModal');
    const logoutBtn = document.getElementById('logout');
    const cancelBtn = modal ? modal.querySelector('.modal-button.cancel') : null;
    const confirmLogoutBtn = modal ? modal.querySelector('.modal-button.logout') : null;
    let logoutForm = null;

    // Function to show modal with animation
    function showModal() {
        if (modal) {
            document.body.style.overflow = 'hidden';
            modal.classList.add('active');
            
            // Set focus to cancel button for better keyboard navigation
            if (cancelBtn) {
                setTimeout(() => {
                    cancelBtn.focus();
                }, 100);
            }
        }
    }


    // Function to hide modal with animation
    function hideModal() {
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
            
            // Return focus to logout button
            if (logoutBtn) {
                setTimeout(() => {
                    logoutBtn.focus();
                }, 100);
            }
        }
    }

    // Function to handle logout
    function performLogout() {
        if (!logoutForm) {
            // Create form element if it doesn't exist
            logoutForm = document.createElement('form');
            logoutForm.method = 'POST';
            logoutForm.action = '<?php echo site_url("home/logout"); ?>';
            
            // Add CSRF token
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '<?php echo $this->security->get_csrf_token_name(); ?>';
            csrf.value = '<?php echo $this->security->get_csrf_hash(); ?>';
            logoutForm.appendChild(csrf);
            
            document.body.appendChild(logoutForm);
        }
        
        // For PWA, ensure we clear any service worker caches
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for (let registration of registrations) {
                    registration.unregister();
                }
                // Submit the form after unregistering service workers
                logoutForm.submit();
            });
        } else {
            // If no service workers, just submit the form
            logoutForm.submit();
        }
    }

    // Add click event listener to the logout button
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showModal();
        });
    }

    // Add click event listener to the cancel button
    if (cancelBtn) {
        cancelBtn.addEventListener('click', hideModal);
    }

    // Add click event listener to the confirm logout button
    if (confirmLogoutBtn) {
        confirmLogoutBtn.addEventListener('click', performLogout);
    }

    // Close modal when clicking outside the dialog
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideModal();
            }
        });
    }

    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (modal && modal.classList.contains('active')) {
            // Close on Escape key
            if (e.key === 'Escape') {
                hideModal();
            }
            // Handle tab navigation within modal
            else if (e.key === 'Tab') {
                const focusableElements = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';
                const modalContent = modal.querySelector('.modal-dialog');
                const focusable = Array.from(modalContent.querySelectorAll(focusableElements));
                
                if (focusable.length === 0) return;
                
                const firstFocusable = focusable[0];
                const lastFocusable = focusable[focusable.length - 1];
                
                if (e.shiftKey) {
                    if (document.activeElement === firstFocusable) {
                        lastFocusable.focus();
                        e.preventDefault();
                    }
                } else {
                    if (document.activeElement === lastFocusable) {
                        firstFocusable.focus();
                        e.preventDefault();
                    }
                }
            }
        }
    });
});
</script>
</script>
</body>
</html>