<?php

namespace Modules\PortalEmpleo\Http\Controllers\Empresas;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ItemsController extends Controller
{
    public function getGenericItems(Request $request, $tableName)
    {
        try {
            // Configurar UTF-8 para evitar problemas con tildes (Bogotá, Nariño, etc)
            DB::statement("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");

            // 1. Lista blanca de tablas permitidas (Seguridad)
            $allowedTables = [
                'tbl_items_paises', 
                'tbl_items_departamentos', 
                'tbl_items_municipios',
                'tbl_items_tipo_documento',
                'tbl_items_sector_economico',
                'tbl_items_barrios' // A veces se pide barrios también
            ];

            if (!in_array($tableName, $allowedTables)) {
                return response()->json(['resultado' => 0, 'message' => 'Tabla no permitida'], 403);
            }

            $query = DB::connection('base')->table($tableName);

            // 2. Lógica de selección y filtrado
            switch ($tableName) {
                case 'tbl_items_paises':
                    $query->select('codigo_pais as codigo', 'nombre');
                    break;

                case 'tbl_items_departamentos':
                    $query->select('codigo_departamento as codigo', 'nombre');
                    // Filtro por País (si lo envían)
                    if ($request->filled('codigo_pais')) {
                        $query->where('codigo_pais', $request->codigo_pais);
                    }
                    break;

                case 'tbl_items_municipios':
                    $query->select('codigo_municipio as codigo', 'nombre');
                    // 🛑 AQUÍ ESTÁ LA CLAVE: FILTRO POR DEPARTAMENTO
                    if ($request->filled('codigo_departamento')) {
                        $query->where('codigo_departamento', $request->codigo_departamento);
                    }
                    break;

                default:
                    // Intento genérico para otras tablas
                    if (\Schema::hasColumn($tableName, 'codigo')) {
                        $query->select('codigo', 'nombre');
                    } else {
                        $query->select('id as codigo', 'nombre');
                    }
                    break;
            }

            // 3. Ordenar alfabéticamente
            if (\Schema::hasColumn($tableName, 'nombre')) {
                $query->orderBy('nombre', 'asc');
            }

            // 4. Ejecutar y limpiar caracteres
            $items = $query->get();

            $items = $items->map(function ($item) {
                // Convertir a array para iterar fácil
                $itemArray = (array)$item;
                foreach ($itemArray as $key => $value) {
                    if (is_string($value)) {
                        // Forzar codificación correcta
                        $itemArray[$key] = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                    }
                }
                return $itemArray;
            });

            return response()->json(['resultado' => 1, 'data' => $items], 200);

        } catch (Throwable $e) {
            return response()->json(['resultado' => 0, 'message' => 'Error SQL: ' . $e->getMessage()], 500);
        }
    }
}