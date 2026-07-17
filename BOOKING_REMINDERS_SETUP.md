# Booking Reminders Setup Guide

## Overview
The automated booking reminder system sends SMS notifications to customers at configured intervals before their appointments.

## Prerequisites
1. SMS service configured in **Config → Message**
2. Booking reminder templates selected in **Bookings → Settings**
3. Reminder hours configured (e.g., 24 hours and 2 hours before)

## Database Migration
The reminder tracking fields will be added automatically on next login:
- `reminder_1st_sent` - Flag indicating if 1st reminder was sent
- `reminder_1st_sent_at` - Timestamp when 1st reminder was sent
- `reminder_2nd_sent` - Flag indicating if 2nd reminder was sent
- `reminder_2nd_sent_at` - Timestamp when 2nd reminder was sent

## Setting Up Automated Reminders

### Windows Task Scheduler

1. **Open Task Scheduler**
   - Press `Win + R`, type `taskschd.msc`, press Enter

2. **Create New Task**
   - Click "Create Basic Task"
   - Name: "VendBox Booking Reminders"
   - Description: "Sends automated booking reminder SMS"

3. **Set Trigger**
   - Frequency: **Hourly** (recommended) or more frequent
   - Start time: Current date/time
   - Repeat task every: **1 hour**
   - For a duration of: **Indefinitely**

4. **Set Action**
   - Action: **Start a program**
   - Program/script: `C:\xampp\php\php.exe`
   - Arguments: `d:\xampp\htdocs\vendbox.v1\public\index.php cron send_booking_reminders`
   - Start in: `d:\xampp\htdocs\vendbox.v1\public`

5. **Save Task**

### Linux Cron Job

Add to crontab (`crontab -e`):

```bash
# Run every hour
0 * * * * /usr/bin/php /path/to/vendbox.v1/public/index.php cron send_booking_reminders

# Or run every 30 minutes for more frequent checks
*/30 * * * * /usr/bin/php /path/to/vendbox.v1/public/index.php cron send_booking_reminders
```

### Manual Testing

Test the reminder system from command line:

```bash
cd d:\xampp\htdocs\vendbox.v1\public
php index.php cron send_booking_reminders
```

## How It Works

1. **Cron job runs** (hourly or as configured)
2. **System checks** for bookings within reminder windows:
   - 1st reminder: Bookings X hours in the future (±30 min window)
   - 2nd reminder: Bookings Y hours in the future (±30 min window)
3. **For each eligible booking:**
   - Checks if reminder already sent (prevents duplicates)
   - Loads message template
   - Replaces placeholders with booking data
   - Sends SMS via configured gateway
   - Marks reminder as sent in database
   - Logs message in Messages module with status

## Configuration

### Booking Settings (Bookings → Settings)

**Reminder Settings:**
- Enable/disable reminders
- 1st reminder hours before appointment
- 1st reminder template selection
- 2nd reminder hours before appointment  
- 2nd reminder template selection

**Notification Templates:**
- Booking Created template
- Booking Confirmed template
- Booking Cancelled template

## Template Placeholders

Available placeholders in reminder templates:
- `{customer_name}` - Customer full name
- `{booking_code}` - Booking reference code
- `{booking_datetime}` - Appointment date/time
- `{item_name}` - Service/item name(s)
- `{employee_names}` - Assigned employee(s)
- `{company_name}` - Your company name
- `{phone_number}` - Customer phone
- `{email}` - Customer email

## Monitoring

### Check Logs
- Application logs: `application/logs/`
- Look for entries starting with "Cron:"

### Check Messages Module
- Go to **Messages** to see all sent reminders
- Filter by **Source: Booking**
- Check **Status**: Sent/Failed/Pending

### Troubleshooting

**Reminders not sending:**
1. Check if cron job is running (look at logs)
2. Verify SMS configuration (Config → Message)
3. Check booking reminder settings are enabled
4. Ensure templates are selected
5. Verify customer has phone number
6. Check message logs for errors

**Duplicate reminders:**
- System prevents duplicates by checking `reminder_1st_sent` and `reminder_2nd_sent` flags
- Each reminder only sent once per booking

**Reminder timing:**
- Uses ±30 minute window around target time
- Example: If set to 24 hours before, will send between 23.5-24.5 hours before
- Adjust cron frequency for tighter control

## Security

The Cron controller is protected:
- Only accessible via CLI (command line)
- Only accessible from localhost (127.0.0.1)
- Returns 403 error for unauthorized access

## Support

For issues or questions:
1. Check application logs
2. Check Messages module for delivery status
3. Test SMS configuration with test button in Config → Message
