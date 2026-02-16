<?php
if (!defined('ABSPATH')) exit;

/**
 * Radio Image Customizer Control
 */
if (class_exists('WP_Customize_Control')) {

	class HimalayanMart_Radio_Image_Control extends WP_Customize_Control {

		public $type = 'himalayanmart-radio-image';

		public function enqueue() {
			wp_enqueue_style(
				'himalayanmart-customizer-controls',
				get_template_directory_uri() . '/assets/css/customizer-controls.css',
				array(),
				'1.0.0'
			);
		}

		public function render_content() {
			if (empty($this->choices)) {
				return;
			}

			?>
			<?php if (!empty($this->label)) : ?>
				<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
			<?php endif; ?>

			<?php if (!empty($this->description)) : ?>
				<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
			<?php endif; ?>

			<div class="hm-radio-image-control">
				<?php foreach ($this->choices as $value => $choice) : ?>
					<label class="hm-radio-image-item">
						<input
							type="radio"
							value="<?php echo esc_attr($value); ?>"
							name="<?php echo esc_attr($this->id); ?>"
							<?php $this->link(); ?>
							<?php checked($this->value(), $value); ?>
						/>
						<?php if (!empty($choice['image'])) : ?>
							<img src="<?php echo esc_url($choice['image']); ?>" alt="<?php echo esc_attr($choice['label']); ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='block';" />
							<span class="hm-radio-image-placeholder" style="display:none; padding: 20px; background: #eee; text-align: center; border-radius: 8px; margin-bottom: 5px;"><?php echo esc_html($choice['label']); ?></span>
						<?php else : ?>
							<span class="hm-radio-image-placeholder" style="padding: 20px; background: #eee; text-align: center; border-radius: 8px; margin-bottom: 5px;"><?php echo esc_html($choice['label']); ?></span>
						<?php endif; ?>
						<span class="hm-radio-image-label"><?php echo esc_html($choice['label']); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
			<?php
		}
	}
}
