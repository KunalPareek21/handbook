<?php
/**
 * Pattern: Contributor Guide
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Contributor Guide
 * Slug: handbook/contributor-guide
 * Categories: handbook
 * Description: A contribution workflow with code standards, review process, and communication guidelines.
 * Keywords: contributor, contribution, guide, workflow, review, standards
 * Viewport Width: 800
 * Block Types: core/group
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:heading {"level":2} -->
	<h2>Contributing to the Handbook</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);margin-bottom:2rem;">Anyone on the team can and should contribute. This handbook only stays useful if everyone helps keep it accurate and complete.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"callout callout-info","style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","right":"1.25rem","left":"1.25rem"},"margin":{"bottom":"2rem"}},"border":{"radius":"0.5rem","left":{"color":"var(--wp--preset--color--info)","style":"solid","width":"3px"}},"color":{"background":"var(--wp--preset--color--info-bg)"}}} -->
	<div class="wp-block-group callout callout-info" style="padding:1rem 1.25rem;margin-bottom:2rem;border-radius:0.5rem;border-left:3px solid var(--wp--preset--color--info);background-color:var(--wp--preset--color--info-bg);">
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9375rem"},"color":{"text":"#1E3A5F"}}} -->
		<p style="font-size:0.9375rem;color:#1E3A5F;"><strong>Found something wrong?</strong> Even if you only fix a typo or add a missing detail, that contribution has value. A living handbook is better than a perfect one that nobody updates.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"level":3} -->
	<h3>Contribution Workflow</h3>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"contribution-workflow"} -->
	<div class="wp-block-group contribution-workflow" style="display:flex;flex-direction:column;margin:1.5rem 0 2rem;">

		<!-- wp:group {"className":"contribution-step","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-group contribution-step" style="display:flex;gap:1.25rem;border:1px solid var(--wp--preset--color--border);padding:1.25rem;border-radius:0.5rem 0.5rem 0 0;margin-bottom:-1px;">
			<!-- wp:paragraph {"className":"contribution-step-badge","style":{"color":{"background":"#EFF6FF","text":"var(--wp--preset--color--accent-primary)"},"typography":{"fontSize":"0.75rem","fontWeight":"700"}}} -->
			<p class="contribution-step-badge" style="flex-shrink:0;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;background-color:#EFF6FF;color:var(--wp--preset--color--accent-primary);border-radius:50%;font-size:0.75rem;font-weight:700;">1</p>
			<!-- /wp:paragraph -->
			<!-- wp:group -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
				<p style="font-weight:600;font-size:0.9375rem;margin-bottom:0.375rem;">Identify what needs updating</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
				<p style="font-size:0.875rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">Found outdated information? Missing a process? Notice something unclear? Note down exactly what the problem is and what the correct information should be.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"contribution-step","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-group contribution-step" style="display:flex;gap:1.25rem;border:1px solid var(--wp--preset--color--border);padding:1.25rem;margin-bottom:-1px;">
			<!-- wp:paragraph {"className":"contribution-step-badge"} -->
			<p class="contribution-step-badge" style="flex-shrink:0;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;background-color:#EFF6FF;color:var(--wp--preset--color--accent-primary);border-radius:50%;font-size:0.75rem;font-weight:700;">2</p>
			<!-- /wp:paragraph -->
			<!-- wp:group -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
				<p style="font-weight:600;font-size:0.9375rem;margin-bottom:0.375rem;">Make the edit</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
				<p style="font-size:0.875rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">Log into WordPress. Navigate to the page. Click Edit. Make your changes. For major rewrites, save as a Draft first and post a note in the relevant Slack channel asking for a review.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"contribution-step","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-group contribution-step" style="display:flex;gap:1.25rem;border:1px solid var(--wp--preset--color--border);padding:1.25rem;margin-bottom:-1px;">
			<!-- wp:paragraph {"className":"contribution-step-badge"} -->
			<p class="contribution-step-badge" style="flex-shrink:0;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;background-color:#EFF6FF;color:var(--wp--preset--color--accent-primary);border-radius:50%;font-size:0.75rem;font-weight:700;">3</p>
			<!-- /wp:paragraph -->
			<!-- wp:group -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
				<p style="font-weight:600;font-size:0.9375rem;margin-bottom:0.375rem;">Policy changes require approval</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
				<p style="font-size:0.875rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">For anything in the Policy section, tag the department head in the Slack thread before publishing. They must approve the change. All other sections can be published directly.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"contribution-step","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
		<div class="wp-block-group contribution-step" style="display:flex;gap:1.25rem;border:1px solid var(--wp--preset--color--border);padding:1.25rem;border-radius:0 0 0.5rem 0.5rem;">
			<!-- wp:paragraph {"className":"contribution-step-badge"} -->
			<p class="contribution-step-badge" style="flex-shrink:0;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;background-color:#EFF6FF;color:var(--wp--preset--color--accent-primary);border-radius:50%;font-size:0.75rem;font-weight:700;">4</p>
			<!-- /wp:paragraph -->
			<!-- wp:group -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"},"spacing":{"margin":{"bottom":"0.375rem"}}}} -->
				<p style="font-weight:600;font-size:0.9375rem;margin-bottom:0.375rem;">Announce in Slack</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.65"},"color":{"text":"var(--wp--preset--color--text-secondary)"}}} -->
				<p style="font-size:0.875rem;line-height:1.65;color:var(--wp--preset--color--text-secondary);">After publishing a meaningful change, post in #handbook-updates with a brief description of what changed and why. This keeps the team informed without requiring everyone to monitor the handbook constantly.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"level":3} -->
	<h3>Writing Standards</h3>
	<!-- /wp:heading -->

	<!-- wp:list -->
	<ul>
		<!-- wp:list-item -->
		<li>Write in plain English. Short sentences. Active voice.</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Use second person ("you") when addressing the reader directly.</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Explain the "why" behind processes, not just the "what".</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Avoid jargon, abbreviations, or internal codenames without explanation.</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Use numbered lists for sequential steps. Use bullet points for non-ordered items.</li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li>Include a "Last updated" note for anything time-sensitive.</li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

</div>
<!-- /wp:group -->
