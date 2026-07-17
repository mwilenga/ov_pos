-- SQL Script to manually add resource type permissions and grants
-- This script adds permissions for existing resource types and assigns them to employees

-- Step 1: Insert permissions for existing resource types
-- Replace 'X' in resource_type_id=X with your actual resource type IDs

-- For resource type 'Table' (assuming it has resource_type_id=1)
INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `resource_type_id`) 
VALUES ('sales_resource_table', 'sales', 1);

-- For resource type 'Room' (assuming it has resource_type_id=2)
INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `resource_type_id`) 
VALUES ('sales_resource_room', 'sales', 2);

-- For resource type 'Booth' (assuming it has resource_type_id=3)
INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `resource_type_id`) 
VALUES ('sales_resource_booth', 'sales', 3);

-- You can add more resource types as needed following the same pattern
-- INSERT INTO `ospos_permissions` (`permission_id`, `module_id`, `resource_type_id`) 
-- VALUES ('sales_resource_YOUR_TYPE_NAME', 'sales', YOUR_TYPE_ID);


-- Step 2: Grant permissions to all employees
-- This will give all employees permission to all resource types
-- You can customize this to only include specific employees by adding WHERE clauses

-- Create a temporary table with all combinations of permissions and employees
CREATE TEMPORARY TABLE temp_grants AS 
SELECT 
    p.permission_id, 
    e.person_id,
    (SELECT menu_group FROM ospos_grants WHERE permission_id = 'sales' AND person_id = e.person_id LIMIT 1) AS menu_group
FROM 
    ospos_permissions p
CROSS JOIN 
    ospos_employees e
WHERE 
    p.permission_id LIKE 'sales_resource_%';

-- Insert grants for all resource type permissions for all employees
-- Only inserts for employees who have the 'sales' permission (skip employees without sales access)
INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`)
SELECT 
    t.permission_id, 
    t.person_id, 
    COALESCE(t.menu_group, 'home') -- Use 'home' as default if menu_group is NULL
FROM 
    temp_grants t
INNER JOIN 
    ospos_grants g ON g.person_id = t.person_id AND g.permission_id = 'sales';

-- Drop the temporary table
DROP TEMPORARY TABLE IF EXISTS temp_grants;


-- Step 3 (Optional): Grant permissions selectively to specific employees
-- Example: Grant 'Table' resource type permission to employee with person_id = 1
-- Replace the person_id and permission_id with actual values as needed

-- INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`) 
-- VALUES ('sales_resource_table', 1, 'home');

-- Example: Grant 'Room' resource type permission to employee with person_id = 2
-- INSERT INTO `ospos_grants` (`permission_id`, `person_id`, `menu_group`) 
-- VALUES ('sales_resource_room', 2, 'home');


-- Step 4 (Optional): Remove permissions from specific employees
-- Example: Remove 'Booth' resource type permission from employee with person_id = 3
-- DELETE FROM `ospos_grants` WHERE permission_id = 'sales_resource_booth' AND person_id = 3;


-- Step 5: Verify the permissions were added correctly
-- Uncomment these lines to run verification queries

-- SELECT * FROM ospos_permissions WHERE permission_id LIKE 'sales_resource_%';
-- SELECT g.*, p.module_id, p.resource_type_id, rt.type_name 
-- FROM ospos_grants g 
-- JOIN ospos_permissions p ON p.permission_id = g.permission_id 
-- JOIN ospos_resource_types rt ON rt.resource_type_id = p.resource_type_id 
-- WHERE g.permission_id LIKE 'sales_resource_%';
