# Dinner Tables to Resources Migration Plan

## Database Schema Mapping

| Dinner Tables | Resources |
|---------------|-----------|
| dinner_table_id | resource_id |
| name | resource_name |
| status | status |
| location_id | location_id |
| (none) | resource_type_id |
| (none) | resource_description |

## Migration Steps

1. **Create Migration Script**
   - Create a SQL script that copies data from dinner_tables to resources
   - Set resource_type_id to a specific type ID for "Tables"
   - Maintain the same status and location_id values

2. **Update Controllers**
   - Modify `Config` controller to use Resources instead of Dinner_table
   - Create a `Config_resources` controller that replaces table-specific functions
   - Update `Sales` controller to reference resources instead of tables

3. **Update Models**
   - Keep `Dinner_table` model as a legacy wrapper that calls Resource methods
   - Implement all dinner table functionality in the Resource model
   - Add proper backward compatibility functions

4. **Update Views**
   - Replace table-specific views with resource views
   - Update table card templates to use resource data
   - Modify table modal to include resource type selection

5. **Update JavaScript**
   - Modify table management JS to work with resources
   - Add resource type selection in the UI
   - Ensure all AJAX calls use the new endpoints

## Implementation Order

1. **Phase 1: Database Migration**
   - Create the resource_types table (completed)
   - Create the resource_locations table (completed)
   - Create the resources table (completed)
   - Migrate data from table_locations to resource_locations (completed)

2. **Phase 2: Model Changes**
   - Implement Resource model (completed)
   - Add backward compatibility to maintain legacy calls

3. **Phase 3: Controller Changes**
   - Update Config controller (partially completed)
   - Create Config_resources controller (completed)
   - Update Sales controller references

4. **Phase 4: View Changes**
   - Create resource cards view (completed)
   - Create resource modal (completed)
   - Update the table modal to select resource types (completed)

5. **Phase 5: JavaScript Integration**
   - Add resource management JS
   - Update table management JS
   - Test all interactions

## Data Migration SQL

```sql
-- First, ensure we have a 'Tables' resource type
INSERT INTO ospos_resource_types (type_name, type_description) 
SELECT 'Tables', 'Dining tables'
WHERE NOT EXISTS (SELECT 1 FROM ospos_resource_types WHERE type_name = 'Tables');

-- Get the resource_type_id for 'Tables'
SET @table_type_id = (SELECT resource_type_id FROM ospos_resource_types WHERE type_name = 'Tables' LIMIT 1);

-- Migrate dinner_tables to resources
INSERT INTO ospos_resources (resource_type_id, location_id, resource_name, status, deleted)
SELECT 
    @table_type_id, 
    dt.location_id, 
    dt.name as resource_name, 
    dt.status, 
    dt.deleted
FROM ospos_dinner_tables dt
WHERE NOT EXISTS (
    SELECT 1 FROM ospos_resources r 
    WHERE r.resource_name = dt.name 
    AND r.resource_type_id = @table_type_id
    AND (r.location_id = dt.location_id OR (r.location_id IS NULL AND dt.location_id IS NULL))
);
```

## Final Steps

1. Create views to maintain backward compatibility
2. Add foreign key from ospos_sales to ospos_resources
3. Gradually phase out dinner_tables references in future releases
