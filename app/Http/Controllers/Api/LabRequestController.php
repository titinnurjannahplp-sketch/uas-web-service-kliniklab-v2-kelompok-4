<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LabRequest;
use App\Models\LabResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabRequestController extends Controller
{
    private array $testNames = [
        'LAB-DARAH-01' => 'Darah rutin',
        'LAB-URIN-01'  => 'Urin lengkap',
        'LAB-GULA-01'  => 'Gula darah sewaktu',
        'LAB-KOL-01'   => 'Kolesterol total',
    ];

    private function formatWita($datetime): string
    {
        return \Carbon\Carbon::parse($datetime)->timezone('Asia/Makassar')->format('Y-m-d\TH:i:s+08:00');
    }

    private function computeNextPatientCode(): string
    {
        $codes = LabRequest::query()->pluck('patient_code');
        $maxNum = 0;
        $hasExisting = $codes->isNotEmpty();

        foreach ($codes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $hasExisting ? ($maxNum + 1) : 1;
        return 'PSN-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    public function nextPatientCode(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'next_patient_code' => $this->computeNextPatientCode(),
            ],
        ], 200);
    }

    public function index(): JsonResponse
    {
        $rows = LabRequest::query()
            ->orderBy('id', 'asc')
            ->get([
                'request_id',
                'patient_code',
                'patient_name',
                'test_code',
                'test_name',
                'doctor_code',
                'priority',
                'status',
                'requested_at',
            ])
            ->map(function (LabRequest $r) {
                return [
                    'request_id'   => $r->request_id,
                    'patient_code' => $r->patient_code,
                    'patient_name' => $r->patient_name,
                    'test_code'    => $r->test_code,
                    'test_name'    => $r->test_name,
                    'doctor_code'  => $r->doctor_code,
                    'priority'     => $r->priority,
                    'status'       => $r->status,
                    'requested_at' => $this->formatWita($r->requested_at),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $rows,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_code' => ['required', 'string', 'max:30'],
            'patient_name' => ['required', 'string', 'max:100'],
            'test_code'    => ['required', 'string', 'max:30'],
            'doctor_code'  => ['required', 'string', 'max:30'],
            'priority'     => ['nullable', 'string', 'in:NORMAL,URGENT,normal,urgent'],
            'notes'        => ['nullable', 'string'],
        ]);

        $priority = strtoupper(trim($validated['priority'] ?? 'NORMAL'));
        $testCode = trim($validated['test_code']);
        $testName = $this->testNames[$testCode] ?? 'Pemeriksaan Laboratorium';
        $now = now()->timezone('Asia/Makassar');

        $created = DB::transaction(function () use ($validated, $testCode, $testName, $priority, $now) {
            $maxSeq = (int) LabRequest::query()
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(request_id, '-', -1) AS UNSIGNED)) AS max_seq")
                ->value('max_seq');

            $nextSeq = $maxSeq + 1;
            $requestId = 'REQ-2026-' . str_pad($nextSeq, 5, '0', STR_PAD_LEFT);

            return LabRequest::create([
                'request_id'   => $requestId,
                'patient_code' => trim($validated['patient_code']),
                'patient_name' => trim($validated['patient_name']),
                'test_code'    => $testCode,
                'test_name'    => $testName,
                'doctor_code'  => trim($validated['doctor_code']),
                'priority'     => $priority,
                'notes'        => trim($validated['notes'] ?? ''),
                'status'       => 'DITERIMA',
                'requested_at' => $now,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Permintaan pemeriksaan berhasil dibuat',
            'data' => [
                'request_id'   => $created->request_id,
                'patient_code' => $created->patient_code,
                'patient_name' => $created->patient_name,
                'test_code'    => $created->test_code,
                'status'       => $created->status,
                'requested_at' => $this->formatWita($created->requested_at),
            ],
        ], 201);
    }

    public function show(string $requestId): JsonResponse
    {
        $row = LabRequest::query()->where('request_id', $requestId)->first();

        if (!$row) {
            return response()->json([
                'success' => false,
                'message' => 'ID permintaan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id'           => $row->id,
                'request_id'   => $row->request_id,
                'patient_code' => $row->patient_code,
                'patient_name' => $row->patient_name,
                'test_code'    => $row->test_code,
                'test_name'    => $row->test_name,
                'doctor_code'  => $row->doctor_code,
                'priority'     => $row->priority,
                'notes'        => $row->notes,
                'status'       => $row->status,
                'requested_at' => $this->formatWita($row->requested_at),
            ],
        ], 200);
    }

    public function updateStatus(Request $request, string $requestId): JsonResponse
    {
        $allowed = ['DITERIMA', 'DIPROSES', 'SELESAI'];
        $newStatus = strtoupper(trim((string) $request->input('status', '')));

        if (!in_array($newStatus, $allowed, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak valid',
                'allowed_status' => $allowed,
            ], 400);
        }

        $labRequest = LabRequest::query()->where('request_id', $requestId)->first();
        if (!$labRequest) {
            return response()->json([
                'success' => false,
                'message' => 'ID permintaan tidak ditemukan.',
            ], 404);
        }

        if ($newStatus === 'SELESAI') {
            $hasResult = LabResult::query()->where('request_id', $requestId)->exists();
            if (!$hasResult) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan tidak boleh SELESAI sebelum hasil tersedia.',
                ], 409);
            }
        }

        $labRequest->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => "Status berhasil diperbarui menjadi {$newStatus}",
            'data' => [
                'request_id' => $requestId,
                'status'     => $newStatus,
            ],
        ], 200);
    }

    public function storeResult(Request $request, string $requestId): JsonResponse
    {
        $validated = $request->validate([
            'parameter' => ['required', 'string', 'max:100'],
            'value'     => ['required', 'string', 'max:50'],
            'unit'      => ['required', 'string', 'max:30'],
            'validated' => ['nullable', 'boolean'],
        ]);

        $labRequest = LabRequest::query()->where('request_id', $requestId)->first();
        if (!$labRequest) {
            return response()->json([
                'success' => false,
                'message' => 'ID permintaan tidak ditemukan.',
            ], 404);
        }

        $isValidated = array_key_exists('validated', $validated) ? (bool) $validated['validated'] : true;

        DB::transaction(function () use ($requestId, $validated, $isValidated, $labRequest) {
            LabResult::updateOrCreate(
                ['request_id' => $requestId],
                [
                    'parameter' => trim($validated['parameter']),
                    'value'     => trim($validated['value']),
                    'unit'      => trim($validated['unit']),
                    'validated' => $isValidated,
                ]
            );

            $labRequest->update(['status' => 'SELESAI']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Hasil pemeriksaan berhasil disimpan.',
            'data' => [
                'request_id' => $requestId,
                'result' => [
                    'parameter' => trim($validated['parameter']),
                    'value'     => trim($validated['value']),
                    'unit'      => trim($validated['unit']),
                    'validated' => $isValidated,
                ],
            ],
        ], 201);
    }

    public function showResult(string $requestId): JsonResponse
    {
        $labRequest = LabRequest::query()->with('result')->where('request_id', $requestId)->first();

        if (!$labRequest) {
            return response()->json([
                'success' => false,
                'message' => 'ID permintaan tidak ditemukan.',
            ], 404);
        }

        if (!$labRequest->result || $labRequest->result->parameter === '') {
            return response()->json([
                'success' => false,
                'message' => 'Hasil belum tersedia untuk permintaan ini.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'request_id'   => $labRequest->request_id,
                'patient_code' => $labRequest->patient_code,
                'patient_name' => $labRequest->patient_name,
                'test_name'    => $labRequest->test_name,
                'result' => [
                    'parameter' => $labRequest->result->parameter,
                    'value'     => $labRequest->result->value,
                    'unit'      => $labRequest->result->unit,
                    'validated' => (bool) $labRequest->result->validated,
                ],
            ],
        ], 200);
    }
}
