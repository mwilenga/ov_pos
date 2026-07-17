# SMS Queue System Setup Guide

## Overview

The SMS Queue system allows VendBox to send SMS messages asynchronously using a database-backed queue. Messages are queued and processed separately, preventing timeouts and allowing retry logic for failed messages.

---

## Installation Steps

### 1. Run Database Migration

Navigate to your project root and run:

```bash
php index.php migrate migrate
```

This will create the `sms_queue` table with the following structure:
- `queue_id` - Unique identifier
- `phone_number` - Recipient phone number
- `message` - SMS message content
- `status` - pending, sending, sent, or failed
- `attempts` - Number of send attempts
- `max_attempts` - Maximum retry attempts (default: 3)
- `scheduled_at` - When to send (NULL = immediate)
- `sent_at` - Timestamp when successfully sent
- `error_message` - Error details for failed messages
- `reference_type` - Type of related record (e.g., 'booking_reminder')
- `reference_id` - ID of related record (e.g., booking_id)
- `created_at` / `updated_at` - Timestamps

---

## Windows Task Scheduler Configuration

### Task 1: SMS Queue Processor (Every Minute)

This processes pending SMS messages from the queue.

1. **Open Task Scheduler**
   - Press `Win + R`, type `taskschd.msc`, press Enter

2. **Create New Task**
   - Click "Create Basic Task"
   - **Name**: "VendBox SMS Queue Processor"
   - **Description**: "Processes queued SMS messages every minute"

3. **Trigger Settings**
   - **Trigger**: Daily
   - **Start**: Today at 12:00 AM
   - **Recur every**: 1 day
   - **Advanced**: Check "Repeat task every: **1 minute**"
   - **For a duration of**: 1 day

4. **Action Settings**
   - **Action**: Start a program
   - **Program**: `C:\xampp\php\php.exe`
   - **Arguments**: `C:\xampp\htdocs\vendbox.v1\public\index.php cron process_sms_queue`
   - **Start in**: `C:\xampp\htdocs\vendbox.v1`

5. **Settings**
   - ✅ Allow task to be run on demand
   - ✅ Run task as soon as possible after a scheduled start is missed
   - ⬜ Stop the task if it runs longer than: 3 days
   - ✅ If the running task does not end when requested, force it to stop

---

### Task 2: Booking Reminders (Hourly)

This queues booking reminder SMS messages.

1. **Create New Task**
   - **Name**: "VendBox Booking Reminders"
   - **Description**: "Queues booking reminder SMS every hour"

2. **Trigger Settings**
   - **Trigger**: Daily
   - **Start**: Today at 12:00 AM
   - **Recur every**: 1 day
   - **Advanced**: Check "Repeat task every: **1 hour**"
   - **For a duration of**: 1 day

3. **Action Settings**
   - **Program**: `C:\xampp\php\php.exe`
   - **Arguments**: `C:\xampp\htdocs\vendbox.v1\public\index.php cron send_booking_reminders`
   - **Start in**: `C:\xampp\htdocs\vendbox.v1`

---

### Task 3: SMS Queue Cleanup (Daily)

This removes old sent/failed messages (keeps 30 days).

1. **Create New Task**
   - **Name**: "VendBox SMS Queue Cleanup"
   - **Description**: "Cleans up old SMS queue records daily"

2. **Trigger Settings**
   - **Trigger**: Daily
   - **Start**: Today at 3:00 AM
   - **Recur every**: 1 day

3. **Action Settings**
   - **Program**: `C:\xampp\php\php.exe`
   - **Arguments**: `C:\xampp\htdocs\vendbox.v1\public\index.php cron cleanup_sms_queue`
   - **Start in**: `C:\xampp\htdocs\vendbox.v1`

---

## How It Works

### Flow Diagram

```
┌─────────────────────┐
│ Booking Reminder    │
│ Cron Job (Hourly)   │
└──────────┬──────────┘
           │ Queues SMS
           ▼
┌─────────────────────┐
│   SMS Queue Table   │
│  (status: pending)  │
└──────────┬──────────┘
           │ Processed by
           ▼
┌─────────────────────┐
│ SMS Queue Processor │
│  (Every 1 minute)   │
└──────────┬──────────┘
           │ Sends via API
           ▼
┌─────────────────────┐
│  SMS Gateway API    │
│   (BulkSMS, etc.)   │
└─────────────────────┘
```

### Processing Logic

1. **Queuing** (`send_booking_reminders` cron):
   - Finds bookings needing reminders
   - Queues SMS messages with status='pending'
   - Marks booking as reminder sent

2. **Processing** (`process_sms_queue` cron):
   - Gets up to 50 pending messages
   - For each message:
     - Updates status to 'sending'
     - Calls SMS gateway API
     - If success: marks as 'sent'
     - If failure: increments attempts, retries or marks 'failed'
   - 100ms delay between messages (rate limiting)

3. **Retry Logic**:
   - Failed messages retry up to 3 times
   - After 3 attempts, status becomes 'failed'
   - Can manually retry failed messages via model method

---

## Usage Examples

### Queue an SMS Programmatically

```php
$this->load->model('Sms_queue');

// Queue immediate SMS
$this->Sms_queue->add(
    '+255700123456',
    'Hello, this is a test message',
    null, // Send immediately
    'manual', // Reference type
    null // Reference ID
);

// Queue scheduled SMS (send in 2 hours)
$scheduled_time = date('Y-m-d H:i:s', strtotime('+2 hours'));
$this->Sms_queue->add(
    '+255700123456',
    'Your appointment is in 2 hours',
    $scheduled_time,
    'appointment_reminder',
    123 // Appointment ID
);
```

### Check Queue Statistics

```php
$this->load->model('Sms_queue');
$stats = $this->Sms_queue->get_stats();

// Returns:
// [
//   'pending' => 15,
//   'sent' => 1250,
//   'failed' => 5,
//   'total' => 1270
// ]
```

### Manually Retry Failed Message

```php
$this->load->model('Sms_queue');
$this->Sms_queue->retry_message(123); // Queue ID
```

---

## Manual Testing

### Test Queue Processor

Run manually from command line:

```bash
cd C:\xampp\htdocs\vendbox.v1
php index.php cron process_sms_queue
```

Expected output:
```
SMS queue processed. Sent: X, Errors: Y
```

### Test Booking Reminders

```bash
php index.php cron send_booking_reminders
```

Expected output:
```
Booking reminders processed. Total queued: X
```

### View Queue in Database

```sql
-- See all pending messages
SELECT * FROM vndbx_sms_queue WHERE status = 'pending';

-- See failed messages
SELECT * FROM vndbx_sms_queue WHERE status = 'failed';

-- See recent sent messages
SELECT * FROM vndbx_sms_queue WHERE status = 'sent' ORDER BY sent_at DESC LIMIT 10;
```

---

## Monitoring & Troubleshooting

### Check Logs

View `application/logs/log-YYYY-MM-DD.php` for detailed processing logs:

```
INFO - Cron: Starting SMS queue processor
INFO - Cron: Found 5 pending messages to process
INFO - Cron: SMS #123 sent to +255700123456
INFO - Cron: SMS queue processing completed. Sent: 5, Errors: 0
```

### Common Issues

**Problem**: Messages stuck in 'pending' status
- **Solution**: Check if SMS processor task is running every minute
- **Verify**: Run manually: `php index.php cron process_sms_queue`

**Problem**: Messages marked as 'failed'
- **Check**: View error_message column in database
- **Common causes**: Invalid phone number, API credentials, network issues
- **Fix**: Correct the issue, then retry: `$this->Sms_queue->retry_message($id)`

**Problem**: Duplicate messages sent
- **Cause**: Multiple cron instances running
- **Fix**: Ensure only one scheduled task exists for each cron job

**Problem**: High error rate
- **Check**: SMS gateway API credentials and balance
- **Monitor**: `SELECT * FROM vndbx_sms_queue WHERE status = 'failed'`

---

## Benefits Over Direct Sending

✅ **Non-blocking**: API responses don't slow down the application  
✅ **Retry logic**: Failed messages automatically retry  
✅ **Rate limiting**: 100ms delay between messages prevents throttling  
✅ **Scheduling**: Queue messages for future sending  
✅ **Monitoring**: Track all SMS in database  
✅ **Error handling**: Capture and review failed messages  
✅ **Scalability**: Handle high volumes without timeouts  

---

## Performance Optimization

### Adjust Processing Batch Size

In `Cron.php > process_sms_queue()`, change batch size:

```php
// Default: 50 messages per run
$messages = $this->Sms_queue->get_pending(50);

// High volume: increase to 100
$messages = $this->Sms_queue->get_pending(100);
```

### Adjust Rate Limiting

Change delay between messages:

```php
// Default: 100ms delay (10 messages/second)
usleep(100000);

// Faster: 50ms delay (20 messages/second)
usleep(50000);

// Slower: 200ms delay (5 messages/second)
usleep(200000);
```

### Adjust Cleanup Retention

Change how long to keep old records:

```php
// Default: 30 days
$this->Sms_queue->cleanup_old_messages(30);

// Keep longer: 90 days
$this->Sms_queue->cleanup_old_messages(90);
```

---

## Next Steps

1. ✅ Run migration: `php index.php migrate migrate`
2. ✅ Set up Windows Task Scheduler (3 tasks)
3. ✅ Test manually with booking reminders
4. ✅ Monitor logs and database for first 24 hours
5. ⬜ Optional: Create admin dashboard to view queue status

---

## Admin Dashboard (Optional)

You can create a simple admin page to monitor the queue:

```php
// Controller: application/controllers/Admin.php
public function sms_queue_status()
{
    $this->load->model('Sms_queue');
    
    $data['stats'] = $this->Sms_queue->get_stats();
    $data['recent_sent'] = $this->db->get_where('sms_queue', 
        ['status' => 'sent'], 10)->result();
    $data['failed'] = $this->Sms_queue->get_failed(20);
    
    $this->load->view('admin/sms_queue_status', $data);
}
```

This gives you real-time visibility into your SMS queue performance.
