<?php
/**
 * Pattern: Documentation Grid
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Documentation Grid
 * Slug: handbook/documentation-grid
 * Categories: handbook
 * Description: A card grid showcasing documentation sections with categories and descriptions.
 * Keywords: documentation, grid, cards, sections, overview, hub
 * Viewport Width: 1024
 * Block Types: core/group, core/columns
 */
?>
<!-- wp:group {"className":"doc-grid"} -->
<div class="wp-block-group doc-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;margin:1.5rem 0;">

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Getting Started</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/onboarding" style="text-decoration:none;color:inherit;">Onboarding Guide</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">Everything you need for your first week: setup guides, key contacts, tools, and communication expectations.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Culture</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/values" style="text-decoration:none;color:inherit;">Values &amp; Principles</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">The values that define who we are, how we work, and the decisions we make every day.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Operations</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/processes" style="text-decoration:none;color:inherit;">How We Work</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">Workflows, decision frameworks, meeting culture, and operational processes for the whole team.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Compliance</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/policies" style="text-decoration:none;color:inherit;">Policies</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">Official policies covering security, privacy, conduct, benefits, expenses, and legal obligations.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Engineering</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/engineering" style="text-decoration:none;color:inherit;">Engineering Guide</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">Code standards, architecture decisions, tooling, deployment processes, and on-call procedures.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"doc-card","style":{"color":{"background":"var(--wp--preset--color--background)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-group doc-card" style="display:flex;flex-direction:column;padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
		<!-- wp:paragraph {"className":"doc-card-category","style":{"color":{"text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"spacing":{"margin":{"bottom":"0.625rem"}}}} -->
		<p class="doc-card-category" style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:var(--wp--preset--color--accent-primary);margin-bottom:0.625rem;">Reference</p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":4,"className":"doc-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"600","lineHeight":"1.35"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<h4 class="doc-card-title" style="font-size:1rem;font-weight:600;line-height:1.35;margin-bottom:0.5rem;"><a href="/glossary" style="text-decoration:none;color:inherit;">Glossary</a></h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"doc-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
		<p class="doc-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);flex:1;">Definitions of terms, acronyms, and concepts used throughout the organisation and this handbook.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
