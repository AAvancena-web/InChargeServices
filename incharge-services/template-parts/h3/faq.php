<?php
/**
 * FAQ.
 *
 * @package incharge
 */

$d = isset( $args['data'] ) ? $args['data'] : ics_home( 'faq' );
if ( empty( $d['items'] ) ) {
	return;
}
$schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
?>
<section class="section h3-faq" aria-labelledby="faq-title">
	<div class="container h3-faq__inner">
		<div class="h3-faq__side">
			<p class="h3-script"><?php echo esc_html( $d['label'] ); ?></p>
			<h2 id="faq-title" class="section-title"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<?php if ( ! empty( $d['lead'] ) ) : ?><p><?php echo esc_html( $d['lead'] ); ?></p><?php endif; ?>
			<div class="h3-callcard">
				<span class="h3-callcard__ico"><svg class="icon" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg></span>
				<div><strong><?php esc_html_e( 'Still have a question?', 'incharge' ); ?></strong><span><?php esc_html_e( 'Our friendly team is here to help.', 'incharge' ); ?></span></div>
				<a class="btn btn--dark btn--block" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
		<div class="h3-faq__list">
			<?php foreach ( $d['items'] as $i => $q ) : ?>
				<?php
				$schema['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $q['q'] ),
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $q['a'] ) ),
				);
				?>
				<details class="h3-q"<?php echo 0 === $i ? ' open' : ''; ?>><summary><span><?php echo esc_html( $q['q'] ); ?></span><?php ics_the_icon( 'plus' ); ?></summary><div class="h3-q__body"><?php echo wp_kses_post( wpautop( ics_links( $q['a'] ) ) ); ?></div></details>
			<?php endforeach; ?>
		</div>
	</div>
	<script type="application/ld+json"><?php echo wp_json_encode( $schema ); ?></script>
</section>
