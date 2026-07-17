# Customer Groups Feature Documentation

## Overview

The Customer Groups feature allows administrators to create and manage groups for organizing customers by various criteria. Groups can be customer-specific, supplier-specific, or applicable to both entity types. This feature streamlines customer management by enabling batch operations, targeted communications, and specialized reporting.

## Database Structure

The feature uses two primary tables:

1. **groups** - Stores group information:
   - `group_id` - Primary key
   - `name` - Group name
   - `description` - Optional description
   - `entity_type` - Type of entities allowed (0: customer, 1: supplier, 2: both)
   - `created_by` - Employee ID who created the group
   - `updated_by` - Employee ID who last updated the group
   - `created_at` - Creation timestamp
   - `updated_at` - Last update timestamp

2. **entity_groups** - Junction table for entity-group associations:
   - `entity_group_id` - Primary key
   - `group_id` - References groups.group_id
   - `entity_id` - References the entity ID (customer.person_id or supplier.person_id)
   - `entity_type` - Type of entity (0: customer, 1: supplier)
   - `created_by` - Employee ID who created the association
   - `created_at` - Creation timestamp

## Models

### Group Model (`application/models/Group.php`)

The Group model handles all database operations for groups and entity-group associations:

- **Basic CRUD operations:**
  - `exists($group_id)` - Check if a group exists
  - `get_info($group_id)` - Get group details
  - `get_all()` - Get all groups, optionally filtered by entity type
  - `save($group_data, $group_id)` - Create or update a group
  - `delete($group_id)` - Delete a group
  - `delete_list($group_ids)` - Delete multiple groups

- **Entity association operations:**
  - `add_entity($group_id, $entity_type, $entity_id)` - Add an entity to a group
  - `remove_entity($group_id, $entity_type, $entity_id)` - Remove an entity from a group
  - `get_entity_groups($entity_type, $entity_id)` - Get all groups an entity belongs to
  - `get_entities_in_group($group_id, $entity_type)` - Get all entities in a group

- **Search and filtering:**
  - `get_search_suggestions($search, $limit)` - Get group search suggestions
  - `search($search, $rows, $limit_from)` - Search groups
  - `get_found_rows($search)` - Count search results
  - `get_all_customer_groups()` - Get customer-applicable groups

### Customer Model Enhancement

The Customer model was enhanced with additional methods for group-based operations:

- `search()` - Updated to accept a `group_id` parameter for filtering
- `get_found_rows()` - Updated to include group filtering
- `get_all_by_group()` - Get all customers in a specific group
- `get_customer_count_by_group()` - Count customers in a group

## Controllers

### Groups Controller (`application/controllers/Groups.php`)

Manages group operations:

- `index()` - Display the main groups management page
- `search()` - Search for groups (AJAX)
- `suggest()` - Provide search suggestions
- `view($group_id)` - Display group details/edit form
- `save($group_id)` - Save group information
- `delete()` - Delete groups
- `view_customers($group_id)` - Display customers in a group
- `get_row($row_id)` - Get a single row for AJAX updates

### Customers Controller Enhancement

Enhanced with methods for group management:

- `view_groups($customer_id)` - Display group assignment form for a customer
- `save_groups()` - Save group assignments for a customer
- `search()` - Updated to support filtering customers by group

## Views

### Group Management

- `groups/manage.php` - Main groups listing page
- `groups/form.php` - Form for adding/editing groups
- `groups/customers_manage.php` - Manage customers within a group

### Customer-Group Integration

- `customers/form_groups.php` - Assign groups to a customer
- `people/manage.php` - Enhanced with group filtering dropdown

## Usage Guide

### Managing Groups

1. Navigate to Customers → Groups in the sidebar menu
2. The groups list displays all existing groups with their names and entity types
3. Click "New" to create a group:
   - Enter a name and optional description
   - Select an entity type (Customer, Supplier, or Both)
   - Click Submit to save

4. To edit a group, click on the edit icon in the groups list
5. To delete a group, select it and click the Delete button
6. To view customers in a group, click the "View Customers" action

### Assigning Customers to Groups

1. Navigate to Customers → Customer List
2. Select a customer and click "View" or "Edit"
3. Click on the "Groups" tab
4. Check the boxes next to the groups you want to assign
5. Click Submit to save the assignments

### Filtering Customers by Group

1. Navigate to Customers → Customer List
2. Use the group filter dropdown in the toolbar
3. Select a group to filter the customer list
4. The list will refresh to show only customers in the selected group

## Best Practices

1. **Group Naming:** Use clear, descriptive names for groups
2. **Entity Type Selection:** Be specific with entity types to ensure proper filtering
3. **Regular Maintenance:** Review and update group assignments periodically
4. **Group Hierarchy:** Consider creating a naming convention for hierarchical groups

## Technical Notes

1. The Group model uses constants for entity types:
   - `Group::ENTITY_TYPE_CUSTOMER` (0)
   - `Group::ENTITY_TYPE_SUPPLIER` (1)
   - `Group::ENTITY_TYPE_BOTH` (2)

2. Group deletions have a safety mechanism - groups with members cannot be deleted

3. The `entity_groups` table uses a composite approach for entity associations

4. The customer search functionality includes group filtering via AJAX parameters

## Future Enhancements

1. Extend group functionality to suppliers
2. Add group-based discounts or pricing rules
3. Implement group-specific reporting
4. Add mass operations for group members
5. Create hierarchical group structures
