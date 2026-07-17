<?php foreach($payments as $payment_id => $payment): ?>
    <tr>
        <td><?php echo $payment['payment_type']; ?></td>
        <td><?php echo to_currency($payment['payment_amount']); ?></td>
        <td><?php echo anchor("#", '<span class="glyphicon glyphicon-trash"></span>', 
            array('class'=>'delete_payment_button', 
                'data-payment-id'=>$payment_id,
                'title'=>$this->lang->line('common_delete'))); ?></td>
    </tr>
<?php endforeach; ?>
