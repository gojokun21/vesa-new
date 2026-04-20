<?php

$terms = get_terms(
    array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
    )
);
$terms_corresponding_attributes = [];
// Check if any term exists
if ( !empty( $terms ) && is_array( $terms ) ) {
    // Run a loop and print them all
    $count = 0;
    foreach ( $terms as $term ) {
        $terms_corresponding_attributes[ $term->term_id ] = array( 'pa_marime' => [], 'pa_culoare' => [], 'pa_material' => [] );
        $count++;
    }
    //echo 'Total terms: ' . $count;
}
$products = get_posts(
    array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'hide_empty' => false,
    )
);

function get_products_params( $product_id = null ) {

    if ( func_num_args() > 0 ) {
        $result = array();
        $productAttributes = get_post_meta( $product_id, '_product_attributes' );
        foreach ( $productAttributes as $value ) {
            while ( count( $value ) > 0 ) {
                $popValue = array_pop( $value );
                $attrName = $popValue[ 'name' ];
                $productNAttr = wc_get_product_terms( $product_id, $attrName, array( 'fields' => 'names' ) );
                array_push( $result, [ $attrName => $productNAttr ] );

            }
        }
    }
    return isset( $result ) ? $result : null;
}

// Check all products terms and attr
if ( !empty( $products ) && is_array( $products ) ) {
    foreach ( $products as $prod ) {
        $terms_corresponding_attributes = add_attributes_to_coresponding_products_terms( get_the_terms( $prod->ID, 'product_cat' ), get_products_params( $prod->ID ) );
    }
}

function add_attributes_to_coresponding_products_terms( $terms, $attr ) {
    $pa_attributes = [ 'pa_marime' => [], 'pa_culoare' => [], 'pa_material' => [] ];
    global $terms_corresponding_attributes;
    $copy = &$terms_corresponding_attributes;
    foreach ( $terms as $term ) {
        if ( !isset( $terms_corresponding_attributes[ $term->term_id ] ) ) {
            $copy[ $term->term_id ] = array( 'pa_marime' => [], 'pa_culoare' => [], 'pa_material' => [] );
        }
        foreach ( $attr as $attr_key => $attr_value ) {
            foreach ( $pa_attributes as $pa_key => $pa_value ) {
                if ( isset( $attr_value[ $pa_key ] ) ) {
                    $copy[ $term->term_id ][ $pa_key ] = array_unique( array_merge( $copy[ $term->term_id ][ $pa_key ], $attr_value[ $pa_key ] ) );
                }
            }
        }
    }
    $terms_corresponding_attributes = $copy;
    return $copy;
}

update_option( 'regenerated_corresponding_terms_attributes', $terms_corresponding_attributes );
// var_dump( $terms_corresponding_attributes );
?>