<?php

namespace Webkul\Cloudinary\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Webkul\Cloudinary\Http\Requests\CloudinarySettingForm;
use Webkul\Cloudinary\DataGrids\SyncLogsDataGrid;
use Webkul\Cloudinary\Repositories\SettingsRepository;
use Webkul\Cloudinary\Services\CloudinaryService;

class CloudinarySettingsController
{
    protected const TEST_TIMEOUT = 15;

    public function __construct(
        protected SettingsRepository $settingsRepository,
        protected CloudinaryService $cloudinaryService
    ) {}

    public function index()
    {
        return view('cloudinary::settings.index');
    }

    public function store(CloudinarySettingForm $form)
    {
        $validated = $form->validated();

        $settings = [
            'enabled'            => (int) ($validated['enabled'] ?? 0),
            'cloud_name'         => $validated['cloud_name'] ?? null,
            'api_key'            => $validated['api_key'] ?? null,
            'api_secret'         => $validated['api_secret'] ?? null,
            'folder'             => $validated['folder'] ?? 'unopim',
            'auto_sync_enabled'  => (int) ($validated['auto_sync_enabled'] ?? 0),
        ];

        if ($settings['enabled'] && empty($settings['cloud_name'])) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.settings.validation.cloud_name_required'),
                'errors'  => [
                    'cloud_name' => [trans('cloudinary::app.settings.validation.cloud_name_required')],
                ],
            ], 422);
        }

        if ($settings['enabled'] && empty($settings['api_key'])) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.settings.validation.api_key_required'),
                'errors'  => [
                    'api_key' => [trans('cloudinary::app.settings.validation.api_key_required')],
                ],
            ], 422);
        }

        if ($settings['enabled'] && empty($settings['api_secret'])) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.settings.validation.api_secret_required'),
                'errors'  => [
                    'api_secret' => [trans('cloudinary::app.settings.validation.api_secret_required')],
                ],
            ], 422);
        }

        $testResult = $this->cloudinaryService->testConnection([
            'cloud_name' => $settings['cloud_name'],
            'api_key'    => $settings['api_key'],
            'api_secret' => $settings['api_secret'],
        ]);

        if (! $testResult['success']) {
            return response()->json([
                'success' => false,
                'message' => $testResult['message'],
                'errors'  => [
                    'cloudinary_connection' => [$testResult['message']],
                ],
            ], 422);
        }

        \Webkul\Cloudinary\Models\CloudinarySetting::$auditingDisabled = true;

        $oldSettings = $this->settingsRepository->getAllDataAndNormalize();

        foreach ($settings as $field => $value) {
            $this->settingsRepository->createOrUpdate($field, $value);
        }

        \Webkul\Cloudinary\Models\CloudinarySetting::$auditingDisabled = false;

        Event::dispatch('core.model.proxy.sync.cloudinarySettings', [
            'old_values' => $oldSettings,
            'new_values' => $settings,
            'model'      => null,
        ]);

        return response()->json([
            'redirect_url' => route('cloudinary.settings.index'),
            'success' => true,
            'data'    => $settings,
            'message' => trans('cloudinary::app.settings.saved'),
        ]);
    }

    public function listSettings(): JsonResponse
    {
        return response()->json([
            'data' => $this->settingsRepository->getAllDataAndNormalize(),
        ]);
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->cloudinaryService->testConnection();

        return response()->json($result);
    }

    public function syncMedia(): JsonResponse
    {
        if (! $this->cloudinaryService->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.sync.disabled'),
            ], 422);
        }

        \Webkul\Cloudinary\Jobs\SyncMediaToCloudinary::dispatch();

        return response()->json([
            'success' => true,
            'message' => trans('cloudinary::app.sync.started'),
        ]);
    }

    public function restoreMedia(): JsonResponse
    {
        if (! $this->cloudinaryService->isEnabled()) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.sync.disabled'),
            ], 422);
        }

        \Webkul\Cloudinary\Jobs\RestoreMediaFromCloudinary::dispatch();

        return response()->json([
            'success' => true,
            'message' => trans('cloudinary::app.restore.started'),
        ]);
    }

    public function logs()
    {
        if (! bouncer()->hasPermission('configuration.cloudinary.logs')) {
            abort(403, 'This action is unauthorized');
        }

        if (request()->ajax()) {
            return app(SyncLogsDataGrid::class)->toJson();
        }

        return view('cloudinary::logs.index');
    }
}
