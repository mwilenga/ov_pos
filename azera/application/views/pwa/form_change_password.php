<div class="pwa-container">
  <div class="pwa-header">
    <h2><?php echo $this->lang->line('employees_change_password'); ?></h2>
  </div>

  <div id="required_fields_message" class="pwa-alert pwa-alert-info">
    <?php echo $this->lang->line('common_fields_required_message'); ?>
  </div>

  <ul id="error_message_box" class="pwa-alert pwa-alert-danger" style="display:none;"></ul>

  <?php echo form_open('home/save/'.$person_info->person_id, array('id'=>'employee_form', 'class'=>'pwa-form')); ?>
  
    <div class="pwa-form-group">
      <label for="username" class="pwa-label required">
        <?php echo $this->lang->line('employees_username'); ?>
      </label>
      <div class="pwa-input-group">
        <span class="pwa-input-icon">👤</span>
        <input type="text" name="username" id="username" class="pwa-input" 
               value="<?php echo $person_info->username; ?>" readonly>
      </div>
    </div>

    <?php $password_required = $person_info->person_id == "" ? 'required' : ''; ?>

    <div class="pwa-form-group">
      <label for="current_password" class="pwa-label <?php echo $password_required; ?>">
        <?php echo $this->lang->line('employees_current_password'); ?>
      </label>
      <div class="pwa-input-group">
        <span class="pwa-input-icon">🔒</span>
        <input type="password" name="current_password" id="current_password" 
               class="pwa-input" <?php echo $password_required; ?>>
      </div>
    </div>

    <div class="pwa-form-group">
      <label for="password" class="pwa-label <?php echo $password_required; ?>">
        <?php echo $this->lang->line('employees_password'); ?>
      </label>
      <div class="pwa-input-group">
        <span class="pwa-input-icon">🔑</span>
        <input type="password" name="password" id="password" 
               class="pwa-input" <?php echo $password_required; ?>>
      </div>
    </div>

    <div class="pwa-form-group">
      <label for="repeat_password" class="pwa-label <?php echo $password_required; ?>">
        <?php echo $this->lang->line('employees_repeat_password'); ?>
      </label>
      <div class="pwa-input-group">
        <span class="pwa-input-icon">🔑</span>
        <input type="password" name="repeat_password" id="repeat_password" 
               class="pwa-input" <?php echo $password_required; ?>>
      </div>
    </div>

    <div class="pwa-form-actions">
      <button type="submit" class="pwa-button pwa-button-primary">
        <?php echo $this->lang->line('common_submit'); ?>
      </button>
    </div>
  <?php echo form_close(); ?>
</div>

<style>
  .pwa-container {
    max-width: 100%;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }

  .pwa-header {
    margin-bottom: 20px;
    text-align: center;
  }

  .pwa-header h2 {
    color: #333;
    font-size: 1.5rem;
    margin: 0;
  }

  .pwa-alert {
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 20px;
  }

  .pwa-alert-info {
    background-color: #e7f4ff;
    color: #0066cc;
  }

  .pwa-alert-danger {
    background-color: #ffebee;
    color: #c62828;
  }

  .pwa-form-group {
    margin-bottom: 20px;
  }

  .pwa-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
  }

  .pwa-label.required:after {
    content: " *";
    color: #e61010;
  }

  .pwa-input-group {
    position: relative;
    display: flex;
    align-items: center;
  }

  .pwa-input-icon {
    position: absolute;
    left: 10px;
    color: #777;
    font-size: 18px;
  }

  .pwa-input {
    width: 100%;
    padding: 12px 15px 12px 40px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
  }

  .pwa-input:focus {
    border-color: #e61010;
    outline: none;
  }

  .pwa-form-actions {
    margin-top: 25px;
    text-align: center;
  }

  .pwa-button {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .pwa-button-primary {
    background-color: #e61010;
    color: white;
    width: 100%;
  }

  .pwa-button-primary:active {
    background-color: #c00;
  }

  /* Error styling */
  .error .pwa-input {
    border-color: #c62828;
  }

  label.error {
    color: #c62828;
    font-size: 14px;
    margin-top: 5px;
    display: block;
  }
</style>

<script>
$(document).ready(function() {
  // Initialize validation
  $.validator.addMethod("notEqualTo", function(value, element, param) {
    return this.optional(element) || value != $(param).val();
  }, '<?php echo $this->lang->line('employees_password_not_must_match'); ?>');

  $('#employee_form').validate({
    ignore: [],
    errorElement: 'label',
    errorClass: 'error',
    errorPlacement: function(error, element) {
      error.insertAfter(element.closest('.pwa-input-group'));
    },
    submitHandler: function(form) {
      $(form).ajaxSubmit({
        success: function(response) {
          if(response.success) {
            // Show success message
            $('#error_message_box').hide();
            showPwaNotification(response.message, 'success');
            
            // Close after delay if in dialog
            if(window.parent.dialog_support) {
              setTimeout(function() {
                window.parent.dialog_support.hide();
              }, 1500);
            }
          } else {
            // Show error message
            showPwaNotification(response.message, 'danger');
          }
        },
        dataType: 'json'
      });
    },
    rules: {
      current_password: {
        required: true,
        minlength: 4
      },
      password: {
        required: true,
        minlength: 4,
        notEqualTo: "#current_password"
      },
      repeat_password: {
        equalTo: "#password"
      }
    },
    messages: {
      password: {
        required: "<?php echo $this->lang->line('employees_password_required'); ?>",
        minlength: "<?php echo $this->lang->line('employees_password_minlength'); ?>"
      },
      repeat_password: {
        equalTo: "<?php echo $this->lang->line('employees_password_must_match'); ?>"
      }
    }
  });

  // Simple notification function for PWA
  function showPwaNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `pwa-notification pwa-notification-${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
      notification.classList.add('show');
    }, 10);
    
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => {
        document.body.removeChild(notification);
      }, 300);
    }, 3000);
  }
});

// Add notification styles if not already present
if (!document.getElementById('pwa-notification-styles')) {
  const style = document.createElement('style');
  style.id = 'pwa-notification-styles';
  style.textContent = `
    .pwa-notification {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      padding: 12px 20px;
      border-radius: 5px;
      color: white;
      font-weight: 500;
      opacity: 0;
      transition: opacity 0.3s;
      z-index: 1000;
      max-width: 80%;
      text-align: center;
    }
    .pwa-notification.show {
      opacity: 1;
    }
    .pwa-notification-success {
      background-color: #4CAF50;
    }
    .pwa-notification-danger {
      background-color: #F44336;
    }
  `;
  document.head.appendChild(style);
}
</script>