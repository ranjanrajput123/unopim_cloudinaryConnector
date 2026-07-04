<?php

namespace Webkul\Cloudinary\Services;

use Illuminate\Support\Facades\Log;
use Webkul\Cloudinary\Repositories\SettingsRepository;

class CloudinaryService
{
    protected const TEST_TIMEOUT = 15;
    protected const UPLOAD_TIMEOUT = 60;
    protected const DELETE_TIMEOUT = 30;

    public function __construct(
        protected SettingsRepository $settingsRepository
    ) {}

    public function isEnabled(): bool
    {
        return $this->settingsRepository->isEnabled();
    }

    public function isAutoSyncEnabled(): bool
    {
        return $this->settingsRepository->isAutoSyncEnabled();
    }

    public function getCredentials(): array
    {
        return [
            'cloud_name' => $this->settingsRepository->getCloudName(),
            'api_key'    => $this->settingsRepository->getApiKey(),
            'api_secret' => $this->settingsRepository->getApiSecret(),
            'folder'     => $this->settingsRepository->getFolder(),
        ];
    }

    public function testConnection(?array $credentials = null): array
    {
        $credentials ??= $this->getCredentials();

        if (empty($credentials['cloud_name']) || empty($credentials['api_key']) || empty($credentials['api_secret'])) {
            return [
                'success' => false,
                'message' => trans('cloudinary::app.settings.connection.missing_credentials'),
            ];
        }

        $url = "https://api.cloudinary.com/v1_1/{$credentials['cloud_name']}/resources/image";
        $auth = base64_encode($credentials['api_key'].':'.$credentials['api_secret']);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url . '?max_results=1',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Basic ' . $auth,
            ],
            CURLOPT_TIMEOUT => self::TEST_TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'message' => trans('cloudinary::app.settings.connection.connection_failed', ['error' => $error]),
            ];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'message' => trans('cloudinary::app.settings.connection.success'),
            ];
        }

        $body = json_decode($responseBody, true);
        $message = $body['error']['message'] ?? $responseBody;

        return [
            'success' => false,
            'message' => trans('cloudinary::app.settings.connection.unreachable', ['code' => $httpCode, 'error' => $message]),
        ];
    }

    public function uploadFromPath(string $localPath, string $publicId = null): array
    {
        if (! file_exists($localPath)) {
            return [
                'success' => false,
                'message' => trans('cloudinary::app.upload.file_not_found', ['path' => $localPath]),
            ];
        }

        $credentials = $this->getCredentials();
        $url = "https://api.cloudinary.com/v1_1/{$credentials['cloud_name']}/image/upload";

        $timestamp = time();
        $folder = $credentials['folder'] ?: 'unopim';

        $params = [
            'api_key'    => $credentials['api_key'],
            'timestamp'  => $timestamp,
            'folder'     => $folder,
        ];

        if ($publicId) {
            $params['public_id'] = $publicId;
        }

        $signatureParams = $params;
        unset($signatureParams['api_key']);
        $signature = $this->buildSignature($signatureParams, $credentials['api_secret']);
        $params['signature'] = $signature;

        $postFields = [];
        foreach ($params as $key => $value) {
            $postFields[$key] = (string) $value;
        }
        $postFields['file'] = curl_file_create($localPath);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_TIMEOUT => self::UPLOAD_TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            Log::error('Cloudinary upload failed', ['error' => $error, 'path' => $localPath]);
            return [
                'success' => false,
                'message' => trans('cloudinary::app.upload.failed', ['error' => $error]),
            ];
        }

        $data = json_decode($responseBody, true);

        if (! $data || isset($data['error'])) {
            $message = $data['error']['message'] ?? $responseBody;
            Log::error('Cloudinary upload error', ['status' => $httpCode, 'body' => $responseBody]);
            return [
                'success' => false,
                'message' => trans('cloudinary::app.upload.api_error', ['code' => $httpCode, 'error' => $message]),
            ];
        }

        $cloudinaryPublicId = $data['public_id'] ?? null;
        $cloudinaryUrl = $data['secure_url'] ?? null;

        return [
            'success' => true,
            'url' => $cloudinaryUrl,
            'public_id' => $cloudinaryPublicId,
            'message' => trans('cloudinary::app.upload.uploaded'),
        ];

    }

    public function deleteAsset(string $publicId): array
    {
        $credentials = $this->getCredentials();
        $url = "https://api.cloudinary.com/v1_1/{$credentials['cloud_name']}/image/destroy";

        $params = [
            'api_key'    => $credentials['api_key'],
            'timestamp'  => time(),
            'public_id'  => $publicId,
        ];

        $signature = $this->buildSignature($params, $credentials['api_secret']);
        $params['signature'] = $signature;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $params,
            CURLOPT_TIMEOUT => self::DELETE_TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $responseBody = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'message' => trans('cloudinary::app.delete.failed', ['error' => $error]),
            ];
        }

        $data = json_decode($responseBody, true);

        return [
            'success' => ($data['result'] ?? '') === 'ok',
            'message' => ($data['result'] ?? '') === 'ok'
                ? trans('cloudinary::app.delete.deleted')
                : trans('cloudinary::app.delete.api_error'),
        ];
    }

    protected function buildSignature(array $params, string $apiSecret): string
    {
        unset($params['signature']);

        ksort($params);

        $signatureString = '';
        foreach ($params as $key => $value) {
            $signatureString .= $key.'='.$value.'&';
        }

        $signatureString = rtrim($signatureString, '&');

        return sha1($signatureString.$apiSecret);
    }
}
