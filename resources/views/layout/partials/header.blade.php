
@if(Route::is(['index']))

    <div class="header-topbar">
        <div class="container">
            <div class="topbar-info">
                <div class="d-flex align-items-center gap-3 header-info">
                    <p><i class="isax isax-message-text5 me-1"></i>info@example.com</p>
                    <p><i class="isax isax-call5 me-1"></i>+254 66589 14556</p>
                </div>
                <ul>
                    <li class="header-theme">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="d-inline-flex align-items-center drop-header">
                        <div class="dropdown dropdown-country me-3">
                            <a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{URL::asset('assets/img/flags/us-flag.svg')}}" class="me-2" alt="flag">
                            </a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="javascript:void(0);">
                                        <img src="{{URL::asset('assets/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="javascript:void(0);">
                                        <img src="{{URL::asset('assets/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="javascript:void(0);">
                                        <img src="{{URL::asset('assets/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRA
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="dropdown dropdown-amt">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                USD
                            </a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li><a class="dropdown-item rounded" href="javascript:void(0);">USD</a></li>
                                <li><a class="dropdown-item rounded" href="javascript:void(0);">YEN</a></li>
                                <li><a class="dropdown-item rounded" href="javascript:void(0);">EURO</a></li>
                            </ul>
                        </div>
                    </li>
                    <li class="social-header">
                        <div class="social-icon">
                            <a href="javascript:void(0);"><i class="fa-brands fa-facebook"></i></a>
                            <a href="javascript:void(0);"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="javascript:void(0);"><i class="fa-brands fa-instagram"></i></a>
                            <a href="javascript:void(0);"><i class="fa-brands fa-linkedin"></i></a>
                            <a href="javascript:void(0);"><i class="fa-brands fa-pinterest"></i></a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endif

@if(Route::is(['pharmacy-index']))
	<!-- Top Header -->
    <div class="top-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="special-offer-content">
                        <p>Special offer! Get -20% off for first order with minimum <span>Ksh 200.00</span> in cart.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="top-header-right">
                        <ul class="nav">
                            <li class="header-theme me-0 pe-0">
                                <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                                <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                                    <i class="isax isax-moon"></i>
                                </a>
                            </li>	
                            <li>
                                <div class="dropdown lang-dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                                        English
                                    </a>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="javascript:void(0);">French</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Spanish</a>
                                        <a class="dropdown-item" href="javascript:void(0);">German</a>
                                    </div>
                                </div>
                                <div class="dropdown lang-dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                                        USD
                                    </a>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="javascript:void(0);">Euro</a>
                                        <a class="dropdown-item" href="javascript:void(0);">INR</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Dinar</a>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="btn log-register">
                                    <a href="{{url('login')}}" class="me-1">
                                        <span><i class="feather-user"></i></span> Sign In     
                                    </a> / 
                                    <a href="{{url('register')}}" class="ms-1">Sign Up</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Top Header -->

    <!-- Cart Section -->
    <div class="cart-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="cart-logo">
                        <a href="{{url('index')}}">
                            <img src="{{URL::asset('assets/img/logo.svg')}}" class="img-fluid" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cart-search">
                        <form action="{{url('pharmacy-search')}}">
                            <div class="enter-pincode">
                                <i class="feather-map-pin"></i>
                                <div class="enter-pincode-input">
                                    <input type="text" class="form-control" placeholder="Enter Pincode">
                                </div>
                            </div>
                            <div class="cart-search-input">
                                <input type="text" class="form-control" placeholder="Search for medicines, health products and more">
                            </div>
                            <div class="cart-search-btn">
                                <button type="submit" class="btn">
                                    <i class="feather-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="shopping-cart-list">
                        <ul class="nav">
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="{{URL::asset('assets/img/icons/cart-favourite.svg')}}" alt="Img">
                                </a>
                            </li>
                            <li>
                                <div class="shopping-cart-amount">
                                    <div class="shopping-cart-icon">
                                        <img src="{{URL::asset('assets/img/icons/bag-2.svg')}}" alt="Img">
                                        <span>2</span>
                                    </div>
                                    <div class="shopping-cart-content">
                                        <p>Shopping cart</p>
                                        <h6>Ksh 57.00</h6>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Cart Section -->
@endif

<!-- Header -->
@if(!Route::is(['index-2','index-3','index-5','index-4','index-6','index-7','index-8','index-9','index-10','index-11','index-12','pharmacy-index','index-13','index-14']))
<header class="header header-custom header-fixed inner-header relative">
    @endif


    @if(Route::is(['index-2']))
    <header class="header header-trans header-two">
        @endif

    @if(Route::is(['index-3']))
    <header class="header header-trans header-three header-eight">
    @endif
    @if(Route::is(['index-5']))
    <header class="header header-custom header-fixed header-ten">
    @endif
    @if(Route::is(['index-4']))
    <header class="header header-custom header-fixed header-one home-head-one">
    @endif
    @if(Route::is(['index-6']))
    <header class="header header-trans header-eleven">
    @endif 
    @if(Route::is(['index-7']))
    <header class="header header-fixed header-fourteen header-twelve veterinary-header">
    @endif 
    @if(Route::is(['index-8']))
    <header class="header header-fixed header-fourteen header-twelve header-thirteen">
    @endif
    @if(Route::is(['index-9']))
    <header class="header header-fixed header-fourteen">
    @endif
    @if(Route::is(['index-10']))
    <header class="header header-fixed header-fourteen header-fifteen ent-header">
    @endif
    @if(Route::is(['index-11']))
    <header class="header header-fixed header-fourteen header-sixteen">
    @endif
    @if(Route::is(['index-12']))
    <header class="header header-fixed header-fourteen header-twelve header-thirteen">
    @endif
    @if(Route::is(['pharmacy-index']))
    <header class="header">
    @endif
    @if(Route::is(['index-13']))
    <header class="header header-custom header-fixed header-ten home-care-header">
    @endif
    @if(Route::is(['index-14']))
    <header class="header header-custom header-fixed header-ten home-care-header dentist-header">
    @endif
    @if(Route::is(['index-13']))
    <div class="header-top-wrap">
        <div class="container">
            <div class="header-top-bar">
                <ul class="header-contact">
                    <li><i class="fa-solid fa-envelope"></i>test@example.com</li>
                    <li><i class="fa-solid fa-location-dot"></i>Street, Nairobi, Kenya</li>
                </ul>
                <ul class="social-icon">
                    <li>
                        <select class="select">
                            <option>English</option>
                            <option>Japanese</option>
                        </select>
                    </li>
                        <li>
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-facebook"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        </li>
                    </ul>
            </div>
        </div>
    </div>
    @endif
    @if(Route::is(['index-14']))
    <div class="header-top-wrap">
        <div class="container">
            <div class="header-top-bar">
                <ul class="header-contact">
                    <li><span class="question-mark-icon"><i class="fa-solid fa-question"></i></span>Have any Questions?</li>
                    <li><i class="fa-solid fa-envelope"></i>info@example.com</li>
                    <li><i class="fa-solid fa-phone"></i>+254 123 456 8891</li>
                </ul>
                <ul class="social-icon">
                    <li>
                        <select class="select">
                            <option>English</option>
                            <option>Japanese</option>
                        </select>
                    </li>
                        <li>
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-facebook"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        </li>
                    </ul>
            </div>
        </div>
    </div>
    @endif
    <div class="container">
        @if(Route::is(['index-7']))
        <div class="veterinary-top-head">
            <ul>
                <li><i class="fa-solid fa-envelope me-2"></i>test@example.com</li>
                <li><i class="fa-solid fa-location-dot me-2"></i>Madison Street, Nairobi,Kenya</li>
            </ul>
            <ul>
                <li>Mon-Fri : 10:00 AM - 09:00PM</li>
                <li>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                </li>
            </ul>
        </div>
        @endif
        <nav class="navbar navbar-expand-lg header-nav">
            <div class="navbar-header">
                <a id="mobile_btn" href="javascript:void(0);">
                    <span class="bar-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </a>
                <a href="{{url('index')}}" class="navbar-brand logo">

                    @if(!Route::is(['index-2','index-6','index-7','index-11']))
                    <img src="{{URL::asset('assets/img/logo.svg')}}" class="img-fluid" alt="Logo">
                    @endif
                    @if(Route::is(['index-2']))
                    <img src="{{URL::asset('assets/img/logo.png')}}" class="img-fluid" alt="Logo">
                     @endif
                    @if(Route::is(['index-6']))
                    <img src="{{URL::asset('assets/img/footer-logo.png')}}" class="img-fluid" alt="Logo">
                    @endif
                    @if(Route::is(['index-7']))
                    <img src="{{URL::asset('assets/img/veterinary-home-logo.svg')}}" class="img-fluid" alt="Logo">
                    @endif
                    @if(Route::is(['index-11']))
                    <img src="{{URL::asset('assets/img/logo-15.png')}}" class="img-fluid" alt="Logo">
                    @endif
                </a>
            </div>
            @if(Route::is(['pharmacy-index']))
            <div class="browse-categorie">
                <div class="dropdown categorie-dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="{{URL::asset('assets/img/icons/browse-categorie.svg')}}" alt="Img"> Browse Categories
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="javascript:void(0);">Ayush</a>
                        <a class="dropdown-item" href="javascript:void(0);">Covid Essentials</a>
                        <a class="dropdown-item" href="javascript:void(0);">Devices</a>
                        <a class="dropdown-item" href="javascript:void(0);">Glucometers</a>
                    </div>
                </div>
            </div>
           @endif
            @if(!Route::is(['index-2','index-3','index-5','index-4','index-6','index-7','index-8','index-9','index-10','index-11','index-12','pharmacy-index','index-13','index-14']))
            <div class="header-menu">
                @endif


                <div class="main-menu-wrapper">
                    <div class="menu-header">
                        <a href="{{url('index')}}" class="menu-logo">
                            @if(!Route::is(['index-2','index-7','index-11']))
                            <img src="{{URL::asset('assets/img/logo.svg')}}" class="img-fluid" alt="Logo">
                            @endif
                            @if(Route::is(['index-2','index-11']))
                            <img src="{{URL::asset('assets/img/logo.png')}}" class="img-fluid" alt="Logo">
                            @endif
                            @if(Route::is(['index-7']))
                            <img src="{{URL::asset('assets/img/veterinary-home-logo.svg')}}" class="img-fluid" alt="Logo">
                            @endif
                        </a>
                        <a id="menu_close" class="menu-close" href="javascript:void(0);">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <ul class="main-nav">
                        <li class="{{ Request::is('/', 'index-4') ? 'active' : '' }}">
                            <a href="{{url('/')}}">Home</a>
                        </li>
                        <li class="has-submenu {{ Request::is('doctor-request', 'available-timings', 'doctor-dashboard', 'appointments', 'schedule-timings', 'my-patients', 'patient-profile', 'chat-doctor', 'doctor-profile-settings', 'reviews', 'doctor-register', 'doctor-blog', 'doctor-add-blog', 'add-billing', 'add-prescription', 'doctor-pending-blog', 'edit-billing', 'edit-blog', 'edit-prescription', 'doctor-clinics-settings', 'doctor-cancelled-appointment', 'doctor-business-settings', 'doctor-awards-settings', 'doctor-appointment-start', 'doctor-appointments-grid', 'doctor-cancelled-appointment-2', 'doctor-completed-appointment', 'doctor-education-settings', 'doctor-experience-settings', 'doctor-insurance-settings', 'doctor-specialities', 'doctor-upcoming-appointment', 'social-media') ? 'active' : '' }}">
                            <a href="javascript:void(0);">Doctors <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li  class="{{ Request::is('doctor-dashboard', 'doctor-specialities', 'social-media') ? 'active' : '' }}"><a href="{{url('doctor-dashboard')}}">Doctor Dashboard</a></li>
                                <li  class="{{ Request::is('appointments', 'doctor-request', 'doctor-appointments-grid', 'doctor-appointment-start', 'doctor-cancelled-appointment', 'doctor-cancelled-appointment-2', 'doctor-completed-appointment', 'doctor-upcoming-appointment') ? 'active' : '' }}"><a href="{{url('appointments')}}">Appointments</a></li>
                                <li class="{{ Request::is('available-timings') ? 'active' : '' }}"><a href="{{url('available-timings')}}">Available Timing</a></li>
                                <li class="{{ Request::is('my-patients', 'edit-prescription') ? 'active' : '' }}"><a href="{{url('my-patients')}}">Patients List</a></li>
                                <li class="{{ Request::is('patient-profile') ? 'active' : '' }}"><a href="{{url('patient-profile')}}">Patients Profile</a></li>
                                <li class="{{ Request::is('chat-doctor') ? 'active' : '' }}"><a href="{{url('chat-doctor')}}">Chat</a></li>
                                <li class="{{ Request::is('invoices') ? 'active' : '' }}"><a href="{{url('invoices')}}">Invoices</a></li>
                                <li  class="{{ Request::is('doctor-profile-settings', 'doctor-awards-settings', 'doctor-business-settings', 'doctor-clinics-settings', 'doctor-education-settings', 'doctor-experience-settings', 'doctor-insurance-settings') ? 'active' : '' }}"><a href="{{url('doctor-profile-settings')}}">Profile Settings</a></li>
                                <li class="{{ Request::is('reviews') ? 'active' : '' }}"><a href="{{url('reviews')}}">Reviews</a></li>
                                <li class="{{ Request::is('doctor-register') ? 'active' : '' }}"><a href="{{url('doctor-register')}}">Doctor Register</a></li>
                                <li class="has-submenu {{ Request::is('doctor-blog', 'blog-details', 'doctor-add-blog', 'doctor-pending-blog', 'edit-blog') ? 'active' : '' }}">
                                    <a href="{{url('doctor-blog')}}">Blog</a>
                                    <ul class="submenu">
                                        <li class="{{ Request::is('doctor-blog') ? 'active' : '' }}"><a href="{{url('doctor-blog')}}">Blog</a></li>
                                        <li class="{{ Request::is('blog-details') ? 'active' : '' }}"><a href="{{url('blog-details')}}">Blog view</a></li>
                                        <li class="{{ Request::is('doctor-add-blog') ? 'active' : '' }}"><a href="{{url('doctor-add-blog')}}">Add Blog</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="has-submenu {{ Request::is('map-grid', 'map-list', 'search', 'search-2', 'doctor-profile', 'doctor-profile-2','booking', 'booking-2', 'checkout', 'booking-success', 'patient-dashboard', 'favourites', 'chat', 'profile-settings', 'change-password', 'add-dependent', 'dependent', 'edit-dependent', 'patient-upcoming-appointment') ? 'active' : '' }}">
                            <a href="javascript:void(0);">Patients <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li class="{{ Request::is('patient-dashboard') ? 'active' : '' }}"><a href="{{url('patient-dashboard')}}">Patient Dashboard</a></li>
                                <li class="has-submenu {{ Request::is('map-grid', 'map-list','map-list-availability') ? 'active' : '' }}">
                                    <a href="javascript:void(0);">Doctors</a>
                                    <ul class="submenu inner-submenu">
                                        <li class="{{ Request::is('map-grid') ? 'active' : '' }}"><a href="{{url('map-grid')}}">Map Grid</a></li>
                                        <li class="{{ Request::is('map-list') ? 'active' : '' }}"><a href="{{url('map-list')}}">Map List</a></li>
                                        <li class="{{ Request::is('map-list-availability') ? 'active' : '' }}"><a href="{{url('map-list-availability')}}">Map with Availability</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu {{ Request::is('search', 'search-2') ? 'active' : '' }}">
                                    <a href="javascript:void(0);">Search Doctor</a>
                                    <ul class="submenu inner-submenu">
                                        <li class="{{ Request::is('search') ? 'active' : '' }}"><a href="{{url('search')}}">Search Doctor 1</a></li>
                                        <li class="{{ Request::is('search-2') ? 'active' : '' }}"><a href="{{url('search-2')}}">Search Doctor 2</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu {{ Request::is('doctor-profile', 'doctor-profile-2') ? 'active' : '' }}">
                                    <a href="javascript:void(0);">Doctor Profile</a>
                                    <ul class="submenu inner-submenu">
                                        <li class="{{ Request::is('doctor-profile') ? 'active' : '' }}"><a href="{{url('doctor-profile')}}">Doctor Profile 1</a></li>
                                        <li class="{{ Request::is('doctor-profile-2') ? 'active' : '' }}"><a href="{{url('doctor-profile-2')}}">Doctor Profile 2</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu {{ Request::is('booking','booking-1', 'booking-2','booking-popup') ? 'active' : '' }}">
                                    <a href="javascript:void(0);">Booking</a>
                                    <ul class="submenu inner-submenu">
                                        <li class="{{ Request::is('booking') ? 'active' : '' }}"><a href="{{url('booking')}}">Booking</a></li>
                                        <li class="{{ Request::is('booking-1') ? 'active' : '' }}"><a href="{{url('booking-1')}}">Booking 1</a></li>
                                        <li class="{{ Request::is('booking-2') ? 'active' : '' }}"><a href="{{url('booking-2')}}">Booking 2</a></li>
                                        <li class="{{ Request::is('booking-popup') ? 'active' : '' }}"><a href="{{url('booking-popup')}}">Booking Popup</a></li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('checkout') ? 'active' : '' }}"><a href="{{url('checkout')}}">Checkout</a></li>
                                <li class="{{ Request::is('booking-success') ? 'active' : '' }}"><a href="{{url('booking-success')}}">Booking Success</a></li>
                                <li class="{{ Request::is('favourites') ? 'active' : '' }}"><a href="{{url('favourites')}}">Favourites</a></li>
                                <li class="{{ Request::is('chat') ? 'active' : '' }}"><a href="{{url('chat')}}">Chat</a></li>
                                <li class="{{ Request::is('profile-settings') ? 'active' : '' }}"><a href="{{url('profile-settings')}}">Profile Settings</a></li>
                                <li class="{{ Request::is('change-password') ? 'active' : '' }}"><a href="{{url('change-password')}}">Change Password</a></li>
                            </ul>
                        </li>



                        <li class="has-submenu {{ Request::is('admin/index_admin', 'pharmacy-admin/index_pharmacy_admin') ? 'active' : '' }}">
                            <a href="#">Admin <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li><a href="{{url('admin/index_admin')}}" target="_blank">Admin</a></li>
                                <li><a href="{{url('pharmacy-admin/index_pharmacy_admin')}}" target="_blank">Pharmacy Admin</a></li>
                            </ul>
                            @if(Route::is(['index-10']))
                            <li>
								<li class="header-theme me-3">
									<a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
										<i class="isax isax-sun-1"></i>
									</a>
									<a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
										<i class="isax isax-moon"></i>
									</a>
								</li>	
								<div class="dropdown header-dropdown country-flag">
									<a class="dropdown-toggle nav-tog" data-bs-toggle="dropdown" href="javascript:void(0);">
										<img src="{{URL::asset('assets/img/flags/us.png')}}" alt="Img">English
									</a>
									<div class="dropdown-menu dropdown-menu-end">
										<a href="javascript:void(0);" class="dropdown-item">
											<img src="{{URL::asset('assets/img/flags/fr.png')}}" alt="Img">French
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<img src="{{URL::asset('assets/img/flags/es.png')}}" alt="Img">Spanish
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<img src="{{URL::asset('assets/img/flags/de.png')}}" alt="Img">German
										</a>
									</div>
								</div>
							</li>
                    
                            @endif
                        </li>
                    </ul>
                </div>
                @if(!Route::is(['index-2','index-3','index-5','index-6','index-7','index-8','index-9','index-10','index-12','index-13','index-14','index-11',
                'doctor-dashboard',
                'appointments',
                'available-timings',
                'my-patients',
                'patient-profile',
                'chat-doctor',
                'invoices',
                'doctor-profile-settings',
                'reviews',
                'doctor-blog',
                
                'doctor-add-blog',
                'patient-dashboard',
            'map-grid',
            'map-list',
            'search',
            'search-2',
            'doctor-profile',
            'doctor-profile-2',
            'checkout',
            'booking-success',
            'favourites',
            'profile-settings',
            'change-password',
             'accounts',
              'chat',
              'doctor-appointment-details',
              'doctor-appointments-grid',
              'doctor-appointment-start',
              'doctor-awards-settings',
              'doctor-business-settings',
              'doctor-cancelled-appointment',
              'doctor-cancelled-appointment-2',
              'doctor-change-password',
              'doctor-clinics-settings',
              'doctor-completed-appointment',
              'doctor-education-settings',
              'doctor-experience-settings',
              'doctor-insurance-settings',
              'doctor-payment',
              'doctor-pending-blog',
              'doctor-profile',
              'doctor-request',
              'doctor-specialities',
              'doctor-upcoming-appointment',
              'edit-blog',
              'invoice-view',
              'medical-details',
              'medical-records',
              'patient-appointment-details',
              'patient-appointments',
              'patient-appointments-grid',
              'patient-cancelled-appointment',
              'patient-completed-appointment',
              'patient-invoices',
              'social-media',
              'video-call',
              'voice-call',
              'two-factor-authentication',
              'terms-condition',
              'patient-accounts'

                ]))
               <ul class="nav header-navbar-rht">
                <li class="searchbar">
                    <a href="javascript:void(0);"><i class="feather-search"></i></a>
                    <div class="togglesearch">
                        <form action="{{url('search')}}">
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <button type="submit" class="btn">Search</button>
                            </div>
                        </form>
                    </div>
                </li>

                @if(!Route::is(['index-4']))
                <li>

                    <a href="{{url('login')}}" class="btn btn-md btn-primary-gradient d-inline-flex align-items-center rounded-pill"><i class="isax isax-lock-1 me-1"></i>Sign Up</a>
                </li>
                <li>
                    <a href="{{url('register')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
                        <i class="isax isax-user-tick me-1"></i>Register
                    </a>
                </li>
                @endif
            </ul>
                @endif

                @if(Route::is(['index-2']))
                <ul class="nav header-navbar-rht">
                    <li class="header-theme">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link header-login" href="{{url('login')}}">login / Signup </a>
                    </li>
                </ul>
                @endif

                @if(Route::is(['index-3']))
                <ul class="nav header-navbar-rht">
                    <li class="header-theme me-1">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="contact-item"><i class="isax isax-call"></i><span>Contact :</span>+254 315 369 5943</li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary header-login d-inline-flex align-items-center" href="{{url('login')}}"><i class="isax isax-user-octagon"></i>Login / Sign up </a>
                    </li>
                </ul>
                 @endif

                 @if(Route::is(['index-5']))
                 <ul class="nav header-navbar-rht">
                    <li class="header-theme">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="register-btn">
                        <a href="{{url('login-email')}}" class="btn log-btn"><i class="feather-lock"></i>Login</a>
                    </li>
                    <li class="register-btn">
                        <a href="{{url('signup')}}" class="btn reg-btn"><i class="feather-user"></i>Sign Up</a>
                    </li>
                </ul>
                 @endif
                 @if(Route::is(['index-4']))
                 <ul class="nav header-navbar-rht">
                    <li class="register-btn">
                        <a href="{{url('register')}}" class="btn btn-dark reg-btn"><i class="isax isax-user"></i>Register</a>
                    </li>
                    <li class="register-btn">
                        <a href="{{url('login')}}" class="btn btn-primary log-btn"><i class="isax isax-lock"></i>Login</a>
                    </li>
                </ul>
                 @endif
                 @if(Route::is(['index-6']))
                 <ul class="nav header-navbar-rht align-items-center">
                    <li class="header-theme me-3">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="login-in-fourteen"><a href="{{url('register')}}"><i class="isax isax-user me-2"></i>Sign Up / </a> <a href="login')}}"> Sign In</a></li>
                </ul>
                @endif

                @if(Route::is(['index-7']))
                <ul class="nav header-navbar-rht">
                    <li class="header-theme me-3">
                        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                            <i class="isax isax-sun-1"></i>
                        </a>
                        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                            <i class="isax isax-moon"></i>
                        </a>
                    </li>
                    <li class="login-in-fourteen log-in-vet-head"><a href="{{url('register')}}"><i class="fa-regular fa-user me-2"></i>Sign Up / </a> <a href="login')}}"> Sign In</a></li>
                    <li class="searchbar searchbar-fourteen">
                        <a href="javascript:void(0);"><i class="feather-search"></i></a>
                        <div class="togglesearch">
                            <form action="{{url('search-2')}}">
                                <div class="input-group">
                                    <input type="text" class="form-control">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </div>
                            </form>
                        </div>
                    </li>
                </ul>

            @endif
            @if(Route::is(['index-8']))
            <ul class="nav header-navbar-rht">	
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>					
                <li class="flag-nav">
                    <select class="flag-img">
                        <option data-image="{{URL::asset('assets/img/flags/us.png')}}">English</option>
                        <option data-image="{{URL::asset('assets/img/flags/jp.png')}}">JPN</option>
                    </select>
                </li>
                <li class="login-in">
                    <a href="{{url('login-email')}}" class="btn btn-primary sign-btn"><i class="isax isax-lock"></i>Sign In</a>
                </li>
                <li class="login-in">
                    <a href="{{url('signup')}}" class="btn btn-dark reg-btn">
                        <i class="isax isax-user"></i>Sign Up
                    </a>
                </li>
            </ul>
          

            @endif
            @if(Route::is(['index-9']))
            <ul class="nav header-navbar-rht">
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>	
                <li class="login-in-fourteen">
                    <a href="{{url('login-email')}}" class="btn btn-primary
                    btn-md reg-btn"><i class="isax isax-lock"></i>Log In</a>
                </li>
                <li class="login-in-fourteen">
                    <a href="{{url('signup')}}" class="btn btn-dark btn-md reg-btn reg-btn-fourteen"><i class="isax isax-user"></i>Sign Up</a>
                </li>
            </ul>

            @endif
            @if(Route::is(['index-10']))
           
            <ul class="nav header-navbar-rht">
                <li class="searchbar">
                    <a href="javascript:void(0);"><i class="isax isax-search-normal"></i></a>
                    <div class="togglesearch">
                        <form action="{{url('search')}}">
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <button type="submit" class="btn">Search</button>
                            </div>
                        </form>
                    </div>
                </li>
                <li class="login-in-fourteen">
                    <a href="{{url('login')}}" class="btn btn-primary reg-btn"><i class="isax isax-lock me-2"></i>Login</a>
                </li>
                <li class="login-in-fourteen">
                    <a href="{{url('register')}}" class="btn btn-dark reg-btn reg-btn-fourteen">
                        <i class="isax isax-user me-2"></i>Sign Up
                    </a>
                </li>
            </ul>
            @endif
            @if(Route::is(['index-11']))
            <ul class="nav header-navbar-rht">
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>	
                <li class="login-in-sixteen">
                    <a href="{{url('login-email')}}" class="btn reg-btn"><i class="feather-lock me-2"></i>Login<span></span><span></span><span></span><span></span></a>
                </li>
                <li class="login-in-sixteen">
                    <a href="{{url('signup')}}" class="btn btn-primary reg-btn reg-btn-sixteen"><i class="feather-user me-2"></i>Sign Up</a>
                </li>
            </ul>
            @endif
            @if(Route::is(['index-12']))
            <ul class="nav header-navbar-rht">
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>	
                <li class="login-in-fourteen">
                    <a href="{{url('login-email')}}" class="btn reg-btn log-btn-twelve">Log In</a>
                </li>
                <li class="login-in-fourteen">
                    <a href="{{url('signup')}}" class="reg-btn-thirteen regist-btn"><span>Register</span></a>
                </li>
            </ul>
            @endif
            @if(Route::is(['index-13']))
            <ul class="nav header-navbar-rht">
                <li class="searchbar">
                    <a href="javascript:void(0);"><i class="feather-search"></i></a>
                    <div class="togglesearch">
                        <form action="{{url('search-2')}}">
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </form>
                    </div>
                </li>
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>	
                <li class="register-btn">
                    <a href="{{url('login-email')}}" class="btn log-btn"><i class="feather-lock"></i>Login</a>
                </li>
                <li class="register-btn">
                    <a href="{{url('signup')}}" class="btn reg-btn"><i class="feather-user"></i>Sign Up</a>
                </li>
            </ul>
            @endif
            @if(Route::is(['index-14']))
            <ul class="nav header-navbar-rht">
                <li class="searchbar">
                    <a href="javascript:void(0);"><i class="feather-search"></i></a>
                    <div class="togglesearch">
                        <form action="{{url('search-2')}}">
                            <div class="input-group">
                                <input type="text" class="form-control">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </form>
                    </div>
                </li>
                <li class="header-theme me-3">
                    <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                        <i class="isax isax-sun-1"></i>
                    </a>
                    <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                        <i class="isax isax-moon"></i>
                    </a>
                </li>	
                <li class="register-btn">
                    <a href="{{url('login-email')}}" class="btn log-btn"><i class="feather-lock"></i>Login</a>
                </li>
                <li class="register-btn">
                    <a href="{{url('signup')}}" class="btn reg-btn"><i class="feather-user"></i>Sign Up</a>
                </li>
            </ul>
            @endif
            @if(Route::is([ 'doctor-dashboard',
            'appointments',
            'available-timings',
            'my-patients',
            'patient-profile',
            'chat-doctor',
            'invoices',
            'doctor-profile-settings',
            'reviews',
            'doctor-blog',
            
            'doctor-add-blog',
            'accounts',
            'doctor-appointment-details',
            'doctor-appointments-grid',
            'doctor-appointment-start',
            'doctor-awards-settings',
            'doctor-business-settings',
            'doctor-cancelled-appointment',
            'doctor-cancelled-appointment-2',
            'doctor-change-password',
            'doctor-clinics-settings',
            'doctor-completed-appointment',
            'doctor-education-settings',
            'doctor-experience-settings',
            'doctor-insurance-settings',
            'doctor-payment',
            'doctor-pending-blog',
            'doctor-request',
              'doctor-specialities',
              'doctor-upcoming-appointment',
              'edit-blog',
              'social-media'
           
            ]))
          <ul class="nav header-navbar-rht">
            <li class="searchbar">
                <a href="javascript:void(0);"><i class="feather-search"></i></a>
                <div class="togglesearch">
                    <form action="{{url('search')}}">
                        <div class="input-group">
                            <input type="text" class="form-control">
                            <button type="submit" class="btn">Search</button>
                        </div>
                    </form>
                </div>
            </li>
            <li class="header-theme noti-nav">
                <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
                    <i class="isax isax-sun-1"></i>
                </a>
                <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
                    <i class="isax isax-moon"></i>
                </a>
            </li>
            
            <!-- Notifications -->
            <li class="nav-item dropdown noti-nav me-3 pe-0">
                <a href="#" class="dropdown-toggle active-dot active-dot-danger nav-link p-0" data-bs-toggle="dropdown">
                    <i class="isax isax-notification-bing"></i>
                </a>
                <div class="dropdown-menu notifications dropdown-menu-end ">
                    <div class="topnav-dropdown-header">
                        <span class="notification-title">Notifications</span>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <a href="#">
                                    <div class="notify-block d-flex">
                                        <span class="avatar">
                                            <img class="avatar-img" alt="Ruby perin" src="{{URL::asset('assets/img/clients/client-01.jpg')}}">
                                        </span>
                                        <div class="media-body">
                                            <h6>Travis Tremble <span class="notification-time">18.30 PM</span></h6>
                                            <p class="noti-details">Sent a amount of Ksh 210 for his Appointment  <span class="noti-title">Dr.Ruby perin </span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="#">
                                    <div class="notify-block d-flex">
                                        <span class="avatar">
                                            <img class="avatar-img" alt="Hendry Watt" src="{{URL::asset('assets/img/clients/client-02.jpg')}}">
                                        </span>
                                        <div class="media-body">
                                            <h6>Travis Tremble <span class="notification-time">12 Min Ago</span></h6>
                                            <p class="noti-details"> has booked her appointment to  <span class="noti-title">Dr. Hendry Watt</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="#">
                                    <div class="notify-block d-flex">
                                        <div class="avatar">
                                            <img class="avatar-img" alt="Maria Dyen" src="{{URL::asset('assets/img/clients/client-03.jpg')}}">
                                        </div>
                                        <div class="media-body">
                                            <h6>Travis Tremble <span class="notification-time">6 Min Ago</span></h6>
                                            <p class="noti-details"> Sent a amount  Ksh 210 for his Appointment   <span class="noti-title">Dr.Maria Dyen</span></p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li class="notification-message">
                                <a href="#">
                                    <div class="notify-block d-flex">
                                        <div class="avatar avatar-sm">
                                            <img class="avatar-img" alt="client-image" src="{{URL::asset('assets/img/clients/client-04.jpg')}}">
                                        </div>
                                        <div class="media-body">
                                            <h6>Travis Tremble <span class="notification-time">8.30 AM</span></h6>
                                            <p class="noti-details"> Send a message to his doctor</p>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </li>
            <!-- /Notifications -->

            <!-- Messages -->
            <li class="nav-item noti-nav me-3 pe-0">
                <a href="{{url('chat-doctor')}}" class="dropdown-toggle nav-link active-dot active-dot-success p-0">
                    <i class="isax isax-message-2"></i>
                </a>
            </li>
            <!-- /Messages -->

            <!-- Cart -->
            <li class="nav-item dropdown noti-nav view-cart-header me-3 pe-0">
                <a href="#" class="dropdown-toggle nav-link active-dot active-dot-purple p-0 position-relative" data-bs-toggle="dropdown">
                    <i class="isax isax-shopping-cart"></i>
                </a>
                <div class="dropdown-menu notifications dropdown-menu-end">
                    <div class="shopping-cart">
                    <ul class="shopping-cart-items list-unstyled">
                        <li class="clearfix">
                            <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                            <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product.jpg')}}" alt="User Image"></a>
                            <a href="{{url('product-description')}}" class="item-name">Benzaxapine Croplex</a>
                            <span class="item-price">Ksh 849.99</span>
                            <span class="item-quantity">Quantity: 01</span>
                        </li>

                        <li class="clearfix">
                            <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                            <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product1.jpg')}}" alt="User Image"></a>
                            <a href="{{url('product-description')}}" class="item-name">Ombinazol Bonibamol</a>
                            <span class="item-price">Ksh 1,249.99</span>
                            <span class="item-quantity">Quantity: 01</span>
                        </li>

                        <li class="clearfix">
                            <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                            <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product2.jpg')}}" alt="User Image"></a>
                            <a href="{{url('product-description')}}" class="item-name">Dantotate Dantodazole</a>
                            <span class="item-price">Ksh 129.99</span>
                            <span class="item-quantity">Quantity: 01</span>
                        </li>
                    </ul>
                    <div class="booking-summary pt-3">
                        <div class="booking-item-wrap">
                            <ul class="booking-date">
                                <li>Subtotal <span>Ksh 5,877.00</span></li>
                                <li>Shipping <span>Ksh 25.00</span></li>
                                <li>Tax <span>Ksh 0.00</span></li>
                                <li>Total <span>Ksh 5.2555</span></li>
                            </ul>
                            <div class="booking-total">
                                <ul class="booking-total-list text-align">
                                    <li>
                                        <div class="clinic-booking pt-3">
                                            <a class="apt-btn" href="{{url('cart')}}">View Cart</a>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="clinic-booking pt-3">
                                            <a class="apt-btn" href="{{url('product-checkout')}}">Checkout</a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </li>
            <!-- /Cart -->

            <!-- User Menu -->
            <li class="nav-item dropdown has-arrow logged-item">
                <a href="#" class="nav-link ps-0" data-bs-toggle="dropdown">
                    <span class="user-img">
                        <img class="rounded-circle" src="{{URL::asset('assets/img/doctors-dashboard/doctor-profile-img.jpg')}}" width="31" alt="Darren Elder">
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="user-header">
                        <div class="avatar avatar-sm">
                            <img src="{{URL::asset('assets/img/doctors-dashboard/doctor-profile-img.jpg')}}" alt="User Image" class="avatar-img rounded-circle">
                        </div>
                        <div class="user-text">
                            <h6>Dr Edalin Hendry</h6>
                            <p class="text-muted mb-0">Doctor</p>
                        </div>
                    </div>
                    <a class="dropdown-item" href="{{url('doctor-dashboard')}}">Dashboard</a>
                    <a class="dropdown-item" href="{{url('doctor-profile-settings')}}">Profile Settings</a>
                    <a class="dropdown-item" href="{{url('login')}}">Logout</a>
                </div>
            </li>
            <!-- /User Menu -->
        </ul>
            @endif
            @if(Route::is(['patient-dashboard',
            'map-grid',
            'map-list',
            'search',
            'search-2',
            'doctor-profile',
            'doctor-profile-2',
            'checkout',
            'booking-success',
            'favourites',
            'profile-settings',
            'change-password',
            'chat',
            'doctor-profile',
            'doctor-profile-2',
            'invoice-view',
            'medical-details',
            'medical-records',
            'patient-appointment-details',
            'patient-appointments',
            'patient-appointments-grid',
            'patient-cancelled-appointment',
            'patient-completed-appointment',
            'patient-invoices',
            'video-call',
            'voice-call',
            'two-factor-authentication',
            'terms-condition',
            'patient-accounts'
            ]))

<ul class="nav header-navbar-rht">
    <li class="searchbar">
        <a href="javascript:void(0);"><i class="feather-search"></i></a>
        <div class="togglesearch">
            <form action="{{url('search')}}">
                <div class="input-group">
                    <input type="text" class="form-control">
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>
        </div>
    </li>

    <li class="header-theme noti-nav">
        <a href="javascript:void(0);" id="dark-mode-toggle" class="theme-toggle">
            <i class="isax isax-sun-1"></i>
        </a>
        <a href="javascript:void(0);" id="light-mode-toggle" class="theme-toggle activate">
            <i class="isax isax-moon"></i>
        </a>
    </li>
    
    <!-- Notifications -->
    <li class="nav-item dropdown noti-nav me-3 pe-0">
        <a href="#" class="dropdown-toggle active-dot active-dot-danger nav-link p-0" data-bs-toggle="dropdown">
            <i class="isax isax-notification-bing"></i>
        </a>
        <div class="dropdown-menu notifications dropdown-menu-end ">
            <div class="topnav-dropdown-header">
                <span class="notification-title">Notifications</span>
            </div>
            <div class="noti-content">
                <ul class="notification-list">
                    <li class="notification-message">
                        <a href="#">
                            <div class="notify-block d-flex">
                                <span class="avatar">
                                    <img class="avatar-img" alt="Ruby perin" src="{{URL::asset('assets/img/clients/client-01.jpg')}}">
                                </span>
                                <div class="media-body">
                                    <h6>Travis Tremble <span class="notification-time">18.30 PM</span></h6>
                                    <p class="noti-details">Sent a amount of Ksh 210 for his Appointment  <span class="noti-title">Dr.Ruby perin </span></p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="notification-message">
                        <a href="#">
                            <div class="notify-block d-flex">
                                <span class="avatar">
                                    <img class="avatar-img" alt="Hendry Watt" src="{{URL::asset('assets/img/clients/client-02.jpg')}}">
                                </span>
                                <div class="media-body">
                                    <h6>Travis Tremble <span class="notification-time">12 Min Ago</span></h6>
                                    <p class="noti-details"> has booked her appointment to  <span class="noti-title">Dr. Hendry Watt</span></p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="notification-message">
                        <a href="#">
                            <div class="notify-block d-flex">
                                <div class="avatar">
                                    <img class="avatar-img" alt="Maria Dyen" src="{{URL::asset('assets/img/clients/client-03.jpg')}}">
                                </div>
                                <div class="media-body">
                                    <h6>Travis Tremble <span class="notification-time">6 Min Ago</span></h6>
                                    <p class="noti-details"> Sent a amount  Ksh 210 for his Appointment   <span class="noti-title">Dr.Maria Dyen</span></p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="notification-message">
                        <a href="#">
                            <div class="notify-block d-flex">
                                <div class="avatar avatar-sm">
                                    <img class="avatar-img" alt="client-image" src="{{URL::asset('assets/img/clients/client-04.jpg')}}">
                                </div>
                                <div class="media-body">
                                    <h6>Travis Tremble <span class="notification-time">8.30 AM</span></h6>
                                    <p class="noti-details"> Send a message to his doctor</p>
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </li>
    <!-- /Notifications -->

    <!-- Messages -->
    <li class="nav-item noti-nav me-3 pe-0">
        <a href="{{url('chat')}}" class="dropdown-toggle nav-link active-dot active-dot-success p-0">
            <i class="isax isax-message-2"></i>
        </a>
    </li>
    <!-- /Messages -->

    <!-- Cart -->
    <li class="nav-item dropdown noti-nav view-cart-header me-3 pe-0">
        <a href="#" class="dropdown-toggle nav-link active-dot active-dot-purple p-0 position-relative" data-bs-toggle="dropdown">
            <i class="isax isax-shopping-cart"></i>
        </a>
        <div class="dropdown-menu notifications dropdown-menu-end">
            <div class="shopping-cart">
            <ul class="shopping-cart-items list-unstyled">
                <li class="clearfix">
                    <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                    <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product.jpg')}}" alt="User Image"></a>
                    <a href="{{url('product-description')}}" class="item-name">Benzaxapine Croplex</a>
                    <span class="item-price">Ksh 849.99</span>
                    <span class="item-quantity">Quantity: 01</span>
                </li>

                <li class="clearfix">
                    <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                    <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product1.jpg')}}" alt="User Image"></a>
                    <a href="{{url('product-description')}}" class="item-name">Ombinazol Bonibamol</a>
                    <span class="item-price">Ksh 1,249.99</span>
                    <span class="item-quantity">Quantity: 01</span>
                </li>

                <li class="clearfix">
                    <div class="close-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                    <a href="{{url('product-description')}}"><img class="avatar-img rounded" src="{{URL::asset('assets/img/products/product2.jpg')}}" alt="User Image"></a>
                    <a href="{{url('product-description')}}" class="item-name">Dantotate Dantodazole</a>
                    <span class="item-price">Ksh 129.99</span>
                    <span class="item-quantity">Quantity: 01</span>
                </li>
            </ul>
            <div class="booking-summary pt-3">
                <div class="booking-item-wrap">
                    <ul class="booking-date">
                        <li>Subtotal <span>Ksh 5,877.00</span></li>
                        <li>Shipping <span>Ksh 25.00</span></li>
                        <li>Tax <span>Ksh 0.00</span></li>
                        <li>Total <span>Ksh 5.2555</span></li>
                    </ul>
                    <div class="booking-total">
                        <ul class="booking-total-list text-align">
                            <li>
                                <div class="clinic-booking pt-3">
                                    <a class="apt-btn" href="{{url('cart')}}">View Cart</a>
                                </div>
                            </li>
                            <li>
                                <div class="clinic-booking pt-3">
                                    <a class="apt-btn" href="{{url('product-checkout')}}">Checkout</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </li>
    <!-- /Cart -->

    <!-- User Menu -->
    <li class="nav-item dropdown has-arrow logged-item">
        <a href="#" class="nav-link ps-0" data-bs-toggle="dropdown">
            <span class="user-img">
                <img class="rounded-circle" src="{{URL::asset('assets/img/doctors-dashboard/profile-06.jpg')}}" width="31" alt="Darren Elder">
            </span>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
            <div class="user-header">
                <div class="avatar avatar-sm">
                    <img src="{{URL::asset('assets/img/doctors-dashboard/profile-06.jpg')}}" alt="User Image" class="avatar-img rounded-circle">
                </div>
                <div class="user-text">
                    <h6>Hendrita Hayes</h6>
                    <p class="text-muted mb-0">Patient</p>
                </div>
            </div>
            <a class="dropdown-item" href="{{url('patient-dashboard')}}">Dashboard</a>
            <a class="dropdown-item" href="{{url('profile-settings')}}">Profile Settings</a>
            <a class="dropdown-item" href="{{url('login')}}">Logout</a>
        </div>
    </li>
    <!-- /User Menu -->
</ul>

            @endif
                @if(!Route::is(['index-2','index-3','index-5','index-4','index-6','index-7','index-8','index-9','index-10','index-11','index-12','pharmacy-index','index-13','index-14']))
            </div>
            @endif
           
        </nav>
    </div>
</header>
<!-- /Header -->

