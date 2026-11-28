<?php

declare( strict_types = 1 );

/**
 * POST /actividade/actualizar
 *
 * Devolve a lista de actividades publicadas (estado 2).
 * Establécese un intervalo mínimo de 60 segundos entre solicitudes
 * identificado polo UUID do dispositivo.
 *
 * @return void
 * Respostas: 200, 400, 429
 */
function endpoint_actualizar(): void {

	esixir_metodo( 'POST' );
	$corpo = validar_corpo( coller_corpo(), [ 'uuid' => [ 'tipo' => 'uuid' ] ] );

	if ( !revisar_intentos( 'actualizar', $corpo[ 'uuid' ], 1, MINUTO_EN_SEGUNDOS ) ) {
		responder( 429 );
	}

	responder( 200, [ 'actividades' => coller_actividades_visibles() ] );

}