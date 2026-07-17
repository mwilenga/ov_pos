<?php 

$lang['module_bookings'] = 'Bookings';
$lang['module_bookings_desc'] = 'Manage customer bookings and appointments';
$lang['bookings_confirm_restore'] = 'Are you sure you want to restore the selected booking(s)?';
$lang['bookings_no_bookings_to_display'] = 'No bookings to display';

// Bookings management
$lang['bookings_manage'] = 'Manage Bookings';
$lang['bookings_new'] = 'New Booking';
$lang['bookings_view'] = 'View Booking';
$lang['bookings_update'] = 'Update Booking';
$lang['bookings_list_view'] = 'List View';
$lang['bookings_calendar_view'] = 'Calendar View';
$lang['bookings_unassigned'] = 'Unassigned';
$lang['bookings_confirm_delete'] = 'Are you sure you want to delete the selected booking(s)?';
$lang['bookings_none_selected'] = 'No bookings selected';
$lang['bookings_confirm_restore'] = 'Are you sure you want to restore the selected booking(s)?';


// Booking fields
$lang['bookings_booking_id'] = 'Booking ID';
$lang['bookings_booking_code'] = 'Booking Code';
$lang['bookings_customer'] = 'Customer';
$lang['bookings_customer_required'] = 'Customer is required';
$lang['bookings_source'] = 'Source';
$lang['bookings_date_time'] = 'Date & Time';
$lang['bookings_datetime_required'] = 'Booking date and time is required';
$lang['bookings_end_time'] = 'End Time';
$lang['bookings_services'] = 'Services';
$lang['bookings_items'] = 'Items/Services';
$lang['bookings_items_required'] = 'At least one service/item is required';
$lang['bookings_assigned_employees'] = 'Assigned Employees';
$lang['bookings_status'] = 'Status';
$lang['bookings_remarks'] = 'Remarks';
$lang['bookings_duration'] = 'Duration';

// Booking statuses
$lang['bookings_status_pending'] = 'Pending';
$lang['bookings_status_confirmed'] = 'Confirmed';
$lang['bookings_status_cancelled'] = 'Cancelled';
$lang['bookings_status_completed'] = 'Completed';
$lang['bookings_status_noshow'] = 'No-show';

// Booking sources
$lang['bookings_source_phone'] = 'Phone';
$lang['bookings_source_whatsapp'] = 'WhatsApp';
$lang['bookings_source_social_media'] = 'Social Media';
$lang['bookings_source_email'] = 'Email';
$lang['bookings_source_website'] = 'Website';
$lang['bookings_source_web_portal'] = 'Web Portal';

// Messages
$lang['bookings_successful_adding'] = 'Booking added successfully';
$lang['bookings_successful_updating'] = 'Booking updated successfully';
$lang['bookings_successful_deleted'] = 'Booking(s) deleted successfully';
$lang['bookings_error_adding'] = 'Error adding booking';
$lang['bookings_error_updating'] = 'Error updating booking';
$lang['bookings_cannot_be_deleted'] = 'Booking(s) cannot be deleted';
$lang['bookings_item_not_available'] = 'Service/Item not available at this time';
$lang['bookings_employee_conflict'] = 'Employee has a conflicting booking';
$lang['bookings_status_updated'] = 'Booking status updated successfully';
$lang['bookings_outside_business_hours'] = 'Appointment is outside business hours';
$lang['bookings_status_update_failed'] = 'Failed to update booking status';
$lang['bookings_back_to_bookings'] = 'Back to Bookings';

// Booking info
$lang['bookings_basic_information'] = 'Basic Information';
$lang['bookings_services_items'] = 'Services & Items';
$lang['bookings_employee_assignment'] = 'Employee Assignment';
$lang['bookings_additional_info'] = 'Additional Information';

// Booking settings
$lang['bookings_settings'] = 'Booking Settings';
$lang['bookings_settings_saved'] = 'Booking settings saved successfully';
$lang['bookings_operational_settings'] = 'Operational Settings';
$lang['bookings_allow_double_booking'] = 'Allow Double Booking';
$lang['bookings_allow_double_booking_desc'] = 'Allow multiple bookings at the same time for the same employee';
$lang['bookings_max_per_employee'] = 'Max Bookings Per Employee Per Slot';
$lang['bookings_max_per_employee_desc'] = 'Maximum number of simultaneous bookings an employee can handle';
$lang['bookings_default_status'] = 'Default Booking Status';
$lang['bookings_default_status_desc'] = 'Status assigned to new bookings by default';
$lang['bookings_allow_outside_business_hours'] = 'Allow Appointments Outside Business Hours';
$lang['bookings_allow_outside_business_hours_desc'] = 'Allow booking appointments outside of configured business hours';

// Reminder settings
$lang['bookings_reminder_settings'] = 'Reminder Settings';
$lang['bookings_send_reminders'] = 'Send SMS Reminders';
$lang['bookings_send_reminders_desc'] = 'Enable automatic SMS reminders before appointments';
$lang['bookings_reminder_1st'] = 'First Reminder';
$lang['bookings_reminder_2nd'] = 'Second Reminder';
$lang['bookings_hours_before'] = 'Hours Before Appointment';
$lang['bookings_reminder_template'] = 'Reminder Template';
$lang['bookings_reminder_template_desc'] = 'Use placeholders: {customer_name}, {booking_code}, {booking_datetime}, {item_name}, {employee_names}, {company_name}';

// Calendar settings
$lang['bookings_calendar_settings'] = 'Calendar Settings';
$lang['bookings_calendar_min_time'] = 'Calendar Start Time';
$lang['bookings_calendar_min_time_desc'] = 'Earliest time slot to display on the calendar (e.g., 06:00 for 6 AM)';
$lang['bookings_calendar_max_time'] = 'Calendar End Time';
$lang['bookings_calendar_max_time_desc'] = 'Latest time slot to display on the calendar (e.g., 22:00 for 10 PM)';

// Notification settings
$lang['bookings_notification_settings'] = 'Notification Templates';
$lang['bookings_notify_on_booked'] = 'Booking Created Notification';
$lang['bookings_notify_on_confirmed'] = 'Booking Confirmed Notification';
$lang['bookings_notify_on_cancelled'] = 'Booking Cancelled Notification';
$lang['bookings_notification_template_desc'] = 'SMS template sent when booking status changes';

// Item booking settings
$lang['bookings_item_allow_booking'] = 'Allow Booking';
$lang['bookings_item_allow_booking_desc'] = 'Enable this item/service for booking';
$lang['bookings_item_slot_duration'] = 'Slot Duration (minutes)';
$lang['bookings_item_slot_duration_desc'] = 'How long does this service take?';
$lang['bookings_item_max_capacity'] = 'Max Capacity Per Slot';
$lang['bookings_item_max_capacity_desc'] = 'Maximum number of customers that can book this service at the same time';
$lang['bookings_item_settings'] = 'Booking Settings';

// Search and filters
$lang['bookings_search'] = 'Search Bookings';
$lang['bookings_filter_by_status'] = 'Filter by Status';
$lang['bookings_filter_by_source'] = 'Filter by Source';
$lang['bookings_filter_by_employee'] = 'Filter by Employee';
$lang['bookings_filter_by_date'] = 'Filter by Date';
$lang['bookings_start_date'] = 'Start Date';
$lang['bookings_end_date'] = 'End Date';

// Actions
$lang['bookings_add_item'] = 'Add Service/Item';
$lang['bookings_remove_item'] = 'Remove Service/Item';
$lang['bookings_select_customer'] = 'Select Customer';
$lang['bookings_select_service'] = 'Select Service';
$lang['bookings_select_employee'] = 'Select Employee';
$lang['bookings_check_availability'] = 'Check Availability';
$lang['bookings_available'] = 'Available';
$lang['bookings_not_available'] = 'Not Available';

// Misc
$lang['bookings_total_duration'] = 'Total Duration';
$lang['bookings_minutes'] = 'minutes';
$lang['bookings_select_date_time'] = 'Select Date & Time';
$lang['bookings_no_bookings'] = 'No bookings found';
$lang['bookings_booking_details'] = 'Booking Details';
$lang['bookings_customer_details'] = 'Customer Details';

?>
