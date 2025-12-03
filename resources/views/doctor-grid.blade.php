<?php $page = 'doctor-insurance-settings'; ?>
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
								<li class="breadcrumb-item active">Doctor Grid</li>
							</ol>
							<h2 class="breadcrumb-title">Doctor Grid</h2>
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
				<img src="{{URL::asset('/assets/img/bg/breadcrumb-bg-01.png')}}" alt="img" class="breadcrumb-bg-01">
				<img src="{{URL::asset('/assets/img/bg/breadcrumb-bg-02.png')}}" alt="img" class="breadcrumb-bg-02">
				<img src="{{URL::asset('/assets/img/bg/breadcrumb-icon.png')}}" alt="img" class="breadcrumb-bg-03">
				<img src="{{URL::asset('/assets/img/bg/breadcrumb-icon.png')}}" alt="img" class="breadcrumb-bg-04">
			</div>
		</div>
		<!-- /Breadcrumb -->

        <div class="content mt-5">
			<div class="container">
				<div class="row">
					<div class="col-xl-3">
						<div class="card filter-lists">
							<div class="card-header">
								<div class="d-flex align-items-center filter-head justify-content-between">
									<h4>Filter</h4>
									<a href="#" class="text-secondary text-decoration-underline">Clear All</a>
								</div>
								<div class="filter-input">
									<div class="position-relative input-icon">
										<input type="text" class="form-control">
										<span><i class="isax isax-search-normal-1"></i></span>
									</div>
								</div>
							</div>
							<div class="card-body p-0">
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading1">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-controls="collapse1" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Specialities</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse1" class="accordion-collapse show" aria-labelledby="heading1">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm2" checked="">
													<label class="form-check-label" for="checkebox-sm2">
														Urology
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm3">
													<label class="form-check-label" for="checkebox-sm3">
														Psychiatry
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm4">
													<label class="form-check-label" for="checkebox-sm4">
														Cardiology
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm5">
													<label class="form-check-label" for="checkebox-sm5">
														Pediatrics
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm6">
													<label class="form-check-label" for="checkebox-sm6">
														Urology
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm7">
													<label class="form-check-label" for="checkebox-sm7">
														Neurology
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm8">
													<label class="form-check-label" for="checkebox-sm8">
														Pulmonology
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="view-content">
												<div class="viewall-one">
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm9">
															<label class="form-check-label" for="checkebox-sm9">
																Orthopedics
															</label>
														</div>
														<span class="filter-badge">21</span>
													</div>
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm10">
															<label class="form-check-label" for="checkebox-sm10">
																Endocrinology
															</label>
														</div>
														<span class="filter-badge">21</span>
													</div>
												</div>
												<div class="view-all">
													<a href="javascript:void(0);" class="viewall-button-one text-secondary text-decoration-underline">View More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading2">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-controls="collapse2" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Gender</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse2" class="accordion-collapse show" aria-labelledby="heading2">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm11" checked="">
													<label class="form-check-label" for="checkebox-sm11">
														Male
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
											<div class="d-flex align-items-center justify-content-between">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm12">
													<label class="form-check-label" for="checkebox-sm12">
														Female
													</label>
												</div>
												<span class="filter-badge">21</span>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading3">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-controls="collapse3" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Availability</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse3" class="accordion-collapse show" aria-labelledby="heading3">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm13" checked="">
													<label class="form-check-label" for="checkebox-sm13">
														Available Today
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm14">
													<label class="form-check-label" for="checkebox-sm14">
														Available Tomorrow
													</label>
												</div>
											</div>
											<div class="view-content">
												<div class="viewall-two">
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm15">
															<label class="form-check-label" for="checkebox-sm15">
																Available in Next 7 Days
															</label>
														</div>
													</div>
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm16">
															<label class="form-check-label" for="checkebox-sm16">
																Available in Next 30 Days
															</label>
														</div>
													</div>
												</div>
												<div class="view-all">
													<a href="javascript:void(0);" class="viewall-button-two text-secondary text-decoration-underline">View More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading4">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-controls="collapse4" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Pricing</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse4" class="accordion-collapse show" aria-labelledby="heading4">
										<div class="accordion-body pt-3">
											<div class="filter-range">
												<input type="text" id="range_03">
											</div>
											<p class="mb-0">Range : Ksh 200 - Ksh 5695</p>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading5">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-controls="collapse5" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Experience</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse5" class="accordion-collapse show" aria-labelledby="heading5">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm21" checked="">
													<label class="form-check-label" for="checkebox-sm21">
														2+ Years
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm22">
													<label class="form-check-label" for="checkebox-sm22">
														5+ Years
													</label>
												</div>
											</div>
											<div class="view-content">
												<div class="viewall-3">
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm23">
															<label class="form-check-label" for="checkebox-sm23">
																7+ Years
															</label>
														</div>
													</div>
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm24">
															<label class="form-check-label" for="checkebox-sm24">
																10+ Years
															</label>
														</div>
													</div>
												</div>
												<div class="view-all">
													<a href="javascript:void(0);" class="viewall-button-3 text-secondary text-decoration-underline">View More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading6">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-controls="collapse6" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Clinics</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse6" class="accordion-collapse show" aria-labelledby="heading6">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm25" checked="">
													<label class="form-check-label" for="checkebox-sm25">
														Bright Smiles Dental Clinic
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm26">
													<label class="form-check-label" for="checkebox-sm26">
														Family Care Clinic
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm27">
													<label class="form-check-label" for="checkebox-sm27">
														Express Health Clinic
													</label>
												</div>
											</div>
											<div class="view-content">
												<div class="viewall-4">
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm28">
															<label class="form-check-label" for="checkebox-sm28">
																Restore Physical Therapy
															</label>
														</div>
													</div>
													<div class="d-flex align-items-center justify-content-between mb-2">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" value="" id="checkebox-sm29">
															<label class="form-check-label" for="checkebox-sm29">
																Blossom Women’s Health Clinic
															</label>
														</div>
													</div>
												</div>
												<div class="view-all">
													<a href="javascript:void(0);" class="viewall-button-4 text-secondary text-decoration-underline">View More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading7">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-controls="collapse7" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Consultation type</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse7" class="accordion-collapse show" aria-labelledby="heading7">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm30" checked="">
													<label class="form-check-label" for="checkebox-sm30">
														Audio Call
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm31">
													<label class="form-check-label" for="checkebox-sm31">
														Video Call
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm32">
													<label class="form-check-label" for="checkebox-sm32">
														Instant Counseling
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm33">
													<label class="form-check-label" for="checkebox-sm33">
														Chat
													</label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item border-bottom">
									<div class="accordion-header" id="heading8">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-controls="collapse8" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Languages</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse8" class="accordion-collapse show" aria-labelledby="heading8">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm34" checked="">
													<label class="form-check-label" for="checkebox-sm34">
														English
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm35">
													<label class="form-check-label" for="checkebox-sm35">
														French
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm36">
													<label class="form-check-label" for="checkebox-sm36">
														Spanish
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm37">
													<label class="form-check-label" for="checkebox-sm37">
														German
													</label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item">
									<div class="accordion-header" id="heading9">
										<div class="accordion-button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-controls="collapse9" role="button">
											<div class="d-flex align-items-center w-100">
												<h5>Languages</h5>
												<div class="ms-auto">
													<span><i class="fas fa-chevron-down"></i></span>
												</div>
											</div>
										</div>
									</div>
									<div id="collapse9" class="accordion-collapse show" aria-labelledby="heading9">
										<div class="accordion-body pt-3">
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm38" checked="">
													<label class="form-check-label" for="checkebox-sm38">
														<span>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
														</span>
														5 Star
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm39">
													<label class="form-check-label" for="checkebox-sm39">
														<span>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
														</span>
														4 Star
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm40">
													<label class="form-check-label" for="checkebox-sm40">
														<span>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
														</span>
														3 Star
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-2">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm41">
													<label class="form-check-label" for="checkebox-sm41">
														<span>
															<i class="fa-solid fa-star text-orange me-1"></i>
															<i class="fa-solid fa-star text-orange me-1"></i>
														</span>
														2 Star
													</label>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between">
												<div class="form-check">
													<input class="form-check-input" type="checkbox" value="" id="checkebox-sm42">
													<label class="form-check-label" for="checkebox-sm42">
														<span>
															<i class="fa-solid fa-star text-orange me-1"></i>
														</span>
														1 Star
													</label>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-9">
						<div class="row align-items-center">
							<div class="col-md-6">
								<div class="mb-4">
									<h3>Showing <span class="text-secondary">450</span> Doctors For You</h3>
								</div>
							</div>
							<div class="col-md-6">
								<div class="d-flex align-items-center justify-content-end mb-4">
									<div class="doctor-filter-availability me-2">
										<p>Availability</p>
										<div class="status-toggle status-tog">
											<input type="checkbox" id="status_6" class="check">
											<label for="status_6" class="checktoggle">checkbox</label>
										</div>
									</div>
									<div class="dropdown header-dropdown me-2">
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
									<a href="{{url('doctor-grid')}}" class="btn btn-sm head-icon active me-2"><i class="isax isax-grid-7"></i></a>
									<a href="{{url('search')}}" class="btn btn-sm head-icon me-2"><i class="isax isax-row-vertical"></i></a>
									<a href="{{url('map-list')}}" class="btn btn-sm head-icon"><i class="isax isax-location"></i></a>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
													<i class="isax isax-calendar-1 me-2"></i>
													Book Now
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xxl-4 col-md-6">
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
												<a href="{{url('booking')}}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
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
									<a href="{{url('login')}}" class="btn btn-md btn-primary-gradient d-inline-flex align-items-center rounded-pill">
										<i class="isax isax-d-cube-scan5 me-2"></i>
										Load More 425 Doctors
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				
			</div>
		</div>

@endsection