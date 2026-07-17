/* Addition of dashboard permissions */

INSERT INTO ospos_modules 
(module_id, name_lang_key, desc_lang_key, sort) 
VALUES 
('dashboard', 'module_dashboard', 'module_dashboard_desc', 51);

INSERT INTO ospos_permissions
(permission_id, module_id)
VALUES
('dashboard', 'dashboard');

ALTER TABLE ospos_sales ADD COLUMN discount_amount DECIMAL(15,2) NULL DEFAULT 0;
ALTER TABLE ospos_sales ADD COLUMN discount_type VARCHAR(20) NULL;

ALTER TABLE ospos_sales
ADD COLUMN sales_order_number varchar(255) DEFAULT NULL;
ALTER TABLE ospos_sales ADD UNIQUE (sales_order_number);

CREATE TABLE `ospos_payments` (
  `payment_id` int(10) NOT NULL AUTO_INCREMENT,
  `payment_type` varchar(40) NOT NULL,
  `payment_amount` decimal(15,2) NOT NULL,
  `cash_refund` decimal(15,2) DEFAULT 0,
  `cash_adjustment` tinyint(1) DEFAULT 0,
  `payment_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `employee_id` int(10),
  PRIMARY KEY (`payment_id`),
  KEY `payment_type` (`payment_type`),
  KEY `employee_id` (`employee_id`)
);

CREATE TABLE `ospos_receivings_payments_map` (
  `receiving_id` int(10) NOT NULL,
  `payment_id` int(10) NOT NULL,
  PRIMARY KEY (`receiving_id`,`payment_id`),
  KEY `receiving_id` (`receiving_id`),
  KEY `payment_id` (`payment_id`),
  CONSTRAINT `ospos_receivings_payments_map_ibfk_1` FOREIGN KEY (`receiving_id`) REFERENCES `ospos_receivings` (`receiving_id`),
  CONSTRAINT `ospos_receivings_payments_map_ibfk_2` FOREIGN KEY (`payment_id`) REFERENCES `ospos_payments` (`payment_id`)
);


INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `location_id`) VALUES ('reports_finances', 'reports', NULL);
INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`) VALUES ('reports_finances', '1', '');

INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `location_id`) VALUES ('reports_payables', 'reports', NULL);
INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `location_id`) VALUES ('reports_receivables', 'reports', NULL);

INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`) VALUES ('reports_payables', '1', '');
INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`) VALUES ('reports_receivables', '1', '');


-- Add missing cashflow column to ospos_payments table
ALTER TABLE `ospos_payments` 
ADD COLUMN `cashflow` ENUM('IN', 'OUT') NOT NULL DEFAULT 'OUT' 
COMMENT 'IN for sales payments (cash in), OUT for receiving payments (cash out)';

-- Update existing receiving payments to OUT (default is already OUT, but for clarity)
UPDATE `ospos_payments` p
JOIN `ospos_receivings_payments_map` rpm ON rpm.payment_id = p.payment_id
SET p.cashflow = 'OUT';

-- Update existing sales payments to IN not applicable
UPDATE `ospos_payments` p
JOIN `ospos_sales_payments_map` spm ON spm.payment_id = p.payment_id
SET p.cashflow = 'IN';
