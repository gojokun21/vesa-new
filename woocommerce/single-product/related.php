<?php
/**
 * Related Products
 *
 * @package WooCommerce\Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

global $product;


$product_categories = $product->get_category_ids();


$subcategories = array();

foreach ( $product_categories as $category_id ) {
    
    $parent_category = get_term( $category_id, 'product_cat' );


    if ( $parent_category->parent != 0 ) {
        $subcategories[] = $category_id;  
    }
}


if ( ! empty( $subcategories ) ) {
    
    $related_products = wc_get_products( array(
        'limit'        => 4, 
        'status'       => 'publish',  
        'orderby'      => 'desc',  
        'tax_query'    => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'id',
                'terms'    => $subcategories, 
                'operator' => 'IN',
            ),
        ),
        // 'meta_query'   => array(
            
        //     array(
        //         'key'     => '_stock_status',
        //         'value'   => 'instock',
        //         'compare' => '=',
        //     ),
        // ),
        'return'       => 'objects',
    ) );

    if ( ! empty( $related_products ) ) {
        foreach ( $related_products as $key => $related_product ) {
            if ($related_product->get_stock_status() == 'outofstock') {
                unset($related_products[$key]); 
            }
        }
    }

    if ( count( $related_products ) < 4 ) {
        $additional_products = wc_get_products( array(
            'limit'        => 4 - count($related_products), 
            'exclude'      => array( $product->get_id() ),
            'status'       => 'publish',
            'orderby'      => 'rand',
            'tax_query'    => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'id',
                    'terms'    => $subcategories,
                    'operator' => 'IN',
                ),
            ),
            // 'meta_query'   => array(
            //     array(
            //         'key'     => '_stock_status',
            //         'value'   => 'instock',
            //         'compare' => '=',
            //     ),
            // ),
            'return'       => 'objects',
        ) );

        $related_products = array_merge( $related_products, $additional_products );
    }

} else {
    $related_products = array();
}

if ( ! empty( $related_products ) ) : ?>

    <section class="related products">

        <?php
        $heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'woocommerce' ) );

        if ( $heading ) :
            ?>
            <h2><?php echo esc_html( $heading ); ?></h2>
        <?php endif; ?>

        <?php woocommerce_product_loop_start(); ?>

            <?php foreach ( $related_products as $related_product ) : ?>

                <?php
                $post_object = get_post( $related_product->get_id() );

                setup_postdata( $GLOBALS['post'] =& $post_object );

                wc_get_template_part( 'content', 'product' );
                ?>

            <?php endforeach; ?>

        <?php woocommerce_product_loop_end(); ?>

    </section>

<?php
else :
    echo '<p>No related products found.</p>';
endif;


$exclude_ids = array( $product->get_id() );
if ( ! empty( $related_product_ids ) ) {
    $exclude_ids = array_merge( $exclude_ids, $related_product_ids );
}

$current_product_id = $product->get_id();

// Luăm categoriile produsului curent
$product_terms = get_the_terms( $current_product_id, 'product_cat' );

$target_category = '';

if ( $product_terms ) {
    foreach ( $product_terms as $term ) {

        // Ajustează după slug-urile tale!
        if ( $term->slug === 'femei' ) {
            $target_category = 'femei';
            break;
        }
        if ( $term->slug === 'barbati' ) {
            $target_category = 'barbati';
            break;
        }

    }
}

// Dacă nu există categorie femei/barbati → nu afișăm nimic
if ( empty( $target_category ) ) {
    return;
}

// Excludem produsul actual + related
$exclude_ids = array( $current_product_id );
if ( ! empty( $related_product_ids ) ) {
    $exclude_ids = array_merge( $exclude_ids, $related_product_ids );
}

$interested_products = wc_get_products( array(
    'limit'   => 4,
    'status'  => 'publish',
    'orderby' => 'rand',
    'category' => array( $target_category ), // ← categoria detectată automat
    'exclude'  => $exclude_ids,
    'return'  => 'objects',
) );

if ( ! empty( $interested_products ) ) : ?>
    <section class="featured products">
        <h2><?php echo esc_html__( 'Te-ar mai interesa și', 'woocommerce' ); ?></h2>
        <?php woocommerce_product_loop_start(); ?>
        <?php foreach ( $interested_products as $int_product ) :
            $post_object = get_post( $int_product->get_id() );
            setup_postdata( $GLOBALS['post'] =& $post_object );
            wc_get_template_part( 'content', 'product' );
        endforeach; ?>
        <?php woocommerce_product_loop_end(); ?>
    </section>
<?php endif; ?>

<?php wp_reset_postdata(); ?>
