@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <style>
        :root {
            --primary-color: #159ed5; /* New primary blue */
            --success-color: #10b981; /* Keep existing */
            --gray-50: #f8fafc; /* Keep as very light, close to white */
            --gray-100: #c9e4eb; /* New light blue/gray */
            --gray-200: #ffffff; /* Slightly darker shade of #c9e4eb */
            --gray-500: #6d7075; /* Mid-range gray, derived from #4d4e52 */
            --gray-700: #4d4e52; /* New dark gray */
            --gray-800: #3a3b3e; /* Slightly darker shade of #4d4e52 */
            --gray-900: #2a2b2d; /* Even darker shade of #4d4e52 */
        }

        /* --- HEADER --- */
        .dashboard-header { margin-bottom: 2.5rem; }
        .dashboard-header h1 {
            font-weight: 800;
            font-size: 2.25rem;
            color: var(--gray-900);
        }
        .dashboard-header p {
            color: var(--gray-500);
            font-size: 1.1rem;
        }

        /* --- MORE VIBRANT GRADIENT BACKGROUNDS --- */
        .bg-gradient-1 { background-image: linear-gradient(135deg, #159ed5 0%, #42b9e8 100%); } /* Primary blue gradient */
        .bg-gradient-2 { background-image: linear-gradient(135deg, #c9e4eb 0%, #a8d2e0 100%); } /* Secondary light blue gradient */
        .bg-gradient-3 { background-image: linear-gradient(135deg, #4d4e52 0%, #6d7075 100%); } /* Dark gray gradient */
        .bg-gradient-4 { background-image: linear-gradient(135deg, #159ed5 0%, #c9e4eb 100%); } /* Primary to secondary gradient */
        .bg-gradient-5 { background-image: linear-gradient(135deg, #4d4e52 0%, #159ed5 100%); } /* Dark gray to primary gradient */


        /* --- STATS CONTAINER --- */
        .stats-container {
            display: flex;
            flex-wrap: nowrap;
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            flex: 1;
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before { /* Enhanced shiny overlay */
            content: '';
            position: absolute;
            top: 0; left: -85%;
            width: 200%; height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.25) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            transition: left 0.75s ease-in-out;
        }
        .stat-card:hover::before {
            left: 60%;
        }

        .stat-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 20px 30px rgba(0,0,0,0.12);
        }
        .stat-card-content { z-index: 2; position: relative; }
        .stat-card-content .value { font-size: 2.5rem; font-weight: 800; }
        .stat-card-content .label { font-size: 1rem; font-weight: 500; opacity: 0.9; }
        .stat-card-content .icon { font-size: 1.75rem; opacity: 0.8; }

        /* --- CHECKLIST CONTAINER --- */
        .checklist-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 2rem;
        }
        .checklist-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .checklist-title-wrapper h2 { font-size: 1.5rem; font-weight: 700; color: var(--gray-800); }
        .progress-circle { width: 60px; height: 60px; position: relative; }
        .progress-circle svg { transform: rotate(-90deg); }
        .progress-circle-bg { fill: none; stroke: var(--gray-200); stroke-width: 6; }
        .progress-circle-fill { fill: none; stroke: var(--success-color); stroke-width: 6; stroke-linecap: round; transition: stroke-dasharray 0.6s ease; }
        .progress-text { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 600; color: var(--success-color); }

        /* --- CHECKLIST GRID --- */
        .checklist-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 1.25rem; }
        .checklist-card {
            display: flex; align-items: center;
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            transition: all 0.2s ease;
            background: var(--gray-50);
            border: 1px solid var(--gray-100);
        }
        .checklist-card:hover { transform: translateY(-3px); border-color: var(--gray-200); box-shadow: 0 5px 15px rgba(0,0,0,0.05); background: white; }
        .checklist-icon { font-size: 1.2rem; margin-right: 1rem; }
        .checklist-details { flex-grow: 1; min-width: 0; }
        .checklist-title { font-size: 1rem; font-weight: 600; color: var(--gray-700); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .checklist-desc { font-size: 0.8rem; color: var(--gray-500); margin-top: 2px; }
        .btn-action { text-decoration: none; font-size: 0.8rem; font-weight: 500; padding: 0.4rem 0.8rem; border-radius: 6px; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; }
        .btn-primary { background-color: var(--primary-color); color: white; }
        .btn-primary:hover { background-color: #4338ca; }

        /* --- EMPTY STATE --- */
        .empty-state { text-align: center; padding: 2.5rem 1.5rem; background-color: var(--gray-50); border-radius: 10px; border: 1px dashed var(--gray-200); }
        .empty-state i { font-size: 2.5rem; margin-bottom: 1rem; color: var(--success-color); }
        .empty-state h3 { font-weight: 600; color: var(--gray-700); }
        .empty-state p { color: var(--gray-500); margin: 0; }

        /* --- RESPONSIVE ADJUSTMENTS --- */
        @media (max-width: 1200px) {
            .stats-container { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); display: grid; }
        }
    </style>

    <div class="content-wrapper" style="background-color: white; padding: 2rem; border-radius: 16px;">
    <div class="dashboard-header">
        <h1>{{ $greeting }}, <span style="color: var(--primary-color);">{{ $userName }}</span>!</h1>
        <p>Your quality management overview for today, {{ \Carbon\Carbon::now()->format('F j, Y') }}.</p>
    </div>

    @if(session('message'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="stats-container">
        @php
            $totalCards = count($topRowCards) + 1; // Add 1 for the extra card
        @endphp
        @foreach ($topRowCards as $widget)
            @php
                $cardClass = 'bg-gradient-3'; // Default to grey
                if ($loop->first || $loop->index == $totalCards - 2) { // The second to last card in the loop
                    $cardClass = 'bg-gradient-1'; // Blue for first and what will be the second to last
                }
            @endphp
            <div class="stat-card {{ $cardClass }}">
                <div class="stat-card-content d-flex flex-column justify-content-between h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <i class="fas fa-{{ $widget['icon'] }} icon"></i>
                        <span class="value">{{ $widget['value'] }}</span>
                    </div>
                    <a href="{{ $widget['route'] }}" class="text-white text-decoration-none stretched-link">
                        <div class="label mt-3">{{ $widget['label'] }}</div>
                    </a>
                </div>
            </div>
        @endforeach
        <div class="stat-card bg-gradient-1">
            <div class="stat-card-content d-flex flex-column justify-content-between h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <i class="fas fa-chart-bar icon"></i>
                    <span class="value">{{ $userSubmissions->count() }}</span>
                </div>
                <a href="{{ route('submissions.index') }}" class="text-white text-decoration-none stretched-link">
                    <div class="label mt-3">Checklist Results</div>
                </a>
            </div>
        </div>
    </div>
</div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Quick Actions</h5>
                    <p class="card-text">Access your checklists and manage your quality management tasks</p>
                    <a href="{{ route('checklists.dynamic_index') }}" class="btn btn-primary me-2">
                        <i class="fas fa-clipboard-list me-1"></i> View Checklists
                    </a>
                    {{-- <a href="{{ route('checklists.departments') }}" class="btn btn-outline-primary">
                        <i class="fas fa-clipboard-check me-1"></i> My Submissions
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
{{-- 
    {{-- {{-- <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Draft Checklists</h4>
                </div>
                <div class="card-body">
                    @if($draftSubmissions->isEmpty())
                        <p>You have no draft checklists.</p>
                    @else
                        <ul class="list-group">
                            @foreach($draftSubmissions as $draft)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $draft->checklist->title }}
                                    <a href="{{ route('checklists.show', ['checklist' => $draft->checklist_id, 'draft_id' => $draft->id]) }}" class="btn btn-sm btn-primary">Continue</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div> --}}
@endsection