<?php

declare( strict_types = 1 );

/**
 * Constrúe a configuración común das consultas de actividades.
 *
 * Recupera os datos das actividades mediante JOIN coas táboas
 * categoria e destinatario, substituíndo os seus identificadores
 * polas claves correspondentes.
 *
 * @return array Configuración común para as consultas de actividades.
 */
function busca_actividades(): array {

	$datos = [
        'columnas' => COLUMNAS_ACTIVIDADE,
        'alias' => 'a',
        'join' => [
            [
                'tipo' => 'INNER',
                'principal' => 'id_categoria',
                'secundaria' => 'c.id',
                'taboa-join' => 'categorias',
                'alias' => 'c'
            ],
            [
                'tipo' => 'INNER',
                'principal' => 'id_destinatario',
                'secundaria' => 'd.id',
                'taboa-join' => 'destinatarios',
                'alias' => 'd'
            ]
        ]
    ];

    return $datos;

}

/**
 * Formata os datos dunha actividade para a súa devolución ao cliente.
 *
 * Converte explicitamente os valores aos tipos esperados pola aplicación,
 * evitando diferenzas no formato da resposta JSON cando a base de datos
 * devolve valores numéricos como cadeas de texto.
 *
 * @param array $fila Fila da actividade obtida da base de datos.
 * @return array Datos da actividade cos tipos normalizados.
 */
function formatar_actividade( array $fila ): array {

	return [
		'id' => (int) $fila[ 'id' ],
		'clave_titulo' => (string) $fila[ 'clave_titulo' ],
		'id_autoria' => (int) $fila[ 'id_autoria' ],
		'clave_categoria' => (string) $fila[ 'clave_categoria' ],
		'clave_destinatario' => (string) $fila[ 'clave_destinatario' ],
		'estado' => (int) $fila[ 'estado' ],
		'duracion' => (int) $fila[ 'duracion' ],
		'data_modificado' => (int) $fila[ 'data_modificado' ]
	];

}

/**
 * Recupera as actividades publicadas (estado 2).
 *
 * As consultas recuperan tamén as claves da categoría e do destinatario
 * mediante JOIN coas táboas correspondentes.
 *
 * @return array Lista de actividades publicadas cos seus tipos normalizados.
 */
function coller_actividades_visibles(): array {

    $datos_busca = busca_actividades();
    $datos_busca[ 'onde' ] = [ 'estado' => [ 'operador' => 'IN', 'valores' => [ 2 ] ] ];

    $filas = db()->select( 'actividades', $datos_busca, 'array' ) ?? [];

    return array_values( array_map( 'formatar_actividade', $filas ) );

}