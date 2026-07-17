# Advanced SMS Messaging System Documentation

## Overview
The Advanced SMS Messaging System extends the existing SMS functionality to support bulk messaging to multiple recipients based on entity type (customers or suppliers) and group filters. This feature allows for more targeted and efficient communication through the application.

## Features
- **Entity Type Selection**: Choose between customers and suppliers
- **Group Filtering**: Filter contacts by group membership
- **Dynamic Contact Loading**: Contacts load automatically based on entity type and group selection
- **Multiple Contact Selection**: Select multiple recipients for bulk SMS sending
- **Delete Option**: Remove selected contacts before sending
- **Success/Failure Tracking**: Track successful and failed SMS deliveries

## Configuration
The advanced SMS interface can be enabled or disabled through the system configuration:

1. Navigate to **Configuration** > **Message Settings**
2. Check the **Use Advanced SMS Interface** checkbox to enable the advanced interface
3. Click **Submit** to save your changes

When disabled, the system will use the standard SMS interface with manual phone number input.

## Usage Instructions

### Sending Bulk SMS Messages
1. Navigate to **Messages** > **SMS**
2. If advanced SMS is enabled, you'll see the advanced interface with the following options:

   **a. Select Entity Type**
   - Choose between "Customers" or "Suppliers" from the dropdown

   **b. Select Group**
   - Choose a specific group to filter contacts
   - Groups are loaded dynamically based on the selected entity type

   **c. Select Contacts**
   - Contacts matching your entity type and group selection will be displayed
   - Each contact will show as a "chip" with a delete option
   - Click the trash icon to remove a contact from the selection

   **d. Enter Message**
   - Type your SMS message in the text area

   **e. Send Message**
   - Click "Send Now" to send the message to all selected contacts
   - The system will display the number of successful and failed deliveries

### Technical Details
- Contacts are loaded via AJAX based on entity type and group selection
- Selected contacts are stored in a hidden JSON field before submission
- The system tracks successful/failed deliveries and provides a summary

## Dependencies
- Uses the existing `sms_lib` library for sending SMS messages
- Requires the Customer, Supplier, and Group models for contact management
- Uses Bootstrap and jQuery for the frontend interface

## API Endpoints
- `messages/get_groups` - Fetches groups based on entity type
- `messages/get_contacts` - Fetches contacts based on entity type and group_id
- `messages/send_bulk` - Sends messages to multiple recipients

## Troubleshooting
If SMS messages aren't being sent correctly:
1. Check SMS credentials in the Message Configuration section
2. Ensure selected contacts have valid phone numbers
3. Verify the SMS provider account has sufficient credits/balance

## Future Enhancements
- Message templates feature
- Scheduled SMS sending
- SMS delivery status tracking
- Contact search functionality
