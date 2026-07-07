<?php
/**
 * Pattern: Team Directory
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Team Directory
 * Slug: handbook/team-directory
 * Categories: handbook, handbook-onboarding
 * Description: A team member directory grid with names, roles, and timezone information.
 * Keywords: team, directory, people, members, roles, timezone
 * Viewport Width: 900
 * Block Types: core/group, core/columns
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:heading {"level":2} -->
	<h2>Team Directory</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);margin-bottom:2rem;">Get to know your colleagues. Click any name to learn more about their work and how to collaborate with them.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"team-directory-grid"} -->
	<div class="wp-block-group team-directory-grid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(200px,1fr));gap:1.25rem;margin-bottom:2rem;">

		<!-- wp:group {"className":"team-member-card","style":{"color":{"background":"var(--wp--preset--color--surface)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
		<div class="wp-block-group team-member-card" style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:1.5rem;background-color:var(--wp--preset--color--surface);border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
			<!-- wp:image {"width":"64px","height":"64px","style":{"border":{"radius":"50%"},"spacing":{"margin":{"bottom":"1rem"}}}} -->
			<figure class="wp-block-image" style="margin-bottom:1rem;"><img alt="Team member" style="width:64px;height:64px;border-radius:50%;object-fit:cover;" /></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"team-member-name","style":{"typography":{"fontSize":"0.9375rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p class="team-member-name" style="font-size:0.9375rem;font-weight:600;margin-bottom:0.25rem;">Team Member Name</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-role","style":{"typography":{"fontSize":"0.8125rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<p class="team-member-role" style="font-size:0.8125rem;color:var(--wp--preset--color--text-secondary);margin-bottom:0.5rem;">Role · Department</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-timezone","style":{"typography":{"fontSize":"0.75rem"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p class="team-member-timezone" style="font-size:0.75rem;color:var(--wp--preset--color--text-muted);">🌍 UTC+0 · London</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"team-member-card","style":{"color":{"background":"var(--wp--preset--color--surface)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
		<div class="wp-block-group team-member-card" style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:1.5rem;background-color:var(--wp--preset--color--surface);border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
			<!-- wp:image {"width":"64px","height":"64px","style":{"border":{"radius":"50%"},"spacing":{"margin":{"bottom":"1rem"}}}} -->
			<figure class="wp-block-image" style="margin-bottom:1rem;"><img alt="Team member" style="width:64px;height:64px;border-radius:50%;object-fit:cover;" /></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"team-member-name","style":{"typography":{"fontSize":"0.9375rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p class="team-member-name" style="font-size:0.9375rem;font-weight:600;margin-bottom:0.25rem;">Team Member Name</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-role","style":{"typography":{"fontSize":"0.8125rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<p class="team-member-role" style="font-size:0.8125rem;color:var(--wp--preset--color--text-secondary);margin-bottom:0.5rem;">Role · Department</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-timezone","style":{"typography":{"fontSize":"0.75rem"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p class="team-member-timezone" style="font-size:0.75rem;color:var(--wp--preset--color--text-muted);">🌏 UTC+5:30 · Mumbai</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"team-member-card","style":{"color":{"background":"var(--wp--preset--color--surface)"},"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","right":"1.5rem","left":"1.5rem"}}}} -->
		<div class="wp-block-group team-member-card" style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:1.5rem;background-color:var(--wp--preset--color--surface);border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;">
			<!-- wp:image {"width":"64px","height":"64px","style":{"border":{"radius":"50%"},"spacing":{"margin":{"bottom":"1rem"}}}} -->
			<figure class="wp-block-image" style="margin-bottom:1rem;"><img alt="Team member" style="width:64px;height:64px;border-radius:50%;object-fit:cover;" /></figure>
			<!-- /wp:image -->
			<!-- wp:paragraph {"className":"team-member-name","style":{"typography":{"fontSize":"0.9375rem","fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p class="team-member-name" style="font-size:0.9375rem;font-weight:600;margin-bottom:0.25rem;">Team Member Name</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-role","style":{"typography":{"fontSize":"0.8125rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
			<p class="team-member-role" style="font-size:0.8125rem;color:var(--wp--preset--color--text-secondary);margin-bottom:0.5rem;">Role · Department</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"team-member-timezone","style":{"typography":{"fontSize":"0.75rem"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p class="team-member-timezone" style="font-size:0.75rem;color:var(--wp--preset--color--text-muted);">🌎 UTC-5 · New York</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
