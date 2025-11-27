<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id'   => 'required|exists:patients,_id',
            'medecin_id'   => 'required|exists:medecins,_id',
            'hopital_id'   => 'required|exists:hopitals,_id',

            'date_consultation' => 'required|date',
            'diagnostic'        => 'required|string',
            'traitement'        => 'nullable|string',
            'notes'             => 'nullable|string',
        ];
    }
}
