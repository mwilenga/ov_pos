# Mobile Device AutoSync Setup Guide

## Overview

The Mobile AutoSync system automatically synchronizes data between mobile devices and the VendBox server. It handles:

- **Data Synchronization**: Items, sales, inventory, and configuration
- **Conflict Resolution**: Automatic and manual resolution strategies
- **Sync Monitoring**: History tracking and performance metrics
- **Error Handling**: Retry mechanisms and failure logging

---

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Database Setup](#database-setup)
3. [Cron Job Setup (Linux)](#cron-job-setup-linux)
4. [Task Scheduler Setup (Windows)](#task-scheduler-setup-windows)
5. [Configuration](#configuration)
6. [Monitoring](#monitoring)
7. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### System Requirements

- **PHP**: 7.4 or higher
- **Database**: MySQL 5.7+ or MariaDB 10.2+
- **Web Server**: Apache or Nginx
- **Cron/Task Scheduler**: Access to system scheduler

### Verify Installation

```bash
# Check PHP version
php -v

# Check if CodeIgniter migrations work
php index.php migrate/version

# Verify cron controller is accessible
php index.php cron
```

---

## Database Setup

### 1. Run Migrations

Execute the migrations to create required tables:

```bash
# Navigate to your VendBox directory
cd /path/to/vendbox

# Run migrations
php index.php migrate/execute
```

This creates:
- `mobile_api_keys` - API key management
- `mobile_devices` - Device registration
- `mobile_device_logs` - Activity logging
- `sync_history` - Sync operation tracking
- `sync_conflicts` - Conflict resolution
- `sync_config` - Sync configuration

### 2. Verify Tables

```sql
-- Check if tables were created
SHOW TABLES LIKE '%mobile%';
SHOW TABLES LIKE '%sync%';

-- Verify default sync config
SELECT * FROM ospos_sync_config WHERE device_id IS NULL;
```

Expected output:
```
+------------+-----------+-------------------+----------------------+
| config_id  | device_id | auto_sync_enabled | sync_interval_minutes|
+------------+-----------+-------------------+----------------------+
|     1      |   NULL    |         1         |         30           |
+------------+-----------+-------------------+----------------------+
```

### 3. Grant Module Access

The migration automatically grants access to admin (person_id = 1). To grant to other users:

```sql
-- Grant mobile_devices module access to a user
INSERT INTO ospos_grants (permission_id, person_id) 
VALUES ('mobile_devices', YOUR_PERSON_ID);
```

---

## Cron Job Setup (Linux)

### 1. Test Cron Controller Access

```bash
# Test if cron controller works
php /path/to/vendbox/index.php cron trigger_device_autosync

# Expected output:
# Device autosync trigger completed. Triggered: X, Errors: 0
```

### 2. Configure Cron Jobs

Open crontab editor:

```bash
crontab -e
```

Add the following cron jobs:

```bash
# VendBox Mobile AutoSync Jobs
# ============================

# Trigger device autosync (every 30 minutes)
*/30 * * * * /usr/bin/php /var/www/html/vendbox/index.php cron trigger_device_autosync >> /var/log/vendbox_autosync.log 2>&1

# Auto-resolve sync conflicts (every hour)
0 * * * * /usr/bin/php /var/www/html/vendbox/index.php cron auto_resolve_conflicts >> /var/log/vendbox_conflicts.log 2>&1

# Cleanup old sync history (weekly - Sunday at 2 AM)
0 2 * * 0 /usr/bin/php /var/www/html/vendbox/index.php cron cleanup_sync_history >> /var/log/vendbox_cleanup.log 2>&1

# Optional: SMS queue processing (if using SMS features)
# * * * * * /usr/bin/php /var/www/html/vendbox/index.php cron process_sms_queue >> /var/log/vendbox_sms.log 2>&1
```

**Important:** Replace `/var/www/html/vendbox` with your actual VendBox installation path.

### 3. Create Log Directory

```bash
# Create log directory if it doesn't exist
sudo mkdir -p /var/log/vendbox
sudo touch /var/log/vendbox_autosync.log
sudo touch /var/log/vendbox_conflicts.log
sudo touch /var/log/vendbox_cleanup.log

# Set permissions
sudo chown www-data:www-data /var/log/vendbox*.log
sudo chmod 644 /var/log/vendbox*.log
```

### 4. Verify Cron Jobs

```bash
# List cron jobs
crontab -l

# Monitor autosync log
tail -f /var/log/vendbox_autosync.log

# Check if cron is running
ps aux | grep cron
```

### 5. Test Cron Execution

```bash
# Manually run autosync
/usr/bin/php /var/www/html/vendbox/index.php cron trigger_device_autosync

# Check log for output
tail -20 /var/log/vendbox_autosync.log
```

---

## Task Scheduler Setup (Windows)

### 1. Create Batch Scripts

Create `autosync.bat` in your VendBox directory (e.g., `C:\xampp\htdocs\vendbox\autosync.bat`):

```batch
@echo off
REM VendBox Mobile AutoSync
cd /d C:\xampp\htdocs\vendbox
C:\xampp\php\php.exe index.php cron trigger_device_autosync >> logs\autosync.log 2>&1
```

Create `conflicts.bat`:

```batch
@echo off
REM VendBox Conflict Resolution
cd /d C:\xampp\htdocs\vendbox
C:\xampp\php\php.exe index.php cron auto_resolve_conflicts >> logs\conflicts.log 2>&1
```

Create `cleanup.bat`:

```batch
@echo off
REM VendBox Sync History Cleanup
cd /d C:\xampp\htdocs\vendbox
C:\xampp\php\php.exe index.php cron cleanup_sync_history >> logs\cleanup.log 2>&1
```

### 2. Create Logs Directory

```batch
mkdir C:\xampp\htdocs\vendbox\logs
```

### 3. Setup Task Scheduler

**Option A: Using Command Line**

```batch
REM Open Command Prompt as Administrator

REM Create autosync task (every 30 minutes)
schtasks /create /tn "VendBox AutoSync" /tr "C:\xampp\htdocs\vendbox\autosync.bat" /sc minute /mo 30 /ru SYSTEM

REM Create conflict resolution task (every hour)
schtasks /create /tn "VendBox Conflicts" /tr "C:\xampp\htdocs\vendbox\conflicts.bat" /sc hourly /ru SYSTEM

REM Create cleanup task (weekly - Sunday at 2 AM)
schtasks /create /tn "VendBox Cleanup" /tr "C:\xampp\htdocs\vendbox\cleanup.bat" /sc weekly /d SUN /st 02:00 /ru SYSTEM
```

**Option B: Using Task Scheduler GUI**

1. Open **Task Scheduler** (search in Start menu)
2. Click **Create Task** (not Basic Task)
3. **General Tab:**
   - Name: `VendBox AutoSync`
   - Run whether user is logged on or not: ✓
   - Run with highest privileges: ✓
4. **Triggers Tab:**
   - New → Daily → Repeat every 30 minutes
5. **Actions Tab:**
   - New → Start a program
   - Program: `C:\xampp\htdocs\vendbox\autosync.bat`
6. **Conditions Tab:**
   - Uncheck "Start only if on AC power"
7. Click **OK**

Repeat for conflict resolution (hourly) and cleanup (weekly).

### 4. Verify Tasks

```batch
REM List scheduled tasks
schtasks /query /tn "VendBox AutoSync"
schtasks /query /tn "VendBox Conflicts"
schtasks /query /tn "VendBox Cleanup"

REM Run task manually
schtasks /run /tn "VendBox AutoSync"

REM Check logs
type C:\xampp\htdocs\vendbox\logs\autosync.log
```

---

## Configuration

### Global Sync Configuration

Access via web admin or database:

```sql
-- View global config
SELECT * FROM ospos_sync_config WHERE device_id IS NULL;

-- Update global config
UPDATE ospos_sync_config 
SET 
    auto_sync_enabled = 1,
    sync_interval_minutes = 30,
    conflict_resolution_strategy = 'server_wins',
    max_retry_attempts = 3,
    batch_size = 100
WHERE device_id IS NULL;
```

### Per-Device Configuration

Via web admin: **Configuration → Mobile Devices → [Device] → Sync Config**

Or via API:

```bash
curl -X POST http://yoursite.com/mobile_devices/sync_config/123 \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "auto_sync_enabled=1" \
  -d "sync_interval_minutes=15" \
  -d "conflict_resolution_strategy=newest_wins"
```

### Configuration Options

| Option | Values | Description |
|--------|--------|-------------|
| `auto_sync_enabled` | 0, 1 | Enable/disable autosync |
| `sync_interval_minutes` | 15-1440 | Minutes between syncs |
| `sync_on_wifi_only` | 0, 1 | Only sync on WiFi |
| `conflict_resolution_strategy` | `server_wins`, `device_wins`, `newest_wins`, `manual` | How to resolve conflicts |
| `max_retry_attempts` | 1-10 | Max retries for failed syncs |
| `batch_size` | 10-500 | Records per sync batch |

---

## Monitoring

### Web Admin Dashboard

1. Navigate to **Configuration → Mobile Devices**
2. Click on any device to view:
   - Sync statistics (7-day summary)
   - Sync history with status
   - Activity logs
   - Conflict status

### Database Queries

**Check recent syncs:**

```sql
-- Last 10 syncs across all devices
SELECT 
    sh.sync_id,
    md.device_name,
    sh.sync_type,
    sh.status,
    sh.records_processed,
    sh.records_failed,
    sh.started_at,
    TIMESTAMPDIFF(SECOND, sh.started_at, sh.completed_at) as duration_seconds
FROM ospos_sync_history sh
JOIN ospos_mobile_devices md ON md.device_id = sh.device_id
ORDER BY sh.started_at DESC
LIMIT 10;
```

**Check failed syncs:**

```sql
-- Failed syncs in last 24 hours
SELECT 
    sh.*,
    md.device_name
FROM ospos_sync_history sh
JOIN ospos_mobile_devices md ON md.device_id = sh.device_id
WHERE sh.status = 'failed'
  AND sh.started_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY sh.started_at DESC;
```

**Check pending conflicts:**

```sql
-- Unresolved conflicts
SELECT 
    sc.*,
    md.device_name
FROM ospos_sync_conflicts sc
JOIN ospos_mobile_devices md ON md.device_id = sc.device_id
WHERE sc.resolution = 'pending'
ORDER BY sc.created_at DESC;
```

**Sync statistics:**

```sql
-- Sync stats for last 7 days
SELECT 
    COUNT(*) as total_syncs,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as successful,
    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
    SUM(records_processed) as total_records,
    AVG(TIMESTAMPDIFF(SECOND, started_at, completed_at)) as avg_duration
FROM ospos_sync_history
WHERE started_at > DATE_SUB(NOW(), INTERVAL 7 DAY);
```

### Log Files

**Linux:**

```bash
# Monitor autosync
tail -f /var/log/vendbox_autosync.log

# Check for errors
grep -i error /var/log/vendbox_autosync.log

# Monitor conflicts
tail -f /var/log/vendbox_conflicts.log
```

**Windows:**

```batch
REM Monitor autosync
powershell Get-Content C:\xampp\htdocs\vendbox\logs\autosync.log -Wait -Tail 20

REM Check for errors
findstr /i "error" C:\xampp\htdocs\vendbox\logs\autosync.log
```

### API Endpoints for Monitoring

```bash
# Get device sync stats
curl http://yoursite.com/mobile_devices/get_sync_stats?device_id=123&days=7

# Get device sync history
curl http://yoursite.com/mobile_devices/get_sync_history?device_id=123&limit=20
```

---

## Troubleshooting

### Issue: Cron Jobs Not Running

**Linux:**

```bash
# Check cron service status
sudo systemctl status cron

# Restart cron service
sudo systemctl restart cron

# Check cron logs
grep CRON /var/log/syslog

# Verify PHP path
which php
```

**Windows:**

```batch
REM Check task status
schtasks /query /tn "VendBox AutoSync" /v

REM Check Task Scheduler service
sc query Schedule

REM Start Task Scheduler service
net start Schedule
```

### Issue: Permission Denied Errors

**Linux:**

```bash
# Fix file permissions
sudo chown -R www-data:www-data /path/to/vendbox
sudo chmod -R 755 /path/to/vendbox

# Fix log permissions
sudo chown www-data:www-data /var/log/vendbox*.log
sudo chmod 644 /var/log/vendbox*.log
```

**Windows:**

```batch
REM Run Command Prompt as Administrator
REM Give full control to current user
icacls C:\xampp\htdocs\vendbox /grant %USERNAME%:F /t
```

### Issue: Database Connection Failed

```bash
# Test database connection
php -r "mysqli_connect('localhost', 'username', 'password', 'vendbox') or die('Connection failed');"

# Check database config
cat application/config/database.php

# Verify migrations
php index.php migrate/version
```

### Issue: No Devices Syncing

**Check device registration:**

```sql
-- List all devices
SELECT * FROM ospos_mobile_devices WHERE status = 'active';

-- Check last sync times
SELECT 
    device_id,
    device_name,
    last_sync_at,
    TIMESTAMPDIFF(MINUTE, last_sync_at, NOW()) as minutes_since_sync
FROM ospos_mobile_devices
WHERE status = 'active';
```

**Check sync config:**

```sql
-- Verify autosync is enabled
SELECT * FROM ospos_sync_config WHERE auto_sync_enabled = 1;
```

**Manually trigger sync:**

```bash
php index.php cron trigger_device_autosync
```

### Issue: High Failure Rate

**Check error messages:**

```sql
-- Recent failed syncs with errors
SELECT 
    sync_id,
    device_id,
    sync_type,
    error_message,
    started_at
FROM ospos_sync_history
WHERE status = 'failed'
ORDER BY started_at DESC
LIMIT 20;
```

**Common solutions:**

1. **Network timeouts**: Increase batch_size in sync_config
2. **API key issues**: Regenerate API keys in Mobile Devices → API Keys
3. **Data conflicts**: Review conflict_resolution_strategy
4. **Server overload**: Increase sync_interval_minutes

### Issue: Conflicts Not Resolving

```sql
-- Check conflict resolution strategy
SELECT device_id, conflict_resolution_strategy 
FROM ospos_sync_config;

-- Manually resolve conflict
UPDATE ospos_sync_conflicts
SET resolution = 'server_wins', resolved_by = 1, resolved_at = NOW()
WHERE conflict_id = YOUR_CONFLICT_ID;
```

### Enable Debug Logging

Edit `application/config/config.php`:

```php
$config['log_threshold'] = 4; // 0=off, 1=error, 2=debug, 3=info, 4=all
```

Check logs in `application/logs/`:

```bash
tail -f application/logs/log-*.php
```

---

## Performance Optimization

### For High-Volume Systems

**Adjust sync intervals per device load:**

```sql
-- High-traffic devices: sync every 15 minutes
UPDATE ospos_sync_config 
SET sync_interval_minutes = 15
WHERE device_id IN (SELECT device_id FROM high_traffic_devices);

-- Low-traffic devices: sync every hour
UPDATE ospos_sync_config 
SET sync_interval_minutes = 60
WHERE device_id IN (SELECT device_id FROM low_traffic_devices);
```

**Optimize batch sizes:**

```sql
-- For devices with many transactions
UPDATE ospos_sync_config 
SET batch_size = 200
WHERE device_id IN (SELECT device_id WHERE avg_transactions > 100);
```

**Database indexing:**

```sql
-- Add indexes for better query performance
CREATE INDEX idx_sync_device_date ON ospos_sync_history(device_id, started_at);
CREATE INDEX idx_sync_status ON ospos_sync_history(status);
CREATE INDEX idx_conflict_pending ON ospos_sync_conflicts(resolution, created_at);
```

---

## Security Notes

1. **Cron access**: Only localhost (127.0.0.1) can access cron endpoints by default
2. **API authentication**: All mobile sync requires valid API keys
3. **Log rotation**: Implement log rotation to prevent disk space issues
4. **Database backups**: Regular backups before cleanup operations

---

## Support

For issues or questions:

1. Check application logs: `application/logs/`
2. Review sync history in web admin
3. Enable debug logging for detailed information
4. Check the VendBox documentation

---

## Quick Reference

### Essential Commands

```bash
# Linux
php index.php migrate/execute                    # Run migrations
php index.php cron trigger_device_autosync       # Manual sync trigger
tail -f /var/log/vendbox_autosync.log           # Monitor logs

# Windows
php index.php migrate/execute                    # Run migrations
C:\xampp\htdocs\vendbox\autosync.bat            # Manual sync trigger
type C:\xampp\htdocs\vendbox\logs\autosync.log  # View logs
```

### Key URLs

- Device Management: `http://yoursite/mobile_devices`
- API Keys: `http://yoursite/mobile_devices/api_keys`
- Device Details: `http://yoursite/mobile_devices/view/[device_id]`

### Default Configuration

- Sync Interval: 30 minutes
- Conflict Strategy: server_wins
- Max Retries: 3
- Batch Size: 100 records
- History Retention: 90 days
