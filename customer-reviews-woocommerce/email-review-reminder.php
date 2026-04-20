<?php

if (!defined('ABSPATH')) {
    exit;
}

/* ─────────────────────────────────────────────
 * VARIABILE DISPONIBILE DE LA PLUGIN:
 * - $cr_email_heading (header email)
 * - $cr_email_body (textul email-ului cu variabile înlocuite)
 * - $cr_email_review_btn (textul butonului)
 * - $cr_email_footer (footer)
 * - $cr_email_color_bg (culoare fundal header)
 * - $cr_email_color_text (culoare text header)
 * - $cr_email_form_link (link formular recenzie)
 * - $cr_email_pixel (pixel tracking)
 * - $data (array cu toate datele: customer, order, items etc.)
 * ───────────────────────────────────────────── */

// Extrage datele din variabila $data transmisă de plugin
$customer_first_name = isset($data['customer']['firstname']) ? $data['customer']['firstname'] : '';
$items = isset($data['order']['items']) ? $data['order']['items'] : array();

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title><?php echo get_bloginfo('name', 'display'); ?></title>
</head>

<body style="margin:0; padding:0; background:#F3F2F1;">
<div id="wrapper" style="width:100%; padding:60px 0; background:#F3F2F1;">
    <table border="0" cellpadding="0" cellspacing="0" width="600" align="center"
           style="background:#FFF; border:1px solid #ddd; border-radius:6px; font-family:Helvetica,Roboto,Arial,sans-serif;">

        <!-- HEADER -->
        <tr>
            <td style="background:<?php echo esc_attr($cr_email_color_bg); ?>; padding:35px 45px; color:<?php echo esc_attr($cr_email_color_text); ?>; border-radius:6px 6px 0 0;">
                <h1 style="margin:0; font-size:24px; color:<?php echo esc_attr($cr_email_color_text); ?>;">
                    <?php echo esc_html($cr_email_heading); ?>
                </h1>
            </td>
        </tr>

        <!-- BODY -->
        <tr>
            <td style="padding:40px 45px; color:#444; font-size:15px; line-height:1.6;">

                <!-- LOGO -->
                <p style="text-align:center; margin-bottom:30px;">
                    <img src="https://www.vesa.ro/wp-content/uploads/2024/11/logo-main.png" width="130" height="100"
                         style="display:block;margin:0 auto;">
                </p>

                <h2 style="text-align:center; margin-top:0; font-size:22px;">Lasă o recenzie</h2>

                <!-- TEXT -->
                <p>Bună <strong><?php echo esc_html($customer_first_name); ?></strong>,</p>

                <p>
                    Îți mulțumim pentru achiziția recentă și sperăm că produsul A&amp;A Vesa ales îți satisface pe
                    deplin așteptările și nevoile.
                </p>

                <p>Ne-ar plăcea să aflăm părerea ta, pentru că feedback-ul tău este valoros și ne ajută să îmbunătățim
                    experiența clienților. Te invităm să lași o recenzie pentru produsul achiziționat - experiența ta ne
                    oferă o imagine reală asupra produsului și îi poate inspira pe alți clienți în alegerea lor.</p>

                <?php if (!empty($items)) : ?>

                    <h3 style="margin-top:25px;">Produsele din comanda ta:</h3>

                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                        <?php foreach ($items as $item) :
                            $product_id = isset($item['id']) ? $item['id'] : 0;
                            $product = $product_id ? wc_get_product($product_id) : null;
                            if (!$product) continue;

                            $img = !empty($item['image']) ? $item['image'] : wp_get_attachment_image_url($product->get_image_id(), 'thumbnail');
                            $link = $product->get_permalink();
                            $name = isset($item['name']) ? $item['name'] : $product->get_name();
                            ?>
                            <tr>
                                <td width="80" style="padding:10px 0;">
                                    <a href="<?php echo esc_url($link); ?>" target="_blank">
                                        <img src="<?php echo esc_url($img); ?>" width="70" height="70"
                                             style="display:block; border-radius:6px;">
                                    </a>
                                </td>
                                <td style="padding-left:15px;">
                                    <a href="<?php echo esc_url($link); ?>" target="_blank"
                                       style="font-size:14px; color:#000; text-decoration:none; font-weight:600;">
                                        <?php echo esc_html($name); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                <?php endif; ?>

                <p style="text-align:center; margin-top:25px;">
                    <a href="<?php echo esc_url($cr_email_form_link); ?>"
                       style="background:#000; color:#FFF; text-decoration:none; padding:12px 30px; border-radius:6px; font-weight:bold; display:inline-block;">
                        Lasă o recenzie
                    </a>
                </p>

                <p>
                    Pentru timpul tău, îți oferim un <strong>cod de reducere de 5%</strong> pentru următoarea achiziție
                    din magazinul nostru online. Tot ce trebuie să faci este să publici o recenzie pe site-ul nostru,
                    iar codul îți va fi trimis imediat ce review-ul este aprobat.
                </p>

                <p>
                    Dacă dorești să te bucuri de și mai multe avantaje, poți primi un <strong>cod de reducere de
                        10%</strong> postând o fotografie cu produsul tău A&amp;A Vesa pe rețelele de socializare și
                    etichetându-ne. După ce vedem postarea, îți vom trimite codul de discount.
                </p>

                <p>Multumim!!</p>

            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td style="padding:20px; text-align:center; color:#8D8D8D; font-size:12px;">
                <?php echo wp_kses_post(wpautop(wptexturize($cr_email_footer))); ?>
            </td>
        </tr>

    </table>

    <?php echo $cr_email_pixel; ?>

</div>
</body>
</html>
