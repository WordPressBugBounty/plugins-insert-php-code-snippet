<?php
if ( ! defined( 'ABSPATH' ) )
	exit;

global $wpdb;
$goback=1;
$xyz_ips_snippetId = isset( $_GET['snippetId'] ) ? absint( wp_unslash( $_GET['snippetId'] ) ) : 0;
$xyz_ips_message='';
if(isset($_GET['xyz_ips_msg'])){
    $xyz_ips_message = absint( wp_unslash( $_GET['xyz_ips_msg'] ) );
}
if($xyz_ips_message == 1){
?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
    PHP Snippet updated successfully. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
}
if(isset($_GET['goback']))
    $goback= absint( wp_unslash( $_GET['goback'] ) );
if(isset($_POST) && isset($_POST['updateSubmit'])){

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You are not allowed to perform this action.', 'insert-php-code-snippet' ) );
    }
    if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'ips-pedit_'.$xyz_ips_snippetId )) {
        wp_nonce_ays( 'ips-pedit_'.$xyz_ips_snippetId );
        exit;
    }
    $_POST = xyz_trim_deep($_POST);
    $goback=isset($_POST['goback']) ? intval(wp_unslash($_POST['goback'])) : 1;
    $goback++;
    $xyz_ips_snippetId = isset( $_GET['snippetId'] ) ? absint( wp_unslash( $_GET['snippetId'] ) ) : 0;
    $xyz_ips_title_raw = isset( $_POST['snippetTitle'] ) ? sanitize_text_field( wp_unslash( $_POST['snippetTitle'] ) ) : '';
    $temp_xyz_ips_title = str_replace(' ', '', $xyz_ips_title_raw);
    $temp_xyz_ips_title = str_replace('-', '', $temp_xyz_ips_title);
    $xyz_ips_title = str_replace(' ', '-', $xyz_ips_title_raw);
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Snippet content is executable PHP/HTML/JS/CSS and must be stored unmodified.
    $xyz_ips_content = isset( $_POST['snippetContent'] ) ? wp_unslash( $_POST['snippetContent'] ) : '';
    $xyz_ips_snippetDescription = isset( $_POST['xyz_ips_snippetDescription'] ) ? sanitize_text_field( wp_unslash( $_POST['xyz_ips_snippetDescription'] ) ) : '';

  

    $xyz_ips_insertionMethod = isset( $_POST['xyz_ips_insertionMethod'] ) ? intval( wp_unslash( $_POST['xyz_ips_insertionMethod'] ) ) : 0;

    $xyz_ips_insertionMethod = ($xyz_ips_insertionMethod >= XYZ_IPS_INSERTION_METHOD['AUTOMATIC'] && $xyz_ips_insertionMethod <= XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND']) ? $xyz_ips_insertionMethod : XYZ_IPS_INSERTION_METHOD['AUTOMATIC'];
    $xyz_ips_insertionLocation = isset( $_POST['xyz_ips_insertionLocation'] ) ? intval( wp_unslash( $_POST['xyz_ips_insertionLocation'] ) ) : 0;


if ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER'] || $xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER']) {
        $xyz_ips_insertionLocationType = XYZ_IPS_INSERTION_LOCATION_TYPE['ADMIN'];
}
else if($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER'] || $xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER']){
        $xyz_ips_insertionLocationType = XYZ_IPS_INSERTION_LOCATION_TYPE['FRONT_END'];
}
else{
        $xyz_ips_insertionLocationType = 0;
    }
if(get_option('xyz_ips_auto_insert')==1){
    $xyz_ips_content_start='<?php';
    $new_line="\r\n";
    $xyz_ips_content_end='?>';

    if (stripos($xyz_ips_content, '<?php') !== false)
        $tag_start_position=stripos($xyz_ips_content,'<?php');
    else
        $tag_start_position="-1";

    if (stripos($xyz_ips_content, '?>') !== false)
        $tag_end_position=stripos($xyz_ips_content,'?>');
    else
        $tag_end_position="-1";

    
    if(stripos($xyz_ips_content, '<?php') === false && stripos($xyz_ips_content, '?>') === false)
    {
        $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
    }
    else if(stripos($xyz_ips_content, '<?php') !== false)
    {
        if($tag_start_position>=0 && $tag_end_position>=0 && $tag_start_position>$tag_end_position)
        {
            $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
        }
    }
    else if(stripos($xyz_ips_content, '<?php') === false)
    {
        if (stripos($xyz_ips_content, '?>') !== false)
        {
            $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
        }
    }
}

    if($xyz_ips_title != "" && $xyz_ips_content != ""){
        // if(ctype_alnum($temp_xyz_ips_title))
        if (preg_match('/^[\p{L}\p{N}_-]+$/u', $temp_xyz_ips_title)) 
        {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
            $snippet_count = $wpdb->query($wpdb->prepare( 'SELECT * FROM '.$wpdb->prefix.'xyz_ips_short_code WHERE id!=%d AND title=%s LIMIT 0,1',$xyz_ips_snippetId,$xyz_ips_title)) ;
            if($snippet_count == 0){
                $xyz_shortCode = '[xyz-ips snippet="'.$xyz_ips_title.'"]';
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom snippet table has no equivalent WordPress API.
                $wpdb->update($wpdb->prefix.'xyz_ips_short_code', array('title'=>$xyz_ips_title,'description'=>$xyz_ips_snippetDescription,'insertionMethod' => $xyz_ips_insertionMethod, 'insertionLocation' => $xyz_ips_insertionLocation, 'insertionLocationType' => $xyz_ips_insertionLocationType,'content'=>$xyz_ips_content,'short_code'=>$xyz_shortCode,), array('id'=>$xyz_ips_snippetId));
                wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-edit&snippetId='.$xyz_ips_snippetId.'&xyz_ips_msg=1'.'&goback='.$goback));
                exit();
            }
            else{
?>
<div class="xyz_ips_system_notice_area_style0" id="xyz_ips_system_notice_area">
    PHP Snippet already exists. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
            }
        }
        else{
?>
<div class="xyz_ips_system_notice_area_style0" id="xyz_ips_system_notice_area">
    PHP Snippet title can have only alphabets,numbers or hyphen. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
        }
    }
    else{
?>
<div class="xyz_ips_system_notice_area_style0" id="xyz_ips_system_notice_area">
    Fill all mandatory fields. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
    }
}
global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
$snippetDetails = $wpdb->get_results($wpdb->prepare( 'SELECT * FROM '.$wpdb->prefix.'xyz_ips_short_code WHERE id=%d LIMIT 0,1',$xyz_ips_snippetId )) ;
$snippetDetails = $snippetDetails[0];
$xyz_ips_insertionMethod = $snippetDetails->insertionMethod;
$xyz_ips_insertionLocation = $snippetDetails->insertionLocation;
?>
<div class="xyz_ips_manage xyz_ips_edit">
	<div class="xyz_ips_manage_header">
		<div class="xyz_ips_manage_heading">
			<h2>Edit PHP Snippet</h2>
			<p>Update how this snippet is placed and what it runs.</p>
		</div>
	</div>
	<form name="frmmainForm" id="frmmainForm" class="xyz_ips_edit_form" method="post">
		<?php wp_nonce_field( 'ips-pedit_'.$xyz_ips_snippetId ); ?>
		<input type="hidden" id="snippetId" name="snippetId" value="<?php if(isset($_POST['snippetId'])){ echo esc_attr( absint( wp_unslash( $_POST['snippetId'] ) ) );}else{ echo esc_attr($snippetDetails->id); }?>">
		<input type="hidden" name="goback" value="<?php echo esc_attr($goback); ?>">
		<div id="shortCode" hidden></div>

		<div class="xyz_ips_edit_row">
			<label for="xyz_ips_insertionMethod">Placement Methods <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<select class="xyz_ips_uniq_select" name="xyz_ips_insertionMethod" id="xyz_ips_insertionMethod">
					<option value="<?php echo esc_attr( XYZ_IPS_INSERTION_METHOD['AUTOMATIC'] ); ?>" <?php if ($xyz_ips_insertionMethod == XYZ_IPS_INSERTION_METHOD['AUTOMATIC']) { echo "selected"; } ?>>Automatic</option>
					<option value="<?php echo esc_attr( XYZ_IPS_INSERTION_METHOD['SHORT_CODE'] ); ?>" <?php if ($xyz_ips_insertionMethod == XYZ_IPS_INSERTION_METHOD['SHORT_CODE']) { echo "selected"; } ?>>Short code (Manual)</option>
					<option value="<?php echo esc_attr( XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND'] ); ?>" <?php if ($xyz_ips_insertionMethod == XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND']) { echo "selected"; } ?>>Execute on demand</option>
				</select>
			</div>
		</div>

		<div class="xyz_ips_edit_row" id="xyz_ips_insertionLocationTR">
			<label for="xyz_ips_insertionLocation">Insertion Location <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<div class="xyz_ips_insertionLocationDiv">
					<span id="xyz_ips_insertion-location-txt">Select Insertion Location </span>
					<span class="xyz_ips_location_arrows"><i class="fa fa-angle-down" aria-hidden="true"></i> <i class="fa fa-angle-up" aria-hidden="true"></i></span>
				</div>
				<input type="hidden" id="xyz_ips_insertionLocation" name="xyz_ips_insertionLocation" value="<?php echo esc_attr($xyz_ips_insertionLocation); ?>">
				<ul id="xyz_ips_uniq_list" class="xyz_ips_uniq_list">
					<div class="xyz_ips_left_column">
						<li class="xyz_ips_li_h2"><label>Admin</label></li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER']) ? 'selected' : ''; ?>" data-value="<?php echo esc_attr( XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER'] ); ?>">Run on header</li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER']) ? 'selected' : ''; ?>" data-value="<?php echo esc_attr( XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER'] ); ?>">Run on footer</li>
						<li class="xyz_ips_li_h2"><label>Front end</label></li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER']) ? 'selected' : ''; ?>" data-value="<?php echo esc_attr( XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER'] ); ?>">Run on header</li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER']) ? 'selected' : ''; ?>" data-value="<?php echo esc_attr( XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER'] ); ?>">Run on footer</li>
					</div>
					<div class="xyz_ips_right_column"></div>
				</ul>
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="snippetTitle">Tracking Name <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<input type="text" name="snippetTitle" id="snippetTitle" value="<?php if(isset($_POST['snippetTitle'])){ echo esc_attr( sanitize_text_field( wp_unslash( $_POST['snippetTitle'] ) ) );}else{ echo esc_attr($snippetDetails->title); }?>">
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="xyz_ips_snippetDescription">Description</label>
			<div class="xyz_ips_edit_control">
				<textarea id="xyz_ips_snippetDescription" name="xyz_ips_snippetDescription"><?php if(isset($_POST['xyz_ips_snippetDescription'])){ echo esc_textarea( sanitize_text_field( wp_unslash( $_POST['xyz_ips_snippetDescription'] ) ) );}else{ echo esc_textarea($snippetDetails->description); }?></textarea>
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="snippetContent"><?php echo (get_option('xyz_ips_auto_insert')==1) ? 'PHP code' : 'PHP code (without &lt;?php ?&gt;)'; ?> <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<textarea id="snippetContent" name="snippetContent" class="xyz_ips_code"><?php if(isset($_POST['snippetContent'])){ echo esc_textarea( wp_unslash( $_POST['snippetContent'] ) ); }else{ echo esc_textarea($snippetDetails->content); } // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Snippet content is executable PHP/HTML/JS/CSS; sanitize_text_field() would corrupt valid code, and esc_textarea() safely escapes it for this display context. ?></textarea>
			</div>
		</div>

		<div class="xyz_ips_settings_actions">
			<input class="xyz_ips_btn xyz_ips_btn_secondary" type="button" name="back" onclick="window.history.go(-<?php echo (int) $goback; ?>);" value="Back">
			<input class="xyz_ips_btn xyz_ips_btn_primary" type="submit" name="updateSubmit" value="Update">
		</div>
	</form>
</div>
<?php
require( dirname( __FILE__ ) . '/snippet-js.php' );
?>
