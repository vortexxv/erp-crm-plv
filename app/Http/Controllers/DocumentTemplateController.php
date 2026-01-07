<?php

namespace App\Http\Controllers;

use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentTemplateController extends Controller
{
    public function index()
    {
        return Inertia::render('DocumentTemplates/Index', [
            'templates' => DocumentTemplate::all()
        ]);
    }

    public function create()
    {
        return Inertia::render('DocumentTemplates/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:quotation,invoice,sales_order,delivery_note',
            'content' => 'required|string',
            'is_default' => 'boolean',
            'settings' => 'nullable|array',
        ]);

        if ($validated['is_default'] ?? false) {
            DocumentTemplate::where('type', $validated['type'])->update(['is_default' => false]);
        }

        DocumentTemplate::create($validated);

        return redirect()->route('document_templates.index')->with('success', 'Template created.');
    }

    public function edit(DocumentTemplate $documentTemplate)
    {
        return Inertia::render('DocumentTemplates/Edit', [
            'template' => $documentTemplate
        ]);
    }

    public function update(Request $request, DocumentTemplate $documentTemplate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:quotation,invoice,sales_order,delivery_note',
            'content' => 'required|string',
            'is_default' => 'boolean',
            'settings' => 'nullable|array',
        ]);

        if ($validated['is_default'] ?? false) {
            DocumentTemplate::where('type', $validated['type'])->where('id', '!=', $documentTemplate->id)->update(['is_default' => false]);
        }

        $documentTemplate->update($validated);

        return redirect()->route('document_templates.index')->with('success', 'Template updated.');
    }

    public function destroy(DocumentTemplate $documentTemplate)
    {
        $documentTemplate->delete();
        return redirect()->route('document_templates.index')->with('success', 'Template deleted.');
    }
}
