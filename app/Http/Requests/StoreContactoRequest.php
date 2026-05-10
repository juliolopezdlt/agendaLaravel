<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactoRequest extends FormRequest
{
    /**
     * Solo usuarios autenticados pueden usar este formulario.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Reglas de validación para crear un contacto.
     */
    public function rules(): array
    {
        return [
            // nombre: obligatorio, texto, 2-50 caracteres
            'nombre'    => 'required|string|min:2|max:50',

            // apellidos: obligatorio, texto, 2-100 caracteres
            'apellidos' => 'required|string|min:2|max:100',

            // dirección: opcional, texto, máximo 255 caracteres
            'direccion' => 'nullable|string|max:255',

            // correo: obligatorio, formato válido, único en la tabla contactos
            'correo'    => 'required|email|unique:contactos,correo',

            // teléfono: obligatorio, solo números y símbolos, 9-20 caracteres
            'telefono'  => 'required|regex:/^[0-9\+\-\(\)\s]{9,20}$/',
        ];
    }

    /**
     * Mensajes de error personalizados.
     */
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
