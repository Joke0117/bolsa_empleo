<?php

namespace Modules\PortalEmpleo\Http\Controllers\Empresas;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Throwable;
use Modules\PortalEmpleo\Http\Requests\Empresas\RegistrarEmpresaRequest;

class EmpresaRegistroController extends Controller
{
    public function store(RegistrarEmpresaRequest $request)
    {
        config(['app.debug' => true]);

        try {
            $datosValidados = $request->validated();
            
            $nitInput = $request->nit;
            $soloNumeros = preg_replace('/[^0-9]/', '', $nitInput);
            
            if (strlen($soloNumeros) < 5) {
                return response()->json(['resultado' => 0, 'message' => "El NIT ingresado es demasiado corto."], 422);
            }

            $nitBase = substr($soloNumeros, 0, -1); 
            $digitoUsuario = substr($soloNumeros, -1);
            $digitoReal = $this->calcularDigitoVerificacion($nitBase);

            if ((int)$digitoUsuario !== (int)$digitoReal) {
                return response()->json([
                    'resultado' => 0,
                    'message' => "NIT INVÁLIDO. El dígito de verificación no coincide. Para el número $nitBase, el dígito debe ser $digitoReal."
                ], 422);
            }           
            
            $apiToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJjbGllbnRJZCI6IjY5NGVmOTRmZGY1ZWVhMTE0MWQ3YjJiYSIsIkpXVFBocmFzZSI6IjY5NGVmOTE4YTNlZGQ3NWNmMGY5MmI0MiIsImV4cGlyZXNBdCI6MTc2OTQ2MjA1NywiaWF0IjoxNzY2NzgzNjU3fQ.4ZSyECmW9JeBFMm0jiDBQplb9ewQuIaLvcGIqmed0B4'; 

            $puedeRegistrar = false; 
            $mensajeErrorApi = "No se pudo verificar la existencia de la empresa.";

            if (empty($apiToken)) {
                return response()->json(['resultado' => 0, 'message' => "Falta Token Verifik."], 500);
            }

            try {
                $urlVerifik = 'https://api.verifik.co/v3/co/rues-complete';
                
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiToken,
                    'Accept'        => 'application/json'
                ])->timeout(10)->get($urlVerifik, [
                    'documentNumber' => $nitBase,
                    'documentType'   => 'NIT',
                    'category'       => 'RM' 
                ]);

                if ($response->successful()) {
                    $jsonResponse = $response->json();
                    $data = $jsonResponse['data'] ?? $jsonResponse;
                    $infoEmpresa = null;

                    if (isset($data['commercialRegistry'])) {
                        $infoEmpresa = $data['commercialRegistry'];
                    } elseif (is_array($data) && isset($data[0])) {
                        $infoEmpresa = $data[0]; 
                    } else {
                        $infoEmpresa = $data;
                    }

                    $existeNombre = isset($infoEmpresa['businessName']) || 
                                    isset($infoEmpresa['razonSocial']) || 
                                    isset($infoEmpresa['name']);

                    if (empty($infoEmpresa) || !$existeNombre) {
                        $mensajeErrorApi = "VERIFICACIÓN FALLIDA: El NIT $nitBase no retornó datos válidos del RUES.";
                        $puedeRegistrar = false;
                        Log::warning("Verifik Data Incompleta: " . json_encode($data));
                    } else {
                        $puedeRegistrar = true;
                        Log::info("VERIFIK OK: " . json_encode($infoEmpresa));
                    }

                } else {
                    if ($response->status() === 404) {
                        $mensajeErrorApi = "El NIT no fue encontrado en la base de datos oficial (RUES).";
                    } else {
                        $mensajeErrorApi = "Error API Verifik Status: " . $response->status();
                    }
                    $puedeRegistrar = false;
                }

            } catch (\Exception $e) {
                Log::error("Excepción Verifik: " . $e->getMessage());
                $mensajeErrorApi = "Error técnico API: " . $e->getMessage();
                $puedeRegistrar = false;
            }

            if (!$puedeRegistrar) {
                return response()->json([
                    'resultado' => 0,
                    'message' => $mensajeErrorApi
                ], 422);
            }
            
            $rutaRut = ''; 
            $rutaCamara = ''; 

            if ($request->hasFile('rut')) {
                $rutaRut = $request->file('rut')->store('documentos/empresas', 'public');
            }

            if ($request->hasFile('camara_comercio')) {
                $rutaCamara = $request->file('camara_comercio')->store('documentos/empresas', 'public');
            }

            unset($datosValidados['representante_legal']);
            unset($datosValidados['codigo_tipo_documento']);
            unset($datosValidados['codigo_municipio']);
            unset($datosValidados['rut']); 
            unset($datosValidados['camara_comercio']);
            unset($datosValidados['password']); 

            $datosParaGuardar = $datosValidados;

            if ($request->filled('codigo_municipio')) {
                $datosParaGuardar['codigo_ciudad'] = $request->input('codigo_municipio');
            }

            $datosParaGuardar['url_rut'] = $rutaRut;
            $datosParaGuardar['url_camara_comercio'] = $rutaCamara;
            $datosParaGuardar['pagina_web'] = $datosParaGuardar['pagina_web'] ?? '';
            $datosParaGuardar['codigo_barrio'] = $datosParaGuardar['codigo_barrio'] ?? 0;
            $datosParaGuardar['telefono'] = $datosParaGuardar['telefono'] ?? '';
            
            $direccionLimpia = $datosParaGuardar['direccion'] ?? '';
            $datosParaGuardar['direccion'] = substr($direccionLimpia, 0, 45);

            $datosParaGuardar['restriccion_mensajeria_web'] = 0;
            $datosParaGuardar['live_meeting'] = '';
            $datosParaGuardar['skype'] = '';
            $datosParaGuardar['codigo_organizacion_juridica'] = 0;
            $datosParaGuardar['codigo_jornada'] = 0;
            $datosParaGuardar['objeto_social'] = 'REGISTRO WEB';
            $datosParaGuardar['numero_empleados'] = 0;
            $datosParaGuardar['nivel_empresa'] = '0';
            $datosParaGuardar['inspeccion_ocular'] = 0;
            $datosParaGuardar['codigo_cobertura'] = 0;
            $datosParaGuardar['protocolo_bioseguridad'] = 0;
            $datosParaGuardar['convenio_solo_programas_seleccion'] = 0;
            $datosParaGuardar['latitud'] = 0.0;
            $datosParaGuardar['longitud'] = 0.0;
            
            if (!isset($datosParaGuardar['usuario_sistema'])) {
                 $datosParaGuardar['usuario_sistema'] = $request->input('usuario_sistema', 1);
            }
            $datosParaGuardar['fecha_sistema'] = Carbon::now();
            $datosParaGuardar['codigo_estado'] = 0; 
            $datosParaGuardar['estado'] = 'PEND_VERIF';

            $columnasRealesPermitidas = [
                'nit', 'nombre', 'direccion', 'telefono', 'codigo_ciudad', 'pagina_web',
                'email', 
                'codigo_sector_produccion', 'codigo_barrio',
                'restriccion_mensajeria_web', 'live_meeting', 'skype',
                'codigo_organizacion_juridica', 'codigo_jornada', 'objeto_social',
                'numero_empleados', 'nivel_empresa', 'inspeccion_ocular', 'codigo_cobertura',
                'protocolo_bioseguridad', 'convenio_solo_programas_seleccion',
                'latitud', 'longitud',
                'usuario_sistema', 'fecha_sistema', 'codigo_estado', 'estado',
                'url_rut', 'url_camara_comercio'
            ];
            
            $datosParaGuardar = array_intersect_key($datosParaGuardar, array_flip($columnasRealesPermitidas));

            $codigoEmpresaNueva = DB::connection('base')->table('tbl_empresas')->insertGetId($datosParaGuardar);

            $empresaNueva = DB::connection('base')->table('tbl_empresas')
                                    ->where('codigo_empresa', $codigoEmpresaNueva)
                                    ->first();

            return response()->json([
                'resultado' => 1,
                'message' => 'Registro exitoso. Empresa verificada en RUES.',
                'data' => $empresaNueva
            ], 201);

        } catch (Throwable $e) {
            Log::error("Error Registro Empresa: " . $e->getMessage());
            return response()->json([
                'resultado' => 0,
                'message' => 'Error técnico al registrar: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calcularDigitoVerificacion($nit)
    {
        $nit = (string) $nit;
        $nit = trim($nit);
        $primos = [3, 7, 13, 17, 19, 23, 29, 37, 41, 43, 47, 53, 59, 67, 71];
        $nitReverso = strrev($nit);
        $chequeo = 0;
        $longitud = strlen($nitReverso);
        for ($i = 0; $i < $longitud; $i++) {
            if (isset($primos[$i])) {
                $digito = (int)$nitReverso[$i];
                $factor = $primos[$i];
                $chequeo += ($digito * $factor);
            }
        }
        $residuo = $chequeo % 11;
        return ($residuo > 1) ? 11 - $residuo : $residuo;
    }
}