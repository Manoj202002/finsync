@extends('layouts.theme')
@section('content')
	<!-- Content wrapper -->
        <div class="content-wrapper dashboard-ui">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="dashbopard-h">Super Master</h5>
    <div class="row g-9 justify-content-center mb-6">

        <!-- Bank Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('bank_master.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Bank Master</h4>
                            <p class="mb-0">Manage bank details including IFSC, branch, and account configurations.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/bank.gif')}}" />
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

<!-- Co-Op / Bank Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('co_op_master.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Co-Op/Bank Master</h4>
                            <p class="mb-0">Maintain cooperative bank details and manage associated financial mappings.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/co-op.gif')}}" />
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

<!-- Insurance Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('insurance_master.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Insurance Master</h4>
                            <p class="mb-0">Store and manage insurance policies, renewal tracking, and beneficiary details.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/insurance.gif')}}" />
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

<!-- E-Wallet Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('security_master.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">E-Wallet Master</h4>
                            <p class="mb-0">Manage e-wallet accounts, transactions, wallet balance flows, and ledgers.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/ewallet.gif')}}" />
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

<!-- Client Users Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('user_account.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Client Users Master</h4>
                            <p class="mb-0">Manage all client-side users, access control, permissions, and activity logs.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/client-user.gif')}}" />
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

<!-- Internal Users Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('int_user_account.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Internal Users Master</h4>
                            <p class="mb-0">Define internal employees, assign roles, and control internal system permissions.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/inetrnal-user.gif')}}" />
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

<!-- UDIN Fields Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('udin.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">UDIN Fields Master</h4>
                            <p class="mb-0">Configure fields, categories, and sections used in UDIN generation.</p>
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







<!-- Client Code Master -->
<div class="col-sm-6 col-xl-4">
    <a href="{{ route('client_code_master.index') }}">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <div class="d-flex justify-content-start flex-column my-1">
                            <h4 class="mb-0 me-2">Client Code Master</h4>
                            <p class="mb-0">Assign and maintain unique client codes for tracking processes and reports.</p>
                        </div>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <img src="{{ asset('public/assets/img/anime-icons/code.gif')}}" />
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




    </div>
</div>


    <div class="content-backdrop fade"></div>
</div>
        
@endsection
