<?php
if ( ! defined( 'ABSPATH' ) )
	 exit;
?>
<style>
	a.xyz_header_link:hover{text-decoration:underline;}
	.xyz_header_link{text-decoration:none;}
</style>

<?php
if(isset($_POST['xyz_ips_pre_ads'])){
	if ( isset( $_REQUEST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'ips-psetting_' ) && current_user_can( 'manage_options' ) ) {
		$xyz_ips_pre_ads = intval( wp_unslash( $_POST['xyz_ips_pre_ads'] ) );
		update_option('xyz_ips_premium_version_ads',$xyz_ips_pre_ads);
	}
}

/*
if(get_option('xyz_ips_premium_version_ads')==1){

	?>
<div id="xyz-ips-premium">

	<div style="float: left; padding: 0 5px">
		<h2 style="vertical-align: middle;">
			<a target="_blank" href="https://xyzscripts.com/wordpress-plugins/xyz-wp-insert-code-snippet/details">Fully Featured XYZ WP Insert Code Snippet Premium Plugin</a> - Just 19 USD
		</h2>
	</div>
	<div style="float: left; margin-top: 3px">
		<a target="_blank"
			href="https://xyzscripts.com/members/product/purchase/XYZWPICSPRE"><img
			src="<?php  echo plugins_url("images/orange_buynow.png",XYZ_INSERT_PHP_PLUGIN_FILE); ?>">
		</a>
	</div>
	<div style="float: left; padding: 0 5px">
	<h2 style="vertical-align: middle;text-shadow: 1px 1px 1px #686868">
			( <a 	href="<?php echo admin_url('admin.php?page=insert-php-code-snippet-about');?>">Compare Features</a> )
	</h2>
	</div>
</div>
<?php
}
*/

if($_POST && isset($_POST['xyz_ips_credit']))
{
	if (! isset( $_REQUEST['_wpnonce'] )|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ),'ips-psetting_')){
		wp_nonce_ays( 'ips-psetting_' );
		exit;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to perform this action.', 'insert-php-code-snippet' ) );
	}
	$xyz_ips_credit_link=sanitize_text_field(wp_unslash($_POST['xyz_ips_credit']));
	update_option('xyz_credit_link', $xyz_ips_credit_link);
}


$xyz_ips_blink_request = isset( $_GET['ips_blink'] ) ? sanitize_key( wp_unslash( $_GET['ips_blink'] ) ) : '';
if(!$_POST && $xyz_ips_blink_request === 'en'){
	if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ),'ips-blk')){
		wp_nonce_ays( 'ips-blk');
		exit;
	}
	update_option('xyz_credit_link',"ips");
?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
Thank you for enabling backlink.
 &nbsp;&nbsp;&nbsp;<span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>

<style type="text/css">
	.xyz_blink{
		display:none !important;
	}
</style>
<?php
}

?>
<div class="xyz_ips_admin_shell">
<div class="xyz_ips_topbar">
<?php
if((get_option('xyz_credit_link')=="0")&&(get_option('xyz_ips_credit_dismiss')=="0")){
	?>
<div class="xyz_ips_backlink" id="xyz_ips_backlink_div">
	<span class="xyz_ips_backlink_text">Please do a favour by enabling backlink to our site.</span>
	<span class="xyz_ips_backlink_actions">
		<a id="xyz_ips_backlink">Okay, Enable</a>
		<a id="xyz_ips_dismiss">Dismiss</a>
	</span>
<script type="text/javascript">
		jQuery(document).ready(function() {
			jQuery('#xyz_ips_backlink').click(function(){
				xyz_filter_blink(1)
			});

			jQuery('#xyz_ips_dismiss').click(function(){
				xyz_filter_blink(-1)
			});

			function xyz_filter_blink(stat){

				<?php $ajax_fltr_nonce = wp_create_nonce( "xyz-ips-blink" );?>
				var dataString = {
					action: 'ips_backlink',
					security:'<?php echo esc_js( $ajax_fltr_nonce ); ?>',
					enable: stat
				};

				jQuery.post(ajaxurl, dataString, function(response) {

					if(response==1){
						jQuery("#xyz_ips_backlink_div").html('Thank you for enabling backlink!');
					 	jQuery("#xyz_ips_backlink_div").css('background-color', '#ecfdf3');
						jQuery("#xyz_ips_backlink_div").css('border', '1px solid #abefc6');
						jQuery("#xyz_ips_backlink_div").css('color', '#067647');
						jQuery("select[id=xyz_ips_credit] option[value=ips]").attr("selected", true);
					}

					if(response==-1){
						jQuery("#xyz_ips_backlink_div").remove();

					}

				});
			}
		});

</script>
</div>
	<?php
}
?>

<style>
#text {margin:50px auto; width:500px}
.hotspot {color:#900; padding-bottom:1px; border-bottom:1px dotted #900; cursor:pointer}

#tt {position:absolute; display:block; }
#tttop {display:block; height:5px; margin-left:5px;}
#ttcont {display:block; padding:2px 10px 3px 7px;  margin-left:-400px; background:#666; color:#FFF}
#ttbot {display:block; height:5px; margin-left:5px; }
</style>





	<div class="xyz_ips_quick_links" id="xyz_ips_QuickLinks">
		<div class="xyz_ips_menu_links" aria-hidden="true">
			<div class="xyz_ips_quick_links_panel">
				<div class="xyz_ips_quick_links_heading">Quick Links</div>
				<ul class="xyz_ips_quick_links_list">
					<li>
						<a class="xyz_header_link" target="_blank" rel="noopener noreferrer" href="http://help.xyzscripts.com/docs/insert-php-code-snippet/">
							<span class="xyz_ips_quick_link_icon" aria-hidden="true"><i class="fa fa-book"></i></span>
							<span class="xyz_ips_quick_link_label">Readme</span>
						</a>
					</li>
					<li>
						<a class="xyz_header_link" target="_blank" rel="noopener noreferrer" href="https://xyzscripts.com/wordpress-plugins/insert-php-code-snippet/details">
							<span class="xyz_ips_quick_link_icon" aria-hidden="true"><i class="fa fa-info-circle"></i></span>
							<span class="xyz_ips_quick_link_label">About</span>
						</a>
					</li>
					<li>
						<a class="xyz_header_link" target="_blank" rel="noopener noreferrer" href="http://help.xyzscripts.com/docs/insert-php-code-snippet/faq/">
							<span class="xyz_ips_quick_link_icon" aria-hidden="true"><i class="fa fa-question-circle"></i></span>
							<span class="xyz_ips_quick_link_label">FAQ</span>
						</a>
					</li>
					<li>
						<a class="xyz_header_link" target="_blank" rel="noopener noreferrer" href="http://xyzscripts.com/donate/5">
							<span class="xyz_ips_quick_link_icon" aria-hidden="true"><i class="fa fa-heart"></i></span>
							<span class="xyz_ips_quick_link_label">Donate</span>
						</a>
					</li>
					<li>
						<a class="xyz_header_link" target="_blank" rel="noopener noreferrer" href="https://xyzscripts.com">
							<span class="xyz_ips_quick_link_icon" aria-hidden="true"><i class="fa fa-building"></i></span>
							<span class="xyz_ips_quick_link_label">XYZScripts</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<button type="button" class="xyz_ips_up_button" aria-label="Toggle quick links" aria-expanded="false">
			<span class="xyz_ips_quick_links_btn_icon" aria-hidden="true">
				<i class="fa fa-th"></i>
			</span>
			<span class="xyz_ips_quick_links_btn_label">Quick Links</span>
			<i class="fa fa-angle-down xyz_ips_quick_links_btn_caret" aria-hidden="true"></i>
		</button>
	</div>
</div>
<div class="xyz_ips_content_wrapper">
