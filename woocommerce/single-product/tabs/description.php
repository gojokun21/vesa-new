<?php
/**
 * Description tab
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/tabs/description.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 2.0.0
 */

defined( 'ABSPATH' ) || exit;

global $post;

$heading = apply_filters( 'woocommerce_product_description_heading', __( 'Description', 'woocommerce' ) );
$product_id = $post->ID;
?>


<?php if($product_id == 81778) : ?>

    <!-- INFORMATII ADITIONALE DESKTOP CARD CADOU -->
    <div class="detalii_aditionale_section d-none d-xl-flex">

        <div class="mid-gift">
            <div class="compozitie_section">
                <div class="description_section">
                    <?php if ( $heading ) : ?>
                        <h4><?php echo esc_html( $heading ); ?></h4>
                    <?php endif; ?>
                    <?php the_content(); ?>
                </div>

                <?php if ( get_field('explicatii_card') ) : ?>
                    <div class="explicatii-card">
                        <?php echo get_field('explicatii_card'); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="ingrijiri_section send-gift">
                <h4><?php esc_html_e('Cum il poti trimite?', 'child-elementor'); ?></h4>
                <?php if ( get_field('cum_trimiti_card') ) : ?>
                    <div class="cum-trimiti-card">
                        <?php echo get_field('cum_trimiti_card'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- end INFORMATII ADITIONALE DESKTOP -->
    </div>


<?php else : ?>


    <div class="detalii_aditionale_section d-none d-xl-flex">
        <div class="description_section">
            <?php if ( $heading ) : ?>
                <h4><?php echo esc_html( $heading ); ?></h4>
            <?php endif; ?>
            <?php the_content(); ?>
        </div>

        <div class="middle_section">
            <div class="compozitie_section">
                <h4><?php esc_html_e('Compozitie', 'understrap'); ?></h4>
                <p class="m-0"><?php the_field('compozitie_produse'); ?></p>
            </div>

            <div class="ingrijiri_section">
                <h4><?php the_field('titlu_ingrijiri', 'option'); ?></h4>
                <?php

                // Check rows exists.
                if( have_rows('lista_ingrijiri','option') ): ?>
                    <ul class="csm_ul">
                        <?php
                        while( have_rows('lista_ingrijiri', 'option') ) : the_row();

                            // Load sub field value.
                            $icon = get_sub_field('icon');
                            $text = get_sub_field('text'); ?>

                            <li>
                                <img src="<?php echo $icon; ?>" />
                                <p class="m-0"><?php echo $text; ?></p>
                            </li>

                        <?php
                            // End loop.
                        endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="last_section">
            <div class="informatii_utile_section">
                <h4><?php the_field('titlu_info', 'option'); ?></h4>
                <?php

                // Check rows exists.
                if( have_rows('lista_informatii','option') ): ?>
                    <ul class="csm_ul">
                        <?php
                        while( have_rows('lista_informatii', 'option') ) : the_row();

                            // Load sub field value.
                            $iconInfo = get_sub_field('icon_info');
                            $textInfo = get_sub_field('text_info'); ?>

                            <li>
                                <img src="<?php echo $iconInfo; ?>" />
                                <p class="m-0"><?php echo $textInfo; ?></p>
                            </li>

                        <?php
                            // End loop.
                        endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="social_sharing_section">
                <!--<h4>Distribuie pe</h4>-->
            </div>
        </div>
        <!-- end INFORMATII ADITIONALE DESKTOP -->
    </div>

<?php endif; ?>






































<!-- INFORMATII ADITIONALE MOBILE  -->
<div class="mobile_collapse_info d-block d-xl-none">
    <div class="informatii_utile_section">
        <?php

        // Check rows exists.
        if( have_rows('lista_informatii','option') ): ?>
            <ul class="csm_ul">
                <?php
                while( have_rows('lista_informatii', 'option') ) : the_row();

                    // Load sub field value.
                    $iconInfo = get_sub_field('icon_info');
                    $textInfo = get_sub_field('text_info'); ?>

                    <li>
                        <img src="<?php echo $iconInfo; ?>" />
                        <p class="m-0"><?php echo $textInfo; ?></p>
                    </li>

                <?php
                    // End loop.
                endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div id="accordion">
        <div class="cardy bb-1">
            <div class="card-header" id="headingOne">
                <h3 class="mb-0">
                    <button class="btn btn-linko" id="collapseOne">
                        <?php if ( $heading ) : ?>
                            <?php echo esc_html( $heading ); ?> <i class="fas fa-chevron-down"></i>
                        <?php endif; ?>
                    </button>
                </h3>
            </div>

            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                <div class="card-body">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
        <div class="cardy bb-1">
            <div class="card-header" id="headingTwo">
                <h3 class="mb-0">
                    <button class="btn btn-linko collapsed" id="collapseTwo">
                        <?php esc_html_e('Compozitie', 'understrap'); ?> <i class="fas fa-chevron-down"></i>
                    </button>
                </h3>
            </div>
            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                <div class="card-body">
                    <div class="compozitie_section">
                        <p class="m-0"><?php the_field('compozitie_produse'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="cardy bb-1">
            <div class="card-header" id="headingThree">
                <h3 class="mb-0">
                    <button class="btn btn-linko collapsed" id="collapseThree">
                        <?php the_field('titlu_ingrijiri', 'option'); ?> <i class="fas fa-chevron-down"></i>
                    </button>
                </h3>
            </div>
            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                <div class="card-body">
                    <div class="ingrijiri_section">
                        <?php

                        // Check rows exists.
                        if( have_rows('lista_ingrijiri','option') ): ?>
                            <ul class="csm_ul">
                                <?php
                                while( have_rows('lista_ingrijiri', 'option') ) : the_row();

                                    // Load sub field value.
                                    $icon = get_sub_field('icon');
                                    $text = get_sub_field('text'); ?>

                                    <li>
                                        <img src="<?php echo $icon; ?>" />
                                        <p class="m-0"><?php echo $text; ?></p>
                                    </li>

                                <?php
                                    // End loop.
                                endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="social_sharing_section">
        <!--<h4>Distribuie pe</h3>-->
    </div>
</div>
<!-- end INFORMATII ADITIONALE MOBILE  -->

<?php
$product_title = get_the_title();
if( $product_title == "Card cadou") :
    ?>
    <div class="card_block">
        <div class="row">
            <div class="col-4">
                Test
            </div>
            <div class="col-8">
                <div class="row">
                    <div class="col-12">
                        Test
                    </div>
                    <div class="col-12">
                        Test
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
global $product;

if ( ! is_a( $product, 'WC_Product' ) ) {
    $product = wc_get_product( get_the_ID() );
}
$categories = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'orderby' => 'parent', 'order' => 'ASC' ) );
$product_id = $product->get_id();
$product_name = $product->get_name();
$category_name = !empty($categories) ? $categories[0]->name : '';
$product_price = $product->get_price();
if ( empty($product_price) && $product->is_type('variable') ) {
    $product_price = $product->get_variation_price('min');
}
$product_price = !empty($product_price) ? floatval($product_price) : 0;
$product_currency = get_woocommerce_currency();
$is_variable_product = $product->is_type('variable');



?>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        var isVariableProduct = <?php echo $is_variable_product ? 'true' : 'false'; ?>;
        var baseProductId = '<?php echo esc_js($product_id); ?>';
        var basePrice = <?php echo json_encode(floatval($product_price)); ?>;

        // Funcție pentru a obține variation_id curent
        function getCurrentVariationId() {
            if (isVariableProduct) {
                var variationInput = document.querySelector('input[name="variation_id"]');
                if (variationInput && variationInput.value && parseInt(variationInput.value) > 0) {
                    return String(variationInput.value);
                }
            }
            return baseProductId;
        }

        // Funcție pentru a obține prețul variației curente
        function getCurrentVariationPrice() {
            if (isVariableProduct) {
                var priceElement = document.querySelector('.single_variation_wrap .woocommerce-variation-price .woocommerce-Price-amount bdi');
                if (priceElement) {
                    var priceText = priceElement.textContent.replace(/[^0-9.,]/g, '').replace(',', '.');
                    return parseFloat(priceText) || basePrice;
                }
            }
            return basePrice;
        }

        if (sessionStorage.getItem("fbq_addToCart") === "true") {
            var storedVariationId = sessionStorage.getItem("fbq_addToCart_variation_id");
            var storedPrice = sessionStorage.getItem("fbq_addToCart_price");
            var trackId = storedVariationId ? storedVariationId : baseProductId;
            var trackPrice = storedPrice ? parseFloat(storedPrice) : basePrice;

            fbq('track', 'AddToCart', {
                content_name: '<?php echo esc_js(get_the_title()); ?>',
                content_category: '<?php echo esc_js($category_name); ?>',
                content_ids: [trackId],
                content_type: 'product',
                value: trackPrice,
                currency: 'RON'
            });

            sessionStorage.removeItem("fbq_addToCart");
            sessionStorage.removeItem("fbq_addToCart_variation_id");
            sessionStorage.removeItem("fbq_addToCart_price");
        }

        var addToCartBtn = document.getElementById("addToCartButton");
        if (addToCartBtn) {
            addToCartBtn.addEventListener("click", function() {
                var currentVariationId = getCurrentVariationId();
                var currentPrice = getCurrentVariationPrice();

                // Salvăm în sessionStorage pentru declanșare la reload (după redirect)
                sessionStorage.setItem("fbq_addToCart", "true");
                sessionStorage.setItem("fbq_addToCart_variation_id", currentVariationId);
                sessionStorage.setItem("fbq_addToCart_price", currentPrice);

                // NU trimitem fbq('track', 'AddToCart') aici - se va trimite la reload din sessionStorage
                console.log("AddToCart data saved to sessionStorage for ID: " + currentVariationId);
            });
        }
    });
</script>




<script>
    gtag('event', 'page_view', {
        'send_to': 'AW-950742038',
        'value': <?php echo json_encode(floatval($product_price)); ?>,
        'items': [{
            'id': '<?php echo esc_js($product_id); ?>',
            'google_business_vertical': 'retail'
        }, {
            'id': '<?php echo esc_js($product_id); ?>',
            'location_id': '',
            'google_business_vertical': 'custom'
        }]
    });
</script>



<script>
    // ViewContent Facebook Pixel - trimite variation_id pentru produse variabile
    (function() {
        var isVariableProduct = <?php echo $is_variable_product ? 'true' : 'false'; ?>;
        var baseProductId = '<?php echo esc_js($product_id); ?>';
        var basePrice = <?php echo json_encode(floatval($product_price)); ?>;
        var productName = '<?php echo esc_js($product_name); ?>';
        var categoryName = '<?php echo esc_js($category_name); ?>';
        var lastSentVariationId = null;

        function sendViewContent(contentId, price) {
            var idStr = String(contentId);

            // Trimite doar dacă e o variație diferită de ultima trimisă
            if (idStr === lastSentVariationId) {
                return;
            }
            lastSentVariationId = idStr;

            fbq('track', 'ViewContent', {
                content_name: productName,
                content_category: categoryName,
                content_ids: [idStr],
                content_type: 'product',
                value: price,
                currency: 'RON'
            });
        }

        if (isVariableProduct) {
            // Produse variabile - trimite ViewContent când se selectează variația
            jQuery(document).on('found_variation', 'form.variations_form', function(event, variation) {
                if (variation && variation.variation_id) {
                    var variationPrice = variation.display_price || basePrice;
                    sendViewContent(variation.variation_id, variationPrice);
                }
            });

            // Resetează când se face reset la variație
            jQuery(document).on('reset_data', 'form.variations_form', function() {
                lastSentVariationId = null;
            });
        } else {
            // Produse simple - trimite ViewContent la încărcare
            sendViewContent(baseProductId, basePrice);
        }
    })();
</script>
