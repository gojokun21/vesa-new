<?php
/**
 * Email Order Items
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-order-items.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 3.7.0
 */

defined( 'ABSPATH' ) || exit;

$text_align  = is_rtl() ? 'right' : 'left';
$margin_side = is_rtl() ? 'left' : 'right';

foreach ( $items as $item_id => $item ) :
	$product       = $item->get_product();
	$sku           = '';
	$purchase_note = '';
	$image         = '';

	if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
		continue;
	}

	if ( is_object( $product ) ) {
		$sku           = $product->get_sku();
		$purchase_note = $product->get_purchase_note();
		$image         = $product->get_image( $image_size );
	}

	?>
	<div class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'order_item', $item, $order ) ); ?>" style="display:flex; border:0!important; justify-content:space-beteween; width:100%;">
		<div class="td" style="text-align:<?php echo esc_attr( $text_align ); ?>; width:70%; border:0!important; color:black!important; vertical-align: middle; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif; word-wrap:break-word;">
		<?php

		// Show title/image etc.
		if ( $show_image ) {
			echo wp_kses_post( apply_filters( 'woocommerce_order_item_thumbnail', $image, $item ) );
		}

		// Product name.
		echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $item->get_name(), $item, false ) );

		// SKU.
		if ( $show_sku && $sku ) {
			echo wp_kses_post( ' (#' . $sku . ')' );
		}
		
		echo '<div class="product-nameing">';

            $color    = $item->get_meta( 'pa_culoare' );
            $size     = $item->get_meta( 'pa_marime' );
            $quantity = $item->get_quantity();
            
            if ( ! empty( $color ) || ! empty( $size ) ) {
                echo '<p class="product-color">';
                $output = array();
                if ( ! empty( $color ) ) {
                    $output[] = esc_html( ucfirst( $color ) );
                }
                if ( ! empty( $size ) ) {
                    $output[] = esc_html( $size );
                }
                echo implode( ', ', $output );
                echo '</p>';
            }
            
            echo '<p class="product-qty"><span>Cantitate: </span>' . esc_html( $quantity ) . '<span> buc.</span></p>';
        echo '</div>';
		?>
		</div>
		
		<div class="td" style="text-align:<?php echo esc_attr( $text_align ); ?>; width:30%; border:0!important; text-transform:uppercase; color:black!important; text-align:right; font-weight:600; vertical-align:middle; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;">
			<?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?>
		</div>
	</div><hr style="height: 1px; border: none; background-color: #dfdfdf;">
	<?php

	if ( $show_purchase_note && $purchase_note ) {
		?>
		<tr style="border:0!important;">
			<td colspan="3" style="text-align:right!important; vertical-align:middle; color:black!important; border:0!important; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;">
				<?php
				echo wp_kses_post( wpautop( do_shortcode( $purchase_note ) ) );
				?>
			</td>
		</tr>
		<?php
	}
	?>

<?php endforeach; ?>
