<?php $page = 'search'; ?>
@extends('layout.mainlayout')
@section('content')
   	<!-- Breadcrumb -->
		<div class="breadcrumb-bar overflow-visible">
			<div class="container">
				<div class="row align-items-center inner-banner">
					<div class="col-md-12 col-12 text-center">
						<nav aria-label="breadcrumb" class="page-breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home-15"></i></a></li>
								<li class="breadcrumb-item">Doctor</li>
								<li class="breadcrumb-item active">Doctor Grid Full Width</li>
							</ol>
							<h2 class="breadcrumb-title">Doctor Grid Full Width</h2>
						</nav>
					</div>
				</div>
				<div class="bg-primary-gradient rounded-pill doctors-search-box">
					<div class="search-box-one rounded-pill">
						<form action="{{url('search-2')}}"> 
							<div class="search-input search-line">
								<i class="isax isax-hospital5 bficon"></i>
								<div class=" mb-0">
									<input type="text" class="form-control" placeholder="Search for Doctors, Hospitals, Clinics">
								</div>
							</div>
							<div class="search-input search-map-line">
								<i class="isax isax-location5"></i>
								<div class=" mb-0">
									<input type="text" class="form-control" placeholder="Location"> 
								</div>
							</div>
							<div class="search-input search-calendar-line">
								<i class="isax isax-calendar-tick5"></i>
								<div class=" mb-0">
									<input type="text" class="form-control datetimepicker" placeholder="Date">
								</div>
							</div>
							<div class="form-search-btn">
								<button class="btn btn-primary d-inline-flex align-items-center rounded-pill" type="submit"><i class="isax isax-search-normal-15 me-2"></i>Search</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="breadcrumb-bg">
				<img src="{{URL::asset('assets/img/bg/breadcrumb-bg-01.png')}}" alt="img" class="breadcrumb-bg-01">
				<img src="{{URL::asset('assets/img/bg/breadcrumb-bg-02.png')}}" alt="img" class="breadcrumb-bg-02">
				<img src="{{URL::asset('assets/img/bg/breadcrumb-icon.png')}}" alt="img" class="breadcrumb-bg-03">
				<img src="{{URL::asset('assets/img/bg/breadcrumb-icon.png')}}" alt="img" class="breadcrumb-bg-04">
			</div>
		</div>
		<!-- /Breadcrumb -->


    <!-- Page Content -->
    <div class="content mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <h3>Showing <span class="text-secondary">450</span> Doctors For You</h3>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center justify-content-end mb-4">
                        <div class="doctor-filter-availability me-3">
                            <p>Availability</p>
                            <div class="status-toggle status-tog">
                                <input type="checkbox" id="status_6" class="check">
                                <label for="status_6" class="checktoggle">checkbox</label>
                            </div>
                        </div>
                        <a href="javascript:void(0);" class="btn btn-sm head-icon me-3" id="filter_search"><i class="isax isax-sort"></i></a>
                        <div class="dropdown header-dropdown">
                            <a class="dropdown-toggle sort-dropdown" data-bs-toggle="dropdown" href="javascript:void(0);" aria-expanded="false">
                                <span>Sort By</span>Price (Low to High)
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    Price (Low to High)
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item">
                                    Price (High to Low)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="filter_inputs">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-9 mb-4">
                        <div class="row gx-3">
                            <div class="col-md col-sm-4 col-6">
                                <select class="select form-control">
                                    <option>Specialities</option>
                                    <option>Urology</option>
                                    <option>Psychiatry</option>
                                    <option>Psychiatry</option>
                                    <option>Cardiology</option>
                                </select>
                            </div>
                            <div class="col-md col-sm-4 col-6">
                                <select class="select form-control">
                                    <option>Hospitals</option>
                                    <option>Cleveland Clinic</option>
                                    <option>Apollo Hospital</option>
                                    <option>Apollo Hospital</option>
                                </select>
                            </div>
                            <div class="col-md col-sm-4 col-6">
                                <select class="select form-control">
                                    <option>Doctors</option>
                                    <option>Dr. Michael Brown</option>
                                    <option>Dr. Nicholas Tello</option>
                                    <option>Dr. Harold Bryant</option>
                                </select>
                            </div>
                            <div class="col-md col-sm-4 col-6">
                                <select class="select form-control">
                                    <option>Reviews</option>
                                    <option>5 Star</option>
                                    <option>4 Star</option>
                                    <option>3 Star</option>
                                </select>
                            </div>
                            <div class="col-md col-sm-4 col-6">
                                <select class="select form-control">
                                    <option>Clinic</option>
                                    <option>Bright Smiles Dental Clinic</option>
                                    <option>Family Care Clinic</option>
                                    <option>Express Health Clinic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mb-4">
                        <div class="text-end">
                            <a href="#" class="fw-medium text-secondary text-decoration-underline">Clear All</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-01.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>5.0</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar align-items-center justify-content-between p-3">
                                <a href="#" class="text-indigo fw-medium fs-14">Psychologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Michael Brown</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Nairobi, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 650</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-02.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.6</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-pink align-items-center justify-content-between p-3">
                                <a href="#" class="text-pink fw-medium fs-14">Pediatrician</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Nicholas Tello</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Mombasa, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">60 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 400</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-03.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.8</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-teal align-items-center justify-content-between p-3">
                                <a href="#" class="text-teal fw-medium fs-14">Neurologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Harold Bryant</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Kisumu, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 500</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-04.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.8</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-info align-items-center justify-content-between p-3">
                                <a href="#" class="text-info fw-medium fs-14">Cardiologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Sandra Jones</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Nakuru, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 550</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-05.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.2</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-teal align-items-center justify-content-between p-3">
                                <a href="#" class="text-teal fw-medium fs-14">Neurologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Charles Scott</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Eldoret, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 600</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-06.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.2</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-info align-items-center justify-content-between p-3">
                                <a href="#" class="text-info fw-medium fs-14">Cardiologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Robert Thomas</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Thika, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 450</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-07.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.7</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-indigo align-items-center justify-content-between p-3">
                                <a href="#" class="text-indigo fw-medium fs-14">Psychologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Margaret Koller</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Malindi, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 450</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-08.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.7</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-pink align-items-center justify-content-between p-3">
                                <a href="#" class="text-pink fw-medium fs-14">Pediatrician</a>
                                <span class="badge bg-danger-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Unavailable
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Cath Busick</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Kitale, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 750</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-09.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.9</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-indigo align-items-center justify-content-between p-3">
                                <a href="#" class="text-indigo fw-medium fs-14">Psychologist</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Travis Barton</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Garissa, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">60 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 480</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-10.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>5.0</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-danger align-items-center justify-content-between p-3">
                                <a href="#" class="text-danger fw-medium fs-14">Gastroenterology</a>
                                <span class="badge bg-success-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Available
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Daisy Malcolm</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Kakamega, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">60 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 520</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-11.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.4</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-info align-items-center justify-content-between p-3">
                                <a href="#" class="text-info fw-medium fs-14">Cardiologist</a>
                                <span class="badge bg-danger-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Unavailable
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Tyrone Patrick</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Nyeri, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 360</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-img card-img-hover">
                            <a href="{{url('doctor-profile')}}"><img src="{{URL::asset('/assets/img/doctor-grid/doctor-grid-12.jpg')}}" alt=""></a>
                            <div class="grid-overlay-item d-flex align-items-center justify-content-between">
                                <span class="badge bg-orange"><i class="fa-solid fa-star me-1"></i>4.2</span>
                                <a href="javascript:void(0)" class="fav-icon">
                                    <i class="fa fa-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="d-flex active-bar active-bar-pink align-items-center justify-content-between p-3">
                                <a href="#" class="text-pink fw-medium fs-14">Pediatrician</a>
                                <span class="badge bg-danger-light d-inline-flex align-items-center">
                                    <i class="fa-solid fa-circle fs-5 me-1"></i>
                                    Unavailable
                                </span>
                            </div>
                            <div class="p-3 pt-0">
                                <div class="doctor-info-detail mb-3 pb-3">
                                    <h3 class="mb-1"><a href="{{url('doctor-profile')}}">Dr. Ann Bell</a></h3>
                                    <div class="d-flex align-items-center">
                                        <p class="d-flex align-items-center mb-0 fs-14"><i class="isax isax-location me-2"></i>Kericho, Kenya</p>
                                        <i class="fa-solid fa-circle fs-5 text-primary mx-2 me-1"></i>
                                        <span class="fs-14 fw-medium">30 Min</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-1">Consultation Fees</p>
                                        <h3 class="text-orange">Ksh 630</h3>
                                    </div>
                                    <a href="{{url('booking')}}" class="btn btn-md btn-dark inline-flex align-items-center rounded-pill">
                                        <i class="isax isax-calendar-1 me-2"></i>
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="text-center mb-4">
                        <a href="{{url('login')}}" class="btn btn-md btn-primary-gradient inline-flex align-items-center rounded-pill">
                            <i class="isax isax-d-cube-scan5 me-2"></i>
                            Load More 425 Doctors
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection
