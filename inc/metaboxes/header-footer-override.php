<?php
if (!defined('ABSPATH')) exit;

function himalayanmart_add_header_footer_override_metabox() {
	add_meta_box(
		'hm_header_footer_override',
		__('Header/Footer Layout Override', 'himalayanmart'),
		'himalayanmart_render_header_footer_override_metabox',
		array('page', 'post', 'product', 'homestay'),
		'side',
		'default'
	);
}
add_action('add_meta_boxes', 'himalayanmart_add_header_footer_override_metabox');

function himalayanmart_render_header_footer_override_metabox($post) {

	wp_nonce_field('himalayanmart_save_hf_override', 'himalayanmart_hf_override_nonce');

	$header = get_post_meta($post->ID, '_hm_header_layout_override', true);
	$footer = get_post_meta($post->ID, '_hm_footer_layout_override', true);

	$layouts = array(
		''         => __('Default (Customizer)', 'himalayanmart'),
		'layout-1' => __('Layout 1', 'himalayanmart'),
		'layout-2' => __('Layout 2', 'himalayanmart'),
		'layout-3' => __('Layout 3', 'himalayanmart'),
		'layout-4' => __('Layout 4', 'himalayanmart'),
		'layout-5' => __('Layout 5', 'himalayanmart'),
	);

	?>
	<p>
		<label for="hm_header_layout_override"><strong><?php esc_html_e('Header Layout', 'himalayanmart'); ?></strong></label>
		<select name="hm_header_layout_override" id="hm_header_layout_override" style="width:100%;">
			<?php foreach ($layouts as $value => $label) : ?>
				<option value="<?php echo esc_attr($value); ?>" <?php selected($header, $value); ?>>
					<?php echo esc_html($label); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>

	<p>
		<label for="hm_footer_layout_override"><strong><?php esc_html_e('Footer Layout', 'himalayanmart'); ?></strong></label>
		<select name="hm_footer_layout_override" id="hm_footer_layout_override" style="width:100%;">
			<?php foreach ($layouts as $value => $label) : ?>
				<option value="<?php echo esc_attr($value); ?>" <?php selected($footer, $value); ?>>
					<?php echo esc_html($label); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

function himalayanmart_save_header_footer_override($post_id) {

	if (!isset($_POST['himalayanmart_hf_override_nonce']) ||
		!wp_verify_nonce($_POST['himalayanmart_hf_override_nonce'], 'himalayanmart_save_hf_override')) {
		return;
	}

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

	if (!current_user_can('edit_post', $post_id)) return;

	$header = isset($_POST['hm_header_layout_override']) ? sanitize_text_field($_POST['hm_header_layout_override']) : '';
	$footer = isset($_POST['hm_footer_layout_override']) ? sanitize_text_field($_POST['hm_footer_layout_override']) : '';

	update_post_meta($post_id, '_hm_header_layout_override', $header);
	update_post_meta($post_id, '_hm_footer_layout_override', $footer);
}
add_action('save_post', 'himalayanmart_save_header_footer_override');
