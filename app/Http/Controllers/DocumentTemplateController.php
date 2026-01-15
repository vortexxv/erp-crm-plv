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

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:quotation,invoice,sales_order,delivery_note',
        ]);

        $data = $this->getDummyData($validated['type']);
        $html = DocumentTemplate::render($validated['content'], $data);

        return response($html)->header('Content-Type', 'text/html');
    }

    private function getDummyData($type)
    {
        $common = [
            'company_name' => 'SARL PLV Algerie',
            'company_address' => '123 Rue de la Liberté, Alger',
            'company_phone' => '+213 550 00 00 00',
            'company_email' => 'contact@plv-algerie.com',
            'client_name' => 'Société Client SPA',
            'client_address' => 'Zone Industrielle Rouiba, Alger',
            'client_phone' => '021 50 50 50',
            'date' => date('d/m/Y'),
        ];

        $itemsHtml = '
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">Alucobond Panel</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">4</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">4 500 DZD</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">18 000 DZD</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #ddd;">LED Module</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: center;">20</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">150 DZD</td>
                <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">3 000 DZD</td>
            </tr>
        ';

        $specific = [];
        switch ($type) {
            case 'invoice':
                $specific = [
                    'title' => 'FACTURE',
                    'number' => 'INV-2026-001',
                    'due_date' => date('d/m/Y', strtotime('+30 days')),
                    'total_excl' => '21 000 DZD',
                    'tax_amount' => '3 990 DZD',
                    'total_incl' => '24 990 DZD',
                    'status' => 'PAYÉ',
                ];
                break;
            case 'quotation':
                $specific = [
                    'title' => 'DEVIS',
                    'number' => 'Q-2026-001',
                    'valid_until' => date('d/m/Y', strtotime('+15 days')),
                    'total' => '21 000 DZD',
                ];
                break;
            // Add other cases as needed
        }

        return array_merge($common, $specific, ['items_table' => $itemsHtml]);
    }
}
