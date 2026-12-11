<?php
/**
 * Site header.
 *
 * @package UGM_AI_CoE
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-head">
	<div class="wrap site-head-shell">
		<div class="site-head-inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '%s, home', 'ugm-ai-coe' ), get_bloginfo( 'name' ) ) ); ?>">
				<span class="brand-mark" aria-hidden="true">AI</span>
				<span class="brand-word">
					<?php echo esc_html( apply_filters( 'ugm_brand_name', 'UGM AI CoE' ) ); ?>
					<span><?php esc_html_e( 'Universitas Gadjah Mada', 'ugm-ai-coe' ); ?></span>
				</span>
			</a>

			<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-nav">
				<span aria-hidden="true">☰</span>
				<?php esc_html_e( 'Menu', 'ugm-ai-coe' ); ?>
			</button>

			<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'ugm-ai-coe' ); ?>" data-open="false">
				<?php ugm_primary_nav(); ?>
			</nav>
		</div>
	</div>
</header>
<main id="main">
