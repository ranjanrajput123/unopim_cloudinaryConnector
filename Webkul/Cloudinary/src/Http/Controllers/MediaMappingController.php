<?php

namespace Webkul\Cloudinary\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Webkul\Cloudinary\Repositories\MediaMappingRepository;

class MediaMappingController
{
    public function __construct(
        protected MediaMappingRepository $mediaMappingRepository
    ) {}

    public function index(): JsonResponse
    {
        $mappings = $this->mediaMappingRepository->all();

        return response()->json(['data' => $mappings]);
    }

    public function show(int $id): JsonResponse
    {
        $mapping = $this->mediaMappingRepository->find($id);

        return response()->json(['data' => $mapping]);
    }

    public function destroy(int $id): JsonResponse
    {
        $mapping = $this->mediaMappingRepository->find($id);

        if (! $mapping) {
            return response()->json([
                'success' => false,
                'message' => trans('cloudinary::app.media-mappings.not_found'),
            ], 404);
        }

        $this->mediaMappingRepository->delete($id);

        return response()->json([
            'success' => true,
            'message' => trans('cloudinary::app.media-mappings.deleted'),
        ]);
    }

    public function massDestroy(Request $request): JsonResponse
    {
        $ids = $request->input('rows', []);

        $this->mediaMappingRepository->destroy($ids);

        return response()->json([
            'success' => true,
            'message' => trans('cloudinary::app.media-mappings.mass_deleted'),
        ]);
    }
}
