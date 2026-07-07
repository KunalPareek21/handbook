<?php
/**
 * Pattern: FAQ Section
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: FAQ Section
 * Slug: handbook/faq-section
 * Categories: handbook
 * Description: Accessible FAQ accordion using semantic details/summary elements with keyboard support.
 * Keywords: faq, questions, accordion, details, summary
 * Viewport Width: 800
 * Block Types: core/group, core/details
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:heading {"level":2} -->
	<h2>Frequently Asked Questions</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p style="color:var(--wp--preset--color--text-secondary);margin-bottom:2rem;">Answers to the most common questions from new team members and contributors.</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"handbook-faq"} -->
	<div class="wp-block-group handbook-faq">

		<!-- wp:details {"className":"faq-item","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<details class="wp-block-details faq-item" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;margin-bottom:0.5rem;">
			<summary style="padding:1rem 1.25rem;font-weight:600;font-size:0.9375rem;cursor:pointer;">How do I update a page in the handbook?</summary>
			<!-- wp:group {"className":"faq-answer","style":{"spacing":{"padding":{"top":"0","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
			<div class="wp-block-group faq-answer" style="padding:0 1.25rem 1.25rem;">
				<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}}} -->
				<p style="color:var(--wp--preset--color--text-secondary);font-size:0.9375rem;line-height:1.7;">Log into WordPress, navigate to Pages in the sidebar, find the page you want to update, and click Edit. All changes are tracked by modification date. See the Contribution Guide for our review process.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"faq-item","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<details class="wp-block-details faq-item" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;margin-bottom:0.5rem;">
			<summary style="padding:1rem 1.25rem;font-weight:600;font-size:0.9375rem;cursor:pointer;">Who can edit the handbook?</summary>
			<!-- wp:group {"className":"faq-answer","style":{"spacing":{"padding":{"top":"0","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
			<div class="wp-block-group faq-answer" style="padding:0 1.25rem 1.25rem;">
				<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}}} -->
				<p style="color:var(--wp--preset--color--text-secondary);font-size:0.9375rem;line-height:1.7;">All permanent team members have edit access. Contractors and advisors can suggest changes by contacting their point of contact. Policy pages require approval from the relevant department head before publishing.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"faq-item","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<details class="wp-block-details faq-item" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;margin-bottom:0.5rem;">
			<summary style="padding:1rem 1.25rem;font-weight:600;font-size:0.9375rem;cursor:pointer;">How often is the handbook reviewed?</summary>
			<!-- wp:group {"className":"faq-answer","style":{"spacing":{"padding":{"top":"0","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
			<div class="wp-block-group faq-answer" style="padding:0 1.25rem 1.25rem;">
				<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}}} -->
				<p style="color:var(--wp--preset--color--text-secondary);font-size:0.9375rem;line-height:1.7;">Policy pages are reviewed annually or when regulations change. Process pages are reviewed quarterly. Values and culture pages are reviewed as the team evolves. All pages display a "Last updated" date.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</details>
		<!-- /wp:details -->

		<!-- wp:details {"className":"faq-item","style":{"border":{"width":"1px","style":"solid","color":"var(--wp--preset--color--border)","radius":"0.5rem"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<details class="wp-block-details faq-item" style="border:1px solid var(--wp--preset--color--border);border-radius:0.5rem;margin-bottom:0.5rem;">
			<summary style="padding:1rem 1.25rem;font-weight:600;font-size:0.9375rem;cursor:pointer;">Can I share this handbook with external parties?</summary>
			<!-- wp:group {"className":"faq-answer","style":{"spacing":{"padding":{"top":"0","bottom":"1.25rem","right":"1.25rem","left":"1.25rem"}}}} -->
			<div class="wp-block-group faq-answer" style="padding:0 1.25rem 1.25rem;">
				<!-- wp:paragraph {"style":{"color":{"text":"var(--wp--preset--color--text-secondary)"},"typography":{"fontSize":"0.9375rem","lineHeight":"1.7"}}} -->
				<p style="color:var(--wp--preset--color--text-secondary);font-size:0.9375rem;line-height:1.7;">This handbook is intentionally public. We believe transparency builds trust. You may share any page. Policy documents marked "Internal Only" are the exception and should not be shared externally.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</details>
		<!-- /wp:details -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
