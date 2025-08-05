@extends('layouts.dashboard')

@section('title', 'Audit Details')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between p-3">
        <h2 class="h5 mb-0 fw-semibold">
            {{ $audit->audit_type }} Audit: {{ $audit->audit_name }}
        </h2>
        <div>
            <a href="{{ route('audits.index', ['type' => $audit->audit_type]) }}" class="btn btn-outline-light btn-sm fw-medium">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            <a href="{{ route('audits.edit', $audit->id) }}" class="btn btn-light btn-sm fw-medium">
                <i class="fas fa-pencil-alt me-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h5 class="text-primary fw-semibold mb-3">Audit Information</h5>
                <dl class="row">
                    <dt class="col-sm-4">Audit Name:</dt>
                    <dd class="col-sm-8">{{ $audit->audit_name }}</dd>

                    <dt class="col-sm-4">Audit Number:</dt>
                    <dd class="col-sm-8">{{ $audit->audit_number ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Issuing Authority:</dt>
                    <dd class="col-sm-8">{{ $audit->issuing_authority ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-4">Auditor:</dt>
                    <dd class="col-sm-8">{{ $audit->auditor ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Standard:</dt>
                    <dd class="col-sm-8">{{ $audit->standard->standard_name ?? 'N/A' }}</dd>
                    
                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8"><span class="badge bg-info text-dark">{{ $audit->status }}</span></dd>

                    <dt class="col-sm-4">Date Conducted:</dt>
                    <dd class="col-sm-8">{{ $audit->date_conducted ? $audit->date_conducted->format('F d, Y') : 'N/A' }}</dd>

                    <dt class="col-sm-4">Next Audit Date:</dt>
                    <dd class="col-sm-8">{{ $audit->next_audit_date ? $audit->next_audit_date->format('F d, Y') : 'N/A' }}</dd>
                </dl>
                
                <hr class="my-4">
                
                <h5 class="text-primary fw-semibold mb-3">Associated Checklist</h5>
                @if($audit->checklist)
                    <div class="alert alert-success border-0 rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="alert-heading fw-semibold mb-1">
                                    <i class="fas fa-clipboard-check me-2"></i>{{ $audit->checklist->title }}
                                </h6>
                                <p class="mb-0 small">{{ $audit->checklist->description }}</p>
                                <small class="text-muted">
                                    Generated {{ $audit->checklist->generated_at ? $audit->checklist->generated_at->diffForHumans() : 'recently' }}
                                    by {{ $audit->checklist->generatedBy->name ?? 'Unknown' }}
                                </small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('checklists.show', $audit->checklist->slug) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-play me-1"></i> Start Checklist
                                </a>
                                <a href="{{ route('audits.checklist.edit', $audit->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info border-0 rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="alert-heading fw-semibold mb-1">
                                    <i class="fas fa-info-circle me-2"></i>No Checklist Generated
                                </h6>
                                <p class="mb-0">This audit doesn't have an associated checklist yet. Generate one to start the audit process.</p>
                            </div>
                            <a href="{{ route('audits.checklist.create', $audit->id) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Generate Checklist
                            </a>
                        </div>
                    </div>
                @endif

            </div>

            <div class="col-md-4 border-start">
                <h5 class="text-primary fw-semibold mb-3">Attached Documents</h5>
                
                @if($audit->audit_report_path)
                    <p class="mb-2"><strong>Audit Report:</strong></p>
                    <a href="{{ Storage::url($audit->audit_report_path) }}" target="_blank" class="btn btn-sm btn-outline-success mb-3">
                        <i class="fas fa-file-download me-2"></i>Download Report
                    </a>
                @else
                    <p class="text-muted small">No main audit report was uploaded.</p>
                @endif

                @if($audit->supporting_documents_paths && count($audit->supporting_documents_paths) > 0)
                    <p class="mb-2 mt-3"><strong>Supporting Documents:</strong></p>
                    <div class="list-group">
                        @foreach($audit->supporting_documents_paths as $path)
                            <a href="{{ Storage::url($path) }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                                <i class="fas fa-link me-2"></i>
                                {{ basename($path) }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small">No supporting documents were uploaded.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection