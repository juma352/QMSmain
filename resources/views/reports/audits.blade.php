@extends('layouts.dashboard')

@section('title', 'Audit Report')

@include('reports.partials.print-styles')

@section('content')
<div class="report-container">
    <div class="printable-area">
        @include('reports.partials.report-header', ['title' => 'Audit Report'])

        <h2 class="h4 mb-3">Internal Audits</h2>
        @if($internalAudits->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Number</th>
                        <th>Standard</th>
                        <th>Date Conducted</th>
                        <th>Status</th>
                        <th>Findings</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($internalAudits as $audit)
                    <tr>
                        <td>{{ $audit->audit_name }}</td>
                        <td>{{ $audit->audit_number }}</td>
                        <td>{{ $audit->standard->standard_name ?? 'N/A' }}</td>
                        <td>{{ $audit->date_conducted->format('Y-m-d') }}</td>
                        <td>{{ $audit->status }}</td>
                        <td>{{ Str::limit($audit->findings, 50) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="no-data">
            <p>No internal audits found for the selected date range.</p>
        </div>
        @endif

        <h2 class="h4 mb-3 mt-5">External Audits</h2>
        @if($externalAudits->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Number</th>
                        <th>Standard</th>
                        <th>Date Conducted</th>
                        <th>Status</th>
                        <th>Findings</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($externalAudits as $audit)
                    <tr>
                        <td>{{ $audit->audit_name }}</td>
                        <td>{{ $audit->audit_number }}</td>
                        <td>{{ $audit->standard->standard_name ?? 'N/A' }}</td>
                        <td>{{ $audit->date_conducted->format('Y-m-d') }}</td>
                        <td>{{ $audit->status }}</td>
                        <td>{{ Str::limit($audit->findings, 50) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="no-data">
            <p>No external audits found for the selected date range.</p>
        </div>
        @endif
    </div>

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print me-2"></i>Print Report</button>
    </div>
</div>
@endsection
