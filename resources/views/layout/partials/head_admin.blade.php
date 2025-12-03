@if (
    !Route::is([
        'appointment-list',
        'blog',
        'specialities',
        'doctor-list',
        'patient-list',
        'reviews',
        'transactions-list',
        'settings',
        'invoice-report',
        'profile',
        'login',
        'register',
        'forgot-password',
        'lock-screen',
        'error-404',
        'error-500',
        'blank-page',
        'components',
        'form-basic',
        'form-inputs',
        'form-horizontal',
        'form-vertical',
        'form-mask',
        'form-validation',
        'tables-basic',
        'data-tables',
        'invoice',
        'calendar',
        'blog-details',
        'edit-blog',
        'product-list',
        'pharmacy-list',
    ]))
    <title>JHL - Dashboard</title>
@endif
@if (Route::is(['appointment-list']))
    <title>JHL - Appointment List Page</title>
@endif
@if (Route::is(['specialities']))
    <title>JHL - Specialities Page</title>
@endif
@if (Route::is(['doctor-list']))
    <title>JHL - Doctor List Page</title>
@endif
@if (Route::is(['patient-list']))
    <title>JHL - Patient List Page</title>
@endif
@if (Route::is(['reviews']))
    <title>JHL - Reviews Page</title>
@endif
@if (Route::is(['transactions-list']))
    <title>JHL - Transactions List Page</title>
@endif
@if (Route::is(['settings']))
    <title>JHL - Settings Page</title>
@endif
@if (Route::is(['invoice-report']))
    <title>JHL - Invoice Report Page</title>
@endif
@if (Route::is(['profile']))
    <title>JHL - Profile</title>
@endif
@if (Route::is(['login']))
    <title>JHL - Login</title>
@endif
@if (Route::is(['register']))
    <title>JHL - Register</title>
@endif
@if (Route::is(['forgot-password']))
    <title>JHL - Forgot Password</title>
@endif
@if (Route::is(['lock-screen']))
    <title>JHL - Lock Screen</title>
@endif
@if (Route::is(['error-404']))
    <title>JHL - Error 404</title>
@endif
@if (Route::is(['error-500']))
    <title>JHL - Error 500</title>
@endif
@if (Route::is(['blank-page']))
    <title>JHL - Blank Page</title>
@endif
@if (Route::is(['components']))
    <title>JHL - Components</title>
@endif
@if (Route::is(['form-basic']))
    <title>JHL - Basic Inputs</title>
@endif
@if (Route::is(['form-inputs']))
    <title>JHL - Form Input Groups</title>
@endif
@if (Route::is(['form-horizontal']))
    <title>JHL - Horizontal Form</title>
@endif
@if (Route::is(['form-vertical']))
    <title>JHL - Vertical Form</title>
@endif
@if (Route::is(['form-mask']))
    <title>JHL - Form Mask</title>
@endif
@if (Route::is(['form-validation']))
    <title>JHL - Form Validation</title>
@endif
@if (Route::is(['tables-basic']))
    <title>JHL - Tables Basic</title>
@endif
@if (Route::is(['data-tables']))
    <title>JHL - Data Tables</title>
@endif
@if (Route::is(['invoice']))
    <title>JHL - Invoice</title>
@endif
@if (Route::is(['calendar']))
    <title>JHL - Calendar</title>
@endif
@if (Route::is(['blog', 'blog-details']))
    <title>JHL - Blog Page</title>
@endif
@if (Route::is(['add-blog']))
    <title>JHL - Add Blog Page</title>
@endif
@if (Route::is(['edit-blog']))
    <title>JHL - Edit Blog Page</title>
@endif
@if (Route::is(['product-list']))
    <title>JHL - Product List Page</title>
@endif
@if (Route::is(['pharmacy-list']))
    <title>JHL - Pharmacy List Page</title>
@endif
<!-- Favicon -->
@if (Route::is(['pending-blog']))
    <title>JHL - Pending Blog Page</title>
@endif
<link rel="shortcut icon" type="image/x-icon" href="{{ url('assets_admin/img/favicon.png') }}">
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/css/bootstrap.min.css') }}">

<!-- Fontawesome CSS -->
<link rel="stylesheet" href="{{ url('/assets_admin/plugins/fontawesome/css/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ url('/assets_admin/plugins/fontawesome/css/all.min.css') }}">

@if (Route::is(['blog', 'blog-details', 'add-blog', 'edit-blog', 'pending-blog']))
    <link rel="stylesheet" href="{{ url('assets_admin/plugins/fontawesome/css/all.min.css') }}">
@endif
<!-- Feathericon CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/css/feathericon.min.css') }}">
<link rel="stylesheet" href="{{ url('assets_admin/plugins/morris/morris.css') }}">
<!-- Select2 CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/css/select2.min.css') }}">
<!-- Datetimepicker CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/css/bootstrap-datetimepicker.min.css') }}">

<!-- Full Calander CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/plugins/fullcalendar/fullcalendar.min.css') }}">

<!-- Datatables CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/plugins/datatables/datatables.min.css') }}">

<!-- Main CSS -->
<link rel="stylesheet" href="{{ url('assets_admin/css/custom.css') }}">
