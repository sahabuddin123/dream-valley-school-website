<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MetaConversionsApiService
{
    public function config(): array
    {
        return getTrackingConfig();
    }

    public function isEnabled(): bool
    {
        $cfg = $this->config();
        return $cfg['meta_capi_active'];
    }

    /**
     * Send a server-side event to Meta Conversions API (CAPI) with deduplication event_id.
     */
    public function sendEvent(
        string $eventName,
        Request $request,
        array $rawUserData = [],
        array $customData = [],
        ?string $eventId = null,
        ?string $eventSourceUrl = null
    ): array {
        $cfg = $this->config();
        if (! $cfg['meta_capi_active']) {
            return ['sent' => false, 'reason' => 'Meta CAPI is disabled or missing Pixel ID / Access Token'];
        }

        $eventId = $eventId ?: (string) Str::uuid();
        $userData = $this->buildUserData($request, $rawUserData);

        $event = [
            'event_name' => $eventName,
            'event_time' => time(),
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $eventSourceUrl ?: $request->fullUrl(),
            'user_data' => $userData,
        ];

        if (! empty($customData)) {
            $event['custom_data'] = $customData;
        }

        $payload = [
            'data' => [$event],
        ];

        if (! empty($cfg['meta_capi_test_event_code'])) {
            $payload['test_event_code'] = $cfg['meta_capi_test_event_code'];
        }

        $apiVersion = preg_match('/^v\d+\.\d+$/', $cfg['meta_capi_api_version'])
            ? $cfg['meta_capi_api_version']
            : 'v21.0';

        $endpoint = sprintf(
            'https://graph.facebook.com/%s/%s/events',
            $apiVersion,
            $cfg['meta_pixel_id']
        );

        try {
            $response = Http::timeout(4)
                ->acceptJson()
                ->post($endpoint . '?access_token=' . urlencode($cfg['meta_capi_access_token']), $payload);

            $body = $response->json() ?? [];
            if (! $response->successful()) {
                Log::warning('Meta CAPI request failed', [
                    'event' => $eventName,
                    'status' => $response->status(),
                    'error' => $body['error']['message'] ?? $response->body(),
                ]);
                return [
                    'sent' => false,
                    'status' => $response->status(),
                    'event_id' => $eventId,
                    'error' => $body['error']['message'] ?? 'Meta Graph API returned HTTP ' . $response->status(),
                ];
            }

            return [
                'sent' => true,
                'status' => $response->status(),
                'event_id' => $eventId,
                'events_received' => $body['events_received'] ?? null,
                'fbtrace_id' => $body['fbtrace_id'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning('Meta CAPI exception: ' . $e->getMessage());
            return [
                'sent' => false,
                'event_id' => $eventId,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Build hashed & normalized Meta CAPI user_data per Meta specification.
     */
    protected function buildUserData(Request $request, array $raw): array
    {
        $userData = [
            'client_ip_address' => $request->ip(),
            'client_user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'country' => [hash('sha256', 'bd')],
        ];

        $fbp = $request->cookie('_fbp');
        if (is_string($fbp) && $fbp !== '') {
            $userData['fbp'] = $fbp;
        }
        $fbc = $request->cookie('_fbc');
        if (is_string($fbc) && $fbc !== '') {
            $userData['fbc'] = $fbc;
        }

        if (! empty($raw['email'])) {
            $em = strtolower(trim((string) $raw['email']));
            if ($em !== '') {
                $userData['em'] = [hash('sha256', $em)];
            }
        }

        if (! empty($raw['phone'])) {
            $digits = preg_replace('/\D+/', '', (string) $raw['phone']);
            if ($digits !== '') {
                if (str_starts_with($digits, '0') && strlen($digits) === 11) {
                    $digits = '88' . $digits; // Normalize Bangladesh local mobile to E.164 digits
                }
                $userData['ph'] = [hash('sha256', $digits)];
            }
        }

        if (! empty($raw['first_name'])) {
            $fn = strtolower(trim((string) $raw['first_name']));
            if ($fn !== '') {
                $userData['fn'] = [hash('sha256', $fn)];
            }
        }

        if (! empty($raw['last_name'])) {
            $ln = strtolower(trim((string) $raw['last_name']));
            if ($ln !== '') {
                $userData['ln'] = [hash('sha256', $ln)];
            }
        }

        return $userData;
    }
}
