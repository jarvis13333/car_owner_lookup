<?php
/**
 * English Translation
 */

return [
    // Common
    'common' => [
        'home' => 'Home',
        'login' => 'Login',
        'logout' => 'Logout',
        'register' => 'Register',
        'submit' => 'Submit',
        'cancel' => 'Cancel',
        'save' => 'Save',
        'delete' => 'Delete',
        'edit' => 'Edit',
        'search' => 'Search',
        'back' => 'Back',
        'welcome' => 'Welcome',
        'loading' => 'Loading...',
        'success' => 'Success',
        'error' => 'Error',
        'confirm' => 'Confirm',
        'yes' => 'Yes',
        'no' => 'No',
    ],
    
    // Navigation
    'nav' => [
        'system_name' => 'Vehicle Information System',
        'plate_search' => 'Plate Search',
        'face_recognition' => 'Face Recognition',
        'my_info' => 'My Info',
        'welcome_user' => 'Welcome, {username}',
        'switch_to_mobile' => 'Switch to Mobile',
        'switch_to_desktop' => 'Switch to Desktop',
    ],
    
    // Home
    'home' => [
        'title' => 'Malaysia Vehicle Information System',
        'subtitle' => 'Quick vehicle and owner information lookup by license plate',
        'btn_plate_search' => 'Plate Search',
        'btn_face_recognition' => 'Face Recognition',
        'btn_register_vehicle' => 'Register Vehicle',
        
        'features_title' => 'System Features',
        'feature_quick_search' => 'Quick Search',
        'feature_quick_search_desc' => 'Fast vehicle lookup by license plate, supports manual input, camera scan and image upload',
        'feature_secure' => 'Secure & Reliable',
        'feature_secure_desc' => 'Advanced encryption technology protects user data, ensuring information security and privacy',
        'feature_mobile' => 'Mobile Friendly',
        'feature_mobile_desc' => 'Responsive design supports access from phones, tablets and computers',
        'feature_complete' => 'Complete Information',
        'feature_complete_desc' => 'Includes vehicle type, brand, color, year and owner contact details',
        'feature_batch' => 'Batch Import',
        'feature_batch_desc' => 'Supports Excel file batch import of users and vehicles to improve efficiency (on registration page)',
        'feature_face' => 'Face Recognition',
        'feature_face_desc' => 'Upload face photo to quickly find vehicle and owner information through facial recognition',
        
        'how_it_works' => 'How It Works',
        'step1_title' => 'Register Account',
        'step1_desc' => 'Complete registration with personal and vehicle information',
        'step2_title' => 'Search Plate',
        'step2_desc' => 'Enter or scan license plate number',
        'step3_title' => 'Get Information',
        'step3_desc' => 'Instantly get detailed vehicle and owner information',
        
        'functions_title' => 'System Functions',
        'func_auth' => 'User Registration & Login',
        'func_auth_desc' => 'Secure user authentication system to protect your account',
        'func_vehicle' => 'Vehicle Information Management',
        'func_vehicle_desc' => 'Complete vehicle records including plate, type, brand, color and year',
        'func_multi_search' => 'Multiple Search Methods',
        'func_multi_search_desc' => 'Supports plate search (manual, camera, image) and face recognition',
        'func_history' => 'Search History',
        'func_history_desc' => 'Save search history for quick access to previous vehicle queries',
        
        'cta_ready' => 'Ready to Start?',
        'cta_desc' => 'Register now and start using the vehicle information system',
        'cta_register' => 'Register Now',
        'cta_search' => 'Direct Search',
        
        'footer_copyright' => 'Malaysia Vehicle Information System. All rights reserved.',
        'footer_privacy' => 'Your privacy and security are our top priorities',
    ],
    
    // Login
    'login' => [
        'title' => 'User Login',
        'username_label' => 'Username or Email',
        'username_placeholder' => 'Enter your username or email',
        'password_label' => 'Password',
        'password_placeholder' => 'Enter your password',
        'device_type_label' => 'Login Device Type',
        'device_desktop' => 'Desktop',
        'device_mobile' => 'Mobile',
        'btn_login' => 'Login',
        'no_account' => 'No account? Register',
        'direct_search' => 'Direct plate search',
        'back_home' => 'Back to Home',
    ],
    
    // Register
    'register' => [
        'title' => 'User Registration',
        'single_register' => 'Single Registration',
        'batch_import' => 'Batch Import',
        
        // Account Info
        'account_info' => 'Account Information',
        'username_label' => 'Username',
        'username_hint' => '3-50 characters, letters, numbers and underscores only',
        'email_label' => 'Email',
        'email_hint' => 'Please enter a valid email address',
        'password_label' => 'Password',
        'password_hint' => 'At least 8 characters',
        'confirm_password' => 'Confirm Password',
        
        // Personal Info
        'personal_info' => 'Personal Information',
        'full_name_label' => 'Full Name',
        'full_name_hint' => 'Please enter your real name',
        'phone_label' => 'Phone Number',
        'phone_placeholder' => 'Enter phone number',
        'phone_hint' => 'Any format, e.g.: +60123456789, 0123456789, (+86)13800138000',
        'face_label' => 'Face Photo (Optional)',
        'face_hint' => 'Upload face photo for others to find your vehicle through facial recognition',
        'upload_or_capture' => 'Click to upload or capture face photo',
        'for_face_recognition' => 'For face recognition search',
        'remove_photo' => 'Remove Photo',
        
        // Vehicle Info
        'vehicle_info' => 'Vehicle Information',
        'plate_number_label' => 'Plate Number',
        'plate_number_hint' => 'E.g.: CCG8724, ABC1234',
        'vehicle_type_label' => 'Vehicle Type',
        'vehicle_type_placeholder' => 'Please select',
        'type_sedan' => 'Sedan',
        'type_suv' => 'SUV',
        'type_mpv' => 'MPV',
        'type_truck' => 'Truck',
        'type_van' => 'Van',
        'type_motorcycle' => 'Motorcycle',
        'type_other' => 'Other',
        'brand_label' => 'Brand',
        'brand_hint' => 'E.g.: Toyota, BMW, Ford',
        'color_label' => 'Color',
        'color_hint' => 'E.g.: Red, Black, Blue',
        'year_label' => 'Year',
        'year_hint' => 'Vehicle production year',
        
        'btn_register' => 'Register',
        'have_account' => 'Have account? Login',
        
        // Batch Import
        'import_step1' => 'Download Template',
        'import_step1_desc' => 'Download Excel template',
        'import_step2' => 'Fill Data',
        'import_step2_desc' => 'Fill information in Excel',
        'import_step3' => 'Upload Import',
        'import_step3_desc' => 'Upload file to complete import',
        
        'download_template_title' => 'Step 1: Download Excel Template',
        'download_template_desc' => 'Download standard template first, then fill in the data',
        'btn_download_template' => 'Download Excel Template',
        'btn_view_example' => 'View Example Data',
        
        'upload_title' => 'Step 2: Upload Excel File',
        'upload_hint' => 'Click to select or drag Excel file here',
        'upload_format' => 'Supports .xlsx, .xls and .csv formats',
        
        'import_options' => 'Import Options',
        'skip_duplicates' => 'Skip duplicate usernames, emails and plates',
        'validate_only' => 'Validate only, no actual import (test mode)',
        'btn_start_import' => 'Start Import',
        
        'import_result' => 'Import Result',
    ],
    
    // Dashboard
    'dashboard' => [
        'title' => 'My Information',
        'subtitle' => 'View and manage your account information',
        
        'face_photo' => 'Face Photo',
        'no_face_photo' => 'No face photo uploaded',
        'upload_time' => 'Upload time: {time}',
        'btn_change_photo' => 'Change Photo',
        'btn_upload_photo' => 'Upload Photo',
        'btn_delete_photo' => 'Delete Photo',
        'face_hint' => 'Upload face photo for others to find your vehicle through face recognition',
        
        'personal_info' => 'Personal Information',
        'username' => 'Username:',
        'full_name' => 'Full Name:',
        'email' => 'Email:',
        'phone' => 'Phone:',
        'register_time' => 'Register Time:',
        
        'my_vehicles' => 'My Vehicles',
        'no_vehicles' => 'No vehicles',
        'vehicle_type' => 'Type:',
        'vehicle_brand' => 'Brand:',
        'vehicle_color' => 'Color:',
        'vehicle_year' => 'Year:',
        'vehicle_register_time' => 'Register Time:',
        
        'btn_search_plate' => 'Search Plate',
        'btn_back_home' => 'Back to Home',
        'btn_logout' => 'Logout',
    ],
    
    // Plate Scan
    'scan' => [
        'title' => 'Plate Search',
        'subtitle' => 'Enter plate number or use camera scan',
        
        'manual_input' => 'Manual Input',
        'camera_scan' => 'Camera Scan',
        'upload_image' => 'Upload Image',
        
        'plate_label' => 'Plate Number',
        'plate_placeholder' => 'E.g.: CCG8724',
        'btn_search' => 'Search',
        
        'camera_hint' => 'The camera scans automatically—just show the plate clearly',
        'btn_start_camera' => 'Start Camera',
        'btn_stop_camera' => 'Stop Camera',
        'btn_capture' => 'Capture',
        
        'upload_hint' => 'Click or drag image here',
        'upload_format' => 'Supports JPG, PNG formats',
        
        'search_result' => 'Search Result',
        'owner_info' => 'Owner Information',
        'vehicle_info' => 'Vehicle Information',
        'no_result' => 'Plate not found',
        'ocr_low_similarity' => 'OCR result: {ocr} (best DB match only {similarity}%). Please verify manually.',
    ],
    
    // Face Recognition
    'face' => [
        'title' => 'Face Recognition Search',
        'subtitle' => 'Upload face photo to find vehicle information',
        
        'upload_photo' => 'Upload Photo',
        'take_photo' => 'Take Photo',
        
        'upload_hint' => 'Click to upload face photo',
        'camera_hint' => 'Point at face, click to capture',
        
        'btn_start_camera' => 'Start Camera',
        'btn_capture' => 'Capture',
        'btn_search' => 'Start Recognition',
        
        'searching' => 'Recognizing...',
        'search_result' => 'Recognition Result',
        'no_result' => 'No matching face found',
    ],

    // API / process messages
    'api' => [
        'invalid_method' => 'Invalid request method',
        'invalid_csrf' => 'Invalid CSRF token',
        'db_failed' => 'Database connection failed',
        'query_failed' => 'Query failed',
        'login_required' => 'Please enter username and password',
        'login_failed' => 'Login failed',
        'login_invalid' => 'Invalid username or password',
        'login_success' => 'Login successful! Redirecting...',
        'please_login' => 'Please log in first',
        'upload_face_required' => 'Please upload a face photo',
        'upload_failed' => 'File upload failed',
        'upload_face_success' => 'Face photo uploaded successfully',
        'register_success' => 'Registration successful! Redirecting...',
        'register_failed' => 'Registration failed, please try again later',
        'plate_required' => 'Please provide a plate number',
        'upload_image_required' => 'Please upload an image file',
        'upload_excel_required' => 'Please upload an Excel file',
        'no_face_to_delete' => 'No face photo to delete',
        'face_deleted' => 'Face photo deleted',
        'delete_failed' => 'Delete failed',
        'image_format' => 'Only JPG and PNG formats are supported',
        'image_too_large' => 'File size cannot exceed 5MB',
        'db_update_failed' => 'Database update failed',
        'all_fields_required' => 'All fields are required',
        'invalid_username' => 'Invalid username (3-50 characters, letters, numbers and underscores only)',
        'invalid_email' => 'Invalid email format',
        'password_too_short' => 'Password must be at least 8 characters',
        'password_mismatch' => 'Passwords do not match',
        'invalid_phone' => 'Invalid phone number (at least 7 digits required)',
        'invalid_plate' => 'Invalid plate number format',
        'invalid_year' => 'Invalid vehicle year',
        'username_taken' => 'Username already taken',
        'email_taken' => 'Email already taken',
        'plate_taken' => 'Plate number already registered',
        'excel_format' => 'Only CSV, XLS and XLSX formats are supported',
    ],
];

