<?php
// SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
// SPDX-License-Identifier: GPL-3.0-or-later

/**
 * Desinstalación de MT Well-Known.
 *
 * Solo borra los datos si en Ajustes › MT Well-Known › Desinstalación
 * está marcada la casilla «Al eliminar el plugin, borrar todos sus datos».
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$mt_wk_opciones = get_option( 'mt_well_known', array() );
if ( ! is_array( $mt_wk_opciones ) || empty( $mt_wk_opciones['borrar_datos'] ) ) {
	return;
}

delete_option( 'mt_well_known' );
delete_option( 'mt_well_known_cabeceras' );
