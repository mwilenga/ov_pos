-- SQL Script to create the missing ospos_receivings_payments table

CREATE TABLE IF NOT EXISTS `ospos_receivings_payments` (
  `receiving_id` int(10) NOT NULL,
  `payment_id` int(10) NOT NULL,
  `payment_amount` decimal(15,2) NOT NULL,
  PRIMARY KEY (`receiving_id`,`payment_id`),
  KEY `payment_id` (`payment_id`),
  CONSTRAINT `ospos_receivings_payments_ibfk_1` FOREIGN KEY (`receiving_id`) REFERENCES `ospos_receivings` (`receiving_id`),
  CONSTRAINT `ospos_receivings_payments_ibfk_2` FOREIGN KEY (`payment_id`) REFERENCES `ospos_payments` (`payment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
