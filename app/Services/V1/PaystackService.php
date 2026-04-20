<?php
namespace App\Services\V1;

use Illuminate\Support\Facades\Http;

class PaystackService
{
    protected $baseUrl;
    protected $secret;

    public function __construct()
    {
        $this->baseUrl = config('services.paystack.base_url');
        $this->secret = config('services.paystack.secret');
    }

    public function initialize($data)
    {
        return Http::withToken($this->secret)
            ->post($this->baseUrl . '/transaction/initialize', [
                'email' => $data['email'],
                'amount' => $data['amount'],
            ])->json();
    }

    public function verify($reference)
    {
        return Http::withToken($this->secret)
            ->get($this->baseUrl . "/transaction/verify/$reference")
            ->json();
    }
}
?>