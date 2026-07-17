-- Add missing cashflow column to ospos_payments table
ALTER TABLE `ospos_payments` 
ADD COLUMN `cashflow` ENUM('IN', 'OUT') NOT NULL DEFAULT 'OUT' 
COMMENT 'IN for sales payments (cash in), OUT for receiving payments (cash out)';

-- Update existing receiving payments to OUT (default is already OUT, but for clarity)
UPDATE `ospos_payments` p
JOIN `ospos_receivings_payments_map` rpm ON rpm.payment_id = p.payment_id
SET p.cashflow = 'OUT';

-- Update existing sales payments to IN
UPDATE `ospos_payments` p
JOIN `ospos_sales_payments_map` spm ON spm.payment_id = p.payment_id
SET p.cashflow = 'IN';
