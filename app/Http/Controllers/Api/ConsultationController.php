<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultationRequest;
use App\Services\ConsultationService;
use App\Models\Consultation;


class ConsultationController extends Controller
{
    protected $service;

    public function __construct(ConsultationService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return Consultation::latest()->get();
    }

    public function store(ConsultationRequest $request)
    {
        $consultation = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Consultation enregistrée avec succès',
            'data' => $consultation
        ]);
    }

    public function show($id)
    {
        return Consultation::findOrFail($id);
    }
}
