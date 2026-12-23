<?php
/**
 * Roda a atualização automática do WordPress com a versão publicada "agora"
 * (recente) ou há três dias (antiga). Só muda a data guardada em cache.
 *
 * @package ConsultaLeve
 */

defined( 'ABSPATH' ) || exit;

$consulta_leve_release = consulta_leve_atualizador_release();
if ( empty( $consulta_leve_release['ok'] ) ) {
	WP_CLI::error( 'sem leitura da versão: ' . $consulta_leve_release['erro'] );
}
$consulta_leve_release['lido_em'] = time();
$consulta_leve_release['data']    = gmdate( 'Y-m-d\TH:i:s\Z', 'antiga' === $args[0] ? time() - 3 * DAY_IN_SECONDS : time() );
set_site_transient( CONSULTA_LEVE_ATUALIZADOR_CACHE, $consulta_leve_release, HOUR_IN_SECONDS );
update_site_option( 'auto_update_plugins', array( CONSULTA_LEVE_ATUALIZADOR_PLUGIN ) );

require_once ABSPATH . 'wp-admin/includes/admin.php';
require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
add_filter( 'pre_wp_mail', '__return_true' );
// Como no cron: fora dele o WordPress desativa o plugin e não reativa.
add_filter( 'wp_doing_cron', '__return_true' );
( new WP_Automatic_Updater() )->run();
