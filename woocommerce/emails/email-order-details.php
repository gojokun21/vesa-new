<?php
/**
 * Order details table shown in emails.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-order-details.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

$text_align = is_rtl() ? 'right' : 'left';

do_action( 'woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email ); ?>

<p style="color:black!important;">
	<?php
	if ( $sent_to_admin ) {
		$before = '<a class="link" href="' . esc_url( $order->get_edit_order_url() ) . '">';
		$after  = '</a>';
	} else {
		$before = '';
		$after  = '';
	}

    echo wp_kses_post(
        $before .
        sprintf(
            __( '<span style="color:black!important;">%s / </span>', 'woocommerce' ) . $after . '<time datetime="%s">%s</time>',
            $order->get_order_number(),
            $order->get_date_created()->format( 'c' ),
            date( 'd.m.Y', strtotime( $order->get_date_created() ) )
        )
    );	?>
    <span style="color:black!important;">/ IN PROCESARE</span><br>
    <!--<span style="color:black!important;"><?php echo esc_html( $order->get_billing_email() ); ?> /</span> <span style="color:black!important;"> <?php echo esc_html( $order->get_payment_method_title() ); ?></span>-->
</p>

<div style="margin-bottom: 40px;">
    <h2 style="color:black!important;">DETALII COMANDA</h2><hr style="height: 1px; border: none; background-color: #dfdfdf;">
	<table class="td" cellspacing="0" cellpadding="6" style="width: 100%; border:0!important; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;" border="1">
		<!--<thead>-->
		<!--	<tr>-->
		<!--		<th class="td" scope="col" style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>-->
		<!--		<th class="td" scope="col" style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>-->
		<!--		<th class="td" scope="col" style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php esc_html_e( 'Price', 'woocommerce' ); ?></th>-->
		<!--	</tr>-->
		<!--</thead>-->
		<tbody>
			<?php
			echo wc_get_email_order_items(
				$order,
				array(
					'show_sku'      => $sent_to_admin,
					'show_image'    => false,
					'image_size'    => array( 32, 32 ),
					'plain_text'    => $plain_text,
					'sent_to_admin' => $sent_to_admin,
				)
			);
			?>
		</tbody>
		<tfoot style="text-align:right!important;">
    <?php

        $subtotal = 0;
        foreach ($order->get_items() as $item_id => $item) {
            $product = $item->get_product();
            if ($product) {
                $subtotal += $item->get_quantity() * $product->get_price();
            }
        }

        $shipping_total = $order->get_shipping_total() + $order->get_shipping_tax();

        $order_total = $order->get_total();


        $coupons = $order->get_used_coupons();
        $discount = 0;
        $coupon_codes = '';

        if (!empty($coupons)) {
            foreach ($coupons as $coupon) {
                $coupon_obj = new WC_Coupon($coupon);

                if ($coupon_obj->get_discount_type() === 'percent') {
                    $discount += ($subtotal * $coupon_obj->get_amount()) / 100;
                } else {
                    $discount += $coupon_obj->get_amount();
                }
                $coupon_codes .= $coupon . ' ';
            }
        }
    ?>

    <!-- Subtotal brut -->
    <tr style="border: 0;">
        <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">Subtotal</th>
        <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
            <b><?php echo esc_html(number_format($subtotal, 2)) . ' LEI'; ?></b>
        </td>
    </tr>

    <!-- Reducere aplicată -->
    <?php if (!empty($coupons)) { ?>
        <tr style="border: 0;">
            <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">
                Reducere aplicata: <?php echo esc_html(trim($coupon_codes)); ?>
            </th>
            <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
                <b><?php echo '-' . esc_html(number_format($discount, 2)) . ' LEI'; ?></b>
            </td>
        </tr>
    <?php } ?>

    <!-- Livrare si ridicare din magazin -->
    <?php
            $pickup_location = get_post_meta($order->get_id(), '_pick_up_location', true);
            $shipping_method = $order->get_shipping_method();

            $is_pickup_valid = !empty($pickup_location) && $pickup_location !== 'Nu a fost selectată o locație de ridicare';

            if ($is_pickup_valid && $order->get_shipping_method() == 'Ridicare din magazin') {
                ?>
                <tr style="border: 0;" class="pickup-email">
                    <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">Ridicare din magazin</th>
                    <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
                        <b>
                            <?php
                                if (!empty($pickup_location)) {
                                    echo esc_html($pickup_location);
                                    echo '<style>.shipping-courier{display:none;}</style>';
                                } else {
                                    echo '<style>.pickup-email{}</style>';
                                }
                            ?>
                        </b>
                    </td>
                </tr>
                <?php
            } else {
                ?>
                <tr style="border: 0;" class="shipping-courier">
                    <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">Livrare</th>
                    <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
                        <b>
                            <?php
                                if ( $order->get_shipping_total() == 0 && $subtotal >= 2000 ) {
                                    echo esc_html( 'GRATUIT' );
                                } else {
                                    echo esc_html( intval( $shipping_total ) ) . ' LEI';
                                }
                            ?>
                        </b>
                    </td>
                </tr>
                <?php
            }
            ?>

    <!-- Metoda de plată -->
    <tr style="border: 0;">
        <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">Metoda de plată</th>
        <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
            <b><?php echo esc_html($order->get_payment_method_title()); ?></b>
        </td>
    </tr>

    <!-- TOTAL -->
    <tr style="border: 0;">
        <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;"><b>TOTAL</b></th>
        <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
            <b><?php echo esc_html(number_format($order_total, 2)) . ' LEI'; ?></b>
        </td>
    </tr>

  <?php
$order_id = $order->get_id();
$order = wc_get_order($order_id);

$order_note = $order->get_customer_note();

if (!empty($order_note)) : ?>
    <tr style="border: 0;">
        <th class="td" scope="row" colspan="2" style="text-align:left!important; color:black!important; width:60%!important; border:0!important;">
            <b>NOTA COMANDĂ</b>
        </th>
        <td class="td" style="text-align:right!important; width:40%!important; color:black!important; border:0!important;">
            <b><?php echo esc_html($order_note); ?></b>
        </td>
    </tr>
<?php endif; ?>
</tfoot>

	</table>
</div>

<?php do_action( 'woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email ); ?>
