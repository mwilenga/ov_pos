# Customer Groups Feature - Testing Plan

## Prerequisites
- Ensure the database migration script has been run
- Make sure you have appropriate permissions to access customer management and group management

## Test Group 1: Group Management
### Test 1.1: Create New Group
1. Navigate to Groups from the menu under Customers
2. Click the "New" button to add a group
3. Fill in the form:
   - Name: "Premium Customers"
   - Description: "High-value frequent customers"
   - Entity Type: "Customer"
4. Click Submit
5. Verify the group appears in the list

### Test 1.2: Edit Group
1. From the Groups list, click on the edit icon for "Premium Customers"
2. Change the description to "VIP customers with high purchase volume"
3. Click Submit
4. Verify the description is updated in the list

### Test 1.3: Delete Group
1. Create another test group named "Temporary Group"
2. Select the group from the list
3. Click the Delete button
4. Confirm deletion
5. Verify the group is removed from the list

### Test 1.4: Group Entity Type Validation
1. Create a group with Entity Type: "Customer"
2. Create another group with Entity Type: "Supplier"
3. Create a third group with Entity Type: "Both"
4. Verify each group is created successfully

## Test Group 2: Customer-Group Association
### Test 2.1: Assign Customer to Group
1. Navigate to Customers
2. Select an existing customer
3. Click on "View" or "Edit"
4. Click on the "Groups" tab or link
5. Verify the group membership form loads with the customer's name at the top
6. Check the checkbox next to "Premium Customers"
7. Submit the form
8. Verify a success message appears

### Test 2.2: Remove Customer from Group
1. Navigate back to the customer's group management page
2. Uncheck "Premium Customers"
3. Submit the form
4. Verify the customer is no longer in the group

### Test 2.3: Assign Multiple Groups
1. Navigate to a customer's group management page
2. Check multiple groups
3. Submit the form
4. Verify all selected groups are assigned to the customer

## Test Group 3: Group Filtering and Validation
### Test 3.1: Entity Type Restriction
1. Create a group for suppliers only
2. Try to add a customer to this group
3. Verify that the supplier-only group doesn't appear in the customer's available groups list

### Test 3.2: View Customer Group Members
1. Navigate to Groups
2. Select a group with customers
3. Navigate to view customers in the group
4. Verify the correct customers are listed

## Issues and Edge Cases to Test
- Verify that deleting a group removes all customer associations but doesn't delete the customers
- Check that the system handles groups with special characters in the name
- Test with a large number of groups (20+) to ensure UI remains usable
- Verify behavior when attempting to create a group with a duplicate name

## Conclusion
Document any issues found during testing, including:
- User interface problems
- Functional issues
- Performance concerns
- Suggestions for improvements
