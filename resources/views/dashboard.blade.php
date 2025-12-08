@extends('layouts.theme')

@section('content')
@section('content')
	<!-- Content wrapper -->
        <div class="content-wrapper dashboard-ui">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="dashbopard-h">Dashboard</h5>
    <div class="row g-9 justify-content-center mb-6">

        <!-- Client List -->
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route('assessees.index') }}">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">Client List</h4>
                                    <p class="mb-0">Access client database here — view complete profiles, manage, and make updates.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/client.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Super Master -->
		<?php if (Auth::user()->user_role == "admin"): ?>
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route('dashboard.super_master') }}">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">Super Master</h4>
                                    <p class="mb-0">Manage all master-level data including categories, roles, and global settings.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/employee.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		<?php endif; ?>
        <!-- UDIN Tracker -->
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route('udin_tracker.index') }}">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">UDIN Tracker</h4>
                                    <p class="mb-0">Track all UDIN entries, monitor status, expiry dates, and ensure compliance.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/udin.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Communication Master -->
		<?php if (Auth::user()->user_role == "admin"): ?>
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route('communication.index') }}">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">Communication Master</h4>
                                    <p class="mb-0">Centralized communication templates for emails, reminders, and notifications.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/communication.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		<?php endif; ?>
        <!-- Advance Tax Planner -->
        <div class="col-sm-6 col-xl-4">
            <a href="javasript:;">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">Advance Tax Planner</h4>
                                    <p class="mb-0">Plan, calculate, and track advance tax schedules with smart reminders.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/tax.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Group List -->
		<?php if (Auth::user()->user_role == "admin" || Auth::user()->user_role == "second_reviewer"): ?>
        <div class="col-sm-6 col-xl-4">
            <a href="{{ route('group.index') }}">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="content-left">
                                <div class="d-flex justify-content-start flex-column my-1">
                                    <h4 class="mb-0 me-2">Group List</h4>
                                    <p class="mb-0">View and manage client groups for segmentation and structured workflows.</p>
                                </div>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <img src="{{ asset('public/assets/img/anime-icons/group.gif')}}" />
                                </span>
                            </div>
                        </div>
                        <div class="v-details d-flex align-items-center justify-content-between">
                            <p class="bottom-text mb-0">View Details</p>
                            <span class="mynaui--arrow-up-right"></span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
		<?php endif; ?>


    </div>
</div>


    <div class="content-backdrop fade"></div>
</div>
        
@endsection
@endsection