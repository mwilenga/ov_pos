<?php
/**
 * Payments table partial view for AJAX refresh
 */
?>

<?php if(!empty($payments)): ?>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><?php echo $this->lang->line('common_date'); ?></th>
                <th><?php echo $this->lang->line('common_payment_type'); ?></th>
                <th class="text-right"><?php echo $this->lang->line('common_amount'); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($payments as $payment): ?>
            <tr>
                <td><?php echo to_datetime(strtotime($payment['payment_date'])); ?></td>
                <td><?php echo $payment['payment_type']; ?></td>
                <td class="text-right"><?php echo to_currency($payment['payment_amount']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right"><strong><?php echo $this->lang->line('sales_payments_total'); ?></strong></td>
                <td class="text-right"><strong><?php echo to_currency($payments_total); ?></strong></td>
            </tr>
        </tfoot>
    </table>
</div>
<?php else: ?>
<div class="alert alert-info"><?php echo $this->lang->line('common_no_payments_found'); ?></div>
<?php endif; ?>
