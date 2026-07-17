<?php
$i = 0;

foreach($dinner_tables as $dinner_tables => $table)
{
	$dinner_table_id = $table['dinner_table_id'];
	$dinner_table_name = $table['name'];
	$location_id = isset($table['location_id']) ? $table['location_id'] : '';
	++$i;
?>
	<div class="form-group form-group-sm" style="<?php echo $table['deleted'] ? 'display:none;' : 'display:block;' ?>">
		<?php echo form_label($this->lang->line('config_dinner_table') . ' ' . $i, 'dinner_table_' . $i, array('class'=>'required control-label col-xs-2')); ?>
		<div class='col-xs-2'>
			<?php $form_data = array(
					'name'=>'dinner_table_' . $dinner_table_id,
					'id'=>'dinner_table_' . $dinner_table_id,
					'class'=>'dinner_table valid_chars form-control input-sm required',
					'value'=>$dinner_table_name
				);
				$table['deleted'] && $form_data['disabled'] = 'disabled';
				echo form_input($form_data);
			?>
		</div>
		
		<!-- Add location selection -->
		<div class='col-xs-2'>
			<select name="location_<?php echo $dinner_table_id; ?>" id="table_location_<?php echo $dinner_table_id; ?>" class="form-control input-sm table-location-select">
				<option value=""><?php echo $this->lang->line('common_none_selected'); ?></option>
				<?php foreach($table_locations as $location): ?>
					<option value="<?php echo $location['location_id']; ?>" <?php echo ($location_id == $location['location_id']) ? 'selected="selected"' : ''; ?>>
						<?php echo $location['location_name']; ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		
		<span class="add_dinner_table glyphicon glyphicon-plus" style="padding-top: 0.5em;"></span>
		<span>&nbsp;&nbsp;</span>
		<span class="remove_dinner_table glyphicon glyphicon-minus" style="padding-top: 0.5em;"></span>
	</div>
<?php
}
?>
