<?php
/**
 * Pattern: Policy Callout
 *
 * @package    Handbook
 * @since      1.0.0
 */
?>
<?php
/**
 * Title: Policy Callout
 * Slug: handbook/policy-callout
 * Categories: handbook, handbook-policy
 * Description: A prominent policy summary block with effective date, importance level, and review date.
 * Keywords: policy, callout, notice, important, compliance
 * Viewport Width: 800
 * Block Types: core/group
 */
?>
<!-- wp:group {"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group">

	<!-- wp:group {"className":"callout callout-warning","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","right":"1.5rem","left":"1.5rem"},"margin":{"bottom":"2rem"}},"border":{"radius":"0.5rem","left":{"color":"var(--wp--preset--color--warning)","style":"solid","width":"3px"}},"color":{"background":"var(--wp--preset--color--warning-bg)"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group callout callout-warning" style="padding:1.25rem 1.5rem;margin-bottom:2rem;border-radius:0.5rem;border-left:3px solid var(--wp--preset--color--warning);background-color:var(--wp--preset--color--warning-bg);">

		<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.07em","textTransform":"uppercase"},"color":{"text":"#92400E"},"spacing":{"margin":{"bottom":"0.5rem"}}}} -->
		<p style="font-size:0.6875rem;font-weight:700;letter-spacing:0.07em;text-transform:uppercase;color:#92400E;margin-bottom:0.5rem;">⚠️ Policy Notice</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","fontSize":"0.9375rem"},"color":{"text":"#78350F"},"spacing":{"margin":{"bottom":"0.75rem"}}}} -->
		<p style="font-weight:600;font-size:0.9375rem;color:#78350F;margin-bottom:0.75rem;">This is a mandatory policy. All team members are required to acknowledge they have read and understood this document.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"1.5rem"}}} -->
		<div class="wp-block-group" style="display:flex;flex-wrap:wrap;gap:1.5rem;">

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.05em","textTransform":"uppercase"},"color":{"text":"#92400E"}}} -->
				<p style="font-size:0.6875rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#92400E;">Effective Date</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"color":{"text":"#78350F"},"spacing":{"margin":{"top":"0.25rem"}}}} -->
				<p style="font-weight:500;font-size:0.875rem;color:#78350F;margin-top:0.25rem;">January 1, 2025</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.05em","textTransform":"uppercase"},"color":{"text":"#92400E"}}} -->
				<p style="font-size:0.6875rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#92400E;">Review Date</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"color":{"text":"#78350F"},"spacing":{"margin":{"top":"0.25rem"}}}} -->
				<p style="font-weight:500;font-size:0.875rem;color:#78350F;margin-top:0.25rem;">January 1, 2026</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontSize":"0.6875rem","fontWeight":"700","letterSpacing":"0.05em","textTransform":"uppercase"},"color":{"text":"#92400E"}}} -->
				<p style="font-size:0.6875rem;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#92400E;">Policy Owner</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"color":{"text":"#78350F"},"spacing":{"margin":{"top":"0.25rem"}}}} -->
				<p style="font-weight:500;font-size:0.875rem;color:#78350F;margin-top:0.25rem;">People Operations</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
