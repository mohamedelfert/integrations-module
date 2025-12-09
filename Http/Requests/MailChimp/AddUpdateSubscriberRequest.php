<?php

namespace Modules\Integrations\Http\Requests\MailChimp;

use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class AddUpdateSubscriberRequest extends FormRequest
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
            'list_id' => "required|string|max:191",
            'email' => "required|string|max:191|email",
            'FNAME' => 'nullable|string|max:191',
            'LNAME' => 'nullable|string|max:191',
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
