<?php
$current_user = wp_get_current_user();
$user_meta    = get_user_meta( get_current_user_id(), PPW_Constants::USER_SUBSCRIBE );

?>
<div class="ppw_wrap_subscribe_form">
	<div class="ppw_subscribe_form">
		<h3><?php echo esc_html__( 'What\'s news?', 'password-protect-page' ); ?></h3>
		<div style="padding-left: 15px;padding-right: 15px;">
			<ul style="list-style: disc;">
				<li>
					<?php echo esc_html__( '[Improvement] Allow', 'password-protect-page' ); ?>
						<a target="_blank" rel="noopener" href="https://passwordprotectwp.com/docs/customize-pcp-form-wordpress-customizer/?utm_source=user-website&utm_medium=sidebar-free-version&utm_campaign=ppwp-free">
							<?php echo esc_html__( 'customizing a description below', 'password-protect-page' ); ?></a>
					<?php echo esc_html__( ' PCP password form.', 'password-protect-page' ); ?>
				</li>
				<li>
					<?php echo esc_html__( '[Improvement] Provide a ', 'password-protect-page' ); ?>
					<a target="_blank" rel="noopener" href="https://passwordprotectwp.com/docs/password-protect-wordpress-content-sections/?utm_source=user-website&utm_medium=sidebar-free-version&utm_campaign=ppwp-free#password-form">
							<?php echo esc_html__( 'shortcode attribute', 'password-protect-page' ); ?></a>
					<?php echo esc_html__( ' to add a description above PCP password form submit button.', 'password-protect-page' ); ?>
				</li>
				<li>
					<?php echo esc_html__( '[Improvement] Provide a hook to add a ', 'password-protect-page' ); ?>
					<a target="_blank" rel="noopener" href="https://passwordprotectwp.com/docs/custom-checkbox-password-form/?utm_source=user-website&utm_medium=sidebar-free-version&utm_campaign=ppwp-free">
							<?php echo esc_html__( 'custom checkbox', 'password-protect-page' ); ?></a>
					<?php echo esc_html__( ' to single password form.', 'password-protect-page' ); ?>
				</li>
				<li>
					<?php echo esc_html__( '[Improvement] Remove option ', 'password-protect-page' ); ?>
					<strong><?php echo esc_html__('Use Custom Form Action') ?></strong>
					<?php echo esc_html__(' in Setting - Advanced, since Lite version 1.8.0.', 'password-protect-page')?>
				</li>
				<li>
					<?php echo esc_html__( '[Improvement] Update WordPress Customizer UI.', 'password-protect-page' ); ?>
				</li>
				<li>
					<?php echo esc_html__( '[BugFix] Add <html> to sitewide password form.', 'password-protect-page' ); ?>
				</li>
				<li>
					<?php echo esc_html__( 'We will ', 'password-protect-page' ); ?>
					<strong><?php echo esc_html__('use &lt;div&gt; tag') ?></strong>
					<?php echo esc_html__( ' to display input field of PCP password form in future versions.', 'password-protect-page' ); ?>
				</li>
			</ul>
		</div>
	</div>
	<form id="ppw_subscribe_form" class="ppw_subscribe_form <?php echo empty( $user_meta ) ? '' : 'ppw_subscribe_hidden'; ?>">
		<h3><?php echo esc_html( 'Feeling lucky?', 'password-protect-page' ); ?></h3>
		<p><?php echo esc_html( 'Be the first to get our latest updates and probably 1-year Pro license for free.', 'password-protect-page' ); ?></p>
		<input type="text" id="ppw_email_subscribe" class="input_email" placeholder="you@example.com" value="<?php echo esc_attr( $current_user->user_email ); ?>"/>
		<input type="hidden" id="ppw_subscribe_form_nonce" value="<?php echo wp_create_nonce( PPW_Constants::SUBSCRIBE_FORM_NONCE ); ?>">
		<p class="ppw_subscribe_error"><?php echo esc_html( 'Please enter your valid email.', 'password-protect-page' ); ?></p>
		<p><input type="submit" class="button button-primary" id="ppw_subscribe_button" value="<?php echo esc_html( 'Get Lucky', 'password-protect-page' ); ?>"/></p>
	</form>
	<div id="ppw_subscribe_form_success" class="ppw_subscribe_form <?php echo empty( $user_meta ) ? 'ppw_subscribe_hidden' : ''; ?>">
		<p><?php echo esc_html( 'Congrats! You\'ve subscribed to our newsletter and now stand a chance to win our 1-year Pro license for free.', 'password-protect-page' ); ?></p>
		<p><?php echo esc_html( 'Stay tuned for our updates :)', 'password-protect-page' ); ?></p>
	</div>
	<div class="ppw_wrap_al">
		<h3>Go Pro with many more powerful features</h3>
		<a target="_blank" rel="noopener" href="http://bit.ly/ppwp-lsb-pro">
			<img src="<?php echo PPW_DIR_URL; ?>admin/images/ppwp-pro-banner.png"/>
		</a>
	</div>
</div>
