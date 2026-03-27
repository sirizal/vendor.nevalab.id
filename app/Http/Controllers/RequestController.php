<?php

namespace App\Http\Controllers;

use App\Models\BuyerSpecialist;
use App\Models\Category;
use App\Models\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\View\View;

class RequestController extends Controller
{
    public const STEPS = 10;

    public const HIGH_RISK_OPTIONS = [
        'Tidak Ada',
        'Bekerja di Ketinggian',
        'Confined Space',
        'Hot Work',
        'Other',
    ];

    public function index(HttpRequest $request): View
    {
        $step = (int) $request->query('step', 1);
        $step = max(1, min($step, self::STEPS));

        $categories = Category::where('category_type_id', 2)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $highRiskOptions = self::HIGH_RISK_OPTIONS;

        // Get stored data from session
        $formData = session('request_form_data', []);

        return view('catalog.request', compact('step', 'categories', 'highRiskOptions', 'formData'));
    }

    public function store(HttpRequest $httpRequest)
    {
        $step = (int) $httpRequest->query('step', 1);

        // Validate current step
        $this->validateStep($httpRequest, $step);

        // Store current step data in session
        $formData = session('request_form_data', []);
        $formData = array_merge($formData, $httpRequest->except(['_token', 'step']));
        session(['request_form_data' => $formData]);

        // Handle file upload
        if ($httpRequest->hasFile('attachment')) {
            $file = $httpRequest->file('attachment');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('private/requests', $filename);
            $formData['attachment_path'] = 'requests/'.$filename;
            session(['request_form_data' => $formData]);
        }

        // Handle BOQ file upload
        if ($httpRequest->hasFile('boq_file')) {
            $file = $httpRequest->file('boq_file');
            $filename = time().'_boq_'.$file->getClientOriginalName();
            $path = $file->storeAs('private/requests/boq', $filename);
            $formData['boq_file'] = 'requests/boq/'.$filename;
            session(['request_form_data' => $formData]);
        }

        // Handle high_risk_works
        if ($httpRequest->has('high_risk_works')) {
            $highRiskWorks = $httpRequest->input('high_risk_works', []);
            $otherValue = $httpRequest->input('high_risk_other', '');

            // If "Other" is selected and user provided custom value, add it
            if (in_array('Other', $highRiskWorks) && ! empty($otherValue)) {
                $highRiskWorks = array_diff($highRiskWorks, ['Other']);
                $highRiskWorks[] = $otherValue;
            }

            $formData['high_risk_works'] = json_encode($highRiskWorks);
            session(['request_form_data' => $formData]);
        }

        // Budget logic - step 3 (where budget input is received)
        if ($step === 3) {
            $budgetInput = $httpRequest->input('budget', 0);
            // Remove currency formatting and convert to number
            $budget = (float) str_replace(['Rp', 'rp', ' '], '', $budgetInput);
            $budget = (float) str_replace([',', '.'], '', $budget);

            $formData['budget'] = $budget;

            if ($budget < 110000000) {
                $formData['quotation_count'] = 1;
            } elseif ($budget < 500000000) {
                $formData['quotation_count'] = 2;
            } else {
                $formData['quotation_count'] = 3;
            }

            session(['request_form_data' => $formData]);
        }

        // If next step
        if ($httpRequest->input('action') === 'next') {
            $nextStep = min($step + 1, self::STEPS);

            return redirect()->route('request.form', ['step' => $nextStep]);
        }

        // If previous step
        if ($httpRequest->input('action') === 'prev') {
            $prevStep = max($step - 1, 1);

            return redirect()->route('request.form', ['step' => $prevStep]);
        }

        // If submit
        if ($httpRequest->input('action') === 'submit') {
            return $this->submitRequest($formData);
        }

        return redirect()->route('request.form', ['step' => $step]);
    }

    protected function validateStep(HttpRequest $request, int $step): void
    {
        $rules = $this->getValidationRules($step);

        if (! empty($rules)) {
            $request->validate($rules);
        }
    }

    protected function getValidationRules(int $step): array
    {
        return match ($step) {
            1 => [
                'user_name' => 'required|string|max:255',
                'user_position' => 'required|string|max:255',
                'user_area' => 'required|string|max:255',
                'user_phone' => 'required|string|max:50',
                'user_email' => 'required|email|max:255',
            ],
            2 => [
                'category_id' => 'required|exists:categories,id',
            ],
            3 => [
                'project_name' => 'required|string|max:255',
                'project_scope' => 'required|string',
                'project_location' => 'required|string|max:255',
                'request_type' => 'required|in:Sourcing Supplier,Penawaran Harga',
                'budget' => 'required|numeric|min:0',
                'has_competitor' => 'nullable|boolean',
            ],
            4 => [
                'has_reference_vendor' => 'nullable|boolean',
                'reference_vendor_name' => 'nullable|string|max:255',
                'reference_vendor_pic' => 'nullable|string|max:255',
                'reference_vendor_phone' => 'nullable|string|max:50',
                'reference_vendor_email' => 'nullable|email|max:255',
            ],
            5 => [
                'coverage_area' => 'nullable|numeric|min:0',
                'volume' => 'nullable|numeric|min:0',
                'volume_unit' => 'nullable|string|max:50',
            ],
            6 => [
                'high_risk_works' => 'nullable|array',
            ],
            7 => [
                'special_license' => 'nullable|string',
            ],
            8 => [
                'timeframe' => 'nullable|string|max:255',
            ],
            9 => [
                'has_boq' => 'nullable|in:0,1',
                'boq_file' => 'nullable|required_if:has_boq,1|file|max:10240|mimes:pdf,xls,xlsx,doc,docx',
                'survey_address' => 'nullable|required_if:has_boq,0|string|max:500',
                'survey_contact_name' => 'nullable|required_if:has_boq,0|string|max:255',
                'survey_contact_phone' => 'nullable|required_if:has_boq,0|string|max:50',
                'survey_date' => 'nullable|required_if:has_boq,0|date',
                'has_sla' => 'nullable|in:0,1',
                'sla_client' => 'nullable|required_if:has_sla,1|string|max:255',
                'due_date' => 'nullable|date',
                'attachment' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png',
            ],
            default => [],
        };
    }

    protected function submitRequest(array $formData): RedirectResponse
    {
        // Get first active buyer specialist
        $specialist = BuyerSpecialist::active()->first();

        // Create request - convert all values to appropriate types
        $data = [
            'request_no' => Request::generateRequestNo(),
            'category_id' => (int) $formData['category_id'],
            'buyer_specialist_id' => $specialist?->id,
            'user_name' => (string) $formData['user_name'],
            'user_position' => (string) $formData['user_position'],
            'user_key_account' => $formData['user_key_account'] ?? null,
            'user_area' => (string) $formData['user_area'],
            'user_phone' => (string) $formData['user_phone'],
            'user_email' => (string) $formData['user_email'],
            'project_name' => (string) $formData['project_name'],
            'project_scope' => (string) $formData['project_scope'],
            'project_location' => (string) $formData['project_location'],
            'project_city' => $formData['project_city'] ?? null,
            'request_type' => (string) $formData['request_type'],
            'budget' => (float) str_replace([',', '.'], '', $formData['budget'] ?? '0'),
            'has_competitor' => ! empty($formData['has_competitor']) ? 1 : 0,
            'competitor_details' => $formData['competitor_details'] ?? null,
            'has_reference_vendor' => ! empty($formData['has_reference_vendor']) ? 1 : 0,
            'reference_vendor_name' => $formData['reference_vendor_name'] ?? null,
            'reference_vendor_pic' => $formData['reference_vendor_pic'] ?? null,
            'reference_vendor_phone' => $formData['reference_vendor_phone'] ?? null,
            'reference_vendor_email' => $formData['reference_vendor_email'] ?? null,
            'quotation_count' => (int) ($formData['quotation_count'] ?? 1),
            'coverage_area' => $formData['coverage_area'] ? (float) $formData['coverage_area'] : null,
            'volume' => $formData['volume'] ? (float) $formData['volume'] : null,
            'volume_unit' => $formData['volume_unit'] ?? null,
            'has_boq' => ! empty($formData['has_boq']) ? 1 : 0,
            'boq_file' => $formData['boq_file'] ?? null,
            'survey_address' => $formData['survey_address'] ?? null,
            'survey_contact_name' => $formData['survey_contact_name'] ?? null,
            'survey_contact_phone' => $formData['survey_contact_phone'] ?? null,
            'survey_date' => $formData['survey_date'] ?? null,
            'has_sla' => ! empty($formData['has_sla']) ? 1 : 0,
            'sla_client' => $formData['sla_client'] ?? null,
            'due_date' => $formData['due_date'] ?? null,
            'high_risk_works' => isset($formData['high_risk_works']) && is_array($formData['high_risk_works'])
                ? json_encode($formData['high_risk_works'])
                : ($formData['high_risk_works'] ?? null),
            'special_license' => $formData['special_license'] ?? null,
            'timeframe' => $formData['timeframe'] ?? null,
            'attachment_path' => $formData['attachment_path'] ?? null,
            'status' => 'New',
        ];

        $request = Request::create($data);

        // Clear session
        session()->forget('request_form_data');

        // Send email notification to specialist
        if ($specialist) {
            // TODO: Send email to specialist
        }

        // Send confirmation email to user
        // TODO: Send confirmation email to user

        return redirect()->route('request.success', ['request_no' => $request->request_no]);
    }

    public function success(HttpRequest $request): View
    {
        $requestNo = $request->query('request_no');

        return view('catalog.request-success', compact('requestNo'));
    }
}
