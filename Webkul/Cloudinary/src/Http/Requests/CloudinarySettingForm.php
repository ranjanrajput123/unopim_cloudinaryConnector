<?php

namespace Webkul\Cloudinary\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CloudinarySettingForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'enabled'           => 'sometimes|boolean',
            'cloud_name'        => 'nullable|string|max:255',
            'api_key'           => 'nullable|string|max:255',
            'api_secret'        => 'nullable|string|max:255',
            'folder'            => 'nullable|string|max:255',
            'auto_sync_enabled' => 'sometimes|boolean',
        ];
    }
}
