<?php
$image_src = base_url('images/placeholder.svg');
if (!empty($item['pic_filename'])) {
    $image_src = base_url('uploads/item_pics/' . $item['pic_filename']);
}
?>
<div class="order-item-card">
    <div class="item-image">
        <img src="<?php echo $image_src; ?>" alt="<?php echo html_escape($item['name']); ?>">
    </div>
    <div class="item-details">
        <div class="item-name"><?php echo html_escape($item['name']); ?></div>
        <div class="item-price-quantity">(<?php echo to_currency($item['price']); ?>) x <?php echo to_quantity_decimals($item['quantity']); ?></div>
    </div>
    <div class="item-actions">
        <?php echo anchor($controller_name."/delete_item/$line", '<i class="fa fa-trash"></i>', array('class' => 'delete-item-btn'));?>
    </div>
</div>
