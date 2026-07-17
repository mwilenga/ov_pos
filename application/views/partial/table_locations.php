<?php
$i = 0;

foreach($table_locations as $location)
{
    $location_id = $location['location_id'];
    $location_name = $location['location_name'];
    ++$i;
?>
    <div class="form-group form-group-sm" style="<?php echo $location['deleted'] ? 'display:none;' : 'display:block;' ?>">
        <?php echo form_label($this->lang->line('config_table_location') . ' ' . $i, 'location_' . $i, array('class'=>'required control-label col-xs-2')); ?>
        <div class='col-xs-2'>
            <?php $form_data = array(
                    'name'=>'location_' . $location_id,
                    'id'=>'location_' . $location_id,
                    'class'=>'table_location valid_chars form-control input-sm required',
                    'value'=>$location_name
                );
                $location['deleted'] && $form_data['disabled'] = 'disabled';
                echo form_input($form_data);
            ?>
        </div>
        <span class="add_table_location glyphicon glyphicon-plus" style="padding-top: 0.5em;"></span>
        <span>&nbsp;&nbsp;</span>
        <span class="remove_table_location glyphicon glyphicon-minus" style="padding-top: 0.5em;"></span>
    </div>
<?php
}
?>
