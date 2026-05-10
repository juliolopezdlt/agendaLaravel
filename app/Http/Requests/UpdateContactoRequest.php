<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // Al editar, el unique de correo ignora el propio registro
        $id = $this->route('contacto')->id;

        return [
            'nombre'    => 'required|string|min:2|max:50',
            'apellidos' => 'required|string|min:2|max:100',
            'direccion' => 'nullable|string|max:255',
            'correo'    => "required|email|unique:contactos,correo,{$id}",
            'telefono'  => 'required|regex:/^[0-9\+\-\(\)\s]{9,20}$/',
        ];
    }

    public function messages(): array
    {
        return [
            'correo.unique'    => 'Este correo ya está registrado.',
            'telefono.regex'   => 'El teléfono contiene caracteres inválidos.',
            'nombre.required'  => 'El nombre es obligatorio.',
            'correo.required'  => 'El correo es obligatorio.',
            'correo.email'     => 'El correo debe tener un formato válido.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
        ];
    }
}
