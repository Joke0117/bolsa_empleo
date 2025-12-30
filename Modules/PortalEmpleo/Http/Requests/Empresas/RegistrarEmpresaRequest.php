<?php

namespace Modules\PortalEmpleo\Http\Requests\Empresas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrarEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // --- Campos Reales de tbl_empresas ---
            'nombre' => 'required|string|max:150',
            'nit' => ['required', 'string', 'max:20', Rule::unique('base.tbl_empresas', 'nit')],
            'email' => ['required', 'email', 'max:255', Rule::unique('base.tbl_empresas', 'email')],
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:30',
            'pagina_web' => 'nullable|url|max:255',
            
            // CORRECCIÓN 1: Validar contra 'codigo' si esa es la PK
            'codigo_sector_produccion' => ['nullable', 'integer', Rule::exists('base.tbl_items_sector_economico', 'codigo')], // Ojo: tabla sector_economico, no sector_produccion
            
            // CORRECCIÓN 2: Validar contra 'codigo_municipio' (la PK), NO 'codigo_dane'
            'codigo_municipio' => ['required', 'integer', Rule::exists('base.tbl_items_municipios', 'codigo_municipio')], 
            
            'codigo_barrio' => 'nullable|string|max:10',

            // --- Campos Lógicos ---
            'representante_legal' => 'nullable|string|max:255',
            'codigo_tipo_documento' => ['required', 'integer', Rule::exists('base.tbl_items_tipo_documento', 'codigo')],
            'politica_tratamiento_aceptada' => 'required|accepted',
            
            // Archivos (Agregados para validar subida)
            'rut' => 'nullable|file|mimes:pdf|max:2048',
            'camara_comercio' => 'nullable|file|mimes:pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'La razón social (nombre) es obligatoria.',
            'nit.required' => 'El NIT es obligatorio.',
            'nit.unique' => 'El NIT ingresado ya está registrado en el sistema.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.unique' => 'El correo electrónico ingresado ya está registrado.',
            'codigo_municipio.exists' => 'El municipio seleccionado no es válido.', // Mensaje más claro
            'politica_tratamiento_aceptada.accepted' => 'Debe aceptar la política de tratamiento de datos.',
        ];
    }
}