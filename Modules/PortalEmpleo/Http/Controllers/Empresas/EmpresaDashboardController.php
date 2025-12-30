<?php

namespace Modules\PortalEmpleo\Http\Controllers\Empresas;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class EmpresaDashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $codigoEmpresa = $request->query('codigo_empresa');

            if (!$codigoEmpresa) {
                return response()->json(['resultado' => 0, 'message' => 'Código de empresa requerido'], 400);
            }

            // 1. ESTADÍSTICAS (KPIs)
            // Según tu HTML: Activadas, Nuevos, Preseleccionados, Remitidos
            
            // Vacantes Activas (Estado 1 y fecha vigente)
            $vacantesActivas = DB::connection('base')->table('tbl_ofertas_vacantes')
                ->where('codigo_empresa', $codigoEmpresa)
                ->where('codigo_estado', 1) // 1 = Activa
                ->whereDate('fecha_vencimiento', '>=', now())
                ->count();

            // Postulantes Nuevos (Estado 1: Postulado)
            $postulantesNuevos = DB::connection('base')->table('tbl_ofertas_postulaciones as p')
                ->join('tbl_ofertas_vacantes as v', 'p.codigo_vacante', '=', 'v.codigo_vacante')
                ->where('v.codigo_empresa', $codigoEmpresa)
                ->where('p.codigo_estado', 1) // 1 = Postulado
                ->count();

            // Preseleccionados (Estado 2)
            $preseleccionados = DB::connection('base')->table('tbl_ofertas_postulaciones as p')
                ->join('tbl_ofertas_vacantes as v', 'p.codigo_vacante', '=', 'v.codigo_vacante')
                ->where('v.codigo_empresa', $codigoEmpresa)
                ->where('p.codigo_estado', 2) // 2 = Preseleccionado
                ->count();

            // Remitidos (Estado 3 - Listos para entrevista)
            $remitidos = DB::connection('base')->table('tbl_ofertas_postulaciones as p')
                ->join('tbl_ofertas_vacantes as v', 'p.codigo_vacante', '=', 'v.codigo_vacante')
                ->where('v.codigo_empresa', $codigoEmpresa)
                ->where('p.codigo_estado', 3) // 3 = Remitido
                ->count();

            // 2. TABLA DE POSTULANTES RECIENTES (Últimos 10)
            $recientes = DB::connection('base')->table('tbl_ofertas_postulaciones as p')
                ->join('tbl_ofertas_vacantes as v', 'p.codigo_vacante', '=', 'v.codigo_vacante')
                ->join('tbl_egresados as e', 'p.codigo_egresado', '=', 'e.codigo_egresado')
                ->join('tbl_ofertas_estados_postulacion as est', 'p.codigo_estado', '=', 'est.codigo_estado')
                ->where('v.codigo_empresa', $codigoEmpresa)
                ->select(
                    'p.codigo_postulacion',
                    'e.nombres',
                    'e.apellidos',
                    'v.titulo as vacante_titulo',
                    'p.fecha_postulacion',
                    'est.nombre as estado_nombre',
                    'p.codigo_estado'
                )
                ->orderBy('p.fecha_postulacion', 'desc')
                ->limit(10)
                ->get();

            // Limpieza UTF-8
            $recientes = $recientes->map(function ($item) {
                $item->nombres = mb_convert_encoding($item->nombres, 'UTF-8', 'UTF-8');
                $item->apellidos = mb_convert_encoding($item->apellidos, 'UTF-8', 'UTF-8');
                $item->vacante_titulo = mb_convert_encoding($item->vacante_titulo, 'UTF-8', 'UTF-8');
                $item->estado_nombre = mb_convert_encoding($item->estado_nombre, 'UTF-8', 'UTF-8');
                return $item;
            });

            return response()->json([
                'resultado' => 1,
                'data' => [
                    'stats' => [
                        'vacantes_activas' => $vacantesActivas,
                        'postulantes_nuevos' => $postulantesNuevos,
                        'preseleccionados' => $preseleccionados,
                        'remitidos' => $remitidos
                    ],
                    'postulantesRecientes' => $recientes
                ]
            ], 200);

        } catch (Throwable $e) {
            return response()->json([
                'resultado' => 0, 
                'message' => 'Error obteniendo dashboard', 
                'debug_error' => $e->getMessage()
            ], 500);
        }
    }
}