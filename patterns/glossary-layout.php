<?php
/**
 * Pattern: Glossary Layout
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Glossary Layout
 * Slug: handbook/glossary-layout
 * Categories: handbook
 * Description: An alphabetical glossary with letter navigation and term definitions.
 * Keywords: glossary, terms, definitions, dictionary, alphabet
 * Viewport Width: 800
 * Block Types: core/group
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:html -->
	<nav class="glossary-alpha-nav" aria-label="Jump to letter">
		<?php
		$letters = range( 'A', 'Z' );
		foreach ( $letters as $letter ) {
			printf(
				'<a href="#glossary-%s" class="glossary-alpha-btn" aria-label="%s">%s</a>',
				esc_attr( strtolower( $letter ) ),
				esc_attr( sprintf( 'Jump to terms starting with %s', $letter ) ),
				esc_html( $letter )
			);
		}
		?>
	</nav>
	<!-- /wp:html -->

	<!-- wp:group {"className":"glossary-section","id":"glossary-a"} -->
	<div class="wp-block-group glossary-section" id="glossary-a">

		<!-- wp:heading {"level":2,"className":"glossary-letter-heading","style":{"typography":{"fontSize":"1.5rem","fontWeight":"700"},"color":{"text":"var(--wp--preset--color--accent-primary)"},"spacing":{"margin":{"bottom":"1.5rem"},"padding":{"bottom":"0.75rem"}},"border":{"bottom":{"color":"var(--wp--preset--color--border)","width":"2px","style":"solid"}}}} -->
		<h2 class="glossary-letter-heading" id="glossary-a" style="font-size:1.5rem;font-weight:700;color:var(--wp--preset--color--accent-primary);margin-bottom:1.5rem;padding-bottom:0.75rem;border-bottom:2px solid var(--wp--preset--color--border);">A</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"glossary-term","style":{"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
		<div class="wp-block-group glossary-term" style="margin-bottom:1.5rem;">
			<!-- wp:paragraph {"className":"glossary-term-name","style":{"typography":{"fontSize":"1rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
			<p class="glossary-term-name" style="font-size:1rem;font-weight:600;margin-bottom:0.375rem;">Async-first</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"glossary-term-definition","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="glossary-term-definition" style="font-size:0.9375rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">A communication philosophy where asynchronous communication (email, docs, recorded video) is the default, and synchronous communication (real-time meetings, calls) is intentional and used only when necessary.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"glossary-term","style":{"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
		<div class="wp-block-group glossary-term" style="margin-bottom:1.5rem;">
			<!-- wp:paragraph {"className":"glossary-term-name","style":{"typography":{"fontSize":"1rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
			<p class="glossary-term-name" style="font-size:1rem;font-weight:600;margin-bottom:0.375rem;">ADR (Architecture Decision Record)</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"glossary-term-definition","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="glossary-term-definition" style="font-size:0.9375rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">A document that captures an important architectural decision made along with its context and consequences. ADRs create an audit trail of why technical choices were made.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"glossary-section","id":"glossary-d"} -->
	<div class="wp-block-group glossary-section" id="glossary-d">

		<!-- wp:heading {"level":2,"className":"glossary-letter-heading","style":{"typography":{"fontSize":"1.5rem","fontWeight":"700"},"color":{"text":"var(--wp--preset--color--accent-primary)"},"spacing":{"margin":{"bottom":"1.5rem"},"padding":{"bottom":"0.75rem"}},"border":{"bottom":{"color":"var(--wp--preset--color--border)","width":"2px","style":"solid"}}}} -->
		<h2 class="glossary-letter-heading" id="glossary-d" style="font-size:1.5rem;font-weight:700;color:var(--wp--preset--color--accent-primary);margin-bottom:1.5rem;padding-bottom:0.75rem;border-bottom:2px solid var(--wp--preset--color--border);">D</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"glossary-term","style":{"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
		<div class="wp-block-group glossary-term" style="margin-bottom:1.5rem;">
			<!-- wp:paragraph {"className":"glossary-term-name","style":{"typography":{"fontSize":"1rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
			<p class="glossary-term-name" style="font-size:1rem;font-weight:600;margin-bottom:0.375rem;">DACI</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"glossary-term-definition","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="glossary-term-definition" style="font-size:0.9375rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">A decision-making framework: Driver (who drives the decision), Approver (who approves), Contributors (who provide input), Informed (who are kept informed). Used to clarify ownership in cross-functional decisions.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
