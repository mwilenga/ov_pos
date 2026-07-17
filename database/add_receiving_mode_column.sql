-- Add receiving_mode column to ospos_receivings table
ALTER TABLE `ospos_receivings` 
ADD COLUMN `receiving_mode` tinyint(2) NOT NULL DEFAULT 0 
COMMENT 'Receiving Mode: 0=Receive, 1=Return, 2=Requisition';

-- Update any existing records to use the default mode (0 = Receive)
UPDATE `ospos_receivings` SET `receiving_mode` = 0;
