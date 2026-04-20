<?php
/**
 * Checkout coupon form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-coupon.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.4
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() ) { // @codingStandardsIgnoreLine.
	return;
}

?>
<div class="woocommerce-form-coupon-toggle">
	<?php wc_print_notice( apply_filters( 'woocommerce_checkout_coupon_message', esc_html__( 'Aveți un cupon', 'child-elementor' ) . ' <a href="#" class="showcoupon">' . esc_html__( 'Dă clic aici pentru a introduce codul', 'child-elementor' ) . '</a>' ), 'notice' ); ?>
</div>

<form class="checkout_coupon woocommerce-form-coupon" method="post" style="display:none">

	<div class="title_coupon_container">
		<p><?php esc_html_e( 'Introduceti codul voucher-ului', 'child-elementor' ); ?></p>
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<div class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<?php wc_cart_totals_coupon_html( $coupon ); ?>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="coupon_flex">
		<input type="text" name="coupon_code" class="input-text" placeholder="" id="coupon_code" value="" />

		<div class="apply_code">
			<button type="submit" class="general_link tnp-submit" name="apply_coupon" value="<?php esc_attr_e( 'Apply code', 'child-elementor' ); ?>">
				<?php esc_html_e( 'Aplica cod', 'child-elementor' ); ?>
			</button>
			<i class="fas fa-chevron-right" aria-hidden="true"></i>
		</div>
		
	</div>

</form>