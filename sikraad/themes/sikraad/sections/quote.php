<?php
$data = get_field( 'section_quote' );

$text = $data['text'] ?? null;
$signature = $data['signature'] ?? null;

if ( ! $text ) return; ?>

<section class="quote">
  <div class="observer-zone"></div>

  <div class="quote__content content--min">
    <div class="quote__mark">
      <svg width="32" height="28" viewBox="0 0 32 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M13.4 13.8V27.3H0V23.8C0 18.3333 0.4 14.2667 1.2 11.6C2.06667 8.86667 4.3 5 7.9 0L13.6 3.2C10.6 8.33334 8.86667 11.8667 8.4 13.8H13.4ZM31.6 13.8V27.3H18.2V23.8C18.2 18.3333 18.6 14.2667 19.4 11.6C20.2667 8.86667 22.5 5 26.1 0L31.8 3.2C28.8 8.33334 27.0667 11.8667 26.6 13.8H31.6Z" fill="currentColor"/>
      </svg>
    </div>

    <div class="quote__text rte--large">
      <?php echo $text; ?> 
    </div>

    <?php if ( $signature ) { ?>
      <p class="quote__signature l2"><?php echo $signature; ?></p>
    <?php } ?>
  </div>
</section>