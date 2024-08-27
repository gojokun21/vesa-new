<?php
get_header();
?>

<div id="main" class="template_simple">

  <div class="container_loc">
    <div class="page_title_border">
      <h1><?php the_title() ?></h1>
    </div>

    <div class="page_content">
      <?php the_content(); ?>
    </div>
  </div>


</div>

<?php
get_footer();
?>
