<?php
/**
 * Plugin Name:       MT Well-Known
 * Plugin URI:        https://github.com/MasterTutoriales/mt-plugins
 * Description:       Sirve los archivos «well-known» y .txt del sitio desde WordPress: security.txt, humans.txt, carbon.txt, robots.txt, llms.txt, ads.txt, gpc.json, tdmrep.json, traffic-advice, verificaciones de Bluesky, Nostr y Discord, archivos de apps y archivos propios. Todo desactivado de serie: activa solo lo que necesites.
 * Version:           1.1.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Angel I. Matos Rivas
 * Author URI:        https://mastertutoriales.com/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Update URI:        false
 * Text Domain:       mt-well-known
 *
 * @package MT_Well_Known
 *
 * SPDX-FileCopyrightText: 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 * SPDX-License-Identifier: GPL-3.0-or-later
 *
 * MT Well-Known - Archivos well-known y .txt para WordPress, de MasterTutoriales
 * Copyright (C) 2026 Angel I. Matos Rivas <https://mastertutoriales.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MT_WK_VERSION  = '1.1.1';
const MT_WK_OPCION   = 'mt_well_known';            // Ajustes y contenidos (no se carga en cada página).
const MT_WK_CAB      = 'mt_well_known_cabeceras';  // Datos mínimos para las cabeceras de todas las páginas.
const MT_WK_MAX      = 102400;                     // Tamaño máximo de cada archivo: 100 KB.
const MT_WK_PROPIOS  = 30;                         // Número máximo de archivos propios.
const MT_WK_MARCADOR = 'EJEMPLO';                  // Las plantillas lo contienen: no se publica hasta editarlas.

/* -------------------------------------------------------------------------
 * Catálogo de archivos.
 * ---------------------------------------------------------------------- */

/** Grupos de la pantalla de ajustes, en orden. */
function mt_wk_grupos() {
	return array(
		'seguridad'   => 'Seguridad',
		'buscadores'  => 'Buscadores e IA',
		'privacidad'  => 'Privacidad',
		'identidad'   => 'Identidad y verificaciones',
		'apps'        => 'Apps y pagos',
		'publicidad'  => 'Publicidad',
		'info'        => 'Información del sitio',
		'rendimiento' => 'Rendimiento',
	);
}

/**
 * Archivos que el plugin sabe servir.
 *
 * Ruta: dirección principal. alias: direcciones que redirigen (301) o sirven lo mismo.
 * formato: tipo de validación. tipo: Content-Type de la respuesta.
 */
function mt_wk_catalogo() {
	$texto = 'text/plain; charset=utf-8';
	$json  = 'application/json; charset=utf-8';
	return array(
		'security'        => array(
			'grupo'   => 'seguridad',
			'nombre'  => 'security.txt',
			'ruta'    => '/.well-known/security.txt',
			'alias'   => array( '/security.txt' => 301 ),
			'tipo'    => $texto,
			'formato' => 'security',
			'desc'    => 'Dónde y cómo avisar de un problema de seguridad (RFC 9116). Contact y Expires son obligatorios; Expires debe estar en el futuro, mejor a menos de un año. Puedes pegar una versión firmada con PGP.',
			'spec'    => 'https://www.rfc-editor.org/rfc/rfc9116',
		),
		'change-password' => array(
			'grupo'   => 'seguridad',
			'nombre'  => 'change-password',
			'ruta'    => '/.well-known/change-password',
			'tipo'    => '',
			'formato' => 'redireccion',
			'desc'    => 'Los gestores de contraseñas lo usan para llevar al usuario a la página donde cambiar su contraseña. Escribe solo la dirección de destino; vacío = perfil de WordPress.',
			'spec'    => 'https://w3c.github.io/webappsec-change-password-url/',
		),
		'robots'          => array(
			'grupo'   => 'buscadores',
			'nombre'  => 'robots.txt',
			'ruta'    => '/robots.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Reglas para los rastreadores (RFC 9309). Admite la línea Content-Signal (search, ai-input, ai-train) de la Content Signals Policy. Si un plugin SEO ya gestiona el robots.txt, este se desactiva solo.',
			'spec'    => 'https://www.rfc-editor.org/rfc/rfc9309',
		),
		'llms'            => array(
			'grupo'   => 'buscadores',
			'nombre'  => 'llms.txt',
			'ruta'    => '/llms.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Resumen del sitio en Markdown para asistentes de IA.',
			'spec'    => 'https://llmstxt.org/',
		),
		'ai'              => array(
			'grupo'   => 'buscadores',
			'nombre'  => 'ai.txt',
			'ruta'    => '/ai.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Preferencias sobre el uso del contenido para entrenar IA (formato de Spawning, con sintaxis tipo robots.txt).',
			'spec'    => 'https://site.spawning.ai/spawning-ai-txt',
		),
		'tdmrep'          => array(
			'grupo'   => 'buscadores',
			'nombre'  => 'tdmrep.json',
			'ruta'    => '/.well-known/tdmrep.json',
			'tipo'    => $json,
			'formato' => 'tdmrep',
			'desc'    => 'Reserva de derechos de minería de textos y datos (art. 4 de la Directiva UE 2019/790), protocolo TDMRep del W3C. "tdm-reservation": 1 = derechos reservados. Opcional: enviar también la cabecera HTTP tdm-reservation en todas las páginas.',
			'spec'    => 'https://www.w3.org/community/reports/tdmrep/CG-FINAL-tdmrep-20240510/',
		),
		'gpc'             => array(
			'grupo'   => 'privacidad',
			'nombre'  => 'gpc.json',
			'ruta'    => '/.well-known/gpc.json',
			'tipo'    => $json,
			'formato' => 'gpc',
			'desc'    => 'Declara que el sitio respeta la señal Global Privacy Control. Publícalo solo si tu sitio y tu CMP respetan de verdad esa señal.',
			'spec'    => 'https://privacycg.github.io/gpc-spec/',
		),
		'atproto-did'     => array(
			'grupo'   => 'identidad',
			'nombre'  => 'atproto-did',
			'ruta'    => '/.well-known/atproto-did',
			'tipo'    => $texto,
			'cors'    => true,
			'formato' => 'did',
			'desc'    => 'Usa el dominio como nombre de usuario en Bluesky (AT Protocol). Escribe solo tu DID, por ejemplo did:plc:…',
			'spec'    => 'https://atproto.com/specs/handle',
		),
		'nostr'           => array(
			'grupo'   => 'identidad',
			'nombre'  => 'nostr.json',
			'ruta'    => '/.well-known/nostr.json',
			'tipo'    => $json,
			'cors'    => true,
			'formato' => 'nostr',
			'desc'    => 'Verificación NIP-05 de Nostr: nombres y claves públicas en hexadecimal (64 caracteres).',
			'spec'    => 'https://github.com/nostr-protocol/nips/blob/master/05.md',
		),
		'discord'         => array(
			'grupo'   => 'identidad',
			'nombre'  => 'discord',
			'ruta'    => '/.well-known/discord',
			'tipo'    => $texto,
			'formato' => 'discord',
			'desc'    => 'Conexión del dominio con una cuenta de Discord. Pega la línea dh=… que te da Discord.',
			'spec'    => 'https://support.discord.com/hc/en-us/articles/8164848498839',
		),
		'did'             => array(
			'grupo'   => 'identidad',
			'nombre'  => 'did.json',
			'ruta'    => '/.well-known/did.json',
			'tipo'    => $json,
			'cors'    => true,
			'formato' => 'json',
			'desc'    => 'Documento de identidad descentralizada did:web del dominio.',
			'spec'    => 'https://w3c-ccg.github.io/did-method-web/',
		),
		'pgp'             => array(
			'grupo'   => 'identidad',
			'nombre'  => 'pgp-key.txt',
			'ruta'    => '/pgp-key.txt',
			'tipo'    => $texto,
			'formato' => 'pgp',
			'desc'    => 'Clave PGP pública (bloque ASCII completo). Puedes enlazarla desde el campo Encryption de security.txt. Nunca pegues una clave privada: el plugin la rechaza.',
			'spec'    => 'https://www.rfc-editor.org/rfc/rfc9580',
		),
		'assetlinks'      => array(
			'grupo'   => 'apps',
			'nombre'  => 'assetlinks.json',
			'ruta'    => '/.well-known/assetlinks.json',
			'tipo'    => $json,
			'formato' => 'json',
			'desc'    => 'Android App Links: une el sitio con tu app de Android.',
			'spec'    => 'https://developer.android.com/training/app-links/verify-android-applinks',
		),
		'aasa'            => array(
			'grupo'   => 'apps',
			'nombre'  => 'apple-app-site-association',
			'ruta'    => '/.well-known/apple-app-site-association',
			'tipo'    => 'application/json',
			'formato' => 'json',
			'desc'    => 'Universal Links de iOS: une el sitio con tu app de Apple.',
			'spec'    => 'https://developer.apple.com/documentation/xcode/supporting-associated-domains',
		),
		'apple-pay'       => array(
			'grupo'   => 'apps',
			'nombre'  => 'apple-developer-merchantid-domain-association',
			'ruta'    => '/.well-known/apple-developer-merchantid-domain-association',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Verificación del dominio para Apple Pay. Pega el contenido exacto del archivo que te da Apple o tu pasarela de pago.',
			'spec'    => 'https://developer.apple.com/documentation/apple_pay_on_the_web/configuring_your_environment',
		),
		'ads'             => array(
			'grupo'   => 'publicidad',
			'nombre'  => 'ads.txt',
			'ruta'    => '/ads.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Vendedores autorizados de tu publicidad (IAB Tech Lab). Si otro plugin ya sirve ads.txt, este se desactiva solo.',
			'spec'    => 'https://iabtechlab.com/ads-txt/',
		),
		'app-ads'         => array(
			'grupo'   => 'publicidad',
			'nombre'  => 'app-ads.txt',
			'ruta'    => '/app-ads.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Como ads.txt, pero para la publicidad de tus apps.',
			'spec'    => 'https://iabtechlab.com/ads-txt/',
		),
		'sellers'         => array(
			'grupo'   => 'publicidad',
			'nombre'  => 'sellers.json',
			'ruta'    => '/sellers.json',
			'tipo'    => $json,
			'formato' => 'json',
			'desc'    => 'Solo para redes y plataformas publicitarias que venden inventario (IAB Tech Lab). Un sitio que solo muestra anuncios no lo necesita.',
			'spec'    => 'https://iabtechlab.com/sellers-json/',
		),
		'pubvendors'      => array(
			'grupo'   => 'publicidad',
			'nombre'  => 'pubvendors.json',
			'ruta'    => '/.well-known/pubvendors.json',
			'tipo'    => $json,
			'formato' => 'json',
			'desc'    => 'Lista de proveedores publicitarios del editor (IAB).',
			'spec'    => 'https://github.com/InteractiveAdvertisingBureau/GDPR-Transparency-and-Consent-Framework',
		),
		'humans'          => array(
			'grupo'   => 'info',
			'nombre'  => 'humans.txt',
			'ruta'    => '/humans.txt',
			'tipo'    => $texto,
			'formato' => 'texto',
			'desc'    => 'Quién hace el sitio y con qué herramientas. Al activarlo, el plugin añade <link rel="author"> en la cabecera de las páginas.',
			'spec'    => 'https://humanstxt.org/',
		),
		'carbon'          => array(
			'grupo'   => 'info',
			'nombre'  => 'carbon.txt',
			'ruta'    => '/carbon.txt',
			'alias'   => array( '/.well-known/carbon.txt' => 200 ),
			'tipo'    => $texto,
			'formato' => 'carbon',
			'desc'    => 'Datos públicos de sostenibilidad (formato TOML de la Green Web Foundation). Se sirve también en /.well-known/carbon.txt.',
			'spec'    => 'https://carbontxt.org/',
		),
		'traffic-advice'  => array(
			'grupo'   => 'rendimiento',
			'nombre'  => 'traffic-advice',
			'ruta'    => '/.well-known/traffic-advice',
			'tipo'    => 'application/trafficadvice+json',
			'formato' => 'traffic',
			'desc'    => 'Indica al proxy de precarga privada de Chrome cuánto tráfico de precarga aceptas ("fraction" de 0 a 1, o "disallow": true).',
			'spec'    => 'https://buettner.github.io/private-prefetch-proxy/traffic-advice.html',
		),
	);
}

/**
 * Plantillas iniciales. {sitio}, {dominio}, {hoy} y {expira} se sustituyen al mostrarlas.
 *
 * @param string $clave Clave del catálogo.
 */
function mt_wk_plantilla_cruda( $clave ) {
	$m = MT_WK_MARCADOR;
	$p = array(
		'security'        => "# security.txt (RFC 9116)\nContact: {sitio}/contacto/\nExpires: {expira}\nPreferred-Languages: es, en\nCanonical: {sitio}/.well-known/security.txt\n# Encryption: {sitio}/pgp-key.txt\n# Policy: {sitio}/seguridad/\n",
		'change-password' => '',
		'robots'          => "User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=no\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\nSitemap: {sitio}/wp-sitemap.xml\n",
		'llms'            => "# {dominio}\n\n> {$m}: describe tu sitio en una frase.\n\n## Secciones\n\n- [Inicio]({sitio}/): página principal.\n",
		'ai'              => "# ai.txt: preferencias de uso para IA ({$m}: revisa y borra esta línea)\nUser-Agent: *\nDisallow: /\n",
		'tdmrep'          => "[\n  {\n    \"location\": \"/\",\n    \"tdm-reservation\": 1,\n    \"tdm-policy\": \"{sitio}/politica-tdm/\"\n  }\n]\n",
		'gpc'             => "{\n  \"gpc\": true,\n  \"lastUpdate\": \"{hoy}\"\n}\n",
		'atproto-did'     => "did:plc:{$m}\n",
		'nostr'           => "{\n  \"names\": {\n    \"_\": \"{$m}-clave-publica-hex-de-64-caracteres\"\n  },\n  \"relays\": {}\n}\n",
		'discord'         => "dh={$m}\n",
		'did'             => "{\n  \"@context\": [\"https://www.w3.org/ns/did/v1\"],\n  \"id\": \"did:web:{dominio}\",\n  \"verificationMethod\": [\"{$m}\"]\n}\n",
		'pgp'             => "-----BEGIN PGP PUBLIC KEY BLOCK-----\n\n{$m}: pega aquí tu clave pública completa.\n-----END PGP PUBLIC KEY BLOCK-----\n",
		'assetlinks'      => "[\n  {\n    \"relation\": [\"delegate_permission/common.handle_all_urls\"],\n    \"target\": {\n      \"namespace\": \"android_app\",\n      \"package_name\": \"{$m}.app\",\n      \"sha256_cert_fingerprints\": [\"{$m}\"]\n    }\n  }\n]\n",
		'aasa'            => "{\n  \"applinks\": {\n    \"details\": [\n      {\n        \"appIDs\": [\"{$m}.app\"],\n        \"components\": [{ \"/\": \"/*\" }]\n      }\n    ]\n  }\n}\n",
		'apple-pay'       => "{$m}: pega aquí el archivo de verificación de Apple Pay.\n",
		'ads'             => "# {$m}: sustituye por tu identificador y borra esta línea.\ngoogle.com, pub-0000000000000000, DIRECT, f08c47fec0942fa0\n",
		'app-ads'         => "# {$m}: sustituye por tu identificador y borra esta línea.\ngoogle.com, pub-0000000000000000, DIRECT, f08c47fec0942fa0\n",
		'sellers'         => "{\n  \"contact_email\": \"{$m}\",\n  \"version\": \"1.0\",\n  \"sellers\": []\n}\n",
		'pubvendors'      => "{\n  \"publisher\": { \"name\": \"{$m}\" },\n  \"vendors\": []\n}\n",
		'humans'          => "/* TEAM */\n\tAutor: {$m}\n\tUbicación: {$m}\n\n/* SITE */\n\tÚltima actualización: {hoy}\n\tIdioma: Español\n\tSoftware: WordPress\n\tEstándares: HTML5, CSS3\n",
		'carbon'          => "version = \"0.5\"\nlast_updated = {hoy}\n\n[org]\ndisclosures = [\n  { doc_type = \"sustainability-page\", url = \"{sitio}/{$m}/\", domain = \"{dominio}\" }\n]\n\n[upstream]\nservices = [\n  { domain = \"{$m}-hosting.com\", service_type = \"shared-hosting\" }\n]\n",
		'traffic-advice'  => "[\n  { \"user_agent\": \"prefetch-proxy\", \"fraction\": 1.0 }\n]\n",
	);
	return isset( $p[ $clave ] ) ? $p[ $clave ] : '';
}

/**
 * Plantilla con los datos del sitio.
 *
 * @param string $clave Clave del catálogo.
 */
function mt_wk_plantilla( $clave ) {
	$sitio = untrailingslashit( home_url() );
	return strtr(
		mt_wk_plantilla_cruda( $clave ),
		array(
			'{sitio}'   => $sitio,
			'{dominio}' => (string) wp_parse_url( $sitio, PHP_URL_HOST ),
			'{hoy}'     => gmdate( 'Y-m-d' ),
			'{expira}'  => gmdate( 'Y-m-d\TH:i:s\Z', time() + 360 * DAY_IN_SECONDS ),
		)
	);
}

/** Tipos permitidos para los archivos propios. */
function mt_wk_tipos_propios() {
	return array(
		'text/plain; charset=utf-8'       => 'Texto (text/plain)',
		'application/json; charset=utf-8' => 'JSON (application/json)',
		'text/markdown; charset=utf-8'    => 'Markdown (text/markdown)',
		'application/xml; charset=utf-8'  => 'XML (application/xml)',
	);
}

/* -------------------------------------------------------------------------
 * Ajustes.
 * ---------------------------------------------------------------------- */

/** Ajustes con valores por defecto: todo desactivado. */
function mt_wk_opciones() {
	$o = get_option( MT_WK_OPCION, array() );
	$o = is_array( $o ) ? $o : array();
	$o = wp_parse_args(
		$o,
		array(
			'archivos'     => array(),
			'propios'      => array(),
			'cabecera_tdm' => 0,
			'borrar_datos' => 0,
		)
	);
	foreach ( array_keys( mt_wk_catalogo() ) as $clave ) {
		$a                         = isset( $o['archivos'][ $clave ] ) && is_array( $o['archivos'][ $clave ] ) ? $o['archivos'][ $clave ] : array();
		$o['archivos'][ $clave ] = array(
			'activo'    => empty( $a['activo'] ) ? 0 : 1,
			'contenido' => isset( $a['contenido'] ) ? (string) $a['contenido'] : '',
		);
	}
	$o['propios'] = is_array( $o['propios'] ) ? array_values( $o['propios'] ) : array();
	return $o;
}

register_activation_hook(
	__FILE__,
	function () {
		add_option( MT_WK_OPCION, array(), '', false );
		add_option( MT_WK_CAB, array(), '', true );
	}
);

/* -------------------------------------------------------------------------
 * Conflictos: otro plugin o un archivo real ya sirven la misma dirección.
 * ---------------------------------------------------------------------- */

/**
 * ¿Está activo un plugin? Sirve también fuera del escritorio.
 *
 * @param string $archivo Archivo principal del plugin, relativo a la carpeta de plugins.
 */
function mt_wk_plugin_activo( $archivo ) {
	$activos = (array) get_option( 'active_plugins', array() );
	if ( in_array( $archivo, $activos, true ) ) {
		return true;
	}
	if ( is_multisite() ) {
		$red = (array) get_site_option( 'active_sitewide_plugins', array() );
		return isset( $red[ $archivo ] );
	}
	return false;
}

/**
 * Motivo por el que este plugin no debe servir un archivo, o '' si puede servirlo.
 *
 * @param string $clave Clave del catálogo.
 */
function mt_wk_conflicto( $clave ) {
	$cat = mt_wk_catalogo();
	if ( ! isset( $cat[ $clave ] ) ) {
		return '';
	}
	$ruta = $cat[ $clave ]['ruta'];
	if ( 'change-password' !== $clave && file_exists( ABSPATH . ltrim( $ruta, '/' ) ) ) {
		return 'Hay un archivo real en el servidor con esta dirección: el servidor lo entrega antes que WordPress.';
	}
	$motivo = '';
	switch ( $clave ) {
		case 'ads':
			if ( function_exists( 'AdsTxt\display_ads_txt' ) || function_exists( 'tenup_display_ads_txt' ) ) {
				$motivo = 'Ads.txt Manager está activo y sirve este archivo.';
			} elseif ( class_exists( 'MT_Anuncios' ) ) {
				$an = get_option( 'mt_anuncios', array() );
				if ( ! is_array( $an ) || ! isset( $an['ads_txt_activo'] ) || ! empty( $an['ads_txt_activo'] ) ) {
					$motivo = 'MT Anuncios sirve este archivo (Ajustes › MT Anuncios).';
				}
			}
			break;
		case 'app-ads':
			if ( function_exists( 'AdsTxt\display_ads_txt' ) || function_exists( 'tenup_display_ads_txt' ) ) {
				$motivo = 'Ads.txt Manager está activo y sirve este archivo.';
			}
			break;
		case 'security':
			if ( mt_wk_plugin_activo( 'security-txt-manager/plugin.php' ) ) {
				$motivo = 'Security.txt Manager está activo y sirve este archivo. Importa su contenido y desactívalo.';
			}
			break;
		case 'robots':
			$rm = get_option( 'rank-math-options-general', array() );
			if ( class_exists( 'RankMath' ) && is_array( $rm ) && ! empty( $rm['robots_txt_content'] ) ) {
				$motivo = 'Rank Math gestiona el robots.txt (Rank Math › Ajustes generales › Editar robots.txt).';
			}
			break;
		case 'llms':
			$mod = get_option( 'rank_math_modules', array() );
			if ( class_exists( 'RankMath' ) && is_array( $mod ) && preg_grep( '/llms/i', $mod ) ) {
				$motivo = 'Rank Math genera el llms.txt (Rank Math › Ajustes generales › Editar llms.txt).';
			}
			break;
	}
	/**
	 * Permite a otros plugins avisar de que ya sirven un archivo.
	 *
	 * @param string $motivo Motivo del conflicto ('' = ninguno).
	 * @param string $clave  Clave del archivo.
	 */
	return (string) apply_filters( 'mt_well_known_conflicto', $motivo, $clave );
}

/* -------------------------------------------------------------------------
 * Validación.
 * ---------------------------------------------------------------------- */

/**
 * Limpia el texto: UTF-8 válido, sin bytes nulos, saltos de línea \n.
 *
 * @param string $texto Texto recibido.
 */
function mt_wk_limpiar( $texto ) {
	$texto = (string) $texto;
	$texto = str_replace( array( "\r\n", "\r", "\0" ), array( "\n", "\n", '' ), $texto );
	$texto = wp_check_invalid_utf8( $texto, true );
	return trim( $texto, "\n" ) . ( '' === trim( $texto ) ? '' : "\n" );
}

/**
 * Comprueba un contenido. Devuelve una lista de errores (vacía si es válido).
 *
 * @param string $formato   Formato del catálogo.
 * @param string $contenido Texto ya limpio.
 */
function mt_wk_validar( $formato, $contenido ) {
	$errores = array();
	if ( 'redireccion' === $formato ) {
		if ( '' !== trim( $contenido ) && ! preg_match( '#^https?://#i', trim( $contenido ) ) ) {
			$errores[] = 'La dirección debe empezar por https://';
		}
		return $errores;
	}
	if ( '' === trim( $contenido ) ) {
		return array( 'Está vacío.' );
	}
	if ( strlen( $contenido ) > MT_WK_MAX ) {
		$errores[] = 'Supera el máximo de 100 KB.';
	}
	if ( false !== strpos( $contenido, MT_WK_MARCADOR ) ) {
		$errores[] = 'Todavía contiene «' . MT_WK_MARCADOR . '» de la plantilla: complétala antes de publicarla.';
	}
	if ( mt_wk_es_privada( $contenido ) ) {
		$errores[] = 'Parece contener una clave privada. No se publica nunca.';
	}
	switch ( $formato ) {
		case 'json':
		case 'gpc':
		case 'tdmrep':
		case 'traffic':
		case 'nostr':
			$dato = json_decode( $contenido, true );
			if ( JSON_ERROR_NONE !== json_last_error() ) {
				$errores[] = 'No es JSON válido: ' . json_last_error_msg() . '.';
				break;
			}
			if ( 'gpc' === $formato && ( ! is_array( $dato ) || ! isset( $dato['gpc'] ) || ! is_bool( $dato['gpc'] ) ) ) {
				$errores[] = 'Falta "gpc": true o false.';
			}
			if ( 'gpc' === $formato && isset( $dato['lastUpdate'] ) && ! preg_match( '/^\d{4}-\d{2}-\d{2}/', (string) $dato['lastUpdate'] ) ) {
				$errores[] = '"lastUpdate" debe ser una fecha AAAA-MM-DD.';
			}
			if ( 'tdmrep' === $formato ) {
				if ( ! is_array( $dato ) || array_values( $dato ) !== $dato ) {
					$errores[] = 'Debe ser una lista de reglas [ … ].';
				} else {
					foreach ( $dato as $n => $regla ) {
						if ( ! is_array( $regla ) || ! isset( $regla['location'], $regla['tdm-reservation'] ) || ! in_array( $regla['tdm-reservation'], array( 0, 1 ), true ) ) {
							$errores[] = 'La regla ' . ( $n + 1 ) . ' necesita "location" y "tdm-reservation" con valor 0 o 1.';
						}
					}
				}
			}
			if ( 'traffic' === $formato && ( ! is_array( $dato ) || array_values( $dato ) !== $dato ) ) {
				$errores[] = 'Debe ser una lista [ { "user_agent": "prefetch-proxy", … } ].';
			}
			if ( 'nostr' === $formato ) {
				if ( ! is_array( $dato ) || ! isset( $dato['names'] ) || ! is_array( $dato['names'] ) || ! $dato['names'] ) {
					$errores[] = 'Falta el objeto "names".';
				} else {
					foreach ( $dato['names'] as $nombre => $clave ) {
						if ( ! preg_match( '/^[a-z0-9._-]+$/', (string) $nombre ) || ! preg_match( '/^[0-9a-f]{64}$/', (string) $clave ) ) {
							$errores[] = 'El nombre «' . $nombre . '» necesita minúsculas, números, . _ - y una clave pública hexadecimal de 64 caracteres.';
						}
					}
				}
			}
			break;
		case 'security':
			$errores = array_merge( $errores, mt_wk_validar_security( $contenido ) );
			break;
		case 'did':
			if ( ! preg_match( '/^did:(plc:[a-z2-7]{24}|web:[A-Za-z0-9.%:-]+)$/', trim( $contenido ) ) ) {
				$errores[] = 'Escribe solo tu DID, por ejemplo did:plc: seguido de 24 caracteres.';
			}
			break;
		case 'discord':
			if ( ! preg_match( '/^dh=[A-Za-z0-9]+$/', trim( $contenido ) ) ) {
				$errores[] = 'Debe ser una sola línea dh=… como la que da Discord.';
			}
			break;
		case 'pgp':
			if ( false === strpos( $contenido, '-----BEGIN PGP PUBLIC KEY BLOCK-----' ) || false === strpos( $contenido, '-----END PGP PUBLIC KEY BLOCK-----' ) ) {
				$errores[] = 'Pega el bloque completo, de -----BEGIN PGP PUBLIC KEY BLOCK----- a -----END PGP PUBLIC KEY BLOCK-----.';
			}
			break;
		case 'carbon':
			if ( ! preg_match( '/^\s*\[(org|upstream)\]/m', $contenido ) ) {
				$errores[] = 'Falta la sección [org] o [upstream].';
			}
			break;
	}
	return $errores;
}

/**
 * ¿Parece una clave privada (PGP, SSH, PEM)?
 *
 * @param string $contenido Texto a comprobar.
 */
function mt_wk_es_privada( $contenido ) {
	return (bool) preg_match( '/PRIVATE KEY|BEGIN OPENSSH/i', (string) $contenido );
}

/**
 * Validación de security.txt (RFC 9116), también firmado con PGP.
 *
 * @param string $contenido Texto del archivo.
 */
function mt_wk_validar_security( $contenido ) {
	$errores = array();
	$texto   = $contenido;
	if ( false !== strpos( $texto, '-----BEGIN PGP SIGNED MESSAGE-----' ) ) {
		$ini = strpos( $texto, "\n\n" );
		$fin = strpos( $texto, '-----BEGIN PGP SIGNATURE-----' );
		if ( false === $ini || false === $fin || false === strpos( $texto, '-----END PGP SIGNATURE-----' ) ) {
			return array( 'El mensaje firmado está incompleto.' );
		}
		$texto = substr( $texto, $ini + 2, $fin - $ini - 2 );
	}
	$contact = 0;
	$expires = array();
	foreach ( explode( "\n", $texto ) as $linea ) {
		$linea = trim( preg_replace( '/^- /', '', $linea ) );
		if ( '' === $linea || '#' === $linea[0] ) {
			continue;
		}
		if ( ! preg_match( '/^([A-Za-z-]+):\s*(.+)$/', $linea, $m ) ) {
			$errores[] = 'Línea no válida: «' . $linea . '».';
			continue;
		}
		$campo = strtolower( $m[1] );
		if ( 'contact' === $campo ) {
			++$contact;
			if ( ! preg_match( '#^(https://|mailto:|tel:)#i', $m[2] ) ) {
				$errores[] = 'Contact debe empezar por https://, mailto: o tel:.';
			}
		} elseif ( 'expires' === $campo ) {
			$expires[] = $m[2];
		}
	}
	if ( ! $contact ) {
		$errores[] = 'Falta al menos un campo Contact.';
	}
	if ( 1 !== count( $expires ) ) {
		$errores[] = 'Debe haber exactamente un campo Expires.';
	} else {
		$t = strtotime( $expires[0] );
		if ( false === $t || ! preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(\.\d+)?(Z|[+-]\d{2}:\d{2})$/', $expires[0] ) ) {
			$errores[] = 'Expires debe tener el formato 2027-11-30T00:00:00Z.';
		} elseif ( $t <= time() ) {
			$errores[] = 'Expires ya ha pasado.';
		}
	}
	return $errores;
}

/**
 * Fecha Expires de un security.txt, o 0.
 *
 * @param string $contenido Texto del archivo.
 */
function mt_wk_expires( $contenido ) {
	if ( preg_match( '/^\s*(?:- )?Expires:\s*(\S+)/mi', (string) $contenido, $m ) ) {
		$t = strtotime( $m[1] );
		return false === $t ? 0 : $t;
	}
	return 0;
}

/**
 * Normaliza la dirección de un archivo propio, o '' si no es válida.
 *
 * @param string $ruta Dirección escrita por el administrador.
 */
function mt_wk_ruta_propia( $ruta ) {
	$ruta = '/' . ltrim( trim( (string) $ruta ), '/' );
	if ( false !== strpos( $ruta, '..' ) || false !== strpos( $ruta, '//' ) ) {
		return '';
	}
	$wk   = preg_match( '#^/\.well-known/[A-Za-z0-9][A-Za-z0-9._~-]*(/[A-Za-z0-9][A-Za-z0-9._~-]*)*$#', $ruta );
	$raiz = preg_match( '#^/[A-Za-z0-9][A-Za-z0-9._-]*\.(txt|json)$#', $ruta );
	if ( ! $wk && ! $raiz ) {
		return '';
	}
	if ( preg_match( '#^/(wp-|xmlrpc|index\.php)#i', $ruta ) ) {
		return '';
	}
	// Reservadas para la validación de los certificados HTTPS (ACME / Let's Encrypt y otras autoridades).
	if ( preg_match( '#^/\.well-known/(acme-challenge|pki-validation)(/|$)#i', $ruta ) ) {
		return '';
	}
	foreach ( mt_wk_catalogo() as $a ) {
		if ( $a['ruta'] === $ruta || ( isset( $a['alias'] ) && isset( $a['alias'][ $ruta ] ) ) ) {
			return '';
		}
	}
	return $ruta;
}

/* -------------------------------------------------------------------------
 * Servir los archivos.
 * ---------------------------------------------------------------------- */

add_action( 'init', 'mt_wk_servir', 0 );

/** Responde a las direcciones activas. Las demás peticiones siguen su curso. */
function mt_wk_servir() {
	$metodo = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
	if ( 'GET' !== $metodo && 'HEAD' !== $metodo ) {
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Solo se compara con direcciones fijas.
	$ruta = (string) strtok( $uri, '?' );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $base && '/' !== $base && 0 === strpos( $ruta, rtrim( $base, '/' ) . '/' ) ) {
		$ruta = substr( $ruta, strlen( rtrim( $base, '/' ) ) ); // Sitio instalado en una subcarpeta.
	}
	// Filtro rápido: solo /.well-known/… y archivos .txt/.json de la raíz.
	if ( 0 !== strpos( $ruta, '/.well-known/' ) && ! preg_match( '#^/[A-Za-z0-9._-]+\.(txt|json)$#', $ruta ) ) {
		return;
	}
	$o = mt_wk_opciones();

	foreach ( mt_wk_catalogo() as $clave => $a ) {
		$alias = isset( $a['alias'] ) ? $a['alias'] : array();
		if ( $a['ruta'] !== $ruta && ! isset( $alias[ $ruta ] ) ) {
			continue;
		}
		$f = $o['archivos'][ $clave ];
		if ( ! $f['activo'] || '' !== mt_wk_conflicto( $clave ) || mt_wk_validar( $a['formato'], $f['contenido'] ) ) {
			return; // Desactivado, en conflicto o no válido: 404 normal de WordPress u otro plugin.
		}
		if ( 'redireccion' === $a['formato'] ) {
			$destino = '' !== trim( $f['contenido'] ) ? trim( $f['contenido'] ) : admin_url( 'profile.php' );
			wp_redirect( esc_url_raw( $destino ), 302, 'MT Well-Known' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Destino fijado por el administrador; puede ser otro dominio.
			exit;
		}
		if ( isset( $alias[ $ruta ] ) && 301 === $alias[ $ruta ] ) {
			wp_safe_redirect( home_url( $a['ruta'] ), 301, 'MT Well-Known' );
			exit;
		}
		mt_wk_enviar( $a['tipo'], $f['contenido'], $metodo, ! empty( $a['cors'] ) );
	}

	foreach ( $o['propios'] as $p ) {
		if ( empty( $p['activo'] ) || ! isset( $p['ruta'], $p['contenido'], $p['tipo'] ) || $p['ruta'] !== $ruta ) {
			continue;
		}
		$tipo = array_key_exists( $p['tipo'], mt_wk_tipos_propios() ) ? $p['tipo'] : 'text/plain; charset=utf-8';
		$fmt  = 0 === strpos( $tipo, 'application/json' ) ? 'json' : 'texto';
		if ( file_exists( ABSPATH . ltrim( (string) $p['ruta'], '/' ) ) || mt_wk_validar( $fmt, (string) $p['contenido'] ) ) {
			return; // $p['ruta'] es la dirección guardada y validada en los ajustes, no la de la petición.
		}
		mt_wk_enviar( $tipo, (string) $p['contenido'], $metodo, false );
	}
}

/**
 * Envía un archivo y termina.
 *
 * @param string $tipo      Content-Type.
 * @param string $contenido Cuerpo.
 * @param string $metodo    GET o HEAD.
 * @param bool   $cors      Permitir la lectura desde otras webs (lo exige, por ejemplo, NIP-05 de Nostr).
 */
function mt_wk_enviar( $tipo, $contenido, $metodo, $cors ) {
	status_header( 200 );
	header( 'Content-Type: ' . $tipo );
	header( 'X-Content-Type-Options: nosniff' );
	// Ningún archivo servido puede ejecutar scripts ni cargar nada, aunque se abra en el navegador (p. ej. XML o Markdown).
	header( "Content-Security-Policy: default-src 'none'; frame-ancestors 'none'; sandbox" );
	if ( $cors ) {
		// Archivo público sin cookies ni datos privados: los clientes de Nostr, Bluesky y did:web lo leen desde el navegador.
		header( 'Access-Control-Allow-Origin: *' ); // nosemgrep
	}
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Robots-Tag: noindex' );
	if ( 'HEAD' !== $metodo ) {
		echo $contenido; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Archivo de texto o JSON escrito por el administrador, servido con su propio Content-Type y nosniff.
	}
	exit;
}

/* -------------------------------------------------------------------------
 * Cabeceras en todas las páginas: humans.txt y TDMRep.
 * ---------------------------------------------------------------------- */

add_action(
	'wp_head',
	function () {
		$c = get_option( MT_WK_CAB, array() );
		if ( is_array( $c ) && ! empty( $c['humans'] ) ) {
			echo '<link rel="author" type="text/plain" href="' . esc_url( home_url( '/humans.txt' ) ) . '">' . "\n";
		}
	},
	5
);

add_action(
	'send_headers',
	function () {
		$c = get_option( MT_WK_CAB, array() );
		if ( ! is_array( $c ) || empty( $c['tdm'] ) || headers_sent() ) {
			return;
		}
		header( 'tdm-reservation: ' . ( empty( $c['tdm']['reserva'] ) ? '0' : '1' ) );
		if ( ! empty( $c['tdm']['reserva'] ) && ! empty( $c['tdm']['politica'] ) ) {
			header( 'tdm-policy: ' . esc_url_raw( $c['tdm']['politica'] ) );
		}
	}
);

/**
 * Recalcula los datos de cabecera tras guardar.
 *
 * @param array $o Ajustes guardados.
 */
function mt_wk_actualizar_cabeceras( $o ) {
	$c   = array();
	$cat = mt_wk_catalogo();
	$h   = $o['archivos']['humans'];
	if ( $h['activo'] && ! mt_wk_validar( 'texto', $h['contenido'] ) && '' === mt_wk_conflicto( 'humans' ) ) {
		$c['humans'] = 1;
	}
	$t = $o['archivos']['tdmrep'];
	if ( ! empty( $o['cabecera_tdm'] ) && $t['activo'] && ! mt_wk_validar( $cat['tdmrep']['formato'], $t['contenido'] ) ) {
		foreach ( (array) json_decode( $t['contenido'], true ) as $regla ) {
			if ( is_array( $regla ) && isset( $regla['location'] ) && '/' === $regla['location'] ) {
				$c['tdm'] = array(
					'reserva'  => (int) $regla['tdm-reservation'],
					'politica' => isset( $regla['tdm-policy'] ) ? (string) $regla['tdm-policy'] : '',
				);
				break;
			}
		}
	}
	update_option( MT_WK_CAB, $c, true );
}

/* -------------------------------------------------------------------------
 * Ajustes › MT Well-Known (solo administradores).
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_options_page( 'MT Well-Known', 'MT Well-Known', 'manage_options', 'mt-well-known', 'mt_wk_pagina' );
	}
);

add_action( 'admin_post_mt_wk_guardar', 'mt_wk_guardar' );

/** Guarda los ajustes. Los archivos con errores se guardan desactivados. */
function mt_wk_guardar() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No autorizado' );
	}
	check_admin_referer( 'mt_wk_guardar' );
	$entrada  = isset( $_POST['mt_wk'] ) && is_array( $_POST['mt_wk'] ) ? wp_unslash( $_POST['mt_wk'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Cada campo se limpia y valida en mt_wk_procesar().
	$importar = isset( $_POST['mt_wk_importar'] ) ? sanitize_key( wp_unslash( $_POST['mt_wk_importar'] ) ) : '';
	$avisos   = mt_wk_procesar( $entrada, $importar );
	set_transient( 'mt_wk_avisos_' . get_current_user_id(), $avisos, 120 );
	wp_safe_redirect( admin_url( 'options-general.php?page=mt-well-known&mt-wk-guardado=1' ) );
	exit;
}

/**
 * Limpia, valida y guarda los ajustes (del formulario o de un archivo importado).
 *
 * @param array  $entrada  Datos con la forma del formulario: archivos, propios, cabecera_tdm, borrar_datos.
 * @param string $importar Clave de un archivo cuyo contenido publicado hay que copiar, o ''.
 * @return array Avisos para mostrar.
 */
function mt_wk_procesar( $entrada, $importar = '' ) {
	$cat     = mt_wk_catalogo();
	$o       = mt_wk_opciones();
	$entrada = is_array( $entrada ) ? $entrada : array();
	$avisos  = array();

	foreach ( $cat as $clave => $a ) {
		$e         = isset( $entrada['archivos'][ $clave ] ) && is_array( $entrada['archivos'][ $clave ] ) ? $entrada['archivos'][ $clave ] : array();
		$activo    = empty( $e['activo'] ) ? 0 : 1;
		$contenido = mt_wk_limpiar( isset( $e['contenido'] ) ? $e['contenido'] : '' );
		if ( ! $activo && mt_wk_limpiar( mt_wk_plantilla( $clave ) ) === $contenido ) {
			$contenido = ''; // Plantilla sin tocar: no se guarda.
		}
		if ( 'redireccion' === $a['formato'] ) {
			$contenido = trim( $contenido );
		}
		if ( mt_wk_es_privada( $contenido ) ) {
			$contenido = ''; // Una clave privada no se guarda nunca, ni siquiera desactivada.
			$activo    = 0;
			$avisos[]  = array( 'error', $a['nombre'] . ': el contenido parecía una clave privada y se ha descartado sin guardarlo.' );
		}
		if ( $importar === $clave ) {
			$r = wp_safe_remote_get(
				home_url( $a['ruta'] ),
				array(
					'timeout'     => 10,
					'redirection' => 0,
				)
			);
			if ( ! is_wp_error( $r ) && 200 === (int) wp_remote_retrieve_response_code( $r ) ) {
				$contenido = mt_wk_limpiar( substr( (string) wp_remote_retrieve_body( $r ), 0, MT_WK_MAX ) );
				$activo    = 0;
				$avisos[]  = array( 'ok', $a['nombre'] . ': contenido importado del archivo publicado. Revísalo y actívalo cuando quieras.' );
			} else {
				$avisos[] = array( 'error', $a['nombre'] . ': no se ha podido leer el archivo publicado.' );
			}
		}
		if ( $activo ) {
			$err = mt_wk_validar( $a['formato'], $contenido );
			if ( $err ) {
				$activo   = 0;
				$avisos[] = array( 'error', $a['nombre'] . ' no se ha activado: ' . implode( ' ', $err ) );
			}
		}
		$o['archivos'][ $clave ] = array(
			'activo'    => $activo,
			'contenido' => $contenido,
		);
	}

	$propios = array();
	$vistas  = array();
	$filas   = isset( $entrada['propios'] ) && is_array( $entrada['propios'] ) ? $entrada['propios'] : array();
	foreach ( $filas as $f ) {
		if ( ! is_array( $f ) || ! empty( $f['borrar'] ) ) {
			continue;
		}
		$escrita   = isset( $f['ruta'] ) ? trim( (string) $f['ruta'] ) : '';
		$contenido = mt_wk_limpiar( isset( $f['contenido'] ) ? $f['contenido'] : '' );
		if ( '' === $escrita && '' === trim( $contenido ) ) {
			continue;
		}
		if ( mt_wk_es_privada( $contenido ) ) {
			$avisos[] = array( 'error', 'Archivo propio «' . $escrita . '» descartado: parecía una clave privada.' );
			continue;
		}
		$ruta = mt_wk_ruta_propia( $escrita );
		if ( '' === $ruta || isset( $vistas[ $ruta ] ) ) {
			$avisos[] = array( 'error', 'Archivo propio «' . $escrita . '» no guardado: la dirección no es válida, está repetida o ya la gestiona el plugin.' );
			continue;
		}
		$tipo   = isset( $f['tipo'] ) && array_key_exists( (string) $f['tipo'], mt_wk_tipos_propios() ) ? (string) $f['tipo'] : 'text/plain; charset=utf-8';
		$activo = empty( $f['activo'] ) ? 0 : 1;
		if ( $activo ) {
			$err = mt_wk_validar( 0 === strpos( $tipo, 'application/json' ) ? 'json' : 'texto', $contenido );
			if ( $err ) {
				$activo   = 0;
				$avisos[] = array( 'error', $ruta . ' no se ha activado: ' . implode( ' ', $err ) );
			}
		}
		$vistas[ $ruta ] = true;
		$propios[]       = array(
			'ruta'      => $ruta,
			'tipo'      => $tipo,
			'activo'    => $activo,
			'contenido' => $contenido,
		);
		if ( count( $propios ) >= MT_WK_PROPIOS ) {
			break;
		}
	}
	$o['propios']      = $propios;
	$o['cabecera_tdm'] = empty( $entrada['cabecera_tdm'] ) ? 0 : 1;
	$o['borrar_datos'] = empty( $entrada['borrar_datos'] ) ? 0 : 1;

	update_option( MT_WK_OPCION, $o, false );
	mt_wk_actualizar_cabeceras( $o );
	return $avisos;
}

/** Aviso en el escritorio cuando security.txt está a punto de caducar. */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$o = get_option( MT_WK_OPCION, array() );
		if ( empty( $o['archivos']['security']['activo'] ) ) {
			return;
		}
		$t = mt_wk_expires( $o['archivos']['security']['contenido'] );
		if ( ! $t || $t - time() > 30 * DAY_IN_SECONDS ) {
			return;
		}
		$texto = $t <= time() ? 'ha caducado y ya no se publica' : 'caduca el ' . wp_date( 'j/m/Y', $t );
		echo '<div class="notice notice-warning"><p><strong>MT Well-Known:</strong> el campo Expires de security.txt ' . esc_html( $texto ) . '. <a href="' . esc_url( admin_url( 'options-general.php?page=mt-well-known#mt-wk-security' ) ) . '">Actualízalo</a>.</p></div>';
	}
);

/** Pantalla de ajustes. */
function mt_wk_pagina() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o      = mt_wk_opciones();
	$cat    = mt_wk_catalogo();
	$avisos = get_transient( 'mt_wk_avisos_' . get_current_user_id() );
	delete_transient( 'mt_wk_avisos_' . get_current_user_id() );
	$n = 'mt_wk';
	?>
	<div class="wrap mt-wk">
		<?php mt_wk_marca( 'MT Well-Known ' . MT_WK_VERSION ); ?>
		<h1>MT Well-Known</h1>
		<?php if ( isset( $_GET['mt-wk-guardado'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>Ajustes guardados. Si el sitio usa caché, los cambios pueden tardar unos minutos en verse.</p></div>
		<?php endif; ?>
		<?php foreach ( (array) $avisos as $aviso ) : ?>
			<?php if ( is_array( $aviso ) && 2 === count( $aviso ) ) : ?>
				<div class="notice notice-<?php echo 'ok' === $aviso[0] ? 'info' : 'error'; ?>"><p><?php echo esc_html( $aviso[1] ); ?></p></div>
			<?php endif; ?>
		<?php endforeach; ?>
		<p>Cada archivo está <strong>desactivado de serie</strong>. Actívalo, completa su contenido y guarda. Si el contenido tiene errores, se guarda pero no se publica. Si otro plugin o un archivo real ya sirven la misma dirección, este plugin no la toca.</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'mt_wk_guardar' ); ?>
			<input type="hidden" name="action" value="mt_wk_guardar">

			<?php foreach ( mt_wk_grupos() as $grupo => $titulo ) : ?>
				<h2><?php echo esc_html( $titulo ); ?></h2>
				<?php
				foreach ( $cat as $clave => $a ) :
					if ( $a['grupo'] !== $grupo ) {
						continue;
					}
					$f         = $o['archivos'][ $clave ];
					$conflicto = mt_wk_conflicto( $clave );
					$errores   = $f['activo'] ? mt_wk_validar( $a['formato'], $f['contenido'] ) : array();
					$valor     = '' === $f['contenido'] ? mt_wk_plantilla( $clave ) : $f['contenido'];
					$id        = 'mt-wk-' . $clave;
					if ( $conflicto ) {
						$estado = array( 'aviso', 'Lo gestiona otro' );
					} elseif ( $f['activo'] && ! $errores ) {
						$estado = array( 'ok', 'Publicado' );
					} else {
						$estado = array( 'off', 'Desactivado' );
					}
					?>
					<details class="mt-wk-archivo" id="<?php echo esc_attr( $id ); ?>" <?php echo ( $f['activo'] || $conflicto ) ? 'open' : ''; ?>>
						<summary>
							<strong><?php echo esc_html( $a['nombre'] ); ?></strong>
							<code><?php echo esc_html( $a['ruta'] ); ?></code>
							<span class="mt-wk-estado mt-wk-estado--<?php echo esc_attr( $estado[0] ); ?>"><?php echo esc_html( $estado[1] ); ?></span>
						</summary>
						<div class="mt-wk-cuerpo">
							<p class="description"><?php echo esc_html( $a['desc'] ); ?> <a href="<?php echo esc_url( $a['spec'] ); ?>" target="_blank" rel="noopener">Especificación</a></p>
							<?php if ( $conflicto ) : ?>
								<p class="mt-wk-conflicto"><?php echo esc_html( $conflicto ); ?></p>
							<?php endif; ?>
							<p>
								<label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[archivos][<?php echo esc_attr( $clave ); ?>][activo]" value="1" <?php checked( 1, $f['activo'] ); ?>> Publicar este archivo</label>
								<?php if ( 'ok' === $estado[0] ) : ?>
									· <a href="<?php echo esc_url( home_url( $a['ruta'] ) ); ?>" target="_blank" rel="noopener">Ver el archivo publicado</a>
								<?php endif; ?>
							</p>
							<?php if ( 'redireccion' === $a['formato'] ) : ?>
								<label for="<?php echo esc_attr( $id ); ?>-c">Dirección de destino</label>
								<input id="<?php echo esc_attr( $id ); ?>-c" type="url" class="large-text code" name="<?php echo esc_attr( $n ); ?>[archivos][<?php echo esc_attr( $clave ); ?>][contenido]" value="<?php echo esc_attr( $f['contenido'] ); ?>" placeholder="<?php echo esc_attr( admin_url( 'profile.php' ) ); ?>">
							<?php else : ?>
								<label for="<?php echo esc_attr( $id ); ?>-c" class="screen-reader-text">Contenido de <?php echo esc_html( $a['nombre'] ); ?></label>
								<textarea id="<?php echo esc_attr( $id ); ?>-c" class="large-text code" rows="<?php echo esc_attr( (string) min( 18, max( 4, substr_count( $valor, "\n" ) + 2 ) ) ); ?>" name="<?php echo esc_attr( $n ); ?>[archivos][<?php echo esc_attr( $clave ); ?>][contenido]" spellcheck="false"><?php echo esc_textarea( $valor ); ?></textarea>
							<?php endif; ?>
							<?php foreach ( $errores as $error ) : ?>
								<p class="mt-wk-error"><?php echo esc_html( $error ); ?></p>
							<?php endforeach; ?>
							<?php if ( 'tdmrep' === $clave ) : ?>
								<p><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[cabecera_tdm]" value="1" <?php checked( 1, (int) $o['cabecera_tdm'] ); ?>> Enviar también las cabeceras HTTP tdm-reservation y tdm-policy en todas las páginas (según la regla "location": "/")</label></p>
							<?php endif; ?>
							<?php if ( 'redireccion' !== $a['formato'] ) : ?>
								<p><button type="submit" class="button button-small" name="mt_wk_importar" value="<?php echo esc_attr( $clave ); ?>">Importar el archivo publicado ahora</button> <span class="description">Copia aquí lo que responde hoy <?php echo esc_html( $a['ruta'] ); ?> (por ejemplo, desde otro plugin) y guarda el resto de cambios.</span></p>
							<?php endif; ?>
						</div>
					</details>
				<?php endforeach; ?>
			<?php endforeach; ?>

			<h2>Archivos propios</h2>
			<p class="description">Para cualquier otra dirección: <code>/.well-known/…</code> o un archivo <code>.txt</code> o <code>.json</code> en la raíz del sitio (máximo <?php echo esc_html( (string) MT_WK_PROPIOS ); ?>).</p>
			<?php
			$filas = $o['propios'];
			for ( $i = 0; $i < 2; $i++ ) {
				$filas[] = array(
					'ruta'      => '',
					'tipo'      => 'text/plain; charset=utf-8',
					'activo'    => 0,
					'contenido' => '',
				);
			}
			foreach ( $filas as $i => $p ) :
				$pid = 'mt-wk-propio-' . $i;
				?>
				<div class="mt-wk-propio">
					<p>
						<label for="<?php echo esc_attr( $pid ); ?>-r">Dirección</label>
						<input id="<?php echo esc_attr( $pid ); ?>-r" type="text" class="regular-text code" name="<?php echo esc_attr( $n ); ?>[propios][<?php echo esc_attr( (string) $i ); ?>][ruta]" value="<?php echo esc_attr( $p['ruta'] ); ?>" placeholder="/.well-known/ejemplo.json">
						<label for="<?php echo esc_attr( $pid ); ?>-t">Tipo</label>
						<select id="<?php echo esc_attr( $pid ); ?>-t" name="<?php echo esc_attr( $n ); ?>[propios][<?php echo esc_attr( (string) $i ); ?>][tipo]">
							<?php foreach ( mt_wk_tipos_propios() as $tipo => $etiqueta ) : ?>
								<option value="<?php echo esc_attr( $tipo ); ?>" <?php selected( $tipo, $p['tipo'] ); ?>><?php echo esc_html( $etiqueta ); ?></option>
							<?php endforeach; ?>
						</select>
						<label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[propios][<?php echo esc_attr( (string) $i ); ?>][activo]" value="1" <?php checked( 1, (int) $p['activo'] ); ?>> Publicar</label>
						<?php if ( '' !== $p['ruta'] ) : ?>
							<label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[propios][<?php echo esc_attr( (string) $i ); ?>][borrar]" value="1"> Borrar</label>
							<?php if ( $p['activo'] ) : ?>
								· <a href="<?php echo esc_url( home_url( $p['ruta'] ) ); ?>" target="_blank" rel="noopener">Ver</a>
							<?php endif; ?>
						<?php endif; ?>
					</p>
					<label for="<?php echo esc_attr( $pid ); ?>-c" class="screen-reader-text">Contenido</label>
					<textarea id="<?php echo esc_attr( $pid ); ?>-c" class="large-text code" rows="4" name="<?php echo esc_attr( $n ); ?>[propios][<?php echo esc_attr( (string) $i ); ?>][contenido]" spellcheck="false"><?php echo esc_textarea( $p['contenido'] ); ?></textarea>
				</div>
			<?php endforeach; ?>

			<h2>Desinstalación</h2>
			<p><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[borrar_datos]" value="1" <?php checked( 1, (int) $o['borrar_datos'] ); ?>> Al eliminar el plugin, borrar todos sus datos</label></p>
			<p class="description">Se borran todos los contenidos y ajustes. Desactivar o actualizar el plugin no borra nada.</p>

			<?php submit_button( 'Guardar cambios' ); ?>
		</form>

		<?php mt_wk_seccion_json(); ?>
	</div>
	<style>
		.mt-wk-archivo{background:#fff;border:1px solid #dcdcde;border-radius:4px;margin:0 0 8px;max-width:1100px}
		.mt-wk-archivo summary{cursor:pointer;padding:10px 14px;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
		.mt-wk-cuerpo{padding:0 14px 12px}
		.mt-wk-estado{margin-left:auto;font-size:12px;padding:2px 8px;border-radius:10px;background:#f0f0f1;color:#50575e}
		.mt-wk-estado--ok{background:#edfaef;color:#00631c}
		.mt-wk-estado--aviso{background:#fcf9e8;color:#614200}
		.mt-wk-conflicto{background:#fcf9e8;border-left:4px solid #dba617;padding:6px 10px}
		.mt-wk-error{color:#b32d2e;font-weight:600}
		.mt-wk-propio{background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:4px 14px 12px;margin:0 0 8px;max-width:1100px}
		.mt-wk textarea.code{font-size:12px}
	</style>
	<?php
}

/* -------------------------------------------------------------------------
 * Marca de MasterTutoriales: logo y enlaces en la pantalla del plugin
 * y en la lista de plugins.
 * ---------------------------------------------------------------------- */
if ( ! function_exists( 'mt_wk_marca' ) ) {
	/**
	 * Cabecera con el logo de MT (icono del sitio), el nombre del plugin y los enlaces.
	 *
	 * @param string $plugin Nombre y versión del plugin.
	 */
	function mt_wk_marca( $plugin ) {
		$logo = get_site_icon_url( 80 );
		?>
		<div class="mt-marca">
			<?php if ( $logo ) : ?>
				<img class="mt-marca__logo" src="<?php echo esc_url( $logo ); ?>" width="40" height="40" alt="">
			<?php endif; ?>
			<div class="mt-marca__texto">
				<strong>MasterTutoriales</strong>
				<span><?php echo esc_html( $plugin ); ?></span>
			</div>
			<nav class="mt-marca__enlaces" aria-label="Enlaces de MasterTutoriales">
				<a href="https://mastertutoriales.com/" target="_blank" rel="noopener">mastertutoriales.com</a>
				<a href="https://github.com/MasterTutoriales/mt-plugins" target="_blank" rel="noopener">GitHub</a>
			</nav>
		</div>
		<style>
			.mt-marca{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:16px 0 8px;padding:12px 16px;background:#fff;border:1px solid #dcdcde;border-left:4px solid #EC0008;border-radius:4px;max-width:1100px;box-sizing:border-box}
			.mt-marca__logo{border-radius:8px;flex:0 0 auto}
			.mt-marca__texto{display:flex;flex-direction:column;line-height:1.3}
			.mt-marca__texto strong{font-size:15px}
			.mt-marca__texto span{color:#50575e}
			.mt-marca__enlaces{margin-left:auto;display:flex;gap:16px}
			.mt-marca__enlaces a{text-decoration:none;font-weight:600}
		</style>
		<?php
	}
}

add_filter(
	'plugin_row_meta',
	function ( $enlaces, $archivo ) {
		if ( plugin_basename( __FILE__ ) === $archivo ) {
			$enlaces[] = '<a href="https://mastertutoriales.com/" target="_blank" rel="noopener">MasterTutoriales</a>';
			$enlaces[] = '<a href="https://github.com/MasterTutoriales/mt-plugins" target="_blank" rel="noopener">GitHub</a>';
		}
		return $enlaces;
	},
	10,
	2
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $enlaces ) {
		array_unshift( $enlaces, '<a href="' . esc_url( admin_url( 'options-general.php?page=mt-well-known' ) ) . '">Ajustes</a>' );
		return $enlaces;
	}
);

/* -------------------------------------------------------------------------
 * Exportar e importar los ajustes en un archivo JSON.
 * ---------------------------------------------------------------------- */

add_action( 'admin_post_mt_wk_exportar', 'mt_wk_exportar' );
add_action( 'admin_post_mt_wk_importar', 'mt_wk_importar' );

/** Descarga los ajustes del plugin como archivo JSON. */
function mt_wk_exportar() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No autorizado', 403 );
	}
	check_admin_referer( 'mt_wk_exportar' );
	$datos = array(
		'plugin'    => 'mt-well-known',
		'version'   => MT_WK_VERSION,
		'exportado' => gmdate( 'c' ),
		'sitio'     => (string) wp_parse_url( home_url(), PHP_URL_HOST ),
		'ajustes'   => mt_wk_ajustes_exportables(),
	);
	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="mt-well-known-ajustes-' . gmdate( 'Y-m-d' ) . '.json"' );
	header( 'X-Content-Type-Options: nosniff' );
	echo wp_json_encode( $datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON descargado como archivo adjunto.
	exit;
}

/** Lee un archivo JSON exportado por este plugin y aplica sus ajustes (siempre saneados). */
function mt_wk_importar() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No autorizado', 403 );
	}
	check_admin_referer( 'mt_wk_importar' );
	$error   = '';
	$archivo = isset( $_FILES['mt_wk_archivo'] ) && is_array( $_FILES['mt_wk_archivo'] ) ? $_FILES['mt_wk_archivo'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Solo se lee el archivo temporal; su contenido se valida abajo.
	$tmp     = isset( $archivo['tmp_name'] ) ? (string) $archivo['tmp_name'] : '';

	if ( '' === $tmp || ! isset( $archivo['error'] ) || UPLOAD_ERR_OK !== (int) $archivo['error'] || ! is_uploaded_file( $tmp ) ) {
		$error = 'No se ha recibido ningún archivo.';
	} elseif ( (int) $archivo['size'] > 1048576 ) {
		$error = 'El archivo es demasiado grande (máximo 1 MB).';
	} else {
		$json = json_decode( (string) file_get_contents( $tmp ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Archivo temporal de la subida.
		if ( ! is_array( $json ) || ! isset( $json['plugin'], $json['ajustes'] ) || ! is_array( $json['ajustes'] ) ) {
			$error = 'El archivo no es una exportación válida de MT Well-Known.';
		} elseif ( 'mt-well-known' !== $json['plugin'] ) {
			$error = 'Este archivo es de otro plugin (' . sanitize_key( (string) $json['plugin'] ) . '), no de MT Well-Known.';
		} else {
			$error = (string) mt_wk_ajustes_importar( $json['ajustes'] );
		}
	}

	set_transient(
		'mt_wk_json_aviso_' . get_current_user_id(),
		'' === $error ? array( 'success', 'Ajustes importados. Revísalos antes de seguir.' ) : array( 'error', $error ),
		120
	);
	wp_safe_redirect( admin_url( 'options-general.php?page=mt-well-known' ) . '#mt_wk-json' );
	exit;
}

/** Sección «Exportar e importar ajustes» de la pantalla de ajustes (fuera de otros formularios). */
function mt_wk_seccion_json() {
	$aviso = get_transient( 'mt_wk_json_aviso_' . get_current_user_id() );
	delete_transient( 'mt_wk_json_aviso_' . get_current_user_id() );
	?>
	<h2 class="title" id="mt_wk-json">Exportar e importar ajustes</h2>
	<?php if ( is_array( $aviso ) && 2 === count( $aviso ) ) : ?>
		<div class="notice notice-<?php echo 'success' === $aviso[0] ? 'success' : 'error'; ?> inline"><p><?php echo esc_html( $aviso[1] ); ?></p></div>
	<?php endif; ?>
	<p>Guarda una copia de los ajustes en un archivo <code>.json</code> o cárgala en otro sitio. Incluye todos los archivos (activos o no) y los archivos propios. Al importar, cada archivo se vuelve a validar y lo que parezca una clave privada se descarta.</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:16px">
		<?php wp_nonce_field( 'mt_wk_exportar' ); ?>
		<input type="hidden" name="action" value="mt_wk_exportar">
		<button type="submit" class="button">Descargar ajustes (.json)</button>
	</form>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="display:inline-block" onsubmit="return confirm('Los ajustes actuales se sustituirán por los del archivo. ¿Seguir?');">
		<?php wp_nonce_field( 'mt_wk_importar' ); ?>
		<input type="hidden" name="action" value="mt_wk_importar">
		<label for="mt_wk-archivo" class="screen-reader-text">Archivo de ajustes</label>
		<input id="mt_wk-archivo" type="file" name="mt_wk_archivo" accept=".json,application/json" required>
		<button type="submit" class="button">Importar</button>
	</form>
	<p class="description">Solo se aceptan archivos exportados por MT Well-Known (máximo 1 MB). Todo se vuelve a validar al importar, como si lo guardaras a mano.</p>
	<?php
}

/** Ajustes que se exportan: los archivos, los archivos propios y las casillas. */
function mt_wk_ajustes_exportables() {
	$o = mt_wk_opciones();
	return array(
		'archivos'     => $o['archivos'],
		'propios'      => $o['propios'],
		'cabecera_tdm' => (int) $o['cabecera_tdm'],
		'borrar_datos' => (int) $o['borrar_datos'],
	);
}

/**
 * Aplica los ajustes importados con mt_wk_procesar(), igual que al guardar el formulario.
 *
 * @param array $datos Ajustes del archivo.
 * @return string Error o ''.
 */
function mt_wk_ajustes_importar( $datos ) {
	$texto   = function ( $v ) {
		return is_scalar( $v ) ? (string) $v : '';
	};
	$entrada = array(
		'archivos'     => array(),
		'propios'      => array(),
		'cabecera_tdm' => empty( $datos['cabecera_tdm'] ) ? 0 : 1,
		'borrar_datos' => empty( $datos['borrar_datos'] ) ? 0 : 1,
	);
	foreach ( isset( $datos['archivos'] ) && is_array( $datos['archivos'] ) ? $datos['archivos'] : array() as $clave => $f ) {
		if ( is_array( $f ) ) {
			$entrada['archivos'][ sanitize_key( (string) $clave ) ] = array(
				'activo'    => empty( $f['activo'] ) ? 0 : 1,
				'contenido' => $texto( isset( $f['contenido'] ) ? $f['contenido'] : '' ),
			);
		}
	}
	foreach ( isset( $datos['propios'] ) && is_array( $datos['propios'] ) ? array_values( $datos['propios'] ) : array() as $f ) {
		if ( is_array( $f ) ) {
			$entrada['propios'][] = array(
				'ruta'      => $texto( isset( $f['ruta'] ) ? $f['ruta'] : '' ),
				'tipo'      => $texto( isset( $f['tipo'] ) ? $f['tipo'] : '' ),
				'activo'    => empty( $f['activo'] ) ? 0 : 1,
				'contenido' => $texto( isset( $f['contenido'] ) ? $f['contenido'] : '' ),
			);
		}
	}
	set_transient( 'mt_wk_avisos_' . get_current_user_id(), mt_wk_procesar( $entrada ), 120 );
	return '';
}
