<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
</head>

<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>

<?php
$order = wc_get_order($this->order);

// Loop through order tax items
foreach( $order->get_items('tax') as $item ){
    $name        = $item->get_name(); // Get rate code name (item title)
    $rate_code   = $item->get_rate_code(); // Get rate code
    $rate_label  = $item->get_label(); // Get label
    $rate_id     = $item->get_rate_id(); // Get rate Id
    $tax_total   = $item->get_tax_total(); // Get tax total amount (for this rate)
    $ship_total  = $item->get_shipping_tax_total(); // Get shipping tax total amount (for this rate)
    $is_compound = $item->is_compound(); // check if is compound (conditional)
    $compound    = $item->get_compound(); // Get compound
}


$taxx = intval(WC_Tax::_get_tax_rate( $rate_id )['tax_rate']);

function containsDecimal( $valoare ) {
    if ( strpos( $valoare, "." ) !== false ) {
        $numar = $valoare;
    }
    else{
        $numar = $valoare.'.00';
    }
    return $numar;
}
?>

<div style="text-align:center;"><h1>FACTURĂ</h1></div>
<div style="text-align:center;"><?php _e( 'Invoice Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b>AAV <?php $this->invoice_number(); ?></b> | <?php _e( 'Invoice Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->invoice_date(); ?></b></div>
<div style="text-align:center;"><?php _e( 'Order Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_number(); ?></b> | <?php _e( 'Order Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_date(); ?></b></div>

<table class="head container">
    <tr>
        <td class="header">
            <?php
            if( $this->has_header_logo() ) {
                ob_start();
                $this->header_logo();
                $output = ob_get_clean();
                $output  = str_replace('width="363" height="242"', 'width="120" height="80"', $output);
                echo $output;
            } else {
                echo $this->get_title();
            }
            ?>
        </td>
    </tr>
    <tr>
        <td class="shop-info">
            <div class="shop-name" style="font-weight: bold;"><?php $this->shop_name(); ?></div>
            <div class="shop-address"><?php $this->shop_address(); ?></div>
        </td>
        <td class="address billing-address">
            <?php

            ob_start();
            $this->billing_address();
            $output = ob_get_clean();

            $arr = explode("<br/>", $output);
            $arr[0] = '<b>'.$arr[0].'</b>';

            // Obține CUI-ul clientului
            $billing_cui = $order->get_meta('_billing_cui');
            if (empty($billing_cui)) {
                $billing_cui = $order->get_meta('billing_cui');
            }
            if (empty($billing_cui)) {
                $billing_cui = $order->get_meta('_billing_vat');
            }
            if (empty($billing_cui)) {
                $billing_cui = $order->get_meta('billing_vat');
            }
            if (empty($billing_cui)) {
                $billing_cui = $order->get_meta('vat_number');
            }

            foreach($arr as $index => $ar) {
                echo $ar.'<br/>';
                // Afișează CUI după numele companiei (prima linie)
                if ($index === 0 && !empty($billing_cui)) {
                    echo '<b>CUI:</b> ' . esc_html($billing_cui) . '<br/>';
                }
            }

            ?>
            <?php if ( isset($this->settings['display_email']) ) { ?>
                <div class="billing-email"><?php $this->billing_email(); ?></div>
            <?php } ?>
            <?php if ( isset($this->settings['display_phone']) ) { ?>
                <div class="billing-phone"><?php $this->billing_phone(); ?></div>
            <?php } ?>

            <div class="payment-method"><b><?php echo $order->get_payment_method_title(); ?></b></div>

        </td>
    </tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->type, $this->order ); ?>

<table class="order-details">
    <thead>
    <tr>

        <th class="nrcrt">Nr.Crt</th>
        <th class="product">Denumire produse/servicii</th>
        <th class="um">UM</th>
        <th class="quantity"><?php _e('Quantity', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
        <th class="pu">Pret unitar</th>
        <th class="price">Valoare</th>
        <th class="price">TVA <?php if($taxx) echo "(".$taxx."%)"?></th>
        <th class="price">Total Lei</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $nr = 1;
    $valtotal = 0;
    $totalfaratva = 0;
    $totaltva = 0;
    $cantitate = 0;
    $items = $this->get_order_items();
    if( sizeof( $items ) > 0 ) : foreach( $items as $item_id => $item ) : ?>
        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <?php
            $numemarime = explode(",",$item['name']);
            $numearr = explode(" ",$numemarime['0']);
            $nume = "";
            foreach($numearr as $numear){
                if(1 === preg_match('~[0-9]~', $numear)){
                    $nume = $numear." ".$nume;
                } else {
                    $nume = $nume." ".$numear;
                }
            }
            if($numemarime['1']){
                $nume = $nume." - ".$numemarime['1'];
            }
            ?>
            <td class="nrcrt"><?php $nr ?></td>
            <td class="product">
                <?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
                <span class="item-name"><b><?php echo $nume; ?></b></span>
            </td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = $item['quantity'];
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="pu">
                <?php
                $pret_buc = preg_replace("/[^0-9\.]/", "", $item['single_line_total'] );
                echo $pret_buc;
                ?>
            </td>
            <td class="price">
                <?php
                $pret_fara_tva = preg_replace("/[^0-9\.]/", "", $item['line_total'] );
                echo $pret_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $tva = preg_replace("/[^0-9\.]/", "", $item['line_tax'] );
                echo $tva;
                ?>
            </td>
            <td class="price">
                <?php
                $total = $pret_fara_tva + $tva;
                echo containsDecimal($total);
                ?>
            </td>

        </tr>
        <?php
        $nr++;
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $pret_fara_tva + $tva;
        $totalfaratva = $totalfaratva + $pret_fara_tva;
        $totaltva = $totaltva + $tva;
    endforeach;
    endif; ?>

    <?php $fees = $this->order->get_items('fee');
    if( sizeof( $fees ) > 0 ) : foreach( $fees as $item_id => $fee ) : ?>

        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <td class="nrcrt"><?php $nr ?></td>
            <td class="product">
                <?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
                <span class="item-name"><?php echo $fee['label']; ?></span>
            </td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = 1;
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="pu">
                <?php
                $fee_fara_tva = preg_replace("/[^0-9\.]/", "", $fee['line_total'] );
                echo $fee_fara_tva; ?>
            </td>
            <td class="price"><?php
                $fee_fara_tva = preg_replace("/[^0-9\.]/", "", $fee['line_total'] );
                echo $fee_fara_tva; ?>
            </td>
            <td class="price"><?php
                $fee_tva = preg_replace("/[^0-9\.]/", "", $fee['line_tax'] );
                echo $fee_tva; ?>
            </td>
            <td class="price"><?php
                $total_fee = $fee_fara_tva + $fee_tva;
                echo containsDecimal($total_fee); ?>
            </td>
        </tr>

        <?php
        $nr++;
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $fee_fara_tva + $fee_tva;
        $totalfaratva = $totalfaratva + $fee_fara_tva;
        $totaltva = $totaltva + $fee_tva;
    endforeach;
    endif; ?>

    <?php $shipping = $this->get_order_shipping();
    if( $shipping ) : ?>
        <?php
        $tva_ship = 0;
        ?>
        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <td class="nrcrt"><?php echo $nr?></td>
            <td class="product"><b><?php echo $shipping['label'];?></b></td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = 1;
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="price">
                <?php
                $transport_fara_tva = preg_replace("/[^0-9\.]/", "", $shipping['value'] );
                echo $transport_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $transport_fara_tva = preg_replace("/[^0-9\.]/", "", $shipping['value'] );
                echo $transport_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $tva_transport = preg_replace("/[^0-9\.]/", "", $shipping['tax'] );
                echo $tva_transport;
                ?>
            </td>
            <td class="price">
                <?php
                $total_transport = $transport_fara_tva + $tva_transport;
                echo containsDecimal($total_transport);
                ?>
            </td>
        </tr>

        <?php
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $total_transport;
        $totalfaratva = $totalfaratva + $transport_fara_tva;
        $totaltva = $totaltva + $tva_transport;
    endif;
    ?>
    <tr>
        <td colspan="1"></td>
        <td><b>TOTAL:</b></td>
        <td></td>
        <td><span class="totals-qty"><?php echo number_format((float)round($cantitate), 2, '.', ''); ?></span></td>
        <td></td>
        <td><span class="totals-value"><?php echo containsDecimal($totalfaratva); ?></span></td>
        <td><span class="totals-tva"><?php echo containsDecimal($totaltva); ?></span></td>
        <td><span class="totals-total"><b><?php echo containsDecimal($valtotal); ?></b></span></td>
    </tr>
    </tbody>
</table>
<table class="suplimentar">
    <tr>
        <td style="width:10%;"></td>
        <td style="border-top: none; border-bottom: none;" >
            <table style="width:100%;">
                <tr>
                    <td style="border-top: none; border-bottom: none;">
                        Emis de<br>
                        VESA ANDREEA<br>
                        GEORGIANA<br>
                        CI: AR 573576
                    </td>
                    <td style="width:15%;"></td>
                    <td style="border-top: none; border-bottom: none;">
                        Date privind expeditia<br>
                        Numele delegatului:<br>
                        C.I. seria: nr:  eliberat de:<br>
                        Mijlocul de transport: Curier<br>
                        Expedierea s-a efectuat la data:
                    </td>
                </tr>
            </table>
        </td>
        <td style="width:10%;"></td>
    </tr>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php if ( $this->get_footer() ): ?>
    <div id="footer">
        <?php $this->footer(); ?>
    </div><!-- #letter-footer -->
<?php endif; ?>
<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>


<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>

<div style="page-break-before: always;"></div>
<div style="text-align:center;"><h1>FACTURĂ</h1></div>
<div style="text-align:center;"><?php _e( 'Invoice Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b>AAV <?php $this->invoice_number(); ?></b> | <?php _e( 'Invoice Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->invoice_date(); ?></b></div>
<div style="text-align:center;"><?php _e( 'Order Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_number(); ?></b> | <?php _e( 'Order Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_date(); ?></b></div>

<table class="head container">
    <tr>
        <td class="header">
            <?php
            if( $this->has_header_logo() ) {
                ob_start();
                $this->header_logo();
                $output = ob_get_clean();
                $output  = str_replace('width="363" height="242"', 'width="120" height="80"', $output);
                echo $output;
            } else {
                echo $this->get_title();
            }
            ?>
        </td>
    </tr>
    <tr>
        <td class="shop-info">
            <div class="shop-name" style="font-weight: bold;"><?php $this->shop_name(); ?></div>
            <div class="shop-address"><?php $this->shop_address(); ?></div>
        </td>
        <td class="address billing-address">
            <?php

            ob_start();
            $this->billing_address();
            $output = ob_get_clean();

            $arr = explode("<br/>", $output);
            $arr[0] = '<b>'.$arr[0].'</b>';

            foreach($arr as $ar) {
                echo $ar.'<br/>';
            }

            ?>
            <?php if ( isset($this->settings['display_email']) ) { ?>
                <div class="billing-email"><?php $this->billing_email(); ?></div>
            <?php } ?>
            <?php if ( isset($this->settings['display_phone']) ) { ?>
                <div class="billing-phone"><?php $this->billing_phone(); ?></div>
            <?php } ?>
        </td>
    </tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->type, $this->order ); ?>

<table class="order-details">
    <thead>
    <tr>

        <th class="nrcrt">Nr.Crt</th>
        <th class="product">Denumire produse/servicii</th>
        <th class="um">UM</th>
        <th class="quantity"><?php _e('Quantity', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
        <th class="pu">Pret unitar</th>
        <th class="price">Valoare</th>
        <th class="price">TVA <?php if($taxx) echo "(".$taxx."%)"?></th>
        <th class="price">Total Lei</th>
    </tr>
    </thead>
    <tbody>
    <?php
    $nr = 1;
    $valtotal = 0;
    $totalfaratva = 0;
    $totaltva = 0;
    $cantitate = 0;
    $items = $this->get_order_items();
    if( sizeof( $items ) > 0 ) : foreach( $items as $item_id => $item ) : ?>
        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <?php
            $numemarime = explode(",",$item['name']);
            $numearr = explode(" ",$numemarime['0']);
            $nume = "";
            foreach($numearr as $numear){
                if(1 === preg_match('~[0-9]~', $numear)){
                    $nume = $numear." ".$nume;
                } else {
                    $nume = $nume." ".$numear;
                }
            }
            if($numemarime['1']){
                $nume = $nume." - ".$numemarime['1'];
            }
            ?>
            <td class="nrcrt"><?=$nr?></td>
            <td class="product">
                <?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
                <span class="item-name"><b><?php echo $nume; ?></b></span>
            </td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = $item['quantity'];
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="pu">
                <?php
                $pret_buc = preg_replace("/[^0-9\.]/", "", $item['single_line_total'] );
                echo $pret_buc;
                ?>
            </td>
            <td class="price">
                <?php
                $pret_fara_tva = preg_replace("/[^0-9\.]/", "", $item['line_total'] );
                echo $pret_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $tva = preg_replace("/[^0-9\.]/", "", $item['line_tax'] );
                echo $tva;
                ?>
            </td>
            <td class="price">
                <?php
                $total = $pret_fara_tva + $tva;
                echo containsDecimal($total);
                ?>
            </td>

        </tr>
        <?php
        $nr++;
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $pret_fara_tva + $tva;
        $totalfaratva = $totalfaratva + $pret_fara_tva;
        $totaltva = $totaltva + $tva;
    endforeach;
    endif; ?>

    <?php $fees = $this->order->get_items('fee');
    if( sizeof( $fees ) > 0 ) : foreach( $fees as $item_id => $fee ) : ?>

        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <td class="nrcrt"><?=$nr?></td>
            <td class="product">
                <?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
                <span class="item-name"><?php echo $fee['label']; ?></span>
            </td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = 1;
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="pu">
                <?php
                $fee_fara_tva = preg_replace("/[^0-9\.]/", "", $fee['line_total'] );
                echo $fee_fara_tva; ?>
            </td>
            <td class="price"><?php
                $fee_fara_tva = preg_replace("/[^0-9\.]/", "", $fee['line_total'] );
                echo $fee_fara_tva; ?>
            </td>
            <td class="price"><?php
                $fee_tva = preg_replace("/[^0-9\.]/", "", $fee['line_tax'] );
                echo $fee_tva; ?>
            </td>
            <td class="price"><?php
                $total_fee = $fee_fara_tva + $fee_tva;
                echo containsDecimal($total_fee); ?>
            </td>
        </tr>

        <?php
        $nr++;
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $fee_fara_tva + $fee_tva;
        $totalfaratva = $totalfaratva + $fee_fara_tva;
        $totaltva = $totaltva + $fee_tva;
    endforeach;
    endif; ?>

    <?php $shipping = $this->get_order_shipping();
    if( $shipping ) : ?>
        <?php
        $tva_ship = 0;
        ?>
        <tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
            <td class="nrcrt"><?php echo $nr?></td>
            <td class="product"><b><?php echo $shipping['label']?></b></td>
            <td class="um">buc</td>
            <td class="quantity">
                <?php
                $qty = 1;
                echo number_format((float)round($qty), 2, '.', '');
                ?>
            </td>
            <td class="price">
                <?php
                $transport_fara_tva = preg_replace("/[^0-9\.]/", "", $shipping['value'] );
                echo $transport_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $transport_fara_tva = preg_replace("/[^0-9\.]/", "", $shipping['value'] );
                echo $transport_fara_tva;
                ?>
            </td>
            <td class="price">
                <?php
                $tva_transport = preg_replace("/[^0-9\.]/", "", $shipping['tax'] );
                echo $tva_transport;
                ?>
            </td>
            <td class="price">
                <?php
                $total_transport = $transport_fara_tva + $tva_transport;
                echo containsDecimal($total_transport);
                ?>
            </td>
        </tr>

        <?php
        $cantitate = $cantitate + $qty;
        $valtotal = $valtotal + $total_transport;
        $totalfaratva = $totalfaratva + $transport_fara_tva;
        $totaltva = $totaltva + $tva_transport;
    endif;
    ?>
    <tr>
        <td colspan="1"></td>
        <td><b>TOTAL:</b></td>
        <td></td>
        <td><span class="totals-qty"><?php echo number_format((float)round($cantitate), 2, '.', ''); ?></span></td>
        <td></td>
        <td><span class="totals-value"><?php echo containsDecimal($totalfaratva); ?></span></td>
        <td><span class="totals-tva"><?php echo containsDecimal($totaltva); ?></span></td>
        <td><span class="totals-total"><b><?php echo containsDecimal($valtotal); ?></b></span></td>
    </tr>
    </tbody>
</table>
<table class="suplimentar">
    <tr>
        <td style="width:10%;"></td>
        <td style="border-top: none; border-bottom: none;" >
            <table style="width:100%;">
                <tr>
                    <td style="border-top: none; border-bottom: none;">
                        Emis de<br>
                        VESA ANDREEA<br>
                        GEORGIANA<br>
                        CI: AR 573576
                    </td>
                    <td style="width:15%;"></td>
                    <td style="border-top: none; border-bottom: none;">
                        Date privind expeditia<br>
                        Numele delegatului:<br>
                        C.I. seria: nr:  eliberat de:<br>
                        Mijlocul de transport: Curier<br>
                        Expedierea s-a efectuat la data:
                    </td>
                </tr>
            </table>
        </td>
        <td style="width:10%;"></td>
    </tr>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php if ( $this->get_footer() ): ?>
    <div id="footer">
        <?php $this->footer(); ?>
    </div><!-- #letter-footer -->
<?php endif; ?>
<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>




<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>


<div style="page-break-before: always;"></div>
<div style="text-align:center;"><h1>FORMULAR DE RETURNARE</h1></div>
<div style="text-align:center;"><?php _e( 'Invoice Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b>AAV <?php $this->invoice_number(); ?></b> | <?php _e( 'Invoice Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->invoice_date(); ?></b></div>
<div style="text-align:center;"><?php _e( 'Order Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_number(); ?></b> | <?php _e( 'Order Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?> <b><?php $this->order_date(); ?></b></div>

<table class="head container">
    <tr>
        <td class="header">
            <?php
            if( $this->has_header_logo() ) {
                ob_start();
                $this->header_logo();
                $output = ob_get_clean();
                $output  = str_replace('width="363" height="242"', 'width="100" height="80"', $output);
                //echo $output;
            } else {
                echo $this->get_title();
            }
            ?>
        </td>
    </tr>
    <tr>
        <td class="shop-info">
            <div class="shop-name" style="font-weight: bold;"><?php $this->shop_name(); ?></div>
            <div class="shop-address" style="font-size: 12px;"><?php $this->shop_address(); ?></div>
        </td>
        <td class="address billing-address">
            <?php

            ob_start();
            $this->billing_address();
            $output = ob_get_clean();

            $arr = explode("<br/>", $output);
            $arr[0] = '<b>'.$arr[0].'</b>';

            foreach($arr as $ar) {
                echo $ar.'<br/>';
            }

            ?>
            <?php if ( isset($this->settings['display_email']) ) { ?>
                <div class="billing-email"><?php $this->billing_email(); ?></div>
            <?php } ?>
            <?php if ( isset($this->settings['display_phone']) ) { ?>
                <div class="billing-phone"><?php $this->billing_phone(); ?></div>
            <?php } ?>
        </td>
    </tr>
</table>

<table class="order-details">
    <thead>
    <tr>
        <th>CARE ESTE PROCEDURA DE RETURNARE A PRODUSELOR?</th>
        <th>MOTIVUL RETURNARII</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td style="width: 48%">
            <p style="font-size: 12px;">
                Pentru a returna un produs, vă rugăm să îl împachetați în ambalajul original, dacă este posibil.
                Produsul trebuie expediat la adresa de mai jos, împreună cu factura și formularul de returnare completat.
            </p>
            <p style="font-size: 12px;">
                Vă rugăm să expediați coletul prin firma de curierat: pentru comenzile interne, Fan Courier, la adresa: A&A Vesa SRL, oraș Sebiș (315700), str. Banatului, nr. 14, jud. Arad, telefon 0755.819.014, apartinem de Agentia Fan Courier Ineu iar pentru comenzile externe, DPD sau DHL, la adresa: A&A Vesa SRL, oraș Sebiș (315700), str. Banatului, nr. 14, jud. Arad, telefon 0755.819.014.
            </p>
        </td>
        <td style="width: 48%">
            <table style="font-size: 12px;">
                <tr>
                    <td><b>1.</b> Produsul este prea mare</td>
                    <td><b>2.</b> Produsul este prea mic</td>
                </tr>
                <tr>
                    <td><b>3.</b> Produsul prezintă defecte</td>
                    <td><b>4.</b> Produsul este murdar</td>
                </tr>
                <tr>
                    <td><b>5.</b> Produsul nu mi se potrivește</td>
                    <td><b>6.</b> Produsul este conform pozelor</td>
                </tr>
                <tr>
                    <td colspan="2"><b>7.</b> Alt motiv</td>
                </tr>
            </table>
        </td>
    </tr>
    </tbody>
</table>

<table class="order-details">
    <thead>
    <tr style="font-size: 12px;">
        <th>COD PRODUS</th>
        <th>MĂRIME</th>
        <th>CANTITATE</th>
        <th>MOTIV</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td colspan="4" style="border-bottom: 1px solid #000; height: 10px; font-size: 10px;"></td>
    </tr>
    <tr>
        <td colspan="4" style="border-bottom: 1px solid #000; height: 10px; font-size: 10px;"></td>
    </tr>
    <tr>
        <td colspan="4" style="border-bottom: 1px solid #000; height: 10px; font-size: 10px;"></td>
    </tr>
    </tbody>
</table>

<b>DORESC:</b><br>
<p style="font-size: 12px;">Vă rugăm să bifați căsuța cu varianta selectată:</p>
<br>
<table class="order-details">
    <thead>
    <tr style="font-size: 10px;">
        <th><span class="casuta">Returnarea contra valorii</span></th>
        <th><span class="casuta">Schimbarea produsului</span></th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td style="width: 50%;">
            <p style="font-size: 12px;">
                Daca plată a fost făcută prin card, vă vom returna contravaloarea produsului direct în
                cont. În cazul în care ați plătit ramburs, vă rugăm să completați formularul următor.
            </p>
            <p>Titular cont</p>
            <hr/>
            <p>IBAN</p>
            <hr/>
        </td>
        <td style="width: 50%;">
            <p style="font-size: 12px;">
                Vă rugăm să specificați mai jos datele produsului pe care îl doriți în schimbul
                produsului returnat.
            </p>
            <table style="width: 100%;">
                <thead>
                <tr style="font-size: 12px;">
                    <th style="width: 60%;">COD PRODUS</th>
                    <th>MĂRIME</th>
                    <th>CANTITATE</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td colspan="3" style="border-bottom: 1px solid #000; height: 11px; font-size: 11px;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="border-bottom: 1px solid #000; height: 11px; font-size: 11px;"></td>
                </tr>
                <tr>
                    <td colspan="3" style="border-bottom: 1px solid #000; height: 11px; font-size: 11px;"></td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>