<?php

namespace Modules\Integrations\Http\Requests;

use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class DeleteKeyRequest extends FormRequest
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

        $array = array();
        $array['id'] = "required|exists:{$default_connection}.keys,id,deleted_at,NULL";

        return $array;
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
