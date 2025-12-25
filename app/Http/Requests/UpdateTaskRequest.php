<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Tambahkan 'sometimes' agar user tidak wajib kirim nama jika hanya update status (opsional)
            'name' => 'required|string|max:255'
        //     'name' => 'sometimes|string|max:255',
        // 'is_completed' => 'sometimes|boolean'
        ];
    }
}
