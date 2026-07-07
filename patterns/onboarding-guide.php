<?php
/**
 * Pattern: Onboarding Guide
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Onboarding Guide
 * Slug: handbook/onboarding-guide
 * Categories: handbook, handbook-onboarding
 * Description: A complete onboarding guide layout with welcome message, checklist, key contacts, and tools setup.
 * Keywords: onboarding, welcome, checklist, new hire, first week
 * Viewport Width: 800
 * Block Types: core/group
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:group {"className":"callout callout-info","style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","right":"1.25rem","left":"1.25rem"},"margin":{"bottom":"2rem"}},"border":{"radius":"0.5rem"}}} -->
	<div class="wp-block-group callout callout-info">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"}}} -->
		<p style="font-weight:600;font-size:0.9375rem;">🎉 Welcome to the team! This guide is your starting point. Work through it in order during your first week.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"level":2} -->
	<h2>First Week Checklist</h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"handbook-checklist"} -->
	<ul class="handbook-checklist">
		<!-- wp:list-item -->
		<li>Set up your laptop and development environment</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Join all required Slack channels (see Communication section)</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Schedule a 1:1 with your manager</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Read the company values and culture pages</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Complete security training</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Attend the team standup and introduce yourself</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Review your 30/60/90 day plan with your manager</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Set up two-factor authentication on all accounts</li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"2.5rem","bottom":"2.5rem"}}}} -->
	<hr class="wp-block-separator" />
	<!-- /wp:separator -->

	<!-- wp:heading {"level":2} -->
	<h2>Key Contacts</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);">Here are the people you'll work with most closely in your first weeks.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"1.5rem","top":"1rem"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-column" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;padding:1.25rem;">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p style="font-size:0.875rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--wp--preset--color--text-muted);">Your Manager</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p style="font-weight:600;margin-bottom:0.25rem;">Add your manager here</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p style="font-size:0.875rem;color:var(--wp--preset--color--text-secondary);">Available for daily questions. Schedule a standing weekly 1:1.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-column" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;padding:1.25rem;">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p style="font-size:0.875rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--wp--preset--color--text-muted);">Onboarding Buddy</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p style="font-weight:600;margin-bottom:0.25rem;">Assigned at hire</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p style="font-size:0.875rem;color:var(--wp--preset--color--text-secondary);">Your go-to for day-to-day questions during your first 90 days.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-column" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;padding:1.25rem;">
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.05em"},"color":{"text":"var(--wp--preset--color--text-muted)"}}} -->
			<p style="font-size:0.875rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--wp--preset--color--text-muted);">People Operations</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"bottom":"0.25rem"}}}} -->
			<p style="font-weight:600;margin-bottom:0.25rem;">HR &amp; Benefits</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
			<p style="font-size:0.875rem;color:var(--wp--preset--color--text-secondary);">For benefits enrollment, payroll, and administrative questions.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"style":{"spacing":{"margin":{"top":"2.5rem","bottom":"2.5rem"}}}} -->
	<hr class="wp-block-separator" />
	<!-- /wp:separator -->

	<!-- wp:heading {"level":2} -->
	<h2>Communication Expectations</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);">We are an async-first team. Here is how we communicate.</p>
	<!-- /wp:paragraph -->

	<!-- wp:table {"hasFixedLayout":true,"style":{"spacing":{"margin":{"top":"1rem","bottom":"1.5rem"}}}} -->
	<figure class="wp-block-table"><table><thead><tr><th>Channel</th><th>When to use</th><th>Response time</th></tr></thead><tbody><tr><td>Slack</td><td>Quick questions, updates, informal discussion</td><td>Within the workday</td></tr><tr><td>Email</td><td>External communication, formal decisions</td><td>Within 24 hours</td></tr><tr><td>This Handbook</td><td>Processes, policies, reference documentation</td><td>Reference only</td></tr><tr><td>Video call</td><td>Complex discussions, 1:1s, team meetings</td><td>Scheduled in advance</td></tr></tbody></table></figure>
	<!-- /wp:table -->

</div>
<!-- /wp:group -->
