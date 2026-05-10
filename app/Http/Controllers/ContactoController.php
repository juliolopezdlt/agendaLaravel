<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Actions\CreateContactoAction;
use App\Actions\UpdateContactoAction;
use App\Http\Requests\StoreContactoRequest;
use App\Http\Requests\UpdateContactoRequest;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    /**
     * Muestra el listado de todos los contactos (paginado).
     */
    public function index()
    {
        $contactos = Contacto::paginate(10);
        return view('contactos.lista', compact('contactos'));
    }

    /**
     * Muestra el formulario para crear un nuevo contacto.
     */
    public function create()
    {
        return view('contactos.create');
    }

    /**
     * Almacena un nuevo contacto en la base de datos.
     * La validación la hace StoreContactoRequest automáticamente.
     * La lógica de creación la delega a CreateContactoAction.
     */
    public function store(StoreContactoRequest $request, CreateContactoAction $action)
    {
        $action->execute($request->validated());

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto creado con éxito.');
    }

    /**
     * Muestra los datos de un contacto concreto.
     */
    public function show(Contacto $contacto)
    {
        return view('contactos.show', compact('contacto'));
    }

    /**
     * Muestra el formulario para editar un contacto existente.
     */
    public function edit(Contacto $contacto)
    {
        return view('contactos.edit', compact('contacto'));
    }

    /**
     * Actualiza los datos del contacto en la base de datos.
     */
    public function update(UpdateContactoRequest $request, Contacto $contacto, UpdateContactoAction $action)
    {
        $action->execute($contacto, $request->validated());

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto actualizado con éxito.');
    }

    /**
     * Elimina el contacto de la base de datos.
     */
    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return redirect()->route('contactos.index')
            ->with('success', 'Contacto eliminado con éxito.');
    }
}
