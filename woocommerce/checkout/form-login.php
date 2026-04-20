<?php
/**
 * Checkout login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( is_user_logged_in() || 'no' === get_option( 'woocommerce_enable_checkout_login_reminder' ) ) {
	return;
}

?>
<div class="woocommerce-form-login-toggle">
	<fieldset id="account_options">
		<!-- Toggle Autentificare -->
		<label class="woocommerce-form__label" for="login_panel" id="login_trigger">
			<input type="radio" name="account_options" id="login_panel" />
			<span><?php echo esc_html__( 'Autentificare', 'woocommerce' ); ?></span>
		</label>
		<!-- end Toggle Autentificare -->

		<!-- Create account -->
		<?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
			<div class="woocommerce-account-fields">
				<?php if ( ! $checkout->is_registration_required() ) : ?>

					<p class="form-row form-row-wide create-account m-0">
						<label class="woocommerce-form__label create__account" id="close_auth_toggle" for="create_acccount">
							<input class="woocommerce-form__input" id="create_acccount" <?php checked( ( true === $checkout->get_value( 'createaccount' ) || ( true === apply_filters( 'woocommerce_create_account_default_checked', false ) ) ), true ); ?> type="radio" name="account_options"/> <span><?php esc_html_e( 'Create an account?', 'woocommerce' ); ?></span>
						</label>
					</p>

				<?php endif; ?>
			</div>
		<?php endif; ?>
		<!-- end Create account -->

		<!-- Continua fara cont -->
		<label class="woocommerce-form__label" for="no_account" id="close_auth_toggle_second">
			<input type="radio" name="account_options" id="no_account" checked /> 
			<span>Continua fara cont</span>
		</label>
		<!-- end Continua fara cont -->
	</fieldset>
	
	<div class="woocommerce_login_form_checkout" id="login_form_checkout" style="display: none;">
	<form method="post" class="login" redirect="<?php  wc_get_checkout_url() ?>" style="border:0; padding:0;">
		<p class="form-row form-row-first">
			<label for="username"><?php esc_html_e( 'Username or email address', 'woocommerce' ); ?> <span class="required">*</span></label>
			<input type="text" class="input-text" name="username" id="account_password" autocomplete="username" />
		</p>
		<p class="form-row form-row-last">
			<label for="password"><?php esc_html_e( 'Password', 'woocommerce' ); ?> <span class="required">*</span></label>
			<input class="input-text" type="password" name="password" id="account_password" autocomplete="current-password" />
		</p>
		<p class="form-row" style="display:flex; align-items: center;">
			<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
				<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
			</label>
			<a class="link-ml-2" style="color:#214af1;" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'woocommerce' ); ?></a>

		</p>
		<p class="form-row">
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
			<button type="submit" class="woocommerce-button button woocommerce-form-login__submit btn_black btn-bl" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Log in', 'woocommerce' ); ?></button>
		</p>

	</form>
</div>



<div class="woocommerce_register_form_checkout" id="register_form_checkout" style="display: none; ">
	<form method="post" class="register" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" style="border:0; padding:0;">
		<?php do_action( 'woocommerce_register_form_start' ); ?>

		<p class="form-row form-row-first">
			<label for="reg_email"><?php esc_html_e( 'Email address', 'woocommerce' ); ?> <span class="required">*</span></label>
			<input type="email" class="input-text" name="email" id="account_password" autocomplete="email" value="<?php if ( ! empty( $_POST['email'] ) ) echo esc_attr( wp_unslash( $_POST['email'] ) ); ?>" />
		</p>

		<p class="form-row form-row-last">
			<label for="reg_password"><?php esc_html_e( 'Password', 'woocommerce' ); ?> <span class="required">*</span></label>
			<input type="password" class="input-text" name="password" id="account_password" autocomplete="new-password" />
		</p>

		<div class="clear"></div>

		<?php do_action( 'woocommerce_register_form' ); ?>
		<?php do_action( 'register_form' ); ?>

		<p class="woocommerce-FormRow form-row">
			<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
			<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit btn_black btn-bl" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Register', 'woocommerce' ); ?></button>
		</p>

		<?php do_action( 'woocommerce_register_form_end' ); ?>
	</form>
</div>
</div>




<div class="woocommerce_login_form_checkout" id="login_form_checkout" style="display: none;">
	<?php 
	woocommerce_login_form(
		array(
			'redirect' => wc_get_checkout_url(),
			'hidden'   => false,
		)
	);
	?>
</div>

<script type="text/javascript">
	jQuery(document).ready(function($) {

		var loginPanel = document.getElementById('login_panel');
		var loginForm = document.getElementById('login_form_checkout');
		var accountOptions = document.getElementsByName('account_options');

		loginPanel.addEventListener('change', function() {
			if (this.checked) {
				loginForm.style.display = 'block';
			}
		});

		accountOptions.forEach(function(option) {
			option.addEventListener('change', function() {
				if (!loginPanel.checked) {
					loginForm.style.display = 'none';
				}
			});
		});
	});
</script>

<script type="text/javascript">
    jQuery(document).ready(function($) {
        var createAccountPanel = document.getElementById('create_acccount');
        var registerForm = document.getElementById('register_form_checkout');

        createAccountPanel.addEventListener('change', function() {
            if (this.checked) {
                registerForm.style.display = 'block';
            } else {
                registerForm.style.display = 'none';
            }
        });

        var accountOptions = document.getElementsByName('account_options');
        accountOptions.forEach(function(option) {
            option.addEventListener('change', function() {
                if (!createAccountPanel.checked) {
                    registerForm.style.display = 'none';
                }
            });
        });
    });
</script>