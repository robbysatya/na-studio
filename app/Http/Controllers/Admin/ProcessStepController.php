<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcessStepController extends Controller
{
    public function index(): View
    {
        return view('admin.process-steps.index', [
            'steps' => ProcessStep::ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.process-steps.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        ProcessStep::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.processSteps.index')
            ->with('status', 'Langkah proses ditambahkan.');
    }

    public function edit(ProcessStep $processStep): View
    {
        return view('admin.process-steps.edit', [
            'step' => $processStep,
        ]);
    }

    public function update(Request $request, ProcessStep $processStep): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $processStep->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.processSteps.index')
            ->with('status', 'Langkah proses diperbarui.');
    }

    public function destroy(ProcessStep $processStep): RedirectResponse
    {
        $processStep->delete();

        return redirect()
            ->route('admin.processSteps.index')
            ->with('status', 'Langkah proses dihapus.');
    }
}
