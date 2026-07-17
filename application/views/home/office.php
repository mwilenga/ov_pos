<?php $this->load->view("partial/header"); ?>

<script type="text/javascript">
    dialog_support.init("a.modal-dlg");
</script>

<!-- Include dashboard and home buttons CSS -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/dashboard.css'); ?>"/>
<link rel="stylesheet" type="text/css" href="<?php echo base_url('css/home-buttons.css'); ?>"/>

<div class="button-grid">
  <?php if (!empty($allowed_modules)): ?>
    <?php foreach ($allowed_modules as $module) : ?>
    <?php
    $module_id = $module->module_id;
    $module_url = site_url($module_id);
    $image_url = base_url() . 'images/menubar/' . $module_id . '.png';
    $icons_url = base_url() . 'images/menubuttons/' . $module_id . '.png';
    ?>
    <a href="<?php echo $module_url; ?>" class="module-button">
      <img src="<?php echo $icons_url; ?>" alt="<?php echo $this->lang->line("module_".$module->module_id); ?>" class="module-icon">
      <span class="module-label"><?php echo $this->lang->line("module_".$module->module_id) ?></span>
    </a>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="alert alert-danger" role="alert">
        <?php echo $this->lang->line('common_no_modules_assigned'); ?>
    </div>
  <?php endif; ?>
</div>

<!-- View toggle buttons are now in the header area -->
<script type="text/javascript">
$(document).ready(function() {
    // Add view toggle buttons to the header area
    var viewToggle = $('<div class="pull-right view-options">' +
        '<a href="<?php echo site_url("dashboard"); ?>" class="btn btn-sm btn-default" title="<?php echo $this->lang->line("common_switch_to_dashboard"); ?>">' +
        '<span class="glyphicon glyphicon-th-large"> Dashboard</span>' +
        '</a>' +
        '</div>');
    
    // Add the toggle before the first h3 element
    $('h3.text-center').before(viewToggle);
});
</script>

<?php $this->load->view("partial/footer"); ?>
