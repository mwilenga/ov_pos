-- Create groups table with entity type isolation
CREATE TABLE `ospos_groups` (
  `group_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `entity_type` tinyint(1) NOT NULL COMMENT '0=customer, 1=supplier, 2=both',
  `created_by` int(10) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(10) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`group_id`),
  UNIQUE KEY `name_entity_type` (`name`, `entity_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

-- Create entity-group association table
CREATE TABLE `ospos_entity_groups` (
  `entity_type` tinyint(1) NOT NULL COMMENT '0=customer, 1=supplier',
  `entity_id` int(10) NOT NULL,
  `group_id` int(11) NOT NULL,
  `created_by` int(10) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`entity_type`, `entity_id`, `group_id`),
  KEY `group_id` (`group_id`),
  CONSTRAINT `fk_entity_groups_group_id` FOREIGN KEY (`group_id`) REFERENCES `ospos_groups` (`group_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Make sure permission entries exist for groups
INSERT IGNORE INTO `ospos_permissions` (permission_id, module_id) 
VALUES ('groups', 'groups'), 
       ('groups_add', 'groups'), 
       ('groups_edit', 'groups'),
       ('groups_delete', 'groups'),
       ('groups_view', 'groups');

-- Make sure module entry exists for Groups
INSERT IGNORE INTO `ospos_modules` (name_lang_key, desc_lang_key, sort, module_id)
VALUES ('module_groups', 'module_groups_desc', 80, 'groups');
