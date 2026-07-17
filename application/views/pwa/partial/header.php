<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="<?php echo current_language_code(); ?>">
<head>
    <meta charset="UTF-8">
    <!-- Primary Meta Tags -->
    <title><?php echo $this->config->item('company'); ?></title>
    <meta name="title" content="<?php echo $this->config->item('company'); ?>">
    <meta name="description" content="<?php echo $this->config->item('company'); ?> - Point of Sale System">
    <script>
        // Ensure CSRF token is available globally
        window.csrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
        window.csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
    </script>
    <!-- Viewport for responsive design -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    
    <!-- PWA Meta Tags -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#e61010">
    <meta name="application-name" content="<?php echo $this->config->item('company'); ?>">
    <meta name="apple-mobile-web-app-title" content="<?php echo $this->config->item('company'); ?>">
    <meta name="msapplication-TileColor" content="#e61010">
    <meta name="msapplication-tap-highlight" content="no">
    <meta name="format-detection" content="telephone=no">
    
    <!-- Browser Compatibility -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Security Headers -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self' https: 'unsafe-inline' 'unsafe-eval'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https:; script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; connect-src 'self' https: wss:;">
    
    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="/vendbox.app/public/pwa/icons/icon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/vendbox.app/public/pwa/icons/icon-16x16.png">
    <link rel="shortcut icon" href="/vendbox.app/public/pwa/icons/favicon.ico">
    <!--link rel="apple-touch-icon" sizes="192x192" href="/vendbox.app/public/pwa/icons/icon-192x192.png"-->
    <!-- Web App Manifest -->
    <link rel="manifest" href="<?php echo base_url('pwa/manifest.json'); ?>" crossorigin="use-credentials">
    
    <!-- Theme Color for Different Browsers -->
    <meta name="theme-color" content="#e61010" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#b30e0e" media="(prefers-color-scheme: dark)">
    
    <!-- Apple Touch Icons -->
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-640x1136.png" media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-750x1294.png" media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-1242x2148.png" media="(device-width: 414px) and (device-height: 896px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-1125x2436.png" media="(device-width: 375px) and (device-height: 812px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-1536x2048.png" media="(min-device-width: 768px) and (max-device-width: 1024px) and (-webkit-min-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-1668x2224.png" media="(min-device-width: 834px) and (max-device-width: 834px) and (-webkit-min-device-pixel-ratio: 2) and (orientation: portrait)">
    <link rel="apple-touch-startup-image" href="/vendbox.app/public/pwa/splash/launch-2048x2732.png" media="(min-device-width: 1024px) and (max-device-width: 1024px) and (-webkit-min-device-pixel-ratio: 2) and (orientation: portrait)">
    
    <!-- Preload critical resources -->
    <!--link rel="preload" href="/vendbox.app/public/pwa/icons/icon-192x192.png" as="image"-->
    <link rel="preload" href="/vendbox.app/public/css/pwa/header.css" as="style">
    <link rel="preload" href="/vendbox.app/public/css/pwa/sales.css" as="style">
    
    <!-- Styles -->
    <link rel="stylesheet" href="/vendbox.app/public/css/fontawesome/all.min.css">
    <link rel="stylesheet" href="/vendbox.app/public/css/local-fonts.css">
    <link rel="stylesheet" href="/vendbox.app/public/css/pwa/header.css">
    <link rel="stylesheet" href="/vendbox.app/public/css/pwa/items.css">
    <link rel="stylesheet" href="/vendbox.app/public/css/pwa/sales.css">
    <link rel="stylesheet" href="/vendbox.app/public/css/pwa/footer.css">
  
  <!-- Windows specific -->
  <meta name="msapplication-TileColor" content="#e61010">
  <meta name="msapplication-TileImage" content="/vendbox.app/public/pwa/icons/ms-icon-144x144.png">
  <meta name="msapplication-square70x70logo" content="/vendbox.app/public/pwa/icons/ms-icon-70x70.png">
  <meta name="msapplication-square150x150logo" content="/vendbox.app/public/pwa/icons/ms-icon-150x150.png">
  <meta name="msapplication-wide310x150logo" content="/vendbox.app/public/pwa/icons/ms-icon-310x150.png">
  <meta name="msapplication-square310x310logo" content="/vendbox.app/public/pwa/icons/ms-icon-310x310.png">
  
  <!-- Styles -->
  <link rel="stylesheet" type="text/css" href="css/pwa/header.css"/>
  <link rel="stylesheet" type="text/css" href="css/pwa/footer.css"/>
  
  <!-- Title -->
  <title><?php echo isset($title) ? $this->config->item('company') . ' | ' . $title : $this->config->item('company'); ?></title>
</head>
<body>
<div class="app-container">
        <!-- Offline Indicator -->
        <div class="offline-indicator" id="offlineIndicator">
            You are currently offline. Some features may not be available.
        </div>

        <!-- App Header -->
        <header class="app-header">
            <img src="<?php echo base_url('images/pwa/header/appicon.png'); ?>" 
                alt="App Icon" 
                class="header-favicon"
                onerror="this.style.display='none'">
            
            <div class="header-content">
            <h1><?php echo $this->config->item('company'); ?></h1>
            <div class="user-welcome">
                <?php echo $this->lang->line('common_welcome') . ' ' . $user_info->first_name . ' ' . $user_info->last_name; ?>
            </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
<script>
    
</script>