<?php
if ( ! defined( 'ABSPATH' ) )
    exit;

global $wpdb;
// Load the options
$xyz_ips_notice_request = isset( $_GET['ips_notice'] ) ? sanitize_key( wp_unslash( $_GET['ips_notice'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Missing -- $_POST is only checked for truthiness to gate a GET-triggered notice dismissal; the actual state change below is nonce-verified via check on '_wpnonce' before update_option() runs.
if(!$_POST && $xyz_ips_notice_request === 'hide'){
    if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ),'ips-shw')){
        wp_nonce_ays( 'ips-shw');
        exit;
    }
    update_option('xyz_ips_dnt_shw_notice', "hide");
?>
<style type='text/css'>
    #ips_notice_td{
        display:none !important;
    }
</style>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
    Thanks again for using the plugin. We will never show the message again.
    &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
}

if($_POST){
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You are not allowed to perform this action.', 'insert-php-code-snippet' ) );
    }
    if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'ips-psetting_' )) {
        wp_nonce_ays( 'ips-psetting_' );
        exit;
    }
    else{
        $_POST=xyz_trim_deep($_POST);

        $xyz_ips_pre_ads = isset( $_POST['xyz_ips_pre_ads'] ) ? absint( wp_unslash( $_POST['xyz_ips_pre_ads'] ) ) : 0;
        update_option( 'xyz_ips_premium_version_ads', $xyz_ips_pre_ads ? 1 : 0 );
        $xyz_ips_limit = isset( $_POST['xyz_ips_limit'] ) ? abs( intval( wp_unslash( $_POST['xyz_ips_limit'] ) ) ) : 20;

        if($xyz_ips_limit==0)$xyz_ips_limit=20;
        $xyz_ips_credit = isset( $_POST['xyz_ips_credit'] ) ? sanitize_text_field( wp_unslash( $_POST['xyz_ips_credit'] ) ) : '0';

        if(($xyz_ips_credit=="ips")||($xyz_ips_credit=="0"))
            update_option('xyz_credit_link',$xyz_ips_credit);

        $xyz_ips_auto_insert = isset( $_POST['xyz_ips_auto_insert'] ) ? absint( wp_unslash( $_POST['xyz_ips_auto_insert'] ) ) : 0;
        update_option('xyz_ips_auto_insert',$xyz_ips_auto_insert ? 1 : 0);

        $xyz_ips_exec_in_editor = isset( $_POST['xyz_ips_exec_in_editor'] ) ? absint( wp_unslash( $_POST['xyz_ips_exec_in_editor'] ) ) : 0;
        update_option('xyz_ips_exec_in_editor',$xyz_ips_exec_in_editor ? 1 : 0);
        $xyz_ips_auto_exception = isset( $_POST['xyz_ips_auto_exception'] ) ? absint( wp_unslash( $_POST['xyz_ips_auto_exception'] ) ) : 0;
        update_option('xyz_ips_auto_exception',$xyz_ips_auto_exception ? 1 : 0);

        $xyz_ips_exception_email = isset( $_POST['xyz_ips_exception_email'] ) ? sanitize_email( wp_unslash( $_POST['xyz_ips_exception_email'] ) ) : '';
        update_option('xyz_ips_exception_email',$xyz_ips_exception_email);

        $xyz_ips_show_snippet_usage = isset( $_POST['xyz_ips_show_snippet_usage'] ) ? absint( wp_unslash( $_POST['xyz_ips_show_snippet_usage'] ) ) : 0;
		update_option('xyz_ips_show_snippet_usage',$xyz_ips_show_snippet_usage ? 1 : 0);
        $xyz_ips_sortfield = isset( $_POST['xyz_ips_sort_by_field'] ) ? sanitize_text_field( wp_unslash( $_POST['xyz_ips_sort_by_field'] ) ) : 'id';

        if(($xyz_ips_sortfield=="id")||($xyz_ips_sortfield=="title"))
            update_option('xyz_ips_sort_field_name',$xyz_ips_sortfield);

        $xyz_ips_sortorder = isset( $_POST['xyz_ips_sort_by_order'] ) ? sanitize_text_field( wp_unslash( $_POST['xyz_ips_sort_by_order'] ) ) : 'desc';

        if(($xyz_ips_sortorder=="asc")||($xyz_ips_sortorder=="desc"))
            update_option('xyz_ips_sort_order',$xyz_ips_sortorder);

        update_option('xyz_ips_limit',$xyz_ips_limit);
?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
    Settings updated successfully. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
    }
}
?>
<script type="text/javascript">

	jQuery(document).ready(function() {
		changeAutoException();
		jQuery('#xyz_ips_auto_exception').on('change', changeAutoException);
	});

	if(typeof changeAutoException == 'undefined')
	{
		function changeAutoException()
		{
			var auto_exception=jQuery("#xyz_ips_auto_exception").val();

			if(auto_exception==1) {
				jQuery("#xyz_ips_exception_email_tr").removeClass('xyz_ips_is_hidden');
			}
			else {
				jQuery("#xyz_ips_exception_email_tr").addClass('xyz_ips_is_hidden');
			}
		}

	}
</script>
<div class="xyz_ips_manage xyz_ips_settings">
	<div class="xyz_ips_manage_header">
		<div class="xyz_ips_manage_heading">
			<h2>Settings</h2>
			<p>Control how snippets are listed, executed, and reported.</p>
		</div>
	</div>
	<form method="post" class="xyz_ips_settings_form">
		<?php wp_nonce_field('ips-psetting_');?>
		<div class="xyz_ips_settings_card">
			<h3 class="xyz_ips_settings_section_title">Sorting &amp; Display</h3>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_sort_by_field">Sorting of snippets</label>
					<p>Choose the order used on the snippet list.</p>
				</div>
				<div class="xyz_ips_setting_control xyz_ips_sort_controls">
					<select id="xyz_ips_sort_by_field" name="xyz_ips_sort_by_field">
						<option value="id" <?php if(isset($_POST['xyz_ips_sort_by_field']) && $_POST['xyz_ips_sort_by_field']=='id'){echo 'selected';} else if(get_option('xyz_ips_sort_field_name')=="id"){echo 'selected';} ?>>Based on create time</option>
						<option value="title" <?php if(isset($_POST['xyz_ips_sort_by_field']) && $_POST['xyz_ips_sort_by_field']=='title'){ echo 'selected';}else if(get_option('xyz_ips_sort_field_name')=="title"){echo 'selected';} ?>>Based on name</option>
					</select>
					<select id="xyz_ips_sort_by_order" name="xyz_ips_sort_by_order" aria-label="Sort direction">
						<option value="desc" <?php if(isset($_POST['xyz_ips_sort_by_order']) && $_POST['xyz_ips_sort_by_order']=='desc'){echo 'selected';} else if(get_option('xyz_ips_sort_order')=="desc"){echo 'selected';} ?>>Descending</option>
						<option value="asc" <?php if(isset($_POST['xyz_ips_sort_by_order']) && $_POST['xyz_ips_sort_by_order']=='asc'){ echo 'selected';}else if(get_option('xyz_ips_sort_order')=="asc"){echo 'selected';} ?>>Ascending</option>
					</select>
				</div>
			</div>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_limit">Pagination limit</label>
					<p>Number of snippets shown on each page of the list.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<input name="xyz_ips_limit" type="text" id="xyz_ips_limit" inputmode="numeric" value="<?php if(isset($_POST['xyz_ips_limit']) ){echo esc_attr( abs( intval( wp_unslash( $_POST['xyz_ips_limit'] ) ) ) );}else{echo esc_attr(get_option('xyz_ips_limit'));} ?>" />
				</div>
			</div>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_show_snippet_usage">Show snippet usage details</label>
					<p>Display where each snippet is used. Usage data is kept up to date after the initial sync.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_show_snippet_usage" id="xyz_ips_show_snippet_usage">
						<option value="0" <?php selected(get_option('xyz_ips_show_snippet_usage'),0);?>>Disable</option>
						<option value="1" <?php selected(get_option('xyz_ips_show_snippet_usage'),1);?>>Enable</option>
					</select>
				</div>
			</div>
		</div>
		<div class="xyz_ips_settings_card">
			<h3 class="xyz_ips_settings_section_title">Editor &amp; Code</h3>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_auto_insert">Autoinsert PHP opening tags</label>
					<p>Add the PHP opening tag automatically when a snippet runs.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_auto_insert" id="xyz_ips_auto_insert">
						<option value="0" <?php selected(get_option('xyz_ips_auto_insert'),0);?>>Disable</option>
						<option value="1" <?php selected(get_option('xyz_ips_auto_insert'),1);?>>Enable</option>
					</select>
				</div>
			</div>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_exec_in_editor">Execute shortcodes in editors</label>
					<p>Run shortcodes inside Gutenberg, the Classic editor, and Elementor.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_exec_in_editor" id="xyz_ips_exec_in_editor">
						<option value="0" <?php selected(get_option('xyz_ips_exec_in_editor'),0);?>>Disable</option>
						<option value="1" <?php selected(get_option('xyz_ips_exec_in_editor'),1);?>>Enable</option>
					</select>
				</div>
			</div>
		</div>
		<div class="xyz_ips_settings_card">
			<h3 class="xyz_ips_settings_section_title">Exception Handling</h3>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_auto_exception">Automatic exception handling</label>
					<p>Catch errors in PHP snippets so a failure does not break the page.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_auto_exception" id="xyz_ips_auto_exception">
						<option value="0" <?php selected(get_option('xyz_ips_auto_exception'),0);?>>Disable</option>
						<option value="1" <?php selected(get_option('xyz_ips_auto_exception'),1);?>>Enable</option>
					</select>
				</div>
			</div>
			<div class="xyz_ips_setting_row xyz_ips_is_hidden" id="xyz_ips_exception_email_tr">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_exception_email">Exception report email</label>
					<p>Address that receives a report when a snippet throws an error.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<input name="xyz_ips_exception_email" type="text" id="xyz_ips_exception_email" value="<?php if(isset($_POST['xyz_ips_exception_email']) ){echo esc_attr( sanitize_email( wp_unslash( $_POST['xyz_ips_exception_email'] ) ) );}else{if(get_option('xyz_ips_exception_email')!="0"){echo esc_attr(get_option('xyz_ips_exception_email'));}} ?>" />
				</div>
			</div>
		</div>
		<div class="xyz_ips_settings_card">
			<h3 class="xyz_ips_settings_section_title">General</h3>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_credit">Credit link to author</label>
					<p>Show a small credit link on the front end of your site.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_credit" id="xyz_ips_credit">
						<option value="ips" <?php selected(get_option('xyz_credit_link'),"ips"); ?>>Enable</option>
						<option value="0" <?php if(get_option('xyz_credit_link')!="ips"){echo 'selected';} ?>>Disable</option>
					</select>
				</div>
			</div>
			<div class="xyz_ips_setting_row">
				<div class="xyz_ips_setting_copy">
					<label for="xyz_ips_pre_ads">Premium version ads</label>
					<p>Show upgrade messages inside the plugin screens.</p>
				</div>
				<div class="xyz_ips_setting_control">
					<select name="xyz_ips_pre_ads" id="xyz_ips_pre_ads">
						<option value="0" <?php selected(get_option('xyz_ips_premium_version_ads'),0);?>>Disable</option>
						<option value="1" <?php selected(get_option('xyz_ips_premium_version_ads'),1);?>>Enable</option>
					</select>
				</div>
			</div>
		</div>
		<div class="xyz_ips_settings_actions">
			<button type="submit" id="submit" class="xyz_ips_btn xyz_ips_btn_primary">Update Settings</button>
		</div>
	</form>
</div>
