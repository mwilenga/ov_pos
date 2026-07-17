<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="csrf_token_name" content="<?php echo $this->security->get_csrf_token_name(); ?>">
	<meta name="csrf_token" content="<?php echo $this->security->get_csrf_hash(); ?>">
	<base href="<?php echo base_url();?>" />
	<title><?php echo $this->config->item('company') . ' | ' . $this->lang->line('common_powered_by') . ' VENDBOX ' . $this->config->item('application_version') ?></title>
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
	<link rel="stylesheet" type="text/css" href="<?php echo 'bower_components/bootswatch/' . (empty($this->config->item('theme')) ? 'flatly' : $this->config->item('theme')) . '/bootstrap.min.css' ?>"/>

	<?php if ($this->input->cookie('debug') == 'true' || $this->input->get('debug') == 'true') : ?>
		<!-- bower:css -->
		<link rel="stylesheet" href="bower_components/jquery-ui/themes/base/jquery-ui.css" />
		<link rel="stylesheet" href="bower_components/bootstrap3-dialog/dist/css/bootstrap-dialog.min.css" />
		<link rel="stylesheet" href="bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.css" />
		<link rel="stylesheet" href="bower_components/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-select/dist/css/bootstrap-select.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-table/dist/bootstrap-table.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-table/dist/extensions/sticky-header/bootstrap-table-sticky-header.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css" />
		<link rel="stylesheet" href="bower_components/chartist/dist/chartist.min.css" />
		<link rel="stylesheet" href="bower_components/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-tagsinput/dist/bootstrap-tagsinput.css" />
		<link rel="stylesheet" href="bower_components/bootstrap-toggle/css/bootstrap-toggle.min.css" />
		<!-- endbower -->
		<!-- start css template tags -->
		<link rel="stylesheet" type="text/css" href="css/bootstrap.autocomplete.css"/>
		<link rel="stylesheet" type="text/css" href="css/invoice.css"/>
		<link rel="stylesheet" type="text/css" href="css/ospos_print.css"/>
		<link rel="stylesheet" type="text/css" href="css/ospos.css"/>
		<link rel="stylesheet" type="text/css" href="css/popupbox.css"/>
		<link rel="stylesheet" type="text/css" href="css/receipt.css"/>
		<link rel="stylesheet" type="text/css" href="css/register.css"/>
		<link rel="stylesheet" type="text/css" href="css/reports.css"/>
		<!-- end css template tags -->
		<!-- bower:js -->
		<script src="bower_components/jquery/dist/jquery.js"></script>
		<script src="bower_components/jquery-form/src/jquery.form.js"></script>
		<script src="bower_components/jquery-validate/dist/jquery.validate.js"></script>
		<script src="bower_components/jquery-ui/jquery-ui.js"></script>
		<script src="bower_components/bootstrap/dist/js/bootstrap.js"></script>
		<script src="bower_components/bootstrap3-dialog/dist/js/bootstrap-dialog.min.js"></script>
		<script src="bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.js"></script>
		<script src="bower_components/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"></script>
		<script src="bower_components/bootstrap-select/dist/js/bootstrap-select.js"></script>
		<script src="bower_components/bootstrap-table/dist/bootstrap-table.min.js"></script>
		<script src="bower_components/bootstrap-table/dist/extensions/export/bootstrap-table-export.min.js"></script>
		<script src="bower_components/bootstrap-table/dist/extensions/mobile/bootstrap-table-mobile.min.js"></script>
		<script src="bower_components/bootstrap-table/dist/extensions/sticky-header/bootstrap-table-sticky-header.min.js"></script>
		<script src="bower_components/moment/moment.js"></script>
		<script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
		<script src="bower_components/es6-promise/es6-promise.js"></script>
		<script src="bower_components/file-saver/dist/FileSaver.min.js"></script>
		<script src="bower_components/html2canvas/build/html2canvas.js"></script>
		<script src="bower_components/jspdf/dist/jspdf.debug.js"></script>
		<script src="bower_components/jspdf-autotable/dist/jspdf.plugin.autotable.js"></script>
		<script src="bower_components/tableExport.jquery.plugin/tableExport.js"></script>
		<script src="bower_components/chartist/dist/chartist.min.js"></script>
		<script src="bower_components/chartist-plugin-pointlabels/dist/chartist-plugin-pointlabels.min.js"></script>
		<script src="bower_components/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.min.js"></script>
		<script src="bower_components/chartist-plugin-barlabels/dist/chartist-plugin-barlabels.min.js"></script>
		<script src="bower_components/remarkable-bootstrap-notify/bootstrap-notify.js"></script>
		<script src="bower_components/js-cookie/src/js.cookie.js"></script>
		<script src="bower_components/bootstrap-tagsinput/dist/bootstrap-tagsinput.js"></script>
		<script src="bower_components/bootstrap-toggle/js/bootstrap-toggle.min.js"></script>
		<!-- endbower -->
		<!-- start js template tags -->
		<script type="text/javascript" src="js/clipboard.min.js"></script>
		<script type="text/javascript" src="js/imgpreview.full.jquery.js"></script>
		<script type="text/javascript" src="js/manage_tables.js"></script>
		<script type="text/javascript" src="js/nominatim.autocomplete.js"></script>
		<!-- end js template tags -->
	<?php else : ?>
		<!--[if lte IE 8]>
		<link rel="stylesheet" media="print" href="dist/print.css" type="text/css" />
		<![endif]-->
		<!-- start mincss template tags -->
		<link rel="stylesheet" type="text/css" href="dist/jquery-ui/jquery-ui.min.css"/>
		<link rel="stylesheet" type="text/css" href="dist/opensourcepos.min.css?rel=88e63d8098"/>
		<!-- end mincss template tags -->

		<!-- Tweaks to the UI for a particular theme should drop here  -->
	<?php if ($this->config->item('theme') != 'flatly' && file_exists($_SERVER['DOCUMENT_ROOT'] . '/public/css/' . $this->config->item('theme') . '.css')) { ?>
		<link rel="stylesheet" type="text/css" href="<?php echo 'css/' . $this->config->item('theme') . '.css' ?>"/>
	<?php } ?>

	<!-- Custom styles for sidebar and topbar -->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/topbar.css?v=2'); ?>"/>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/user-profile.css?v=2'); ?>"/>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/ospos_cards.css?v=2'); ?>"/>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/sidebar.css?v=2'); ?>"/>
	<!-- Using locally hosted Font Awesome to comply with CSP -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/fontawesome/all.min.css" />
	<!-- Local font definitions for offline use -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>css/local-fonts.css" />

		<!-- start minjs template tags -->
		<script type="text/javascript" src="dist/opensourcepos.min.js?rel=5dfe5e6402"></script>
		<!-- end minjs template tags -->
	<?php endif; ?>

	<?php $this->load->view('partial/header_js'); ?>
	<?php $this->load->view('partial/lang_lines'); ?>

	<!-- Removed reference to missing diacritics.js file -->
	<style type="text/css">
		body {
			overflow: auto;
		}
	</style>
	
	<script type="text/javascript">
	// Toggle user profile dropdown menu
	function toggleUserDropdown() {
		var dropdown = document.getElementById("userDropdownMenu");
		dropdown.classList.toggle("active");
	}
	
	$(document).ready(function() {
		// Close dropdown when clicking outside
		$(document).on('click', function(event) {
			if (!$(event.target).closest('.user-profile-dropdown').length) {
				var dropdown = document.getElementById("userDropdownMenu");
				if (dropdown && dropdown.classList.contains('active')) {
					dropdown.classList.remove('active');
				}
			}
		});
		
		// Ensure existing logout functionality works with the new button
		$(document).on('click', '#logout', function(event) {
			// Close the dropdown when clicking logout
			var dropdown = document.getElementById("userDropdownMenu");
			if (dropdown) {
				dropdown.classList.remove('active');
			}
		});
	});
	</script>
</head>

<body class="<?php echo strtolower($this->router->fetch_class()); ?>-page">
	<?php $this->load->view('partial/sidebar'); ?>
	<div class="wrapper wrapper-with-sidebar">
		<div class="topbar">
			<div class="container-fluid">
				<div class="row">
					<div class="col-xs-6 col-sm-6 text-left">
						<a href="<?php echo site_url(); ?>" class="company-logo">
							<strong><?php echo $this->config->item('company'); ?></strong>
						</a>
						<span id="liveclock" class="ml-3"><?php echo date($this->config->item('dateformat') . ' ' . $this->config->item('timeformat')) ?></span>
					</div>

					<div class="col-xs-6 col-sm-6 text-right">
						<?php if ($this->input->get('debug') == 'true'): ?>
							<span class="debug-info"><?php echo $this->session->userdata('session_sha1'); ?></span>
						<?php endif; ?>
						
						<!-- User profile button with dropdown -->
						<div class="user-profile-dropdown">
							<button class="user-profile-button" onclick="toggleUserDropdown()">
								<div class="user-avatar">
									<?php echo strtoupper(substr($user_info->first_name, 0, 1)); ?>
								</div>
								<span class="user-name"><?php echo $user_info->first_name . ' ' . $user_info->last_name; ?></span>
								<i class="fas fa-chevron-down"></i>
							</button>
							<div id="userDropdownMenu" class="user-dropdown-content">
								<a href="<?php echo site_url('home/change_password/'.$user_info->person_id); ?>" class="modal-dlg" data-btn-submit="<?php echo $this->lang->line('common_submit'); ?>" title="<?php echo $this->lang->line('employees_change_password'); ?>">
									<i class="fas fa-key"></i> <?php echo $this->lang->line('employees_change_password'); ?>
								</a>
								<a href="javascript:void(0);" id="profile-logout" class="logout-link">
									<i class="fas fa-sign-out-alt"></i> <?php echo $this->lang->line('login_logout'); ?>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Old navbar removed, replaced by sidebar -->
		<div class="container">
			<div class="row">
