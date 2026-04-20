<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

?>

<div class="vesa_before_checkout_section">
	<h1 class="entry-title">
		<?php the_title(); ?>
	</h1>
	<?php 
		do_action('vesa_before_checkout_form');
	?>
</div>

<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
	<?php if ( $checkout->get_checkout_fields() ) : ?>

		<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

		<div class="row nowrp" id="customer_details">
			<div class="col-lg-8" id="form_fields_checkout">
				<?php do_action( 'woocommerce_checkout_billing' ); ?>
				<?php do_action( 'woocommerce_checkout_shipping' ); ?>
			</div>

			<div class="col-lg-44" id="review_checkout">
				<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
	
				<h3 id="order_review_heading"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>
				
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
			</div>
		</div>

		<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

	<?php endif; ?>

	<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

</form>


<?php
if (function_exists('WC')) {
    $cart_items = WC()->cart->get_cart();
    $product_names = [];
    $product_ids = [];
    $total_value = 0;

    foreach ($cart_items as $cart_item) {
        $product = $cart_item['data'];

        // Verificăm dacă este o variație și luăm ID-ul corect
        if (isset($cart_item['variation_id']) && $cart_item['variation_id'] > 0) {
            // Este o variație - folosim variation_id
            $product_ids[] = $cart_item['variation_id'];
        } else {
            // Este un produs simplu - folosim product_id
            $product_ids[] = $cart_item['product_id'];
        }

        $product_names[] = $product->get_name();
        $total_value += $cart_item['line_total'] + $cart_item['line_tax'];
    }

    $product_names_string = implode(', ', array_map('addslashes', $product_names));
    $total_value = floor($total_value);
}
?>



<script>
    fbq('track', 'InitiateCheckout', {
        content_name: "<?php echo $product_names_string; ?>",
        content_ids: <?php echo json_encode($product_ids); ?>,
        content_type: 'product',
        value: <?php echo $total_value; ?>,
        currency: 'RON'
    });
</script>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
