<?php
session_start();
/**
 * en este archivo se atienden todas las peticiones AJAX
 */
$rqst = $_REQUEST;
$op = isset($rqst['op']) ? $rqst['op'] : '';
header("Content-type: application/javascript; charset=utf-8");
header("Cache-Control: max-age=15, must-revalidate");
header('Access-Control-Allow-Origin: *');

include '../classes/DbConection.php';
include '../classes/Util.php';
include '../classes/SessionData.php';

switch ($op) {

  case 'getInformacionByFiltroParaMapaVisitas':
    include '../classes/Colombia.php';
    echo json_encode(Colombia::getInformacionByFiltro($rqst));
    break;

  case 'getInformacionDashboardGraficos':
    include '../classes/Dashboard.php';
    echo json_encode(Dashboard::getInformacionDashboardGraficos($rqst));
    break;


    
  case 'deleteproyecto':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::deleteProyectoVersionNormal($rqst));
    break;
  case 'actuaizarestadoproyecto':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::actualizarEstadoProyecto($rqst));
    break;
  case 'leerproyectoyactualizarestado':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::getAllProyectosSinLeer($rqst));
    break;
  case 'getTotalEjecucionSecretaria':
    include '../classes/Secretarias.php';
    echo json_encode(Secretarias::getTotalEjecucionSecretaria($rqst));
    break;
  case 'getSedesInformacionMapaPae':
    include '../classes/Mapa.php';
    echo json_encode(Mapa::getMapaSedesPAE($rqst));
    break;
  case 'sedeEducativasConProblemas':
    include '../classes/SedesEducativas.php';
    echo json_encode(SedesEducativas::getSedesEducativasConProblemas($rqst));
    break;
  case 'getSedeEducativa':
    include '../classes/SedesEducativas.php';
    echo json_encode(SedesEducativas::getSedeEducativaDatos($rqst));
    break;
  case 'getSedeEducativaByCodMunicipio':
    include '../classes/SedesEducativas.php';
    echo json_encode(SedesEducativas::getSedeEducaticasByCodMunicipio($rqst));
    break;
  case 'getFactoresPorMunicipiosByPilarIdPorColores':
    include '../classes/Colombia.php';
    echo json_encode(Colombia::calcularColorDelDepartamentoByPilarId($rqst));
    break;
  case 'graficasPorFatoresVeredasPorColor':
    include '../classes/Colombia.php';
    echo json_encode(Colombia::calcularColorPorVeredasGeneralByPilarId($rqst));
    break;
  case 'pms_getconf':
    include '../classes/Configuracion.php';
    echo json_encode(Configuracion::getAll($rqst));
    break;
  case 'pms_getconfJS':
    include '../classes/Configuracion.php';
    echo json_encode(Configuracion::getCodigoDepartamentoConfiguracion($rqst));
    break;
  case 'pms_confsave':
    include '../classes/Configuracion.php';
    echo json_encode(Configuracion::save($rqst));
    break;

  //llamado AJAX linea
  case 'getlinea':
    include '../classes/Linea.php';
    echo json_encode(Linea::getAll($rqst));
    break;
  case 'savelinea':
    include '../classes/Linea.php';
    echo json_encode(Linea::save($rqst));
    break;
  case 'gettic':
    include_once '../classes/PcTic.php';
    echo json_encode(PcTic::getAll($rqst));
    break;

  case 'savetic':
    // file_put_contents('debug_log.txt', print_r($rqst, true)); // DEBUG TEMPORAL
    include_once '../classes/PcTic.php';
    echo json_encode(PcTic::save($rqst));
    break;

  //llamado AJAX estrategia
  case 'getestrategia':
    include '../classes/Estrategia.php';
    echo json_encode(Estrategia::getAll($rqst));
    break;
  case 'estrategiasave':
    include '../classes/Estrategia.php';
    echo json_encode(Estrategia::save($rqst));
    break;

      //llamado AJAX reuniones
  case 'spi_reunionget':
    include '../classes/Reuniones.php';
    echo json_encode(Reuniones::getAll($rqst));
    break;
  case 'reunionsave':
    include '../classes/Reuniones.php';
    echo json_encode(Reuniones::save($rqst));
    break;





  //Llamados AJAX Mapa
  case 'getmapainformacionsecretaria':
    include '../classes/Mapa.php';
    echo json_encode(Mapa::getInformacionSecretariaEnMapaGoogle($rqst));
    break;
  case 'getmapafactores':
    include '../classes/Mapa.php';
    echo json_encode(Mapa::getMapaByFactores($rqst));
    break;
  case 'getmapapilaresbymunicipioId':
    include '../classes/Mapa.php';
    echo json_encode(Mapa::getMapaByPilarByMunicipioId($rqst));
    break;
  //Llamados AJAX Plan de Desarrollo
  case 'update_avance':
    include '../classes/PlanDesarrollo.php';
    echo json_encode(PlanDesarrollo::save($rqst));
    break;
  //Llamados AJAX Actualizacion Ingreso de Información
  case 'actualizacioninformacionsave':
    include '../classes/ActualizacionInformacion.php';
    echo json_encode(ActualizacionInformacion::save($rqst));
    break;

  //Llamados AJAX Actualizacion Ingreso de Información
  case 'actualizacionestrategicossave':
    include '../classes/ActualizacionEstrategicos.php';
    echo json_encode(ActualizacionEstrategicos::save($rqst));
    break;


  //Llamados AJAX para guardar el pae
  case 'savepaedan':
    include '../classes/IngresoPae.php';
    echo json_encode(IngresoPae::save($rqst));
    break;






  //Llamados AJAX Ingreso de Información
  case 'ingresoinformacionsave':
    include '../classes/IngresoInformacion.php';
    echo json_encode(IngresoInformacion::save($rqst));
    break;

  //Llamados AJAX Ingreso de InformaciónEstrategios
  case 'ingresoestrategicossave':
    include '../classes/IngresoEstrategicos.php';
    echo json_encode(IngresoEstrategicos::save($rqst));
    break;
  //Llamados AJAX Puntaje
  case 'getPuntaje':
    include '../classes/Configuracion_Puntaje.php';
    echo json_encode(Configuracion_Puntaje::getAll($rqst));
    break;
  case 'configuracionpuntajesave':
    include '../classes/Configuracion_Puntaje.php';
    echo json_encode(Configuracion_Puntaje::save($rqst));
    break;
  //Llamados AJAX Puntaje Secretaria
  case 'getPuntajeSecretaria':
    include '../classes/ConfiguracionPuntajeSecretaria.php';
    echo json_encode(ConfiguracionPuntajeSecretaria::getAll($rqst));
    break;
  case 'configuracionpuntajesecretariasave':
    include '../classes/ConfiguracionPuntajeSecretaria.php';
    echo json_encode(ConfiguracionPuntajeSecretaria::save($rqst));
    break;
  //Llamados AJAX Factores
  case 'factoressave':
    include '../classes/Factores.php';
    echo json_encode(Factores::save($rqst));
    break;
  case 'getFactores':
    include '../classes/Factores.php';
    echo json_encode(Factores::getAll($rqst));
    break;
  case 'getFactoresDelete':
    include '../classes/Factores.php';
    echo json_encode(Factores::delete($rqst));
    break;
  //Llamados AJAX Pilar
  case 'getPilar':
    include '../classes/Pilar.php';
    echo json_encode(Pilar::getAll($rqst));
    break;
  //Llamados AJAX Area
  case 'getArea':
    include '../classes/Area.php';
    echo json_encode(Area::getAll($rqst));
    break;
  case 'savearea':
    include '../classes/Area.php';
    echo json_encode(Area::save($rqst));
    break;

  //Llamados AJAX GestoraSocial
  case 'getTotalDetalladoTipoActividad':
    include '../classes/GestoraSocial.php';
    echo json_encode(GestoraSocial::getTotalDetalladoTipoActividad($rqst));
    break;

  case 'getPoblacionImpactadaPorMunicipio':
    include '../classes/GestoraSocial.php';
    echo json_encode(GestoraSocial::getPoblacionImpactadaPorMunicipio($rqst));
    break;

  //Llamados AJAX Main
  case 'gettotalvisitasporprovincia':
    include '../classes/Main.php';
    echo json_encode(Main::getTotalVisitasPorProvinciasPorAnios($rqst));
    break;
  case 'gettotalvisitaspormesmunicipio':
    include '../classes/Main.php';
    echo json_encode(Main::getTotalVisitasPorMesAMunicipios($rqst));
    break;
  //Grafica promedio secretaria
  case 'getpromediops2025porsecretaria':
    include '../classes/Main.php';
    echo json_encode(Main::getPromedioPs2025PorSecretaria($rqst));
    break;


  //Llamados AJAX Permisos
  case 'pms_usrpermission':
    include '../classes/Permiso.php';
    echo json_encode(Permiso::permisos($rqst));
    break;

  case 'pms_usrsavepermission':
    include '../classes/Permiso.php';
    echo json_encode(Permiso::savePermisos($rqst));
    break;

  case 'pms_usrlogin':
    include '../classes/Usuario.php';
    echo json_encode(Usuario::login($rqst));
    break;
  case 'acttualizarPerfil':
    include '../classes/Usuario.php';
    echo json_encode(Usuario::acttualizarPerfil($rqst));
    break;


  case 'gestionarimagen_save':
    include '../classes/Galeria.php';
    echo json_encode(Gellery::save($rqst, $_FILES));
    break;

  case 'pms_showimage':
    include '../classes/Galeria.php';
    echo json_encode(Gellery::getAll($rqst));
    break;

  case 'pms_deleteimage':
    include '../classes/Galeria.php';
    echo json_encode(Gellery::deleteFile($rqst));
    break;

  //Llamados AJAX Usuario
  case 'pms_usrsave':
    // Util::verify_user_app_access();
    include '../classes/Usuario.php';
    echo json_encode(Usuario::save($rqst));
    break;

  case 'pms_usrget':
    // Util::verify_user_app_access();
    include '../classes/Usuario.php';
    echo json_encode(Usuario::getAll($rqst));
    break;

  case 'pms_usrdelete':
    // Util::verify_user_app_access();
    include '../classes/Usuario.php';
    echo json_encode(Usuario::delete($rqst));
    break;

  case 'pms_usrenable':
    // Util::verify_user_app_access();
    include '../classes/Usuario.php';
    echo json_encode(Usuario::enable($rqst));
    break;

  case 'pms_usravailable':
    // Util::verify_user_app_access();
    include '../classes/Usuario.php';
    echo json_encode(Usuario::available($rqst));
    break;
  // Fin Llamados AJAX Usuario


  // Llamados de Brigadas
  case 'brigadasave':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::save($rqst));
    break;

  case 'getveredasbycolor':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::getVeredasPorColorSeptimaBrigada($rqst));
    break;

  case 'getveredasbycolorbrigada2021':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::getVeredasPorColorSeptimaBrigada2021($rqst));
    break;

  case 'getveredasbycolorbatallon':
    // Util::verify_user_app_access();
    include '../classes/EstadoBatallon.php';
    echo json_encode(EstadoBatallon::getVeredasPorColorBatallon($rqst));
    break;

  case 'getveredasbycolorbatallon2021':
    // Util::verify_user_app_access();
    include '../classes/EstadoBatallon.php';
    echo json_encode(EstadoBatallon::getVeredasPorColorBatallon2021($rqst));
    break;

  case 'getveredasbycolor_depart':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::getVeredasPorColorSeptimaBrigadaDepartamentoId($rqst));
    break;

  case 'getveredasbycolor_depart2021':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::getVeredasPorColorSeptimaBrigadaDepartamentoId2021($rqst));
    break;

  case 'getveredasbycolor_munic':
    include '../classes/Ciudad.php';
    echo json_encode(Ciudad::getVeredasPorColorCiudadId($rqst));
    break;
  case 'getveredasbycolor_munic2021':
    include '../classes/Ciudad.php';
    echo json_encode(Ciudad::getVeredasPorColorCiudadId2021($rqst));
    break;

  case 'brigadaget':
    // Util::verify_user_app_access();
    include '../classes/Brigada.php';
    echo json_encode(Brigada::getAll($rqst));
    break;

  // Llamados de reportes fe en colombia
  case 'reportefesave':

    include '../classes/Reportefe.php';
    // Util::verify_user_app_access();
    echo json_encode(Reportefe::save($rqst, $_FILES));
    break;

  case 'reportefeget':
    // Util::verify_user_app_access();
    include '../classes/Reportefe.php';
    echo json_encode(Reportefe::getAll($rqst));
    break;

  // Llamados de operatividad
  case 'operatividadsave':
    include '../classes/Operatividad.php';
    echo json_encode(Operatividad::save($rqst));
    break;

  case 'operatividadeget':
    // Util::verify_user_app_access();
    include '../classes/Operatividad.php';
    echo json_encode(Operatividad::getAll($rqst));
    break;

  case 'operatividadupdate':
    // Util::verify_user_app_access();
    include '../classes/Operatividad.php';
    echo json_encode(Operatividad::update($rqst));
    break;

  // Llamados casos de inestabilidad social
  case 'socialessave':
    // Util::verify_user_app_access();
    include '../classes/Sociales.php';
    echo json_encode(Sociales::save($rqst));
    break;

  case 'socialget':
    // Util::verify_user_app_access();
    include '../classes/Sociales.php';
    echo json_encode(Sociales::getAll($rqst));
    break;


  // Llamados casos de inestabilidad ECONOMICO
  case 'economicosave':
    // Util::verify_user_app_access();
    include '../classes/Economico.php';
    echo json_encode(Economico::save($rqst));
    break;

  case 'economicoget':
    // Util::verify_user_app_access();
    include '../classes/Economico.php';
    echo json_encode(Economico::getAll($rqst));
    break;

  // Llamados casos de inestabilidad armada
  case 'armadasave':
    // Util::verify_user_app_access();
    include '../classes/Armada.php';
    echo json_encode(Armada::save($rqst));
    break;

  case 'armadaget':
    // Util::verify_user_app_access();
    include '../classes/Armada.php';
    echo json_encode(Armada::getAll($rqst));
    break;

  // Llamados Secretarias
  case 'secretariasave':
    // Util::verify_user_app_access();
    include '../classes/Secretarias.php';
    echo json_encode(Secretarias::save($rqst));
    break;

  case 'secretariaget':
    // Util::verify_user_app_access();
    include '../classes/Secretarias.php';
    echo json_encode(Secretarias::getAll($rqst));
    break;

  // Llamados Secretarias
  case 'ministeriosave':
    // Util::verify_user_app_access();
    include '../classes/Ministerios.php';
    echo json_encode(Ministerios::save($rqst));
    break;

  case 'ministerioget':
    // Util::verify_user_app_access();
    include '../classes/Ministerios.php';
    echo json_encode(Ministerios::getAll($rqst));
    break;

  // Llamados municipios
  case 'ciudadget':
    // Util::verify_user_app_access();
    include '../classes/Ciudad.php';
    echo json_encode(Ciudad::getAll($rqst));
    break;

  // Llamados veredas
  case 'veredaget':
    // Util::verify_user_app_access();
    include '../classes/Vereda.php';
    echo json_encode(Vereda::getAll($rqst));
    break;

  case 'upd_descrip_vereda':
    include '../classes/Vereda.php';
    echo json_encode(Vereda::updateDescripcionVereda($rqst));
    break;

  // Candidatos


  case 'pms_candidatosave':
    include '../classes/Candidatos.php';
    echo json_encode(Candidatos::save($rqst));
    break;

  case 'pms_candidatoget':
    include '../classes/Candidatos.php';
    echo json_encode(Candidatos::getAll($rqst));
    break;

  //PLAN DE DESARROLLO
  case 'pms_desarrollo_get':
    include '../classes/Desarrollo.php';
    echo json_encode(Desarrollo::getAll($rqst));
    break;


  case 'pms_desarrollo_save':
    include '../classes/Desarrollo.php';
    echo json_encode(Desarrollo::save($rqst));
    break;

  case 'pms_desarrollo_filtar_secretaria':
    include '../classes/Desarrollo.php';
    echo json_encode(Desarrollo::setFiltroSecretariaById($rqst));
    break;


  case 'data_map':
    // Util::verify_user_app_access();
    include '../classes/Mapa.php';
    echo json_encode(Mapa::getAll($rqst));
    break;

  // Llamados Factores por veredas
  case 'getfactores':
    // Util::verify_user_app_access();
    include '../classes/Estado.php';
    echo json_encode(Estado::getEstadoFactorArmadoSocialEcon($rqst));
    break;

  // Llamados Factores por municipios
  case 'getfactoresbymunic':
    // Util::verify_user_app_access();
    include '../classes/Estado.php';
    echo json_encode(Estado::getEstadoFactorArmadoSocialEconByMunicipio($rqst));
    break;

  case 'getfactoresbymunicNUEVO':
    include '../classes/Estado.php';
    echo json_encode(Estado::getEstadoFactorArmadoSocialEconByMunicipioNUEVO($rqst));
    // echo json_encode(EstadoMunicipio::getEstadoMunicipio($rqst));
    break;


  case 'getfactoresbymunicVersion2022':
    include '../classes/Ciudad.php';
    include '../classes/Estado.php';
    echo json_encode(Ciudad::getFactoresInestabilidadPorCiudad($rqst));
    break;

  //llamados de proyectos
  case 'hacienda_save':
    include '../classes/Hacienda.php';
    echo json_encode(Hacienda::save($rqst));
    break;


  case 'ingresoproyectos_save':
    include '../classes/Proyectos.php';
    echo json_encode(Proyectos::save($rqst));
    break;


  case 'pms_getproyerctos':
    include '../classes/Proyectos.php';
    echo json_encode(Proyectos::getAll($rqst));
    break;


  case 'ingresoproyectos4_save':
    include '../classes/Proyectos4.php';
    echo json_encode(Proyectos4::save($rqst));
    break;

  case 'pms_getproyerctos4':
    include '../classes/Proyectos4.php';
    echo json_encode(Proyectos4::getAll($rqst));
    break;

  case 'ingresoproyectosmin_save':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::save($rqst));
    break;

  case 'editarInformacionProyecto':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::editarInformacionProyecto($rqst));
    break;

  case 'pms_getproyerctosmin':
    include '../classes/Ministeriospro.php';
    echo json_encode(Ministeriospro::getAll($rqst));
    break;


  // ============== LLAMADOS COMPROMISOS=================
  case 'pms_compromisoget':
    include '../classes/Compromisos.php';
    echo json_encode(Compromisos::getAll($rqst));
    break;

  case 'pms_compromisos':
    include '../classes/Compromisos.php';
    echo json_encode(Compromisos::save($rqst));
    break;

  // Llamados Información
  case 'saveinfo':
    // Util::verify_user_app_access();
    include '../classes/Informacion.php';
    include '../classes/Estado.php';
    echo json_encode(Informacion::save($rqst));
    break;
  // Llamados Actualizar Información
  case 'updateinfo':
    // Util::verify_user_app_access();
    include '../classes/ActualizarInformacion.php';
    echo json_encode(ActualizarInformacion::save($rqst, $_FILES));
    break;

  case 'getresultadosmunicipio':
    include '../classes/Resultados.php';
    echo json_encode(Resultados::getAll($rqst));
    break;

  case 'getresultadosvereda':
    include '../classes/Resultados.php';
    echo json_encode(Resultados::getAllVeredaId($rqst));
    break;

  case 'get_veredas_by_nivel':
    // include '../classes/Resultados.php';
    include '../mapa-veredas/veredas.php';
    break;

  case 'get_munic_x_brigadas':
    include '../classes/EstadoBrigada.php';
    echo json_encode(EstadoBrigada::getMunicipiosXBrigada($rqst));
    break;

  case 'get_munic_x_batallon':
    include '../classes/EstadoBatallon.php';
    echo json_encode(EstadoBatallon::getMunicipiosXBatallon($rqst));
    break;

  case 'get_solo_munic_x_batallon':
    include '../classes/EstadoBatallon.php';
    echo json_encode(EstadoBatallon::getSoloMunicipiosByBatallonById($rqst));
    break;

  case 'get_solo_vereda_x_batallon':
    include '../classes/EstadoBatallon.php';
    echo json_encode(EstadoBatallon::getSoloVeredasByBatallonById($rqst));
    break;

  case 'ingresovotaciones_save':
    include '../classes/Votaciones.php';
    echo json_encode(Votaciones::save($rqst));
    break;
  case 'pms_getvotacion':
    include '../classes/Votaciones.php';
    echo json_encode(Votaciones::getAll($rqst));
    break;
  case 'pms_votacionupdate':
    include '../classes/Votaciones.php';
    echo json_encode(Votaciones::update($rqst));
    break;

  case 'spi_actores_save':
    include '../classes/Actores.php';
    echo json_encode(Actores::save($rqst));
    break;

  case 'spi_actores_get':
    include '../classes/Actores.php';
    echo json_encode(Actores::getAll($rqst));
    break;
  /*     metodo para traer los actores por alcaldia */
  case 'getByAlcaldia':
    include '../classes/Actores.php';
    echo json_encode(Actores::getByAlcaldia($rqst));
    break;

  case 'ingresoactores_save':
    include '../classes/IngresoActores.php';
    echo json_encode(IngresoActores::save($rqst, $_FILES));
    break;

  case 'ingresoactoresreg_save':
    include '../classes/IngresoActoresRegion.php';
    echo json_encode(IngresoActoresRegion::save($rqst, $_FILES));
    break;

  // Llamados actores
  case 'actoresget':
    include '../classes/IngresoActores.php';
    echo json_encode(IngresoActores::getAll($rqst));
    break;


  case 'get_graficos':
    include '../classes/Grafico.php';
    echo json_encode(Grafico::getData($rqst));
    break;

  case 'getGraficoTemaInteres':
    include '../classes/Grafico2022.php';
    //echo json_encode(Grafico2022::getData($rqst));
    break;

  case 'calcularPuntajeDepartamento':
    include '../classes/Puntaje.php';
    include '../classes/Estado.php';
    include '../classes/EstadoDepartamento.php';
    echo json_encode(Puntaje::calcularPuntajeDepartamento($rqst));
    break;

  case 'calcularPuntajeBrigada':
    include '../classes/Puntaje.php';
    include '../classes/EstadoBrigada.php';
    echo json_encode(Puntaje::calcularPuntajeBrigada($rqst));
    break;

  case 'get_veredas_criticas':
    include '../classes/Vereda.php';
    echo json_encode(Vereda::getVeredasCriticasByBatallonIdOrByBrigadaId($rqst));
    break;

  // obtener los registros relacionado a la consulta de actualizacion
  case 'obtener_registros_existentes':
    include '../classes/ActualizacionInformacion.php';
    echo json_encode(ActualizacionInformacion::obtenerRegistros($rqst));
    break;
  // CONSULTA PARA VEREDAS CRITICAS
  case 'getVeredasCriticas':
    include '../classes/Vereda.php';
    echo json_encode(Vereda::veredasCriticasCONSULTA($rqst));
    break;
  case 'getFactoresVereda':
    include '../classes/Vereda.php';
    $response = Vereda::getFactoresPorVereda($_REQUEST['veredaId']);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    break;



  case 'get_veredas_criticas_data_basica':
    include '../classes/Vereda.php';
    echo json_encode(Vereda::getSoloInformacionVeredasCriticasV2($rqst));
    break;

  case 'get_veredas_criticas_seleccion':
    include '../classes/Vereda.php';
    echo json_encode(Vereda::getVeredasSeleccionadasCriticasByBatallonIdOrByBrigadaId($rqst));
    break;

  // Automatizacion
  case 'automatizar_delet_munic':
    include '../classes/Automatizacion.php';
    echo json_encode(Automatizacion::eliminarInfoDeMunicioPorFactores($rqst));
    break;

  case 'automatizar_delet_vereda':
    include '../classes/Automatizacion.php';
    echo json_encode(Automatizacion::eliminarInfoDVeredaPorFactores($rqst));
    break;

  case 'get_veredas_sin_desplazamiento':
    include '../classes/Votaciones.php';
    echo json_encode(Votaciones::getVeredasSinDesplazamiento($rqst));
    break;

  case 'get_veredas_sin_desplazamiento_brigadas':
    include '../classes/Votaciones.php';
    echo json_encode(Votaciones::getVeredasSinDesplazamientoBrigada($rqst));
    break;


  //Llamados Ajax
  case 'saveprensa':
    include '../classes/Prensa.php';
    echo json_encode(Prensa::save($rqst, $_FILES));
    break;

  case 'getprensa':
    include '../classes/Prensa.php';
    echo json_encode(Prensa::getAll($rqst));
    break;
// Validación líderes
case 'pms_lidervalidate':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::validar($rqst));
    break;

  //Llamados AJAX Lideres
  case 'pms_lidersave':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::save($rqst));
    break;

  case 'pms_liderget':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::getAll($rqst));
    break;



  case 'pms_lideravailable':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::available($rqst));
    break;

  case 'pms_liderdelete':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::delete($rqst));
    break;

  case 'pms_liderverificar':
    include '../classes/Lideres.php';
    echo json_encode(Lideres::verificar($rqst));
    break;


// Validación CPS
case 'pms_cpsvalidate':
    include '../classes/Cps.php';
    echo json_encode(Cps::validar($rqst));
    break;

  //Llamados AJAX Cps
  case 'pms_cpssave':
    include '../classes/Cps.php';
    echo json_encode(Cps::save($rqst));
    break;

  case 'pms_cpsget':
    include '../classes/Cps.php';
    echo json_encode(Cps::getAll($rqst));
    break;



  case 'pms_cpsavailable':
    include '../classes/Cps.php';
    echo json_encode(Cps::available($rqst));
    break;

  case 'pms_cpsdelete':
    include '../classes/Cps.php';
    echo json_encode(Cps::delete($rqst));
    break;

  case 'pms_cpsverificar':
    include '../classes/Cps.php';
    echo json_encode(Cps::verificar($rqst));
    break;




  //llamados visitas municipios

  case 'pms_visitamunget':
    include '../classes/Detalle.php';
    echo json_encode(Detalle::getAll($rqst));
    break;

  case 'pms_cuentavisita':
    include '../classes/Cuenta.php';
    echo json_encode(Cuenta::getAll($rqst));
    break;

  case 'pms_cuentaprovincia':
    include '../classes/Cuentapro.php';
    echo json_encode(Cuentapro::getAll($rqst));
    break;


case 'pms_save_visita':
    include '../classes/Visitas.php';        
    echo json_encode(Visitas::save($_POST));  
    break;

case 'pms_update_visita':
    include '../classes/Visitas.php';
    echo json_encode(Visitas::save($_POST)); 
    break;

case 'pms_visitasget':
    include '../classes/Visitas.php';
    echo json_encode(Visitas::getAll($_POST)); 
    break;


  //Llamados AJAX VISITAS MUNICIPIOS
  case 'pms_visitas':
    include '../classes/Visitas.php';
    echo json_encode(Visitas::save($rqst));
    break;

  case 'pms_visitasget':
    include '../classes/Visitas.php';
    echo json_encode(Visitas::getAll($rqst));
    break;


  case 'spi_visitasg_get':
    include '../classes/Visitasg.php';
    echo json_encode(Visitasg::getAll($rqst));
    break;

  case 'getPoblacionImpactadaPorMunicipioAspas':
    include '../classes/GestoraSocialAspas.php';
    echo json_encode(GestoraSocialAspas::getPoblacionImpactadaPorMunicipio($rqst));
    break;

  case 'spi_visitasg_get_aspas':
    include '../classes/VisitasgAspas.php';
    echo json_encode(VisitasgAspas::getAll($rqst));
    break;


  case 'spi_visitas_save':
    include '../classes/Visitasg.php';
    echo json_encode(Visitasg::save($rqst));
    break;

  case 'spi_visitas_save_aspas':
    include '../classes/VisitasgAspas.php';
    echo json_encode(VisitasgAspas::save($rqst));
    break;

  case 'spi_visitasg_save':
    include '../classes/Visitasg.php';
    echo json_encode(Visitasg::save($_POST));
    break;



  case 'spi_acciong_get':
    include '../classes/Acciong.php';
    echo json_encode(Acciong::getAll($rqst));
    break;

  case 'spi_acciong_save':
    include '../classes/Acciong.php';
    echo json_encode(Acciong::save($rqst, $_FILES));
    break;
  case 'spi_acciong_delete':
    include '../classes/Acciong.php';
    echo json_encode(Acciong::delete($rqst));
    break;
  case 'spi_acciong_get':
    include '../classes/Acciong.php';
    echo json_encode(Acciong::getAll($rqst));
    break;
  case 'savefiltros':
    include '../classes/Filtros.php';
    echo json_encode(Filtros::save($rqst));
    break;

  case 'deletefiltros':
    include '../classes/Filtros.php';
    echo json_encode(Filtros::delete($rqst));
    break;

  case 'getPersonasByFiltroId':
    include '../classes/Filtros.php';
    echo json_encode(Filtros::getPersonasByFiltroId($rqst));
    break;

  case 'actualizar_estadoverificado':
    include '../classes/Comentarios.php';
    echo json_encode(Comentarios::actualizarVerificacion($rqst));
    break;

  // Compromisos
  case 'guardarCompromiso':
    include '../classes/CompromisosFactorPilar.php';
    echo json_encode(CompromisosFactorPilar::guardarCompromiso($rqst));
    break;

  case 'getCompromisosFactores':
    include '../classes/CompromisosFactorPilar.php';
    echo json_encode(CompromisosFactorPilar::getCompromisosFactores($rqst));
    break;

  default:
    echo 'OPERACION NO DISPONIBLE';
    break;

  case 'editarInformacion':
    include '../classes/IngresoInformacion.php';
    echo json_encode(IngresoInformacion::save($rqst));
    break;

  case 'deleteingresoinformacion':
    include '../classes/IngresoInformacion.php';
    echo json_encode(IngresoInformacion::delete($rqst));
    break;
      case 'getComunasByMunicipio':
    include '../classes/Comuna.php';
    echo json_encode(Comuna::getByMunicipio($rqst));
    break;

  case 'getBarriosByComuna':
    include '../classes/Barrio.php';
    echo json_encode(Barrio::getByComuna($rqst));
    break;
case 'getInscritosServerSide':
  include '../classes/Inscritos.php';
  echo json_encode(Inscritos::getServerSide($rqst));
  break;
case 'pms_inscritovalidate':
  include '../classes/Inscritos.php';
  echo json_encode(Inscritos::validar($rqst));
  break;
case 'importar_lideres_excel':
    include_once '../classes/Lideres.php';
    $resp = Lideres::importarDesdeExcel($_FILES, $_POST);
    echo json_encode($resp);
    break;
    case 'importar_cps_excel':
    include_once '../classes/Cps.php';
    $resp = Cps::importarDesdeExcel($_FILES, $_POST);
    echo json_encode($resp);
    break;


}