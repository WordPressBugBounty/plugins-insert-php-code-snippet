<?php
if ( ! defined( 'ABSPATH' ) )
    exit;

global $wpdb;
$goback=1;
$_POST = stripslashes_deep($_POST);
$_POST = xyz_trim_deep($_POST);
$xyz_ips_insertionLocation ='';
if(isset($_POST) && isset($_POST['addSubmit'])){
    if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce($_REQUEST['_wpnonce'],'ips-padd_')){
        wp_nonce_ays( 'ips-padd_' );
        exit;
    }
    $goback=intval($_POST['goback']);
    $goback++;
    $temp_xyz_ips_title = str_replace(' ', '', $_POST['snippetTitle']);
    $temp_xyz_ips_title = str_replace('-', '', $temp_xyz_ips_title);
    $xyz_ips_title = str_replace(' ', '-', $_POST['snippetTitle']);
    $xyz_ips_snippetDescription=sanitize_text_field($_POST['xyz_ips_snippetDescription']);
    $xyz_ips_insertionMethod = intval($_POST['xyz_ips_insertionMethod']);
	$xyz_ips_insertionMethod = ($xyz_ips_insertionMethod >= XYZ_IPS_INSERTION_METHOD['AUTOMATIC'] && $xyz_ips_insertionMethod <= XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND']) ? $xyz_ips_insertionMethod : XYZ_IPS_INSERTION_METHOD['AUTOMATIC'];
    $xyz_ips_insertionLocation = intval($_POST['xyz_ips_insertionLocation']);
    if ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER'] || $xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER']) {
		$xyz_ips_insertionLocationType = XYZ_IPS_INSERTION_LOCATION_TYPE['ADMIN'];
    }
    else if($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER'] || $xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER']){
		$xyz_ips_insertionLocationType = XYZ_IPS_INSERTION_LOCATION_TYPE['FRONT_END'];
    }
    else{

		$xyz_ips_insertionLocationType = 0;
	}
    $xyz_ips_content = $_POST['snippetContent'];

    if($xyz_ips_title != "" && $xyz_ips_content != ""){
        //if(ctype_alnum($temp_xyz_ips_title)) commented n replaced with regex to support Unicode
        if (preg_match('/^[\p{L}\p{N}_-]+$/u', $temp_xyz_ips_title)) 
        {
            $snippet_count = $wpdb->query($wpdb->prepare( 'SELECT * FROM '.$wpdb->prefix.'xyz_ips_short_code WHERE title=%s',$xyz_ips_title) ) ;
            if($snippet_count == 0){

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
    
                if(stripos($xyz_ips_content, '<?php') === false && stripos($xyz_ips_content, '?>') === false){
                  $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
                  }
                  else if(stripos($xyz_ips_content, '<?php') !== false){
                      if($tag_start_position>=0 && $tag_end_position>=0 && $tag_start_position>$tag_end_position){
                          $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
                      }
                  }
                  else if(stripos($xyz_ips_content, '<?php') === false){
                      if (stripos($xyz_ips_content, '?>') !== false){
                          $xyz_ips_content=$xyz_ips_content_start.$new_line.$xyz_ips_content;
                      }
                  }
              }


                $xyz_shortCode = '[xyz-ips snippet="'.$xyz_ips_title.'"]';
                $wpdb->insert($wpdb->prefix.'xyz_ips_short_code', array('title' =>$xyz_ips_title,'insertionMethod' => $xyz_ips_insertionMethod,'description'=>$xyz_ips_snippetDescription, 'insertionLocation' => $xyz_ips_insertionLocation, 'insertionLocationType' => $xyz_ips_insertionLocationType,'content'=>$xyz_ips_content,'short_code'=>$xyz_shortCode,'status'=>'1'),array('%s','%d','%s','%d','%d','%s','%s','%d'));
                wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=1'));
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
    }else{
?>
<div class="xyz_ips_system_notice_area_style0" id="xyz_ips_system_notice_area">
    Fill all mandatory fields. &nbsp;&nbsp;&nbsp;
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php
    }
}
?>
<div class="xyz_ips_manage xyz_ips_edit">
	<div class="xyz_ips_manage_header">
		<div class="xyz_ips_manage_heading">
			<h2>Add PHP Snippet</h2>
			<p>Choose where this snippet runs and paste the code it should execute.</p>
		</div>
	</div>
	<form name="frmmainForm" id="frmmainForm" class="xyz_ips_edit_form" method="post">
		<?php wp_nonce_field('ips-padd_'); ?>
		<input type="hidden" name="goback" value="<?php echo esc_attr($goback); ?>">
		<div id="shortCode" hidden></div>

		<div class="xyz_ips_edit_row">
			<label for="xyz_ips_insertionMethod">Placement Methods <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<select class="xyz_ips_uniq_select" name="xyz_ips_insertionMethod" id="xyz_ips_insertionMethod">
					<option value="<?php echo XYZ_IPS_INSERTION_METHOD['AUTOMATIC']; ?>" <?php if (isset($_POST['xyz_ips_insertionMethod']) && $_POST['xyz_ips_insertionMethod'] == XYZ_IPS_INSERTION_METHOD['AUTOMATIC']) { echo "selected"; } ?>>Automatic</option>
					<option value="<?php echo XYZ_IPS_INSERTION_METHOD['SHORT_CODE']; ?>" <?php if (isset($_POST['xyz_ips_insertionMethod']) && $_POST['xyz_ips_insertionMethod'] == XYZ_IPS_INSERTION_METHOD['SHORT_CODE']) { echo "selected"; } ?>>Short code (Manual)</option>
					<option value="<?php echo XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND']; ?>" <?php if (isset($_POST['xyz_ips_insertionMethod']) && $_POST['xyz_ips_insertionMethod'] == XYZ_IPS_INSERTION_METHOD['EXECUTE_ON_DEMAND']) { echo "selected"; } ?>>Execute on demand</option>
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
				<input type="hidden" id="xyz_ips_insertionLocation" name="xyz_ips_insertionLocation" value="<?php echo intval($xyz_ips_insertionLocation); ?>">
				<ul id="xyz_ips_uniq_list" class="xyz_ips_uniq_list">
					<div class="xyz_ips_left_column">
						<li class="xyz_ips_li_h2"><label>Admin</label></li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER']) ? 'selected' : ''; ?>" data-value="<?php echo XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_HEADER']; ?>">Run on header</li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER']) ? 'selected' : ''; ?>" data-value="<?php echo XYZ_IPS_INSERTION_LOCATION['ADMIN_RUN_ON_FOOTER']; ?>">Run on footer</li>
						<li class="xyz_ips_li_h2"><label>Front end</label></li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER']) ? 'selected' : ''; ?>" data-value="<?php echo XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_HEADER']; ?>">Run on header</li>
						<li class="xyz_ips_li_option <?php echo ($xyz_ips_insertionLocation == XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER']) ? 'selected' : ''; ?>" data-value="<?php echo XYZ_IPS_INSERTION_LOCATION['FRONTEND_RUN_ON_FOOTER']; ?>">Run on footer</li>
					</div>
					<div class="xyz_ips_right_column"></div>
				</ul>
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="snippetTitle">Tracking Name <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<input type="text" name="snippetTitle" id="snippetTitle" value="<?php if(isset($_POST['snippetTitle'])){ echo esc_attr($_POST['snippetTitle']); } ?>">
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="xyz_ips_snippetDescription">Description</label>
			<div class="xyz_ips_edit_control">
				<textarea id="xyz_ips_snippetDescription" name="xyz_ips_snippetDescription"><?php if(isset($_POST['xyz_ips_snippetDescription'])){ echo esc_textarea(sanitize_text_field($_POST['xyz_ips_snippetDescription'])); } ?></textarea>
			</div>
		</div>

		<div class="xyz_ips_edit_row">
			<label for="snippetContent"><?php echo (get_option('xyz_ips_auto_insert')==1) ? 'PHP code' : 'PHP code (without &lt;?php ?&gt;)'; ?> <span class="xyz_ips_required">*</span></label>
			<div class="xyz_ips_edit_control">
				<textarea id="snippetContent" name="snippetContent" class="xyz_ips_code"><?php if(isset($_POST['snippetContent'])){ echo esc_textarea($_POST['snippetContent']); } ?></textarea>
			</div>
		</div>

		<div class="xyz_ips_settings_actions">
			<input class="xyz_ips_btn xyz_ips_btn_secondary" type="button" name="back" value="Back" onclick="window.history.go(-<?php echo (int) $goback; ?>);">
			<input class="xyz_ips_btn xyz_ips_btn_primary" type="submit" name="addSubmit" value="Create">
		</div>
	</form>
</div>
<?php
require( dirname( __FILE__ ) . '/snippet-js.php' );
?>
