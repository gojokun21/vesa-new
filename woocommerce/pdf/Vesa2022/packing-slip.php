<?php
if (!defined('ABSPATH'))
	exit; // Exit if accessed directly 
?>
<style>
	@page {
		margin-top: 0.7cm;
		margin-bottom: 0.5cm;
		margin-left: 0.5cm ;
		margin-right: 0.5cm;
	}
</style>
<?php do_action('wpo_wcpdf_before_document', $this->get_type(), $this->order); ?>

<?php foreach ($this->get_order_items() as $item_id => $item) : ?>
	<div style="width:350px; font-size:20px;">
		<p style="padding:0; margin:0; margin-bottom:10px; font-size: 25.5px;"><b>[<?php echo 'Comanda: #'; ?><?php $this->order_number(); ?>]</b> (<?php $this->order_date(); ?>)</p>
		<p style="padding:0; margin:0; line-height: 20px; font-size: 24px;"><?php echo $item['name']; ?></p>
		<p style="padding:0; margin:0;">
			<?php 
			if ($item['meta']) echo $item['meta'];
			else echo "<p style='margin-top:10px'><b>Fara marime</b></p>";?></p>
		<p style="padding:0; margin:0; font-size: 20px;"><b><?php echo 'Cantitate:'; ?></b> <?php echo $item['quantity']; ?></p>
	</div>
	<br />
<?php endforeach; ?>
<?php do_action('wpo_wcpdf_after_document', $this->get_type(), $this->order); ?>