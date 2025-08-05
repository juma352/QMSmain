@extends('layouts.dashboard')

@section('title', $checklist->title)

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-primary text-white p-3">
        <h2 class="h5 mb-0 fw-semibold">{{ $checklist->title }}</h2>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('checklists.store', $checklist->id) }}">
            @csrf
            
            <div class="mb-4">
                <label for="department_name" class="form-label fw-semibold">Department Name</label>
                <input type="text" name="department_name" id="department_name" class="form-control" required>
                @error('department_name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            @foreach($itemsBySection as $section => $items)
                <fieldset class="mb-5">
                    <legend class="h6 fw-bold border-bottom pb-2 mb-3"><i class="fas fa-bookmark me-2"></i>{{ $section }}</legend>
                    @foreach($items as $item)
                        <div class="mb-4">
                            <label for="item-{{$item->id}}" class="form-label">{{ $loop->parent->iteration }}.{{ $loop->iteration }}. {{ $item->question_text }}</label>
                            <select name="ratings[{{ $item->id }}]" id="item-{{$item->id}}" class="form-select" required>
                                <option value="">Select a rating</option>
                                <option value="1">1 (Poor)</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4 (Adequate)</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7 (Excellent)</option>
                            </select>
                            <label for="comments-{{$item->id}}" class="form-label mt-2">Your Comments:</label>
                            <textarea name="comments[{{ $item->id }}]" id="comments-{{$item->id}}" class="form-control" rows="3"></textarea>
                            @error('comments.'.$item->id)   
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </fieldset>
            @endforeach

            <div class="border-top pt-3 text-end">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-2"></i>Submit {{ $checklist->title }}
                </button>
            </div>
        </form>
    </div>
                                @php
                                    $maxRating = match($item->rating_type) {
                                        'scale_1_5' => 5,
                                        'scale_1_7' => 7,
                                        'scale_1_10' => 10,
                                        'yes_no' => 1,
                                        'pass_fail' => 1,
                                        default => 7
                                    };
                                    $ratingOptions = $item->getRatingOptions();
                                @endphp
                                
                                @if(in_array($item->rating_type, ['yes_no', 'pass_fail']))
                                    @foreach($ratingOptions as $value => $label)
                                        <div class="form-check">
                                            <input type="radio" class="form-check-input" 
                                                   id="rating_{{ $item->id }}_{{ $value }}"
                                                   name="ratings[{{ $item->id }}]" 
                                                   value="{{ $value }}" required>
                                            <label class="form-check-label" for="rating_{{ $item->id }}_{{ $value }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                @else
                                    <select name="ratings[{{ $item->id }}]" class="form-select" required>
                                        <option value="">Select a rating</option>
                                        @foreach($ratingOptions as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        </div>
                        
                        @if($item->rating_notes)
                            <div class="rating-notes mt-2">
                                <small class="text-muted"><strong>Note:</strong> {{ $item->rating_notes }}</small>
                            </div>
                        @endif
                        
                        <div class="comments-section mt-3">
                            <label for="comments-{{ $item->id }}" class="form-label">Your Comments:</label>
                            <textarea name="comments[{{ $item->id }}]" id="comments-{{ $item->id }}" class="form-control" rows="3" placeholder="Add any additional comments or observations..."></textarea>
                            @error('comments.'.$item->id)   
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endforeach
            </fieldset>
        @endforeach

        <div class="border-top pt-3 text-end">
            <a href="{{ route('checklists.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Checklists
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Submit {{ $checklist->title }}
            </button>
        </div>
    </form>
</div>

<style>
.rating-options {
    margin-top: 0.5rem;
}

.rating-options .form-check {
    display: inline-block;
    margin-right: 1rem;
}

.rating-notes {
    background-color: #f8f9fa;
    padding: 0.5rem;
    border-radius: 0.375rem;
    border-left: 3px solid #0d6efd;
}

.comments-section {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
}
</style>
@endsection