<?php

namespace Modules\PortalEmpleo\Http\Controllers\Empleo;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Throwable;

class ValidacionEmpresaController extends Controller
{
    public function index(Request $request)
    {
        try {
            DB::connection('base')->statement("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
            
            $fechaCorte = '2025-12-23 00:00:00';

            $empresas = DB::connection('base')->table('tbl_empresas')
                ->where('estado', 'PEND_VERIF')
                ->where('fecha_sistema', '>=', $fechaCorte)
                ->where(function($query) {
                    $query->whereNotNull('url_rut')
                          ->orWhereNotNull('url_camara_comercio');
                })
                ->select(
                    'codigo_empresa',
                    'nit',
                    'nombre',
                    'email',
                    'telefono',
                    'url_rut',
                    'url_camara_comercio',
                    'fecha_sistema',
                    'estado'
                )
                ->orderBy('fecha_sistema', 'desc')
                ->get();

            $empresas = $empresas->map(function ($item) {
                foreach ($item as $key => $value) {
                    if (is_string($value)) {
                        $item->$key = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                    }
                }
                return $item;
            });

            return response()->json(['resultado' => 1, 'data' => $empresas], 200);

        } catch (Throwable $e) {
            Log::error("Error listando empresas: " . $e->getMessage());
            return response()->json([
                'resultado' => 0, 
                'message' => 'Error interno', 
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $codigoEmpresa = $request->input('codigo_empresa');
            $accion = $request->input('nuevo_estado'); 
            
            if (!$codigoEmpresa || !$accion) {
                return response()->json(['resultado' => 0, 'message' => 'Datos incompletos'], 400);
            }

            // 1. Buscar datos actuales
            $empresaActual = DB::connection('base')->table('tbl_empresas')
                ->where('codigo_empresa', $codigoEmpresa)
                ->select('nit', 'email', 'nombre')
                ->first();

            if (!$empresaActual) {
                return response()->json(['resultado' => 0, 'message' => 'Empresa no encontrada.'], 404);
            }

            // 2. Definir estados
            $estadoFinal = 'PEND_VERIF';
            $codigoEstadoFinal = 0;
            $crearUsuario = false;

            if ($accion === 'ACTIVO' || $accion === 'ACTIVA') {
                $estadoFinal = 'ACTIVA'; 
                $codigoEstadoFinal = 1;
                $crearUsuario = true; 
            } elseif ($accion === 'RECHAZADO' || $accion === 'SUSPENDIDA') {
                $estadoFinal = 'SUSPENDIDA'; 
                $codigoEstadoFinal = 0;
            }

            // 3. Actualizar tabla Empresas
            DB::connection('base')->table('tbl_empresas')
                ->where('codigo_empresa', $codigoEmpresa)
                ->update([
                    'estado' => $estadoFinal,
                    'codigo_estado' => $codigoEstadoFinal,
                    'verificada_at' => Carbon::now(),
                ]);

            // 4. Crear Usuario
            $mensajeUsuario = "";
            
            if ($crearUsuario) {
                $usuarioNit = trim($empresaActual->nit);

                $existeUsuario = DB::connection('base')->table('tbl_conf_usuarios')
                    ->where('usuario', $usuarioNit)
                    ->exists();

                if (!$existeUsuario) {
                    try {
                        

                        DB::connection('base')->statement("SET SESSION sql_mode = ''");

                        $nuevoIdUsuario = DB::connection('base')->table('tbl_conf_usuarios')->insertGetId([
                            'codigo_tipo_usuario' => 3, 
                            'codigo_origen' => $codigoEmpresa, 
                            'usuario' => $usuarioNit, 
                            'contrasena' => md5($usuarioNit), 
                            'email' => $empresaActual->email,
                            'fecha_registro' => date('Y-m-d'),
                            
                        
                            'fecha_vencimiento' => DB::raw("'0000-00-00'"), 
                            
                            'codigo_estado' => 1, 
                            'confirmado' => 0, 
                            'requiere_cambio_contrasena' => 1, 
                            'fecha_sistema' => Carbon::now()
                        ]);

                        $mensajeUsuario = "Usuario creado exitosamente (ID: $nuevoIdUsuario).";
                    
                    } catch (\Exception $ex) {
                        Log::error("ERROR SQL USUARIO EMPRESA $codigoEmpresa: " . $ex->getMessage());
                        $mensajeUsuario = "Error creando usuario: " . $ex->getMessage();
                    }
                } else {
                    $mensajeUsuario = "El usuario ya existía.";
                }
            }

            return response()->json([
                'resultado' => 1, 
                'message' => "Empresa $estadoFinal. $mensajeUsuario"
            ], 200);

        } catch (Throwable $e) {
            Log::error("Error validando empresa: " . $e->getMessage());
            return response()->json([
                'resultado' => 0, 
                'message' => 'Error técnico: ' . $e->getMessage()
            ], 500);
        }
    }
}