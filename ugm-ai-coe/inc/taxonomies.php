<?php
/**
 * News taxonomies and post metadata.
 *
 * @package UGM_AI_CoE
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ugm_register_news_taxonomies() {
	$taxonomies = array(
		'sdg'         => array( __( 'SDGs', 'ugm-ai-coe' ), __( 'SDG', 'ugm-ai-coe' ), 'sdg' ),
		'ai_domain'   => array( __( 'AI domains', 'ugm-ai-coe' ), __( 'AI domain', 'ugm-ai-coe' ), 'ai-domain' ),
		'technology'  => array( __( 'Technologies', 'ugm-ai-coe' ), __( 'Technology', 'ugm-ai-coe' ), 'technology' ),
	);

	foreach ( $taxonomies as $slug => $labels ) {
		register_taxonomy( $slug, array( 'post' ), array(
			'labels' => array(
				'name'          => $labels[0],
				'singular_name' => $labels[1],
				'menu_name'     => $labels[0],
				'all_items'     => sprintf( __( 'All %s', 'ugm-ai-coe' ), strtolower( $labels[0] ) ),
				'edit_item'     => sprintf( __( 'Edit %s', 'ugm-ai-coe' ), $labels[1] ),
				'add_new_item'  => sprintf( __( 'Add %s', 'ugm-ai-coe' ), $labels[1] ),
				'search_items'  => sprintf( __( 'Search %s', 'ugm-ai-coe' ), strtolower( $labels[0] ) ),
			),
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => false,
			'rewrite'           => array( 'slug' => $labels[2] ),
		) );
	}
}
add_action( 'init', 'ugm_register_news_taxonomies' );

function ugm_register_post_meta() {
	$fields = array(
		'_ugm_reading_time' => 'integer',
		'_ugm_source_url'   => 'string',
		'_ugm_language'     => 'string',
	);

	foreach ( $fields as $key => $type ) {
		register_post_meta( 'post', $key, array(
			'type'              => $type,
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'integer' === $type ? 'absint' : 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
}
add_action( 'init', 'ugm_register_post_meta' );

function ugm_add_news_meta_box() {
	add_meta_box(
		'ugm-news-meta',
		__( 'News metadata', 'ugm-ai-coe' ),
		'ugm_render_news_meta_box',
		'post',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'ugm_add_news_meta_box' );

function ugm_render_news_meta_box( $post ) {
	wp_nonce_field( 'ugm_news_meta', 'ugm_news_meta_nonce' );
	$reading = get_post_meta( $post->ID, '_ugm_reading_time', true );
	$source  = get_post_meta( $post->ID, '_ugm_source_url', true );
	$lang    = get_post_meta( $post->ID, '_ugm_language', true );
	?>
	<p>
		<label for="ugm_reading_time"><strong><?php esc_html_e( 'Reading time (minutes)', 'ugm-ai-coe' ); ?></strong></label><br />
		<input type="number" min="1" max="120" class="widefat" id="ugm_reading_time" name="ugm_reading_time" value="<?php echo esc_attr( $reading ); ?>" placeholder="<?php esc_attr_e( 'Automatic', 'ugm-ai-coe' ); ?>" />
	</p>
	<p>
		<label for="ugm_source_url"><strong><?php esc_html_e( 'Original source URL', 'ugm-ai-coe' ); ?></strong></label><br />
		<input type="url" class="widefat" id="ugm_source_url" name="ugm_source_url" value="<?php echo esc_attr( $source ); ?>" placeholder="https://" />
	</p>
	<p>
		<label for="ugm_language"><strong><?php esc_html_e( 'Content language', 'ugm-ai-coe' ); ?></strong></label><br />
		<select class="widefat" id="ugm_language" name="ugm_language">
			<option value="en" <?php selected( $lang, 'en' ); ?>>English</option>
			<option value="id" <?php selected( $lang, 'id' ); ?>>Bahasa Indonesia</option>
		</select>
	</p>
	<?php
}

function ugm_save_news_meta( $post_id ) {
	if ( ! isset( $_POST['ugm_news_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ugm_news_meta_nonce'] ) ), 'ugm_news_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$reading = isset( $_POST['ugm_reading_time'] ) ? absint( wp_unslash( $_POST['ugm_reading_time'] ) ) : 0;
	$source  = isset( $_POST['ugm_source_url'] ) ? esc_url_raw( wp_unslash( $_POST['ugm_source_url'] ) ) : '';
	$lang    = isset( $_POST['ugm_language'] ) && 'id' === $_POST['ugm_language'] ? 'id' : 'en';

	update_post_meta( $post_id, '_ugm_reading_time', $reading );
	update_post_meta( $post_id, '_ugm_source_url', $source );
	update_post_meta( $post_id, '_ugm_language', $lang );
}
add_action( 'save_post', 'ugm_save_news_meta' );
