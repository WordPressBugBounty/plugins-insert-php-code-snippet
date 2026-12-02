<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$xyz_ips_compare_icon_allowed = array(
	'span' => array(
		'class'      => true,
		'aria-label' => true,
	),
);
$xyz_ips_tick = '<span class="xyz_ips_compare_icon xyz_ips_compare_yes" aria-label="Included"></span>';
$xyz_ips_cross = '<span class="xyz_ips_compare_icon xyz_ips_compare_no" aria-label="Not included"></span>';
?>

<div class="xyz_ips_about_page">
	<div class="xyz_ips_page_header">
		<h2 class="xyz_ips_page_title">
			About Insert PHP Code Snippet
			<span class="xyz_ips_about_version">V <?php echo esc_html( xyz_ips_plugin_get_version() ); ?></span>
		</h2>
	</div>

	<div class="xyz_ips_about_intro_card">
		<p class="xyz_ips_about_intro">
			Integrate PHP code seamlessly into your WordPress site. This plugin lets you generate a shortcode for any PHP, HTML, JavaScript, or CSS snippet and use it in pages, posts, and widgets.
			Insert PHP Code Snippet is developed and maintained by
			<a href="https://xyzscripts.com" target="_blank" rel="noopener noreferrer">xyzscripts</a>.
		</p>
		<p class="xyz_ips_about_intro_secondary">
			Need more power? Try
			<a href="https://xyzscripts.com/wordpress-plugins/xyz-wp-insert-code-snippet/details" target="_blank" rel="noopener noreferrer">XYZ WP Insert Code Snippet</a>
			— the premium edition with advanced placement, targeting, import/export, and privilege controls.
		</p>
		<div class="xyz_ips_about_cta_row">
			<a class="xyz_ips_about_cta_primary" href="https://xyzscripts.com/members/product/purchase/XYZWPICSPRE" target="_blank" rel="noopener noreferrer">Buy Premium</a>
			<a class="xyz_ips_about_cta_secondary" href="https://xyzscripts.com/wordpress-plugins/xyz-wp-insert-code-snippet/details" target="_blank" rel="noopener noreferrer">View Premium Details</a>
		</div>
	</div>

	<div class="xyz_ips_about_compare_card">
		<div class="xyz_ips_about_compare_header">
			<h3 class="xyz_ips_about_compare_title">Free vs Premium</h3>
			<p class="xyz_ips_about_compare_subtitle">Quick feature comparison for your reference</p>
		</div>

		<div class="xyz_ips_compare_table_wrap">
			<table class="xyz_ips_compare_table">
				<thead>
					<tr>
						<th scope="col" class="xyz_ips_compare_col_group">Feature group</th>
						<th scope="col" class="xyz_ips_compare_col_feature">Feature</th>
						<th scope="col" class="xyz_ips_compare_col_plan">Free</th>
						<th scope="col" class="xyz_ips_compare_col_plan xyz_ips_compare_col_premium">Premium</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td rowspan="5" class="xyz_ips_compare_group"><span>Shortcodes</span></td>
						<td>Convert HTML snippets to shortcodes</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Convert Javascript codes to shortcodes</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Convert CSS codes to shortcodes</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Convert PHP snippets to shortcodes</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Passing custom parameters to shortcode</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="9" class="xyz_ips_compare_group"><span>Snippet Placement</span></td>
						<td>Shortcode (Manual)</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Execute on Demand</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Global (Site-wide PHP snippet)</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Admin Panel (All Pages &amp; Body)</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Admin Panel (Header &amp; Footer)</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Front End (All Pages &amp; Body)</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Front End (Header &amp; Footer)</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Specific Page</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Automatic - Archive Pages</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="3" class="xyz_ips_compare_group"><span>Third party code</span></td>
						<td>Insert adsense or any adcode</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Insert social sharing or bookmarking code</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Insert flash, videos etc. to your posts, pages and widgets</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="4" class="xyz_ips_compare_group"><span>Snippet Management</span></td>
						<td>Syntax highlighter for snippet creation</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Option to duplicate snippet</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Export snippets</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Import snippets</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="3" class="xyz_ips_compare_group"><span>Privilege Management</span></td>
						<td>Role/User based Snippet Management Privilege</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Role/User based Snippet Usage Privilege</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Master Password for super admin</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="5" class="xyz_ips_compare_group"><span>Snippet Targeting</span></td>
						<td>Geographic Targeting</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Device Targeting</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>User Targeting</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Role Targeting</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Date &amp; Time Targeting</td>
						<td><?php echo wp_kses( $xyz_ips_cross, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr>
						<td rowspan="3" class="xyz_ips_compare_group"><span>Integration</span></td>
						<td>Integrate to posts/pages</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Support for shortcodes in widgets</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>
					<tr>
						<td>Dropdown menu in TinyMCE editor to pick snippets easily</td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
						<td><?php echo wp_kses( $xyz_ips_tick, $xyz_ips_compare_icon_allowed ); ?></td>
					</tr>

					<tr class="xyz_ips_compare_footer_row">
						<td rowspan="2" class="xyz_ips_compare_group"><span>Other</span></td>
						<td>Price</td>
						<td><span class="xyz_ips_compare_price_free">FREE</span></td>
						<td><span class="xyz_ips_compare_price_premium">Starts from $19</span></td>
					</tr>
					<tr class="xyz_ips_compare_footer_row">
						<td>Purchase</td>
						<td></td>
						<td>
							<a class="xyz_ips_buy_now_btn" target="_blank" rel="noopener noreferrer" href="https://xyzscripts.com/members/product/purchase/XYZWPICSPRE">Buy Now</a>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>
