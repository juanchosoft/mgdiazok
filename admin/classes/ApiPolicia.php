<?php

class ApiPolicia
{
    public function cargaHurto($data)
    {
        try {
            $endpoint = "https://www.datos.gov.co/resource/6sqw-8cg5.json";

            $draw = intval($data['draw'] ?? 1);
            $start = intval($data['start'] ?? 0);
            $length = intval($data['length'] ?? 10);
            $searchValue = trim($data['search']['value'] ?? '');
            $orderColumnIndex = $data['order'][0]['column'] ?? 0;
            $orderDirection = $data['order'][0]['dir'] ?? 'asc';

            $columns = [
                "municipio",
                "codigo_dane",
                "armas_medios",
                "fecha_hecho",
                "genero",
                "grupo_etario",
                "tipo_de_hurto",
                "cantidad"
            ];

            $orderColumn = $columns[$orderColumnIndex] ?? "fecha_hecho";

            $params = [
                "\$select" => implode(',', array_merge(['departamento'], $columns)),
                "\$order" => "$orderColumn $orderDirection",
                "\$limit" => $length,
                "\$offset" => $start,
            ];

            $where = "departamento='PUTUMAYO'";

            // Búsqueda
            if (!empty($searchValue)) {
                $searchValue = strtoupper($searchValue);
                $searchConditions = [];

                foreach (['municipio', 'genero', 'grupo_etario', 'tipo_de_hurto'] as $col) {
                    $searchConditions[] = "upper($col) like '%$searchValue%'";
                }

                $where .= " AND (" . implode(" OR ", $searchConditions) . ")";
            }

            $params["\$where"] = $where;

            $url = $endpoint . '?' . http_build_query($params);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                throw new Exception('cURL error: ' . curl_error($ch));
            }

            curl_close($ch);

            $apiData = json_decode($response, true);

            $recordsFiltered = 2000;
            $recordsTotal = 2000;

            if (count($apiData) < $length) {
                $recordsFiltered = $start + count($apiData);
                $recordsTotal = $recordsFiltered;
            }

            return [
                "draw" => $draw,
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $apiData,
            ];
        } catch (PDOException $e) {
            return [
                "draw" => intval($data['draw'] ?? 1),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => $e->getMessage()
            ];
        }
    }

    public function cargaCategoria($data)
    {
        try {
            $mapaRecursos = [
                'hurtos'           => '6sqw-8cg5.json',
                'amenazas'         => 'meew-mguv.json',
                'desplazamientos'  => 'uqfr-drs5.json',
                'homicidios'       => 'm8fd-ahd9.json',
                'secuestros'       => 'd7zw-hpf4.json',
            ];

            $columnasPorCategoria = [
                'hurtos' => [
                    "municipio",
                    "codigo_dane",
                    "armas_medios",
                    "fecha_hecho",
                    "genero",
                    "grupo_etario",
                    "tipo_de_hurto",
                    "cantidad"
                ],
                'amenazas' => [
                    "municipio",
                    "codigo_dane",
                    "armas_medios",
                    "fecha_hecho",
                    "genero",
                    "grupo_etario",
                    "cantidad"
                ],
                'homicidios' => [
                    "fecha_hecho",
                    "municipio",
                    "zona",
                    "sexo",
                    "cantidad"
                ],
                'desplazamientos' => [
                    "a_o",
                    "mes",
                    "edad",
                    "genero",
                    "zona",
                    "discapacidad"
                ],
                'secuestros' => [
                    "fecha_hecho",
                    "cod_depto",
                    "departamento",
                    "cod_muni",
                    "municipio",
                    "tipo_delito",
                    "cantidad"
                ],

            ];

            $headersPorCategoria = [
                'hurtos' => [
                    'Municipio',
                    'Código Dane',
                    'Armas Medios',
                    'Fecha Hecho',
                    'Género',
                    'Grupo Etario',
                    'Tipo de Hurto',
                    'Cantidad'
                ],
                'amenazas' => [
                    'Municipio',
                    'Código Dane',
                    'Armas Medios',
                    'Fecha Hecho',
                    'Género',
                    'Grupo Etario',
                    'Cantidad'
                ],
                'homicidios' => [
                    "Municipio",
                    "Fecha Hecho",
                    "Zona",
                    "Sexo",
                    "Cantidad"
                ],
                'desplazamientos' => [
                    "Año",
                    "Mes",
                    "Edad",
                    "Género",
                    "Zona",
                    "Discapacidad"
                ],
                'secuestros' => [
                    "Fecha Hecho",
                    "cod_depto",
                    "Departamento",
                    "Cod Municipio",
                    "Municipio",
                    "Tipo Delito",
                    "Cantidad"
                ]
            ];

            $columnasTextoPorCategoria = [
                'hurtos' => [
                    "municipio",
                    "armas_medios",
                    "genero",
                    "grupo_etario",
                    "tipo_de_hurto",
                ],
                'amenazas' => [
                    "municipio",
                    "armas_medios",
                    "genero",
                    "grupo_etario",
                ],
                'homicidios' => [
                    "Municipio",
                    "Fecha Hecho",
                    "Zona",
                    "Sexo",
                ],
                'desplazamientos' => [
                    "Mes",
                    "Género",
                    "Zona",
                    "Discapacidad"
                ],
                'secuestros' => [
                    "fecha_hecho",
                    "cod_depto",
                    "departamento",
                    "municipio",
                    "tipo_delito",
                ],
            ];

            $categoria = $data['categoria'] ?? 'hurtos';
            if (!isset($mapaRecursos[$categoria])) {
                throw new Exception("Categoría inválida: $categoria");
            }

            $endpoint = "https://www.datos.gov.co/resource/" . $mapaRecursos[$categoria];
            $columns = $columnasPorCategoria[$categoria];
            $headers = $headersPorCategoria[$categoria];

            $draw = intval($data['draw'] ?? 1);
            $start = intval($data['start'] ?? 0);
            $length = intval($data['length'] ?? 10);
            $searchValue = trim($data['search']['value'] ?? '');
            $orderColumnIndex = $data['order'][0]['column'] ?? 0;
            $orderDirection = $data['order'][0]['dir'] ?? 'asc';

            $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

            $where = "";
            $currentYear = date('Y');

            switch ($categoria) {
                case 'hurtos':
                case 'amenazas':
                    $where = "departamento='PUTUMAYO'";
                    $where .= " AND substring(fecha_hecho, 7, 4) = '$currentYear'";
                    break;
                case 'secuestros':
                    $where = "cod_depto='68'";
                    break;
                case 'desplazamientos':
                    $where = "cod_municipio like '68%'";
                    break;
                default:
                    $where = "1=1";
            }

            if (!empty($searchValue)) {
                $searchValue = strtoupper($searchValue);
                $searchConditions = [];

                $columnasTexto = $columnasTextoPorCategoria[$categoria] ?? [];

                foreach ($columnasTexto as $col) {
                    $searchConditions[] = "upper($col) like '%$searchValue%'";
                }

                if (!empty($searchConditions)) {
                    $where .= " AND (" . implode(" OR ", $searchConditions) . ")";
                }
            }

            $params = [
                "\$select" => implode(',', array_merge(['departamento'], $columns)),
                "\$order"  => "$orderColumn $orderDirection",
                "\$limit"  => $length,
                "\$offset" => $start,
                "\$where"  => $where,
            ];
            $url = $endpoint . '?' . http_build_query($params);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            if ($response === false) {
                throw new Exception('Error obteniendo datos');
            }

            $apiData = json_decode($response, true);
            if (!is_array($apiData)) {
                throw new Exception('Respuesta no válida de la API');
            }

            // 3. Petición para el count
            $totalCount = 2000;
            if ($start === 0) {
                $countParams = [
                    "\$select" => "count(*)",
                    "\$where" => $where,
                ];
                $urlCount = $endpoint . '?' . http_build_query($countParams);

                $chCount = curl_init($urlCount);
                curl_setopt($chCount, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($chCount, CURLOPT_SSL_VERIFYPEER, false);
                $countResponse = curl_exec($chCount);
                curl_close($chCount);

                $countData = json_decode($countResponse, true);
                $totalCount = isset($countData[0]['count']) ? intval($countData[0]['count']) : count($apiData);
            }

            return [
                "draw" => $draw,
                "recordsTotal" => $totalCount,
                "recordsFiltered" => $totalCount,
                "data" => $apiData,
                "columns" => $columns,
                "headers" => $headers,
            ];
        } catch (Exception $e) {
            return [
                "draw" => intval($data['draw'] ?? 1),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => $e->getMessage()
            ];
        }
    }

    public function cargaCategoriaGrafico($data)
    {
        try {
            $mapaRecursos = [
                'hurtos'           => '6sqw-8cg5.json',
                'amenazas'         => 'meew-mguv.json',
                'desplazamientos'  => 'uqfr-drs5.json',
                'homicidios'       => 'm8fd-ahd9.json',
                'secuestros'       => 'd7zw-hpf4.json',
            ];

            $columnasPorCategoria = [
                'hurtos' => [
                    "municipio",
                    "codigo_dane",
                    "armas_medios",
                    "fecha_hecho",
                    "genero",
                    "grupo_etario",
                    "tipo_de_hurto",
                    "cantidad"
                ],
                'amenazas' => [
                    "municipio",
                    "codigo_dane",
                    "armas_medios",
                    "fecha_hecho",
                    "genero",
                    "grupo_etario",
                    "cantidad"
                ],
                'homicidios' => [
                    "fecha_hecho",
                    "municipio",
                    "zona",
                    "sexo",
                    "cantidad"
                ],
                'desplazamientos' => [
                    "a_o",
                    "mes",
                    "edad",
                    "genero",
                    "zona",
                    "discapacidad"
                ],
                'secuestros' => [
                    "fecha_hecho",
                    "cod_depto",
                    "departamento",
                    "cod_muni",
                    "municipio",
                    "tipo_delito",
                    "cantidad"
                ],

            ];

            $headersPorCategoria = [
                'hurtos' => [
                    'Municipio',
                    'Código Dane',
                    'Armas Medios',
                    'Fecha Hecho',
                    'Género',
                    'Grupo Etario',
                    'Tipo de Hurto',
                    'Cantidad'
                ],
                'amenazas' => [
                    'Municipio',
                    'Código Dane',
                    'Armas Medios',
                    'Fecha Hecho',
                    'Género',
                    'Grupo Etario',
                    'Cantidad'
                ],
                'homicidios' => [
                    "Municipio",
                    "Fecha Hecho",
                    "Zona",
                    "Sexo",
                    "Cantidad"
                ],
                'desplazamientos' => [
                    "Año",
                    "Mes",
                    "Edad",
                    "Género",
                    "Zona",
                    "Discapacidad"
                ],
                'secuestros' => [
                    "Fecha Hecho",
                    "cod_depto",
                    "Departamento",
                    "Cod Municipio",
                    "Municipio",
                    "Tipo Delito",
                    "Cantidad"
                ]
            ];

            $columnasTextoPorCategoria = [
                'hurtos' => [
                    "municipio",
                    "armas_medios",
                    "genero",
                    "grupo_etario",
                    "tipo_de_hurto",
                ],
                'amenazas' => [
                    "municipio",
                    "armas_medios",
                    "genero",
                    "grupo_etario",
                ],
                'homicidios' => [
                    "Municipio",
                    "Fecha Hecho",
                    "Zona",
                    "Sexo",
                ],
                'desplazamientos' => [
                    "Mes",
                    "Género",
                    "Zona",
                    "Discapacidad"
                ],
                'secuestros' => [
                    "fecha_hecho",
                    "cod_depto",
                    "departamento",
                    "municipio",
                    "tipo_delito",
                ],
            ];

            $categoria = $data['categoria'] ?? 'hurtos';
            if (!isset($mapaRecursos[$categoria])) {
                throw new Exception("Categoría inválida: $categoria");
            }

            $endpoint = "https://www.datos.gov.co/resource/" . $mapaRecursos[$categoria];
            $columns = $columnasPorCategoria[$categoria];
            $headers = $headersPorCategoria[$categoria];

            $searchValue = trim($data['search']['value'] ?? '');
            $orderColumnIndex = $data['order'][0]['column'] ?? 0;
            $orderDirection = $data['order'][0]['dir'] ?? 'asc';
            $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

            $where = "";
            $currentYear = date('Y');

            switch ($categoria) {
                case 'hurtos':
                case 'amenazas':
                    $where = "departamento='PUTUMAYO' AND substring(fecha_hecho, 7, 4) = '$currentYear'";
                    break;
                case 'secuestros':
                    $where = "cod_depto='68' AND substring(fecha_hecho, 7, 4) = '$currentYear'";
                    break;
                case 'desplazamientos':
                    $where = "cod_municipio like '68%' AND a_o = '$currentYear'";
                    break;
                default:
                    $where = "1=1";
            }

            if (!empty($searchValue)) {
                $searchValue = strtoupper($searchValue);
                $searchConditions = [];

                $columnasTexto = $columnasTextoPorCategoria[$categoria] ?? [];
                foreach ($columnasTexto as $col) {
                    $searchConditions[] = "upper($col) like '%$searchValue%'";
                }

                if (!empty($searchConditions)) {
                    $where .= " AND (" . implode(" OR ", $searchConditions) . ")";
                }
            }

            // Sin paginación: omitimos limit y offset
            $params = [
                "\$select" => implode(',', array_merge(['departamento'], $columns)),
                "\$order"  => "$orderColumn $orderDirection",
                "\$where"  => $where,
            ];

            $url = $endpoint . '?' . http_build_query($params);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);

            if ($response === false) {
                throw new Exception('Error obteniendo datos');
            }

            $apiData = json_decode($response, true);
            if (!is_array($apiData)) {
                throw new Exception('Respuesta no válida de la API');
            }

            return [
                "draw" => 1,
                "recordsTotal" => count($apiData),
                "recordsFiltered" => count($apiData),
                "data" => $apiData,
                "columns" => $columns,
                "headers" => $headers,
            ];
        } catch (Exception $e) {
            return [
                "draw" => 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => $e->getMessage()
            ];
        }
    }
    public function cargaTest($data)
    {
        try {
            $endpoint = "https://www.datos.gov.co/resource/6sqw-8cg5.json";
            $appToken = "4gsh35cxo4lqlcu0bw2w6xdnq";

            $draw = intval($data['draw'] ?? 1);
            $start = intval($data['start'] ?? 0);
            $length = intval($data['length'] ?? 10);
            $searchValue = trim($data['search']['value'] ?? '');
            $orderColumnIndex = $data['order'][0]['column'] ?? 0;
            $orderDirection = $data['order'][0]['dir'] ?? 'asc';

            $columns = [
                "municipio",
                "codigo_dane",
                "armas_medios",
                "fecha_hecho",
                "genero",
                "grupo_etario",
                "tipo_de_hurto",
                "cantidad"
            ];

            $orderColumn = $columns[$orderColumnIndex] ?? "fecha_hecho";

            $params = [
                "\$select" => implode(',', array_merge(['departamento'], $columns)),
                "\$order"  => "$orderColumn $orderDirection",
                "\$limit"  => $length,
                "\$offset" => $start,
            ];

            $where = "departamento='PUTUMAYO'";

            if (!empty($searchValue)) {
                $searchValue = strtoupper($searchValue);
                $searchConditions = [];

                foreach (['municipio', 'genero', 'grupo_etario', 'tipo_de_hurto'] as $col) {
                    $searchConditions[] = "upper($col) like '%$searchValue%'";
                }

                $where
                 .= " AND (" . implode(" OR ", $searchConditions) . ")";
            }

            $params["\$where"] = $where;

            // Construir URL con parámetros
            $url = $endpoint . '?' . http_build_query($params);

            // Configurar headers para el token
            $headers = [
                "X-App-Token: $appToken",
                "Accept: application/json"
            ];

            // Ejecutar cURL
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                throw new Exception('cURL error: ' . curl_error($ch));
            }

            curl_close($ch);

            $apiData = json_decode($response, true);

            // Estimar resultados totales para que DataTables permita paginar
            $recordsFiltered = 2000;
            $recordsTotal = 2000;

            if (count($apiData) < $length) {
                $recordsFiltered = $start + count($apiData);
                $recordsTotal = $recordsFiltered;
            }

            return [
                "draw" => $draw,
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $apiData,
            ];
        } catch (Exception $e) {
            return [
                "draw" => intval($data['draw'] ?? 1),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => [],
                "error" => $e->getMessage()
            ];
        }
    }
}
