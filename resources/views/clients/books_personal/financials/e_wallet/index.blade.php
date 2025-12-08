@extends('layouts.theme')

@section('styles')
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
    <!-- Row Group CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/libs/@form-validation/form-validation.css') }}" />
@endsection
@section('content')
    @if (session('success'))
        <script>
            toast.success("{{ session('success') }}");
        </script>
    @endif
    @if (session('ERROR'))
        <script>
            toast.error("{{ session('ERROR') }}");
        </script>
    @endif

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->

        <!-- DataTable with Buttons -->
        <div class="card">
            <div class="d-flex  justify-content-between align-items-center p-br-20 ">
                <div class="d-flex justify-content-between flex-column gap-2  ">
                    <h6 class="card-title mb-0 text-md-start text-center pb-md-0 pb-6 d-flex align-items-center">
                        <span class="stash--wallet mr-1"></span> E-Wallet Information
                    </h6>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">e-wallet</li>
                    </ul>
                </div>

                <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                    data-bs-target="#ewallet">Add E-Wallet</button>
            </div>

            <div class="content-wrapper">
                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row g-6">


                        @forelse ($wallets as $wallet)
                            <div class="col-xl-4 col-12 mb-4">
                                <div class="card ewallet pb-xxl-3">
                                    <div class="card-body ewallet">
                                        <div class="thumbnail">
                                            <div class="caption">
                                                <!-- Header: Wallet Name + Edit -->
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="mb-0 card-title-clamp">{{ $wallet->wallet_name }}</h4>
                                                    <a href="{{ url('financials/edit_ewallet/' . $wallet->ewallet_sys_id . '/' . $wallet->assessee_id) }}"
                                                        class="btn btn-secondary btn-success">
                                                        <i class="icon-base ti tabler-pencil"></i> Edit
                                                    </a>
                                                </div>

                                                <!-- Wallet Info -->
                                                <div class="mb-3 info">
                                                    <p><span class="fw-bold">Linked Mobile:</span>
                                                        {{ $wallet->linked_mobile }}</p>
                                                    <p><span class="fw-bold">Association:</span>
                                                        {{ $wallet->association_optional ?? '—' }}</p>
                                                    <p><span class="fw-bold">From:</span>
                                                        {{ $wallet->from_date ? \Carbon\Carbon::parse($wallet->from_date)->format('d/m/Y') : '—' }}
                                                    </p>
                                                    <p><span class="fw-bold">To:</span>
                                                        {{ $wallet->to_date ? \Carbon\Carbon::parse($wallet->to_date)->format('d/m/Y') : '—' }}
                                                    </p>
                                                </div>

                                                <!-- Transaction Summary -->
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">Transactions Summary</h5>
                                                    <a class="btn btn-primary d-flex gap-2"
                                                        href="{{ route('financials.ewallet.statements_view', $wallet->ewallet_sys_id) }}">
                                                        <span class="famicons--open-outline white"></span> View
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    No E-Wallets Found.
                                </div>
                            </div>
                        @endforelse


                    </div>
                </div>
                <!-- / Content -->

            </div>

        </div>

        <hr class="my-12" />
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
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div>
                    <h4>Add E-Wallet</h4>
                    <div id="add_internal_user_ackw"></div>
                </div>
                <div class="modal-body">


                    <form id="add_ewallet" method="post" class="row g-6" action="{{ route('financials.ewallet.store') }}">
                        @csrf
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
                                placeholder="Enter linked mobile number" minlength="10" maxlength="10" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Date of Opening</label>
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="open_date"
                                name="from" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Date of Closing</label>
                            <input type="text" class="form-control" placeholder="YYYY-MM-DD" id="close_date"
                                name="to" required>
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
    const currentYear = new Date().getFullYear();

    const openPicker = flatpickr("#open_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        maxDate: new Date(), // restrict future dates
        yearRange: [1900, currentYear] // optional, restrict year dropdown
    });

    const closePicker = flatpickr("#close_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        maxDate: new Date(), // restrict future dates
        yearRange: [1900, currentYear] // optional
    });
});



// Modle content Reset
            $('#ewallet').on('hidden.bs.modal', function () {
                $(this).find('form').trigger('reset');
            });
</script>




    <script>
        document.addEventListener("DOMContentLoaded", function() {

            if (typeof p === 'undefined') return;

            @if (session('success'))

                p.success("{{ session('success') }}");
            @endif

            @if (session('ERROR'))

                p.error("{{ session('ERROR') }}");
            @endif

            @if ($errors->any())

                p.error("{{ $errors->first() }}");
            @endif

        });
    </script>
@endsection
