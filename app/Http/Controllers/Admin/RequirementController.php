<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Requirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequirementController extends Controller
{
    public function index(): View
    {
        return view('admin.requirements.index', ['requirements' => Requirement::query()->orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Requirement::query()->create($this->validated($request));
        return to_route('admin.requirements.index')->with('status', 'Persyaratan berhasil ditambahkan.');
    }

    public function edit(Requirement $requirement): View
    {
        return view('admin.requirements.edit', compact('requirement'));
    }

    public function update(Request $request, Requirement $requirement): RedirectResponse
    {
        $requirement->update($this->validated($request));
        return to_route('admin.requirements.index')->with('status', 'Persyaratan berhasil diperbarui.');
    }

    public function destroy(Requirement $requirement): RedirectResponse
    {
        $requirement->delete();
        return to_route('admin.requirements.index')->with('status', 'Persyaratan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_required' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + [
            'is_required' => $request->boolean('is_required'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
