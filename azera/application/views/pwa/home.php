<?php $this->load->view("pwa/partial/header"); ?>
    <div class="button-grid">
            <?php foreach ($allowed_modules as $module) : ?>
                <?php
                $module_id = $module->module_id;
                $module_url = site_url($module_id);
                ##$image_url = base_url() . 'images/menubar/' . $module_id . '.png';
                $image_url = base_url() . 'images/pwa/' . $module_id . '.png';
                ?>
                <a href="<?php echo $module_url; ?>" class="module-button">
                <img src="<?php echo $image_url; ?>" alt="<?php echo $this->lang->line("module_".$module->module_id); ?>" class="module-icon">
                <span class="module-label"><?php echo $this->lang->line("module_".$module->module_id); ?></span>
                </a>
            <?php endforeach; ?>
            </div>
<?php $this->load->view("pwa/partial/footer"); ?>