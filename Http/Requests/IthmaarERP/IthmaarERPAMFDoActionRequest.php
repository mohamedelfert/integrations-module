<?php

namespace Modules\Integrations\Http\Requests\IthmaarERP;

use App\Http\Requests\FormRequest;
use Illuminate\Validation\Rule;

class IthmaarERPAMFDoActionRequest extends FormRequest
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
            'customer_id' => "required|exists:{$default_connection}.leads,id,deleted_at,NULL",
            'actions' => "required|array",
            'actions.*' => "required",
            'actions.*.type' => ['required', Rule::in(['update_status', 'add_note', 'add_task', 'add_tags', 'update_opportunity'])],
            'actions.*.value' => 'required_if:actions.*.type,update_status,add_note,add_task,add_tags',
            'actions.*.opportunity_request_id' => "required_if:actions.*.type,update_opportunity|exists:{$default_connection}.opportunities,migration_id,deleted_at,NULL",
            'actions.*.amount' => "nullable|regex:/^[0-9]+(\.[0-9][0-9]?)?$/",
            'actions.*.description' => "nullable|string|max:16777215",
            'actions.*.status' => "nullable|string|max:191",
            'actions.*.sub_status' => "nullable|string|max:191"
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
