@if (
    !Route::is([
        'product-list',
        'invoice',
        'edit-supplier',
        'edit-product',
        'customer-orders',
        'settings',
        'profile',
        'invoice-report',
        'transactions-list',
        'add-supplier',
        'products',
        'add-product',
        'outstock',
        'expired',
        'categories',
        'purchase',
        'add-purchase',
        'order',
        'sales',
        'supplier',
        'edit-purchase',
    ]))
    <title>JHL -Pharmacy Dashboard</title>
@endif
@if (Route::is(['products']))
    <title>JHL - Products Page</title>
@endif
@if (Route::is(['add-product']))
    <title>JHL - Add Product Page</title>
@endif
@if (Route::is(['outstock']))
    <title>JHL - Outstock Page</title>
@endif
@if (Route::is(['expired']))
    <title>JHL - Expired Page</title>
@endif
@if (Route::is(['categories']))
    <title>JHL - Categories Page</title>
@endif
@if (Route::is(['purchase']))
    <title>JHL - Purchase Page</title>
@endif
@if (Route::is(['add-purchase']))
    <title>JHL - Add Purchase Page</title>
@endif
@if (Route::is(['order']))
    <title>JHL - Order Page</title>
@endif
@if (Route::is(['sales']))
    <title>JHL - Sales Page</title>
@endif
@if (Route::is(['supplier']))
    <title>JHL - Supplier Page</title>
@endif
@if (Route::is(['add-supplier']))
    <title>JHL - Add Supplier Page</title>
@endif
@if (Route::is(['transactions-list']))
    <title>JHL - Transactions List Page</title>
@endif
@if (Route::is(['invoice-report']))
    <title>JHL - Invoice Report Page</title>
@endif
@if (Route::is(['profile']))
    <title>JHL - Profile</title>
@endif
@if (Route::is(['settings']))
    <title>JHL - Settings Page</title>
@endif
@if (Route::is(['customer-orders']))
    <title>JHL - Customer Order Page</title>
@endif
@if (Route::is(['edit-product']))
    <title>JHL - Edit Product Page</title>
@endif
@if (Route::is(['edit-purchase']))
    <title>JHL - Edit Purchase Page</title>
@endif
@if (Route::is(['edit-supplier']))
    <title>JHL - Edit Supplier Page</title>
@endif
@if (Route::is(['invoice']))
    <title>JHL - Invoice</title>
@endif
@if (Route::is(['product-list']))
    <title>JHL - Product List Page</title>
@endif
<link rel="shortcut icon" type="image/x-icon" href="{{ url('assets_pharmacy/img/favicon.png') }}">
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/css/bootstrap.min.css') }}">

<!-- Fontawesome CSS -->
<link rel="stylesheet" href="{{ url('/assets_pharmacy/plugins/fontawesome/css/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ url('/assets_pharmacy/plugins/fontawesome/css/all.min.css') }}">

<!-- Feathericon CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/css/feathericon.min.css') }}">
<link rel="stylesheet" href="{{ url('assets_pharmacy/plugins/morris/morris.css') }}">
<!-- Select2 CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/css/select2.min.css') }}">
<!-- Datetimepicker CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/css/bootstrap-datetimepicker.min.css') }}">

<!-- Full Calander CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/plugins/fullcalendar/fullcalendar.min.css') }}">
<!-- Datatables CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/plugins/datatables/datatables.min.css') }}">

<!-- Main CSS -->
<link rel="stylesheet" href="{{ url('assets_pharmacy/css/custom.css') }}">
