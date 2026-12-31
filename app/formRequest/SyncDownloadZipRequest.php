<?php

namespace app\formRequest;

use app\formRequest\baseFormRequests\FormRequest2;

class SyncDownloadZipRequest extends FormRequest2
{
    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:zip',
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'file is required',
            'file.string' => 'file is to be string',
            'file.mimes' => 'file is not zip',
        ];
    }

    public function authorize(): bool
    {
        return parent::authorize();
    }


}