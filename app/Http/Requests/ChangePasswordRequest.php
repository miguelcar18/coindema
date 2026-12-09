<?php

namespace App\Http\Requests;

use App\Http\Requests\Request;

class ChangePasswordRequest extends Request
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
        return [
            'password_actual'       => 'required|min:4', 
            'password'              => 'required|min:4',
            'password_confirmation' => 'required|min:4' 
        ];
    }

    public function messages()
    {
        return [
            'password_actual.required' => __('app.validation.current_password_required'),
            'password_actual.min' => __('app.validation.current_password_min'),
            'password.required' => __('app.validation.password_required'),
            'password.min' => __('app.validation.password_min'),
            'password_confirmation.required' => __('app.validation.password_confirmation_required'),
            'password_confirmation.min' => __('app.validation.password_confirmation_min'),
        ];
    }

    public function response(array $errors)
    {
        if ($this->ajax()){
            return response()->json($errors, 200);
        }
        else
        {
        return redirect($this->redirect)
                ->withErrors($errors, 'formulario')
                ->withInput();
        }
    }

}
