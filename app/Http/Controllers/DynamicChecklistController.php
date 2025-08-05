<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\AuditChecklist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DynamicChecklistController extends Controller
{
    /**
     * Show the form for creating a dynamic checklist for an audit
     */
    public function create(Audit $audit)
    {
        // Check if audit already has a checklist
        $existingChecklist = $audit->checklist;
        if ($existingChecklist) {
            return redirect()->route('audits.checklist.edit', $audit->id)
                ->with('info', 'This audit already has a checklist. You can edit it here.');
        }

        return view('audits.dynamic_checklist_form', compact('audit'));
    }

    /**
     * Store the dynamically generated checklist
     */
    public function store(Request $request, Audit $audit)
    {
        // Enhanced validation
        $validated = $request->validate([
            'checklist_title' => 'required|string|max:255',
            'checklist_description' => 'nullable|string|max:1000',
            'sections' => 'required|array|min:1',
            'sections.*.name' => 'required|string|max:255',
            'sections.*.description' => 'nullable|string|max:500',
            'sections.*.questions' => 'required|array|min:1',
            'sections.*.questions.*.text' => 'required|string|max:1000',
            'sections.*.questions.*.rating_type' => 'required|string|in:scale_1_5,scale_1_7,scale_1_10,yes_no,pass_fail',
            'sections.*.questions.*.notes' => 'nullable|string|max:500',
        ], [
            'sections.required' => 'You must add at least one section.',
            'sections.*.name.required' => 'Each section must have a name.',
            'sections.*.questions.required' => 'Each section must have at least one question.',
            'sections.*.questions.*.text.required' => 'Each question must have text.',
            'sections.*.questions.*.rating_type.required' => 'Each question must have a rating type.',
        ]);

        try {
            DB::beginTransaction();

            // Create the checklist
            $checklist = Checklist::create([
                'slug' => Str::slug($validated['checklist_title']) . '-' . $audit->id . '-' . time(),
                'title' => $validated['checklist_title'],
                'description' => $validated['checklist_description'] ?? 'Dynamic checklist generated for audit: ' . $audit->audit_name,
                'is_template' => false,
                'audit_id' => $audit->id,
                'generated_by' => auth()->id(),
                'generated_at' => now(),
            ]);

            // Create checklist items from user input
            $displayOrder = 1;
            foreach ($validated['sections'] as $sectionData) {
                foreach ($sectionData['questions'] as $questionData) {
                    ChecklistItem::create([
                        'checklist_id' => $checklist->id,
                        'section' => $sectionData['name'],
                        'question_text' => $questionData['text'],
                        'rating_type' => $questionData['rating_type'],
                        'rating_notes' => $questionData['notes'] ?? null,
                        'display_order' => $displayOrder++,
                        'is_placeholder' => false,
                    ]);
                }
            }

            // Link the checklist to the audit
            AuditChecklist::create([
                'audit_id' => $audit->id,
                'checklist_id' => $checklist->id,
                'generated_by' => auth()->id(),
                'generated_at' => now(),
            ]);

            DB::commit();

            Log::info('Dynamic checklist created successfully', [
                'audit_id' => $audit->id,
                'checklist_id' => $checklist->id,
                'user_id' => auth()->id(),
                'sections_count' => count($validated['sections']),
                'total_questions' => collect($validated['sections'])->sum(fn($section) => count($section['questions']))
            ]);

            return redirect()->route('checklists.index')
                ->with('success', 'Checklist "' . $checklist->title . '" has been successfully created! You can now find it in your checklists and start working on it.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Dynamic checklist creation failed', [
                'audit_id' => $audit->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->with('error', 'Error creating checklist: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Edit existing dynamic checklist
     */
    public function edit(Audit $audit)
    {
        $checklist = $audit->checklist;
        if (!$checklist) {
            return redirect()->route('audits.checklist.create', $audit->id)
                ->with('info', 'No checklist exists for this audit. Create one now.');
        }

        $checklist->load('items');
        return view('audits.dynamic_checklist_edit', compact('audit', 'checklist'));
    }

    /**
     * Update existing dynamic checklist
     */
    public function update(Request $request, Audit $audit)
    {
        $checklist = $audit->checklist;
        if (!$checklist) {
            return back()->with('error', 'No checklist found for this audit.');
        }

        $validated = $request->validate([
            'checklist_title' => 'required|string|max:255',
            'checklist_description' => 'nullable|string|max:1000',
            'sections' => 'required|array|min:1',
            'sections.*.name' => 'required|string|max:255',
            'sections.*.description' => 'nullable|string|max:500',
            'sections.*.questions' => 'required|array|min:1',
            'sections.*.questions.*.text' => 'required|string|max:1000',
            'sections.*.questions.*.rating_type' => 'required|string|in:scale_1_5,scale_1_7,scale_1_10,yes_no,pass_fail',
            'sections.*.questions.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Update checklist basic info
            $checklist->update([
                'title' => $validated['checklist_title'],
                'description' => $validated['checklist_description'] ?? $checklist->description,
            ]);

            // Delete existing items
            $checklist->items()->delete();

            // Create new items
            $displayOrder = 1;
            foreach ($validated['sections'] as $sectionData) {
                foreach ($sectionData['questions'] as $questionData) {
                    ChecklistItem::create([
                        'checklist_id' => $checklist->id,
                        'section' => $sectionData['name'],
                        'question_text' => $questionData['text'],
                        'rating_type' => $questionData['rating_type'],
                        'rating_notes' => $questionData['notes'] ?? null,
                        'display_order' => $displayOrder++,
                        'is_placeholder' => false,
                    ]);
                }
            }

            DB::commit();

            Log::info('Dynamic checklist updated successfully', [
                'audit_id' => $audit->id,
                'checklist_id' => $checklist->id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('checklists.index')
                ->with('success', 'Checklist "' . $checklist->title . '" has been successfully updated!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Dynamic checklist update failed', [
                'audit_id' => $audit->id,
                'checklist_id' => $checklist->id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            
            return back()
                ->with('error', 'Error updating checklist: ' . $e->getMessage())
                ->withInput();
        }
    }
}