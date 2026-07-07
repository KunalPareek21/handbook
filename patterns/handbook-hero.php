<?php
/**
 * Pattern: Handbook Hero
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Handbook Hero
 * Slug: handbook/handbook-hero
 * Categories: handbook
 * Description: A clean hero section for handbook homepages with search and quick links.
 * Keywords: hero, handbook, welcome, homepage, documentation
 * Viewport Width: 1280
 * Block Types: core/group
 */
?>
<!-- wp:group {"className":"handbook-index-hero","style":{"spacing":{"padding":{"top":"4rem","bottom":"3rem","right":"1.5rem","left":"1.5rem"}},"border":{"bottom":{"color":"var(--wp--preset--color--border)","width":"1px","style":"solid"}},"color":{"background":"var(--wp--preset--color--surface)"}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group handbook-index-hero" style="background-color:var(--wp--preset--color--surface);border-bottom:1px solid var(--wp--preset--color--border);padding-top:4rem;padding-bottom:3rem;padding-right:1.5rem;padding-left:1.5rem;text-align:center;">

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.75rem","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"1rem"}}}} -->
	<p style="color:var(--wp--preset--color--accent-primary);font-size:0.75rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:1rem;">Team Handbook</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"style":{"typography":{"fontSize":"clamp(2rem, 5vw, 3rem)","fontWeight":"700","lineHeight":"1.15","letterSpacing":"-0.025em"},"spacing":{"margin":{"bottom":"1.25rem"}}}} -->
	<h1 style="font-size:clamp(2rem, 5vw, 3rem);font-weight:700;line-height:1.15;letter-spacing:-0.025em;margin-bottom:1.25rem;">How We Work</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.0625rem","lineHeight":"1.7"},"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p style="font-size:1.0625rem;line-height:1.7;color:var(--wp--preset--color--text-secondary);margin-bottom:2rem;">Our team handbook documents how we communicate, collaborate, and build things together. It reflects who we are as an organisation and how we get work done.</p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"Search documentation","showLabel":false,"placeholder":"Search the handbook...","buttonText":"Search","buttonPosition":"button-inside","buttonUseIcon":true} /-->

</div>
<!-- /wp:group -->
