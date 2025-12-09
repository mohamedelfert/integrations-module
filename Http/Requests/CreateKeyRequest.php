<?php

namespace Modules\Integrations\Http\Requests;

use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class CreateKeyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $default_connection = 'tenant';

        return [
            'key' => "required|string|max:191|unique:{$default_connection}.keys,key,NULL,id,deleted_at,NULL",
            'value' => "nullable|string|max:191"
        ];
    }

     /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            //
        ];
    }
}
