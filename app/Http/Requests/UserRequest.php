<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            //required = NOT NULL/unique:users = Não pode ter um email igual existente na tabela users
            'password'=> 'required|min:9',
        ];
    }
    public function messages(): array
    {
        return[
            // Utilizo a variavel da classe e coloco como regra, 'name'(classe especificada em rules) 
            // E '.required'(que é a chamada de função de requisição), caso não seja aceito, então retorna a mensagem
            'name.required' => "campo nome é obrigatorio",

            'email.required' => "campo email é obrigatorio",
            'email.email' => "Necessario enviar e-mail válido",
            'email.unique' => "O e-mail já está cadastrado",

            'password.required' => "Você não inseriu a senha",
            'password.min' => "sua senha tem que ter no mínimo :min caracteres",
        ];
    }
}
