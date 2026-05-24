<?php

return [
    'title' => 'Attendance',
    'subtitle' => 'Manage attendance sessions and scan user QR codes.',
    'all_attendances' => 'All Attendance Sessions',
    'button_create' => 'Open Attendance',
    'create_title' => 'Open Attendance Session',
    'create_subtitle' => 'Select a schedule to open a new attendance session.',
    'detail_title' => 'Attendance Details',
    'information_card' => 'Session Information',
    'label_schedule' => 'Schedule',
    'label_date' => 'Date Opened',
    'label_clock_in' => 'Clock In',
    'label_clock_out' => 'Clock Out',
    'placeholder_schedule' => 'Select a schedule...',
    'search_placeholder' => 'Search attendances...',
    'no_data' => 'No attendance sessions found',
    'delete_confirm' => 'Are you sure you want to delete this attendance session?',
    'button_cancel' => 'Cancel',
    'button_store' => 'Open Session',
    'button_scan' => 'Scan QR',

    // Attendees list
    'attendees_title' => 'Attendees',
    'label_user' => 'User Name',
    'label_group' => 'Group',
    'label_status' => 'Status',
    'label_attended_at' => 'Attended At',
    'no_attendees' => 'No eligible attendees found for this schedule.',

    // Statuses
    'status_pending' => 'Pending',
    'status_early' => 'Early',
    'status_on-time' => 'On Time',
    'status_late' => 'Late',

    // Scanner
    'scanner_title' => 'Attendance Scanner',
    'scanner_subtitle' => 'Scan a user\'s QR code to record attendance.',
    'scanner_instruction' => 'Point the camera at the user\'s QR code',
    'scanner_idle' => 'Waiting for QR code...',
    'scan_success' => 'Attendance recorded for :name',
    'error_user_not_found' => 'User not found. Please try again.',
    'error_out_of_scope' => 'User is not assigned to this attendance session.',
    'error_already_attended' => 'Attendance already recorded for this user.',
];
