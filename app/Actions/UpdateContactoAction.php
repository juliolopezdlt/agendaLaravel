<?php

namespace App\Actions;

use App\Models\Contacto;

class UpdateContactoAction
{
    public function execute(Contacto $contacto, array $data): Contacto
    {
        $contacto->update($data);
        return $contacto;
    }
}
