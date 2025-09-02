<?php

namespace App\Services;

use App\Contracts\SmsServiceInterface;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Text2IndiaSmsService implements SmsServiceInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $senderId;
    protected string $templateId;

    public function __construct()
    {
        $this->baseUrl = 'https://text2india.store/vb/apikey.php';
        $this->apiKey = config('services.text2india.api_key');
        $this->senderId = config('services.text2india.sender_id', 'SWIMDK');
        $this->templateId = config('services.text2india.template_id', '1107172128032107450');
    }

    public function sendOtp(string $mobileNumber, string $otp): bool
    {
        try {
            $message = "Dear User, OTP for verify your mobile number is {$otp}. Plz don't share with anyone- SWIMMDUCK";

            $response = Http::timeout(30)->get($this->baseUrl, [
                'apikey' => $this->apiKey,
                'senderid' => $this->senderId,
                'templateid' => $this->templateId,
                'number' => $this->cleanMobileNumber($mobileNumber),
                'message' => $message,
            ]);

            if ($response->successful()) {
                $responseBody = $response->body();

                Log::info('SMS sent successfully', [
                    'mobile' => $mobileNumber,
                    'response' => $responseBody
                ]);

                // Check if response indicates success
                return str_contains(strtoupper($responseBody), 'OK') ||
                    str_contains(strtoupper($responseBody), 'SUCCESS');
            }

            Log::error('SMS sending failed', [
                'mobile' => $mobileNumber,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            return false;
        } catch (Exception $e) {
            Log::error('SMS sending exception', [
                'mobile' => $mobileNumber,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    protected function cleanMobileNumber(string $mobileNumber): string
    {
        // Remove any non-numeric characters except +
        $cleaned = preg_replace('/[^0-9+]/', '', $mobileNumber);

        // Remove leading + if present
        $cleaned = ltrim($cleaned, '+');

        // If number doesn't start with country code, assume Indian number and add 91
        if (strlen($cleaned) === 10 && !str_starts_with($cleaned, '91')) {
            $cleaned = '91' . $cleaned;
        }

        return $cleaned;
    }
}
