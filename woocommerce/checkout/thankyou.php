<?php
/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
if ( ! isset( $order ) || ! $order instanceof WC_Order ) {
    return;
}
?>

<div class="woocommerce-order">

    <?php
    if ( $order ) :

        do_action( 'woocommerce_before_thankyou', $order->get_id() );
        ?>

        <?php if ( $order->has_status( 'failed' ) ) : ?>

        <p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce' ); ?></p>

        <p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
            <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button pay"><?php esc_html_e( 'Pay', 'woocommerce' ); ?></a>
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button pay"><?php esc_html_e( 'My account', 'woocommerce' ); ?></a>
            <?php endif; ?>
        </p>

    <?php else : ?>

        <?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>

        <ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">

            <li class="woocommerce-order-overview__order order">
                <?php esc_html_e( '', 'woocommerce' ); ?>
                <strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="invisible-span"> / </span></strong>
            </li>

            <li class="woocommerce-order-overview__date date">
                <?php esc_html_e( '', 'woocommerce' ); ?>
                <strong><?php echo date_i18n( 'd.m.Y', strtotime( $order->get_date_created() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="invisible-span"> / </span></strong>
            </li>

            <li class="woocommerce-order-overview__total total">
                <?php esc_html_e( '', 'woocommerce' ); ?>
                <strong><?php echo 'In procesare';?><span class="invisible-span"> / </span></strong>
            </li>

            <?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
                <li class="woocommerce-order-overview__email email">
                    <?php esc_html_e( '', 'woocommerce' ); ?>
                    <strong><?php echo $order->get_billing_email(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="invisible-span"> / </span></strong>
                </li>
            <?php endif; ?>

            <?php if ( $order->get_payment_method_title() ) : ?>
                <li class="woocommerce-order-overview__payment-method method">
                    <?php esc_html_e( '', 'woocommerce' ); ?>
                    <strong>Plata: <?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
                </li>
            <?php endif; ?>

        </ul>

    <?php endif; ?>

        <?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
        <?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>

    <?php else : ?>

        <?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>

    <?php endif; ?>


    <?php
    $content_names = [];
    $content_ids = [];
    $values = [];
    $shipping_total_with_tax = $order->get_shipping_total() + $order->get_shipping_tax();
    $order_id = $order->get_id();

    foreach ( $order->get_items() as $item_id => $item ) {
        $product = $item->get_product();
        $product_name = $item->get_name();

        if ( ! $product ) {
            continue;
        }

        // Folosim variation_id pentru variații, altfel product_id
        if ( $item->get_variation_id() > 0 ) {
            $product_id = $item->get_variation_id();
        } else {
            $product_id = $item->get_product_id();
        }

        $product_total_with_tax = wc_get_price_including_tax( $product, ['qty' => $item->get_quantity()] );

        $content_names[] = $product_name;
        $content_ids[] = $product_id;
        $values[] = $product_total_with_tax;
    }

    $total_value = array_sum($values) + $shipping_total_with_tax;
    ?>

    <script>
        fbq('track', 'Purchase', {
            content_name: '<?php echo implode(', ', $content_names); ?>',
            content_ids: <?php echo json_encode($content_ids); ?>,
            content_type: 'product',
            value: <?php echo $total_value; ?>,
            currency: 'RON'
        });
    </script>


    <?php
    $content_namese = [];
    $content_idse = [];
    $valuese = [];
    $shipping_total_with_taxe = $order->get_shipping_total() + $order->get_shipping_tax();
    $order_ide = $order->get_id();

    foreach ( $order->get_items() as $item_id => $item ) {
        $producte = $item->get_product();
        $product_namee = $item->get_name();

        $product_ide = $producte->is_type( 'variation' ) ? $producte->get_variation_id() : $item->get_product_id();

        $product_total_with_taxe = wc_get_price_including_tax( $producte, ['qty' => $item->get_quantity()] );

        $content_namese[] = $product_namee;
        $content_idse[] = $product_ide;
        $valuese[] = $product_total_with_taxe;
    }

    $total_valuee = array_sum($valuese) + $shipping_total_with_taxe;
    ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            gtag('event', 'conversion', {
                'send_to': 'AW-950742038/lS5KCLC_ld0BEJbYrMUD',
                'value': <?php echo floatval($total_valuee); ?>,
                'currency': 'RON',
                'transaction_id': '<?php echo esc_js($order_ide); ?>'
            });
            console.log("Google Ads conversion event fired!");
        });
    </script>

</div>