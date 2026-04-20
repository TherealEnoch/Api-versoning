<?php
namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Services\V2\PaystackService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $service;

    public function __construct(PaystackService $service)
    {
        $this->service = $service;
    }

    public function initialize(Request $request)
    {
        $response = $this->service->initialize($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Payment initialized successfully',
            'data' => $response
        ]);
    }

    public function verify($reference)
    {
        $response = $this->service->verify($reference);

        return response()->json([
            'success' => true,
            'message' => 'Payment verified',
            'data' => $response
        ]);
    }
}
?>