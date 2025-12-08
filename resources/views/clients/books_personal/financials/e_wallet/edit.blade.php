@extends('layouts.theme')

@section('styles')
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <!-- Row Group CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="d-flex justify-content-between align-item-center bd-container">
            <h5 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex">
                <span class="stash--wallet"></span>Edit E-Wallet Information
            </h5>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a> {{-- FIXED: Use route() for dashboard if named --}}
                </li>
                <li class="breadcrumb-item active">edit--e-wallet</li>
            </ul>
        </div>

        <!-- DataTable with Buttons -->
        <div class="card">
            <div class=" p-30">

                <div class=" row justify-content-center">
                    <div class=" col-8">
                        <form action="{{ route('financials.ewallet.update', $wallet->ewallet_sys_id) }}" method="POST">
                            {{-- ENSURED: method="POST" explicit --}}
                            @csrf
                            <input type="hidden" name="assessee_id" value="{{ $wallet->assessee_id }}">
                            <input type="hidden" name="ewallet_sys_id" value="{{ $wallet->ewallet_sys_id }}">

                            <!-- Wallet Name -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Wallet Name</label>
                                <div class="col-md-8">
                                    <input class="form-control" list="wallet_list"
                                        name="wallet_name"value="{{ $wallet->wallet_name }}" required>
                                </div>
                            </div>

                            <!-- Linked Mobile -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Linked Mobile</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="linked_mobile" value="{{ $wallet->linked_mobile }}"
                                        required>
                                </div>
                            </div>

                            <!-- From Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">From</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" id="datepicker" name="from"
                                        value="{{ $wallet->from_date ? \Carbon\Carbon::parse($wallet->from_date)->format('d/m/Y') : '' }}"
                                        required>
                                </div>
                            </div>

                            <!-- To Date -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">To</label>
                                <div class="col-md-8">
                                    <input class="form-control" type="text" id="datepicker1" name="to"
                                        value="{{ $wallet->to_date ? \Carbon\Carbon::parse($wallet->to_date)->format('d/m/Y') : '' }}"
                                        required>
                                </div>
                            </div>

                            <!-- Association Optional -->
                            <div class="mb-4 row">
                                <label class="col-md-4 col-form-label">Association (Optional)</label>
                                <div class="col-md-8">
                                    <input class="form-control" name="association_optional"
                                        value="{{ $wallet->association_optional }}">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="mt-4 row">
                                <div class="offset-3 col-md-8 d-flex gap-4 justify-content-center"> <button type="submit"
                                        class="btn btn-primary ">Submit</button>
                                    <a href="{{ url('financials/ewallet') }}"
                                        class="btn btn-secondary">Cancel</a> {{-- Or use route() if named --}}

                                </div>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- HTML5 Inputs -->
            </div>
        </div>
    </div>

    <!-- Add E-Wallet Modal -->
    <div class="modal fade" id="addclient" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add E-Wallet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>


            </div>
        </div>
    </div>
    <!-- /Add E-Wallet Modal -->

    <!-- Add E-Wallet Modal -->
    <div class="modal fade" id="ewallet" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xs modal-simple modal-edit-user">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-6">
                        <h4 class="mb-2">Add E-Wallet</h4>
                        <div id="add_internal_user_ackw"></div>
                    </div>

                    <form id="add_ewallet" class="row g-6" method="post" action="">
                        <div class="col-12">
                            <label class="form-label">Wallet Name</label>
                            <input class="form-control" list="wallet_list" name="wallet_name" id="wallet_name"
                                placeholder="Select or enter wallet name" required>
                            <datalist id="wallet_list">
                                <option value="Paytm">Paytm</option>
                                <option value="MobiKwik">MobiKwik</option>
                                <option value="Oxigen Wallet">Oxigen Wallet</option>
                                <option value="HDFC PayZapp">HDFC PayZapp</option>
                                <option value="SBI Buddy">SBI Buddy</option>
                                <option value="ICICI Pockets">ICICI Pockets</option>
                                <option value="Citrus Wallet">Citrus Wallet</option>
                            </datalist>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Linked Mobile</label>
                            <input type="text" class="form-control" id="linked_mobile" name="linked_mobile"
                                placeholder="Enter linked mobile number" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Date of Opening</label>
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="open_date"
                                name="from">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Date of Closing</label>
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="close_date"
                                name="to">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Association</label>
                            <input type="text" class="form-control" id="association_optional"
                                name="association_optional" placeholder="Enter association (optional)">
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-3">Submit</button>
                            <button type="reset" class="btn btn-label-secondary"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- /Add E-Wallet Modal -->
@endsection

@section('scripts')
    <script src="{{ asset('public/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
    <script src="{{ asset('public/assets/js/tables-datatables-basic.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fromPicker = flatpickr("#datepicker", {
                dateFormat: "d/m/Y",
                allowInput: true,
                static: true,
                position: "auto center",
                onReady: function(selectedDates, dateStr, instance) {
                    instance.calendarContainer.style.zIndex = 999999; // keep on top inside modal
                }
            });

            const toPicker = flatpickr("#datepicker1", {
                dateFormat: "d/m/Y",
                allowInput: true,
                static: true,
                position: "auto center",
                onReady: function(selectedDates, dateStr, instance) {
                    instance.calendarContainer.style.zIndex = 999999;
                }
            });
        });
    </script>
@endsection
