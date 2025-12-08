@extends('layouts.theme')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">
            {{ $wallet->wallet_name }} — Transactions Summary
        </h4>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>
    
    <!-- Wallet Details -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Linked Mobile:</strong> {{ $wallet->linked_mobile }}
                </div>
                <div class="col-md-3">
                    <strong>Association:</strong> {{ $wallet->association_optional ?? '—' }}
                </div>
                <div class="col-md-3">
                    <strong>From:</strong> {{ $wallet->from_date ? \Carbon\Carbon::parse($wallet->from_date)->format('d/m/Y') : '—' }}
                </div>
                <div class="col-md-3">
                    <strong>To:</strong> {{ $wallet->to_date ? \Carbon\Carbon::parse($wallet->to_date)->format('d/m/Y') : '—' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Transaction Details</h5>
        </div>
        <div class="card-body">
            @if($wallet->statements->count())
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Financial Year</th>
                                <th>Period</th>
                                <th>Documents</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($wallet->statements as $index => $statement)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $statement->financial_year }}</td>
                                    <td>{{ $statement->period }}</td>
                                    <td>
                                        @if($statement->documents->count())
                                            <ul class="mb-0 ps-3">
                                                @foreach($statement->documents as $doc)
                                                    <li>
                                                        <a href="{{ asset($doc->document_path) }}" target="_blank">
                                                            {{ basename($doc->document_path) }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted">No documents</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center">
                    No Transactions Found.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
