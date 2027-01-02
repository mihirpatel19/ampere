<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\InquiryDetails;
use App\Models\Order;
use App\Models\SystemLogs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * WappFlow chatbot (step "Call another system") → creates an inquiry or a part order,
 * like InquiryDetailsController::addInquiryWebHook, and returns its number.
 * No WhatsApp message is sent from here: the chatbot sends it.
 */
class WappFlowInquiryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $key = (string) config('services.wappflow.key');

        if ($key === '' || ! hash_equals($key, (string) $request->header('X-API-Key'))) {
            return response()->json(['error' => 'Wrong API key'], 401);
        }

        $data = [
            'name' => $request->input('name'),
            'mobile_no' => $this->mobile($request->input('mobile_no', $request->input('phone'))),
            'vehicle_number' => $request->input('vehicle_number'),
            'visit' => $request->input('visit'),
            'branch' => $request->input('branch'),
            'service_type' => $request->input('service_type'),
            'part_name' => $request->input('part_name'),
            'request_key' => $request->header('Idempotency-Key'),
        ];

        $validator = Validator::make($data, [
            'name' => 'required|max:255',
            'mobile_no' => 'required|digits:10',
            'vehicle_number' => 'nullable|max:255',
            'visit' => 'nullable|max:255',
            'branch' => 'nullable|max:255',
            'service_type' => 'nullable|max:255',
            'part_name' => 'nullable|max:5000',
            'request_key' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // WappFlow tries again when the answer is late: the same request gets the same number.
        $cacheKey = 'wappflow_inquiry_' . sha1($data['request_key']);

        $result = Cache::lock($cacheKey . '_lock', 30)->block(8, function () use ($cacheKey, $data) {
            $saved = Cache::get($cacheKey);

            if (! $saved) {
                $isOrder = strcasecmp(trim((string) $data['visit']), 'Part Order') === 0;
                $saved = DB::transaction(fn () => $isOrder ? $this->createOrder($data) : $this->createInquiry($data));
                Cache::put($cacheKey, $saved, now()->addDays(2));
            }

            return $saved;
        });

        return response()->json($result);
    }

    private function createOrder(array $data): array
    {
        $order = Order::create([
            'created_by' => 1,
            'customer_name' => $data['name'],
            'branch_id' => $this->idByName($this->branchArray, $data['branch']),
            'customer_vehicle_no' => strtoupper((string) $data['vehicle_number']),
            'order_name' => $data['part_name'],
            'customer_mobile' => $data['mobile_no'],
            'order_date' => now(),
        ]);
        $order->update(['order_no' => 'ORD-' . $order->id]);

        $this->log(2, $order->id, 0, 'Part Order Created # ' . $order->order_no);

        return ['type' => 'Order', 'number' => $order->order_no, 'inquiry_no' => $order->order_no];
    }

    private function createInquiry(array $data): array
    {
        $inquiry = InquiryDetails::create([
            'created_by' => 1,
            'name' => $data['name'],
            'mobile' => $data['mobile_no'],
            'vehicle_no' => strtoupper((string) $data['vehicle_number']),
            'branch_id' => $this->idByName($this->branchArray, $data['branch']),
            'service_type_id' => $this->idByName($this->serviceTypeArray, $data['service_type']),
        ]);
        $inquiry->update(['inquiry_no' => 'INQ-' . $inquiry->id]);

        $this->log(1, $inquiry->id, $inquiry->id, 'Inquiry Created # ' . $inquiry->inquiry_no);

        return ['type' => 'Inquiry', 'number' => $inquiry->inquiry_no, 'inquiry_no' => $inquiry->inquiry_no];
    }

    private function log(int $type, int $typeId, int $inquiryId, string $remark): void
    {
        SystemLogs::create([
            'inquiry_id' => $inquiryId,
            'type' => $type, // 1 = inquiry, 2 = order
            'type_id' => $typeId,
            'remark' => $remark,
            'action_id' => 1,
            'created_by' => 1,
        ]);
    }

    /** "+91 98123 45678" → "9812345678" */
    private function mobile($value): string
    {
        $digits = preg_replace('/\D/', '', is_scalar($value) ? (string) $value : '');

        return strlen($digits) > 10 ? substr($digits, -10) : $digits;
    }

    /** Id of a branch or service type by its name; capital letters do not matter. 0 = not found. */
    private function idByName(array $list, $name): int
    {
        $name = strtolower(trim((string) $name));

        return (int) array_search($name, array_map('strtolower', $list), true);
    }
}
