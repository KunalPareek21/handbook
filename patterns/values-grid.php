<?php
/**
 * Pattern: Values Grid
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Values Grid
 * Slug: handbook/values-grid
 * Categories: handbook
 * Description: A grid layout for displaying company values with icons and descriptions.
 * Keywords: values, company, culture, principles, grid
 * Viewport Width: 800
 * Block Types: core/group, core/columns
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
	<h2>Our Values</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);margin-bottom:2rem;">These values guide every decision we make and how we show up for each other and our work.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"handbook-values-grid"} -->
	<div class="wp-block-group handbook-values-grid">

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">🔍</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Transparency</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">We default to sharing openly. Information that helps people do their jobs should flow freely across the organisation.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">✍️</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Write First</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">We document decisions, processes, and context in writing. Written communication creates records that scale and reduce repeat questions.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">🌍</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Async by Default</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">Respecting different time zones means assuming asynchronous communication first. Meetings are intentional, not default.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">🚢</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Ship Iteratively</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">We prefer shipping imperfect work early and improving based on real feedback over shipping perfect work late.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">🤝</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Trust &amp; Autonomy</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">We hire people we trust and give them the space to do their best work without micromanagement or unnecessary oversight.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"value-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"color":{"background":"var(--wp--preset--color--surface)"}}} -->
		<div class="wp-block-group value-card" style="padding:1.5rem;border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;background-color:var(--wp--preset--color--surface);">
			<!-- wp:paragraph {"className":"value-card-icon","style":{"typography":{"fontSize":"1.5rem"},"spacing":{"margin":{"bottom":"0.875rem"}}}} -->
			<p class="value-card-icon" style="font-size:1.5rem;margin-bottom:0.875rem;">♿</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":4,"className":"value-card-title","style":{"typography":{"fontSize":"1rem","fontWeight":"700"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<h4 class="value-card-title" style="font-size:1rem;font-weight:700;margin-bottom:0.5rem;">Accessibility First</h4>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"value-card-description","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p class="value-card-description" style="font-size:0.875rem;line-height:1.6;color:var(--wp--preset--color--text-secondary);">Everything we build is usable by everyone. Accessibility is a baseline requirement, not a nice-to-have feature.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
