<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Sync Model
 * Manages sync operations, history, and conflict resolution
 */
class Sync extends CI_Model
{
    /**
     * Start a new sync session
     */
    public function start_sync($device_id, $sync_type, $direction = 'pull')
    {
        $data = array(
            'device_id' => $device_id,
            'sync_type' => $sync_type,
            'direction' => $direction,
            'status' => 'running',
            'started_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert($this->db->dbprefix('sync_history'), $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update sync progress
     */
    public function update_sync($sync_id, $records_processed, $records_failed = 0, $metadata = null)
    {
        $data = array(
            'records_processed' => $records_processed,
            'records_failed' => $records_failed
        );
        
        if ($metadata !== null) {
            $data['metadata'] = json_encode($metadata);
        }
        
        $this->db->where('sync_id', $sync_id);
        $this->db->update($this->db->dbprefix('sync_history'), $data);
    }
    
    /**
     * Complete a sync session
     */
    public function complete_sync($sync_id, $status = 'completed', $error_message = null)
    {
        $data = array(
            'status' => $status,
            'completed_at' => date('Y-m-d H:i:s')
        );
        
        if ($error_message) {
            $data['error_message'] = $error_message;
        }
        
        $this->db->where('sync_id', $sync_id);
        $this->db->update($this->db->dbprefix('sync_history'), $data);
    }
    
    /**
     * Get sync history for a device
     */
    public function get_device_sync_history($device_id, $limit = 50, $offset = 0)
    {
        $this->db->from($this->db->dbprefix('sync_history'));
        $this->db->where('device_id', $device_id);
        $this->db->order_by('started_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        return $this->db->get();
    }
    
    /**
     * Get sync statistics
     */
    public function get_sync_stats($device_id = null, $days = 7)
    {
        $since = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        $this->db->select('
            COUNT(*) as total_syncs,
            SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as successful_syncs,
            SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed_syncs,
            SUM(records_processed) as total_records,
            SUM(records_failed) as total_failures,
            AVG(TIMESTAMPDIFF(SECOND, started_at, completed_at)) as avg_duration_seconds
        ');
        
        $this->db->from($this->db->dbprefix('sync_history'));
        $this->db->where('started_at >=', $since);
        
        if ($device_id !== null) {
            $this->db->where('device_id', $device_id);
        }
        
        return $this->db->get()->row();
    }
    
    /**
     * Log a sync conflict
     */
    public function log_conflict($device_id, $entity_type, $entity_id, $conflict_type, $server_data, $device_data)
    {
        $data = array(
            'device_id' => $device_id,
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
            'conflict_type' => $conflict_type,
            'server_data' => json_encode($server_data),
            'device_data' => json_encode($device_data),
            'resolution' => 'pending'
        );
        
        $this->db->insert($this->db->dbprefix('sync_conflicts'), $data);
        return $this->db->insert_id();
    }
    
    /**
     * Resolve a conflict
     */
    public function resolve_conflict($conflict_id, $resolution, $resolved_by)
    {
        $data = array(
            'resolution' => $resolution,
            'resolved_by' => $resolved_by,
            'resolved_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('conflict_id', $conflict_id);
        return $this->db->update($this->db->dbprefix('sync_conflicts'), $data);
    }
    
    /**
     * Get pending conflicts
     */
    public function get_pending_conflicts($device_id = null)
    {
        $this->db->from($this->db->dbprefix('sync_conflicts'));
        $this->db->where('resolution', 'pending');
        
        if ($device_id !== null) {
            $this->db->where('device_id', $device_id);
        }
        
        $this->db->order_by('created_at', 'DESC');
        
        return $this->db->get();
    }
    
    /**
     * Get sync config for device (or global)
     */
    public function get_sync_config($device_id = null)
    {
        // Try to get device-specific config
        if ($device_id !== null) {
            $this->db->from($this->db->dbprefix('sync_config'));
            $this->db->where('device_id', $device_id);
            $config = $this->db->get()->row();
            
            if ($config) {
                return $config;
            }
        }
        
        // Fall back to global config
        $this->db->from($this->db->dbprefix('sync_config'));
        $this->db->where('device_id', null);
        return $this->db->get()->row();
    }
    
    /**
     * Update sync config
     */
    public function update_sync_config($device_id, $config_data)
    {
        // Check if config exists
        $this->db->from($this->db->dbprefix('sync_config'));
        $this->db->where('device_id', $device_id);
        $existing = $this->db->get()->row();
        
        if ($existing) {
            $this->db->where('device_id', $device_id);
            return $this->db->update($this->db->dbprefix('sync_config'), $config_data);
        } else {
            $config_data['device_id'] = $device_id;
            return $this->db->insert($this->db->dbprefix('sync_config'), $config_data);
        }
    }
    
    /**
     * Auto-resolve conflicts based on strategy
     */
    public function auto_resolve_conflict($conflict_id)
    {
        $conflict = $this->get_conflict($conflict_id);
        
        if (!$conflict || $conflict->resolution !== 'pending') {
            return false;
        }
        
        $config = $this->get_sync_config($conflict->device_id);
        $strategy = $config->conflict_resolution_strategy;
        
        switch ($strategy) {
            case 'server_wins':
                return $this->resolve_conflict($conflict_id, 'server_wins', null);
                
            case 'device_wins':
                return $this->resolve_conflict($conflict_id, 'device_wins', null);
                
            case 'newest_wins':
                // Compare timestamps and choose newer
                $server_data = json_decode($conflict->server_data, true);
                $device_data = json_decode($conflict->device_data, true);
                
                $server_time = strtotime($server_data['updated_at'] ?? $server_data['created_at'] ?? '1970-01-01');
                $device_time = strtotime($device_data['updated_at'] ?? $device_data['created_at'] ?? '1970-01-01');
                
                $resolution = $server_time >= $device_time ? 'server_wins' : 'device_wins';
                return $this->resolve_conflict($conflict_id, $resolution, null);
                
            case 'manual':
            default:
                // Requires manual intervention
                return false;
        }
    }
    
    /**
     * Get conflict by ID
     */
    public function get_conflict($conflict_id)
    {
        $this->db->from($this->db->dbprefix('sync_conflicts'));
        $this->db->where('conflict_id', $conflict_id);
        return $this->db->get()->row();
    }
    
    /**
     * Check if device needs sync (based on last sync time and config)
     */
    public function needs_sync($device_id)
    {
        $config = $this->get_sync_config($device_id);
        
        if (!$config || !$config->auto_sync_enabled) {
            return false;
        }
        
        // Get last successful sync
        $this->db->select('completed_at');
        $this->db->from($this->db->dbprefix('sync_history'));
        $this->db->where('device_id', $device_id);
        $this->db->where('status', 'completed');
        $this->db->order_by('completed_at', 'DESC');
        $this->db->limit(1);
        
        $last_sync = $this->db->get()->row();
        
        if (!$last_sync) {
            return true; // Never synced
        }
        
        $minutes_since_sync = (time() - strtotime($last_sync->completed_at)) / 60;
        
        return $minutes_since_sync >= $config->sync_interval_minutes;
    }
}
