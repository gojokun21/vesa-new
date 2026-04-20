<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
</head>

<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>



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
			<th class="price">TVA(19%)</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$nr = 1;
		$valtotal = 0;
		$totalfaratva = 0;
		$totaltva = 0;
		$items = $this->get_order_items(); 
		file_put_contents('items.txt', print_r($items, true));
		if( sizeof( $items ) > 0 ) : foreach( $items as $item_id => $item ) : ?>
		<tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
			<?php
				$tva = $item['item']['total'] - $item['item']['total']/1.19;
				$numearr = explode(" ",$item['name']);
				$nume = "";
				foreach($numearr as $numear){
					if(1 === preg_match('~[0-9]~', $numear)){
						$nume = $numear." ".$nume;
					} else {
						$nume = $nume." ".$numear;
					}
				}
			?>
			<td class="nrcrt"><?=$nr?></td>
			<td class="product">
				<?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
				<span class="item-name"><b><?php echo $nume; ?></b></span>
			</td>
			<td class="um">buc</td>
			<td class="quantity"><?php echo $item['quantity']; ?></td>
			<td class="pu"><?php echo number_format((float)(($item['item']['total']/1.19)/$item['quantity']), 2, '.', ''); ?></td>		
			<td class="price"><?php echo number_format((float)($item['item']['total']/1.19), 2, '.', ''); ?></td>
			<td class="price"><?php echo number_format((float)$tva, 2, '.', ''); ?></td>
			
		</tr>
		<?php 
			$nr++; 
			$valtotal = $valtotal + $item['item']['total']; 
			$totalfaratva = $totalfaratva + $item['item']['total']-$tva;
			$totaltva = $totaltva + $tva;
			endforeach;
		endif; ?>
		
		<?php $fees = $this->get_order_fees();

		if( sizeof( $fees ) > 0 ) : foreach( $fees as $item_id => $item ) : ?>
		
		<tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
			<td class="nrcrt"><?=$nr?></td>
			<td class="product">
				<?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
				<span class="item-name"><b><?php echo $item['label']; ?></b></span>
			</td>
			<td class="um">buc</td>
			<td class="quantity">1</td>
			<td class="pu"><?php echo $item['value']; ?></td>		
			<td class="price"><?php echo $item['line_total']; ?></td>
			<td class="price"><?php echo $item['line_tax']; ?></td>
		</tr>
		
		<?php 
			$nr++; 
			$valtotal = $valtotal + $item['line_total'] + $item['line_tax'];
			$totalfaratva = $totalfaratva + $item['line_total'];
			$totaltva = $totaltva + $item['line_tax'];
			endforeach;
		endif; ?>
		
		<?php $shipping = $this->get_order_shipping(); 
		if ($shipping) { ?>
		<?php $tva_ship = $shipping['total'] - $shipping['total']/1.19; ?>
		<tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
			<td class="nrcrt"><?=$nr?></td>
			<td class="product"><b><?=$shipping['label']?></b></td>
			<td class="um">buc</td>
			<td class="quantity">1</td>
			<td class="price"><?php echo number_format((float)($shipping['total']/1.19), 2, '.', ''); ?></td>
			<td class="price"><?php echo number_format((float)($shipping['total']/1.19), 2, '.', ''); ?></td>
			<td class="price"><?php echo number_format((float)$tva_ship, 2, '.', ''); ?></td>
		</tr>
		
		<? 
			$valtotal = $valtotal + $shipping['total'];
			$totalfaratva = $totalfaratva + $shipping['total']-$tva_ship;
			$totaltva = $totaltva + $tva_ship;
			} 
		?>
		<tr>
			<td></td>
			<td colspan="2">
				<table>
					<tr>
						<td style="border-top: none; border-bottom: none;">
							Emis de<br>
							VESA ANDREEA<br>
							GEORGIANA<br>
							CI: AR 573576
						</td>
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
			<td colspan="2">
			</td>
			<td><b><?php echo number_format((float)$totalfaratva, 2, '.', ''); ?></b></td>
			
			<td><b><?php echo number_format((float)$totaltva, 2, '.', ''); ?></b></td>
		</tr>
		<tr>
			<td colspan="4"></td>
			<td><b>TOTAL</b></td>
			<td><span class="totals-price"><b><?php echo number_format((float)$valtotal, 2, '.', ''); ?></b></span></td>
			<td></td>
		</tr>
	</tbody>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php if ( $this->get_footer() ): ?>
<div id="footer">
	<?php $this->footer(); ?>
</div><!-- #letter-footer -->
<?php endif; ?>
<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>