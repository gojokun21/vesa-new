<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
 ?>
 <header class="woocommerce-products-header container-fluid px-0">
        <div class="container-lg custom_padding_80 custom_padding_40 site-main">
            <?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
                <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
            <?php endif; ?>

            <?php
            /**
             * Hook: woocommerce_archive_description.
             *
             * @hooked woocommerce_taxonomy_archive_description - 10
             * @hooked woocommerce_product_archive_description - 10
             */
            do_action( 'woocommerce_archive_description' );

            $queried_object = get_queried_object();

            $taxonomy = '';
            $term_id = 0;
            $description = '';
            $custom_terms = [];
            $terms = [];
            
            if ( $queried_object instanceof WP_Term ) {
                $taxonomy = $queried_object->taxonomy;
                $term_id = $queried_object->term_id;
            
                $description = get_field( 'descriere_generala_categorie', $taxonomy . '_' . $term_id );
                $custom_terms = get_field( 'selecteaza_subcategoriile', $taxonomy . '_' . $term_id );
            
                $terms = get_terms( [
                    'taxonomy' => $taxonomy,
                    'hide_empty' => true,
                    'parent' => $term_id
                ] );
            }
            /*var_dump( $taxonomy );
            var_dump( $terms );
            var_dump( $custom_terms );
            var_dump( $queried_object->slug );*/
            // echo $description;

            if ( $custom_terms ) : ?>
                <div class="category_list">
                <ul class="csm_ul">
                    <?php foreach ( $custom_terms as $term ): ?>
                        <li><a href="<?php echo get_term_link( $term ); ?>"> <?php echo $term->name; ?> </a></li>
                    <?php
                    endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

        </div>
        
        
        
<div id="modalFilters" class="modal">
  <div class="modal-content go-filters-mobile">
      <div class="mobile-filter-hd">
          <div class="child-filter-hd">
              <h3>Filtre</h3>
          </div>
          
          <div class="child-filter-hd">
              <span class="close">&times;</span>
          </div>
      </div>
    
                    <div class="vesa-woo-filters" data-default="<?php echo $queried_object->slug; ?>">
                        
                        <div class="vesa-filters-group">
                            <!-- Start-Marimi -->
                            <div class="vesa-filter-type sizes-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Marime', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options sizes">
                                    <?php echo do_shortcode('[wpf-filters id=3]'); ?>
                                </div>
                            </div>
                            <!-- End-Marimi -->
                            <!-- Start-Culoare -->
                            <div class="vesa-filter-type">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Culoare', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options categories">
                                    <?php echo do_shortcode('[wpf-filters id=4]'); ?>
                                </div>
                            </div>
                            <!-- End-Culoare -->
                           <!-- Start-Material -->
                            <div class="vesa-filter-type material-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Material', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>

                                <div class="filter-options material">
                                    <?php echo do_shortcode('[wpf-filters id=5]'); ?>
                                </div>
                            </div>
                            <!-- End-Material -->
                            <!-- Start-Pret -->
                            <div class="vesa-filter-type price-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Pret', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options prices">
                                    <?php echo do_shortcode('[wpf-filters id=2]'); ?>
                                </div>
                            </div>
                            <!-- End-Pret -->
                        </div>
                    </div>
        </div>
</div> 


        
<div id="modalFiltersSort" class="modal">
  <div class="modal-content go-filters-mobile">
      <div class="mobile-filter-hd">
          <div class="child-filter-hd">
              <h3>Sorteaza</h3>
          </div>
          
          <div class="child-filter-hd">
              <span class="closea">&times;</span>
          </div>
      </div>
    
                    <div class="vesa-woo-filters" data-default="<?php echo $queried_object->slug; ?>">
                        <div class="vesa-filters-group">
                            <div class="vesa-filter-type price-filter">
                                <div class="filter-header">
                                <span class="label"><?php esc_html_e('Sortează', 'hello-elementor'); ?></span>
                                <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                            </div>
                            <div class="filter-options recommended">
                                <?php echo do_shortcode('[wpf-filters id=6]'); ?>
                            </div>
                            </div>
                        </div>
             </div>
        </div>
</div> 




        <div class="vesa-woo-filters-wrapper">
                <div class="vesa-woo-filters-holder">
                    <div class="vesa-woo-filters" data-default="<?php echo $queried_object->slug; ?>">
                    <?php /*echo do_shortcode( '[searchandfilter id="filtru_produse"]' ); */ ?>
                        <div class="vesa-filter-type mobile">
                            <div class="filter-header">
                                <span class="label" id="openFiltersbtn"><?php esc_html_e('Filtre', 'hello-elementor'); ?></span>
                                <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                            </div>
                        </div>
                        <div class="vesa-filters-group">
                            <div class="group-header">
                                <span class="label">Filtre</span>
                                <span class="filters-actions" data-active-filters="false">
                                    <span class="close-indicator" data-has-click-event="true"></span>
                                    <div id="vesa-apply-filters" class="apply-filters">
                                        <span><?php esc_html_e('Apply filters', 'hello-elementor'); ?></span>
                                        <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                    </div>
                                </span>

                            </div>
                            <div class="group-filters-mobile empty">
                                <div id="clone-filters-mobile" style="display:none;">
                                    <div class="box-attr-term remove-filter-term" data-slug="" data-value="">
                                        <span class="label"></span>
                                        <span class="icon-remove"></span>
                                    </div>
                                </div>
                                <div class="box-select-wrapper empty">
                                    <div class="box-attr-term remove-filter-term all" data-slug="" data-value="">
                                        <span class="label"><?php esc_html_e('Delete filters', 'hello-elementor'); ?></span>
                                    </div>
                                </div>

                            </div>
                            <!-- Start-Marimi -->
                            <div class="vesa-filter-type sizes-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Marime', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options sizes">
                                    <?php echo do_shortcode('[wpf-filters id=3]'); ?>
                                </div>
                            </div>
                            <!-- End-Marimi -->
                            <!-- Start-Culoare -->
                            <div class="vesa-filter-type">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Culoare', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options categories">
                                    <?php echo do_shortcode('[wpf-filters id=4]'); ?>
                                </div>
                            </div>
                            <!-- End-Culoare -->
                           <!-- Start-Material -->
                            <div class="vesa-filter-type material-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Material', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>

                                <div class="filter-options material">
                                    <?php echo do_shortcode('[wpf-filters id=5]'); ?>
                                </div>
                            </div>
                            <!-- End-Material -->
                            <!-- Start-Pret -->
                            <div class="vesa-filter-type price-filter">
                                <div class="filter-header">
                                    <span class="label"><?php esc_html_e('Pret', 'hello-elementor'); ?></span>
                                    <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                                </div>
                                <div class="filter-options prices">
                                    <?php echo do_shortcode('[wpf-filters id=2]'); ?>
                                </div>
                            </div>
                            <!-- End-Pret -->

                        </div>
                        <!-- Start-Recomandate -->
                        <div class="vesa-filter-type recommended-filter">
                            <div class="filter-header">
                                <span class="label" id="openFiltersortbtn"><?php esc_html_e('Sortează', 'hello-elementor'); ?></span>
                                <span class="mega-indicator" data-has-click-event="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="12" height="12" fill="currentColor"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/></svg></span>
                            </div>
                            <div class="filter-options recommended">
                                <?php echo do_shortcode('[wpf-filters id=6]'); ?>
                            </div>
                        </div>
                        <!-- End-Recomandate -->
                        <style>
                            .vesa-woo-filters .vesa-filter-type,
                            .vesa-woo-filters .vesa-filter-type.recommended-filter{
                            	justify-content: center;
                            }

                        </style>
                    </div>
                </div>
            </div>
    </header>
 <?php
do_action( 'woocommerce_before_main_content' );
$terms = get_terms(
    array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
    )
);
$vesa_regenerated = get_option( 'regenerated_corresponding_terms_attributes', '' );
?>

<?php
// search for woocommerce attributes terms by the attribute slug and return
// all the terms for that attribute
if ( !function_exists( 'vesa_get_attribute_terms_by_attribute_slug' ) ) {
    function vesa_get_attribute_terms_by_attribute_slug( $attr_slug ) {
        $result = get_terms( array(
            'taxonomy' => 'pa_' . $attr_slug,
            'hide_empty' => false,
        ) );
        return is_wp_error( $result ) ? [] : $result;
    }
}
if ( !function_exists( 'vesa_attr_exists' ) ) {
    function vesa_attr_exists( $list, $id, $key ) {
        return (isset( $list[ $id ], $list[ $id ][ $key ]  ) && !empty( $list[ $id ][ $key ] ));
    }
}
$vesa_regenerated = get_option( 'regenerated_corresponding_terms_attributes', '' );
?>
    
    <div class="gg-breadcrumbs">
    <div class="container">
                <?php
                if ( function_exists('yoast_breadcrumb') ) {
                  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                }
                ?>
    </div>
    </div>
    

    <div class="container-lg custom_padding_80 custom_padding_40">
    <!--<ul class="products columns-4">
    <?php
    /**/?>
    </ul>-->

    <?php
    $run = true;
    if ( woocommerce_product_loop() && $run ) {

        /**
         * Hook: woocommerce_before_shop_loop.
         *
         * @hooked woocommerce_output_all_notices - 10
         * @hooked woocommerce_result_count - 20
         * @hooked woocommerce_catalog_ordering - 30
         */
        //do_action( 'woocommerce_before_shop_loop' );

        woocommerce_product_loop_start();

        if ( wc_get_loop_prop( 'total' ) ) {
            while ( have_posts() ) {
                the_post();

                /**
                 * Hook: woocommerce_shop_loop.
                 */
                do_action( 'woocommerce_shop_loop' );

                wc_get_template_part( 'content', 'product' );
            }
        }

        woocommerce_product_loop_end();

        /**
         * Hook: woocommerce_after_shop_loop.
         *
         * @hooked woocommerce_pagination - 10
         */
        do_action( 'woocommerce_after_shop_loop' );
    } else if( $run ) {
        /**
         * Hook: woocommerce_no_products_found.
         *
         * @hooked wc_no_products_found - 10
         */
        do_action( 'woocommerce_no_products_found' );
    }

    /**
     * Hook: woocommerce_after_main_content.
     *
     * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
     */
    do_action( 'woocommerce_after_main_content' );

    /**
     * Hook: woocommerce_sidebar.
     *
     * @hooked woocommerce_get_sidebar - 10
     */
    do_action( 'woocommerce_sidebar' );

     $faq_title = get_field( 'titlu', $taxonomy . '_' . $term_id );

    ?>
    
    <div class="links-under-pagination site-main">
        <?php
        if ( get_field( 'links_categorii', $taxonomy . '_' . $term_id ) ): ?>
        <?php while ( has_sub_field( 'links_categorii', $taxonomy . '_' . $term_id ) ): ?>
                    
        <div class="child-link link-ml-2">
            <a href="<?php the_sub_field( 'cat_link' ); ?>"><?php the_sub_field( 'titlu_links' ); ?></a>
            <span class="br-1">|</span>
        </div>

        <?php endwhile; ?>
        <?php endif; ?>
 
        </div>






    <?php if ( !empty( $faq_title ) ) : ?>
        <div class="faq_category_section site-main">
        <div class="container">
                <div class="col-12">
                    <h3><?php echo $faq_title; ?></h3>
                </div>
                
                <div class="col-12">
                    <?php

                    if ( get_field( 'faq_categorii', $taxonomy . '_' . $term_id ) ): ?>
                        <div id="accordion" class="accord">
                    <?php while ( has_sub_field( 'faq_categorii', $taxonomy . '_' . $term_id ) ): ?>

                        <div class="cardy">
                            <div class="card-header" id="accordion<?php the_sub_field( 'id' ); ?>">
                                <h3 class="mb-0">
                                    <button class="btn btn-linko collapse<?php the_sub_field( 'id' ); ?>" data-toggle="collapse" data-target="#collapse<?php the_sub_field( 'id' ); ?>" aria-expanded="false" aria-controls="collapse<?php the_sub_field( 'id' ); ?>">
                                        <?php the_sub_field( 'titlu_faq' ); ?> <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h3>
                            </div>

                            <div id="collapse<?php the_sub_field( 'id' ); ?>" class="collapse" aria-labelledby="accordion<?php the_sub_field( 'id' ); ?>" data-parent="#accordion">
                                <div class="card-body">
                                    <?php the_sub_field( 'text_faq' ); ?>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                    </div>
                    <?php endif; ?>

                </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
get_footer( 'shop' );