<?php

class MapaConfig
{
  private const MAPAS_DEPARTAMENTOS = [
    68 => 'admin/mapa-santander/mapa_lideres.php',
    05 => 'admin/mapa_antioquia/mapa_lideres.php',
    86 => 'admin/mapa_putumayo/mapa_lideres.php',
  ];

  /**
   * Obtiene la ruta del mapa según el código del departamento
   *
   * @param int|null $codigoDepartamento
   * @return string Ruta del archivo del mapa
   * @throws InvalidArgumentException Si el departamento no es válido
   */
  public static function obtenerRutaMapa(?int $codigoDepartamento = null): string
  {
    $codigo = $codigoDepartamento ?? Util::getDepartamentoPrincipal();

    if (empty($codigo)) {
      throw new InvalidArgumentException('Código de departamento no válido');
    }

    return self::MAPAS_DEPARTAMENTOS[$codigo] ?? self::MAPAS_DEPARTAMENTOS[Util::getDepartamentoPrincipal()];
  }

  /**
   * Verifica si existe un mapa para el departamento dado
   */
  public static function existeMapa(int $codigoDepartamento): bool
  {
    return isset(self::MAPAS_DEPARTAMENTOS[$codigoDepartamento]);
  }
}
