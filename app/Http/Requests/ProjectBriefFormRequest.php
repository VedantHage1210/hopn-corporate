<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectBriefFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:120'],
            'email'         => ['required', 'email', 'max:190'],
            'company'       => ['required', 'string', 'max:120'],
            'role'          => ['nullable', 'string', 'max:120'],
            'company_size'  => ['nullable', 'integer', 'exists:form_options,id'],
            'industry'      => ['nullable', 'string', 'max:160'],
            'focus_area'    => ['required', 'integer', 'exists:form_options,id'],
            'message'       => ['required', 'string', 'min:10', 'max:5000'],
            'desired_start' => ['required', 'integer', 'exists:form_options,id'],
            'budget_band'   => ['required', 'integer', 'exists:form_options,id'],
            'brief_url'     => ['nullable', 'url', 'max:500'],
            'gdpr'          => ['accepted'],
            'honeypot'      => ['nullable', 'max:0'],
            'utm_source'    => ['nullable', 'string', 'max:100'],
            'utm_medium'    => ['nullable', 'string', 'max:100'],
            'utm_campaign'  => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        $lang = $this->route('lang', 'en');
        return [
            'gdpr.accepted' => match ($lang) {
                'de' => 'Bitte akzeptieren Sie die Datenschutzerklärung, um fortzufahren.',
                'ar' => 'يجب الموافقة على سياسة الخصوصية للمتابعة.',
                default => 'You must accept the privacy policy to proceed.',
            },
            'focus_area.required'    => match ($lang) { 'de' => 'Bitte wählen Sie einen Schwerpunkt.', 'ar' => 'يرجى اختيار مجال التركيز.', default => 'Please choose a focus area.' },
            'desired_start.required' => match ($lang) { 'de' => 'Bitte wählen Sie einen gewünschten Start.', 'ar' => 'يرجى اختيار موعد البدء المطلوب.', default => 'Please choose a desired start.' },
            'budget_band.required'   => match ($lang) { 'de' => 'Bitte wählen Sie einen Budgetrahmen.', 'ar' => 'يرجى اختيار نطاق الميزانية.', default => 'Please choose a budget band.' },
            'honeypot.max'  => 'Spam detected.',
        ];
    }
}
