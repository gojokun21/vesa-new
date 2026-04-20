<?php
if ( !defined( 'ABSPATH' ) ) {
    exit;
} // Exit if accessed directly

class AjaxWooFilter{

    const AJAX_WOO_ACTION = array(
        'vesa_filter_products' => 'filter_products'
    );

    public const AJAX_WOO_NONCE = 'vesa-woo-filter-products';

    private static $_instance = null;

    public function __construct(){
        add_action( 'init', [$this, 'vesa_ajax_woo_filter_init'] );
    }

    /**
     * Register all Ajax actions
     */
    public function vesa_ajax_woo_filter_init() {
        foreach (self::AJAX_WOO_ACTION as $action_key => $action ){
            add_action( 'wp_ajax_' . $action_key, array( $this, $action ) );
            add_action( 'wp_ajax_nopriv_' . $action_key, array( $this, $action ) );
        }
    }

    /**
     * Handles the AJAX request for my plugin.
     */
    public function verify_nonce() {
        // Make sure we are getting a valid AJAX request
        check_ajax_referer( self::AJAX_WOO_NONCE, 'nonce' );
    }

    /**
     * Get the filtered products.
     *
     * @return json
     */
    public function filter_products() {
        $this->verify_nonce();
        $response = array(
            'status' => 'success',
            'html' => '',
            'post' => $_POST,
            'message' => ''
        );
        $data = $_POST['data'];
        if( isset($_POST['data']) ){
            $valid = true;
            $meta_query = [];
            $attr_query = [];
            $taxonomy_query = [];
            $args = array(
                'post_type' => array( 'product' ),
                'post_status' => 'publish',
                'posts_per_page' => 16,
                'include_children' => 'false',
                /*'meta_query' => array( array(
                    'key' => '_visibility',
                    'value' => array( 'catalog', 'visible' ),
                    'compare' => 'IN',
                ) ),*/
                'meta_query' => array(
                    'relation' => 'AND'
                ),
                'tax_query' => array(
                    'relation' => 'AND'
                )
            );

            $meta_query[] = array(
                'key' => '_stock_status',
                'value' => 'instock'
            );
            $args['meta_query'][] = $meta_query;

            if ( isset( $data[ 'taxonomies' ] ) ) {
                if ( is_array( $data[ 'taxonomies' ] ) ) {
                    $taxonomy_query[] = [
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => $data[ 'taxonomies' ],
                        'operator' => 'IN'
                    ];
                    $args[ 'tax_query' ] = $taxonomy_query;
                } else {
                    $valid = false;
                }
            }
            if ( isset( $data[ 'attributes' ] ) ) {
                if( is_array( $data['attributes']) ){
                    foreach ( $data[ 'attributes' ] as $attr_taxonomy => $attr_values ){
                        $attr_query[] = [
                            'taxonomy' => 'pa_' . $attr_taxonomy,
                            'field' => 'slug',
                            'terms' => $attr_values
                        ];
                    }
                    $attr_query[] = [
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => wp_kses( $data[ 'default_tax' ], [] ),
                    ];
                    $args[ 'tax_query' ] = $attr_query;
                }
                else {
                    $valid = false;
                }
            }
            if ( isset( $data[ 'price' ] ) ) {
                if( is_array( $data['price']) ){
                    foreach ( $data[ 'price' ] as $price ){
                        $meta_query[] = [
                            'key' => '_price',
                            'value' => $price,
                            'compare' => 'BETWEEN',
                            'type' => 'NUMERIC'
                        ];
                    }
                    $args[ 'meta_query' ] = $meta_query;
                }
                else {
                    $valid = false;
                }
            }
            if ( isset( $data[ 'sort' ] ) ) {
                if( !empty( $data['sort']) ){
                    $sort = $data['sort'];
                    if( $sort === 'default' ){
                        $args[ 'orderby' ] = 'date';
                        $args[ 'order' ] = 'DESC';
                    } else if( $sort === 'price_desc' ){
                        $args[ 'meta_key' ] = '_price';
                        $args[ 'orderby' ] = 'meta_value_num';
                        $args[ 'order' ] = 'desc';
                    } else if( $sort === 'price_asc' ){
                        $args[ 'meta_key' ] = '_price';
                        $args[ 'orderby' ] = 'meta_value_num';
                        $args[ 'order' ] = 'asc';
                    } else if( $sort === 'date_desc' ){
                        $args[ 'orderby' ] = 'date';
                        $args[ 'order' ] = 'DESC';
                        $args[ 'meta_key' ] = '';
                    }

                }
            }

            if( !$valid ){
                $this->ajax_call_data_validation_message( 'Data received not valid!' );
            } else {
                try {
                    $filter_query = new WP_Query( $args );
                    $array_html = [];
                    ob_start();
                    if ( $filter_query->have_posts() ) {
                        while ( $filter_query->have_posts() ) : $filter_query->the_post();
                           wc_get_template_part( 'content', 'product' );
                        endwhile;
                        wp_reset_postdata();
                    } else {
                        $response[ 'html_valid' ] = false;
                        echo '<div>' . __( 'Nu au fost găsite produse.' ) . '</div>';
                    }
                    //ob_get_clean();
                    $response[ 'html' ] = ob_get_clean();//ob_get_clean();
                    //$response[ 'filter' ] = $filter_query;
                } catch ( \Throwable $e ) {
                    var_dump( $e );
                }
            }

        } else{
            $response['status'] = 'error';
            $response['message'] = 'Something wen\'t wrong with the request';
        }

        echo json_encode( $response );
        exit();
    }


    /**
     * Data Validation Error Message.
     *
     * @return json
     */
    public function ajax_call_data_validation_message( $message ) {
        $response = array(
            'status' => 'error',
            'post' => $_POST,
            'message' => $message
        );


        echo json_encode( $response );
        exit();
    }

    /**
     * Sends a JSON response with the details of the given error.
     *
     * @param WP_Error $error
     */
    private function send_error( WP_Error $error ) {
        wp_send_json( array(
            'code' => $error->get_error_code(),
            'message' => $error->get_error_message()
        ) );
    }

    /**
     * Create just one instance
     *
     * @return AjaxWooFilter
     */
    public static function getInstance() {
        if ( !isset( self::$_instance ) ) {
            self::$_instance = new AjaxWooFilter();
        }
        return self::$_instance;
    }
}
?>