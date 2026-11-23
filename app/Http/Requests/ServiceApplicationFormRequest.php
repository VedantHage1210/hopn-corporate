<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceApplicationFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'max:190'],
            'company'         => ['required', 'string', 'max:120'],
            'role'            => ['nullable', 'string', 'max:120'],
            'needs'           => ['nullable', 'array', 'max:30'],
            'needs.*'         => ['integer', 'exists:form_options,id'],
            'message'         => ['required', 'string', 'min:10', 'max:5000'],
            'brief_url'       => ['nullable', 'url', 'max:500'],
            'service_context' => ['nullable', 'string', 'max:200'],
            'gdpr'            => ['accepted'],
            'honeypot'        => ['nullable', 'max:0'],
            'utm_source'      => ['nullable', 'string', 'max:100'],
            'utm_medium'      => ['nullable', 'string', 'max:100'],
            'utm_campaign'    => ['nullable', 'string', 'max:100'],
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
            'honeypot.max'  => 'Spam detected.',
        ];
    }
}
