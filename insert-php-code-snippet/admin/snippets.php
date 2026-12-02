<?php
if ( ! defined( 'ABSPATH' ) )
	exit;

global $wpdb;
$xyz_ips_message =$search_name_db=$search_name= '';

if(isset($_GET['xyz_ips_msg'])){
	$xyz_ips_message = absint( wp_unslash( $_GET['xyz_ips_msg'] ) );
}
// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Bare truthiness gate; each concrete sub-action below (search, bulk actions) verifies its own nonce before changing state.
if($_POST)
{
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'You are not allowed to perform this action.', 'insert-php-code-snippet' ) );
    }
    if(isset($_POST['search']))
    {
        if(!isset($_REQUEST['_wpnonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_REQUEST['_wpnonce'])),'snipp-manage_') ){
            wp_nonce_ays( 'snipp-manage_' );
            exit;
        }
    }
    // if(isset($_POST['textFieldButton2']))
    // {
    //     if(!isset($_REQUEST['_wpnonce'])||!wp_verify_nonce($_REQUEST['_wpnonce'],'bulk_actions_ips') ){
    //         wp_nonce_ays( 'bulk_actions_ips' );
    //         exit;
    //     }
    // }
	if (isset($_POST['apply_ips_bulk_actions'])){
		if (isset($_POST['ips_bulk_actions_snippet'])){
			if(!isset($_REQUEST['_wpnonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_REQUEST['_wpnonce'])),'bulk_actions_ips') )
    	{
            wp_nonce_ays( 'bulk_actions_ips' );
            exit;
        }
		$xyz_ips_snippet_ids = [];
			$ips_bulk_actions_snippet=intval(wp_unslash($_POST['ips_bulk_actions_snippet']));
			if (isset($_POST['xyz_ips_snippet_ids']) && is_array($_POST['xyz_ips_snippet_ids']))
			$xyz_ips_snippet_ids = array_map('intval', wp_unslash($_POST['xyz_ips_snippet_ids']));
 				$xyz_ips_pageno = isset( $_GET['pagenum'] ) ? absint( wp_unslash( $_GET['pagenum'] ) ) : 1;
 				if (empty($xyz_ips_snippet_ids))
				{
					wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=8&pagenum='.$xyz_ips_pageno));
					exit();
				}
				if ($ips_bulk_actions_snippet==2)//bulk-delete
				{
					foreach ($xyz_ips_snippet_ids as $snippet_id)
					{
						// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
						$wpdb->query($wpdb->prepare( 'DELETE FROM  '.$wpdb->prefix.'xyz_ips_short_code  WHERE id=%d',$snippet_id)) ;
					}
					wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=3&pagenum='.$xyz_ips_pageno));
					exit();
				}
				elseif ($ips_bulk_actions_snippet==0)//bulk-Deactivate
				{
					foreach ($xyz_ips_snippet_ids as $xyz_ips_snippetId)
						// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom snippet table has no equivalent WordPress API.
						$wpdb->update($wpdb->prefix.'xyz_ips_short_code', array('status'=>2), array('id'=>$xyz_ips_snippetId));
						wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=4&pagenum='.$xyz_ips_pageno));
						exit();
				}
				elseif ($ips_bulk_actions_snippet==1)//bulk-activate
				{
					foreach ($xyz_ips_snippet_ids as $xyz_ips_snippetId)
						// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom snippet table has no equivalent WordPress API.
						$wpdb->update($wpdb->prefix.'xyz_ips_short_code', array('status'=>1), array('id'=>$xyz_ips_snippetId));
						wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=4&pagenum='.$xyz_ips_pageno));
						exit();
				}
				elseif ($ips_bulk_actions_snippet==-1)//no action selected
				{
					wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=7&pagenum='.$xyz_ips_pageno));
					exit();
				}
		}

	}

}
if($xyz_ips_message == 1){

	?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
<span id="system_notice_area_common_msg">
PHP Snippet successfully added.&nbsp;&nbsp;&nbsp;
</span>
<span
id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php

}
if($xyz_ips_message == 2){

	?>
<div class="xyz_ips_system_notice_area_style0" id="xyz_ips_system_notice_area">
<span id="system_notice_area_common_msg">
PHP Snippet not found.&nbsp;&nbsp;&nbsp;
</span>
<span
id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php

}
if($xyz_ips_message == 3){

	?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
<span id="system_notice_area_common_msg">
PHP Snippet successfully deleted.&nbsp;&nbsp;&nbsp;
</span>
<span
id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php

}
if($xyz_ips_message == 4){

	?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
<span id="system_notice_area_common_msg">
PHP Snippet status successfully changed.&nbsp;&nbsp;&nbsp;
</span>
<span
id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php

}
if($xyz_ips_message == 5){

	?>
<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
<span id="system_notice_area_common_msg">
PHP Snippet successfully updated.&nbsp;&nbsp;&nbsp;
</span>
<span
id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
</div>
<?php

}
if($xyz_ips_message == 7)
{
	?>
	<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
	<span id="system_notice_area_common_msg">	Please select an action to apply.&nbsp;&nbsp;&nbsp;
	</span>	
		<span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
	</div>
<?php
}
if($xyz_ips_message == 8)
{
	?>
	<div class="xyz_ips_system_notice_area_style1" id="xyz_ips_system_notice_area">
	<span id="system_notice_area_common_msg">
		Please select at least one snippet to perform this action.&nbsp;&nbsp;&nbsp;
		</span>
		<span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
	</div>
<?php
}
?>

<div class="xyz_ips_manage">
<?php
global $wpdb;
$xyz_ips_sync_needed = get_option('xyz_ips_sync_needed');
$xyz_ips_show_usage = get_option('xyz_ips_show_snippet_usage');
$pagenum = isset( $_GET['pagenum'] ) ? absint( wp_unslash( $_GET['pagenum'] ) ) : 1;
$limit = absint( get_option('xyz_ips_limit') );
if ( $limit < 1 ) {
	$limit = 20;
}
$offset = ( $pagenum - 1 ) * $limit;
$allowed_sort_fields = array( 'id', 'title' );
$field=get_option('xyz_ips_sort_field_name');
if ( ! in_array( $field, $allowed_sort_fields, true ) ) {
	$field = 'id';
}
$allowed_sort_orders = array( 'asc', 'desc' );
$sort_order = get_option('xyz_ips_sort_order');
if ( ! in_array( $sort_order, $allowed_sort_orders, true ) ) {
	$sort_order = 'desc';
}
if(isset($_POST['snippet_name']))
{
$search_name=sanitize_text_field(wp_unslash($_POST['snippet_name']));
}
if(isset($_POST['insertionMethod']))
{
	$insertionMethod =absint(wp_unslash($_POST["insertionMethod"]));
	if ( $insertionMethod > 3 ) {
		$insertionMethod = 0;
	}
}
else
{
	$insertionMethod =0;
}

$search_like = '%' . $wpdb->esc_like( $search_name ) . '%';
if ( $insertionMethod > 0 ) {
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Table name uses $wpdb->prefix; $field and $sort_order are allowlisted; caching would hide newly saved snippets.
	$entries = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}xyz_ips_short_code WHERE title LIKE %s AND insertionMethod = %d ORDER BY {$field} {$sort_order} LIMIT %d, %d", $search_like, $insertionMethod, $offset, $limit ) );
} else {
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Table name uses $wpdb->prefix; $field and $sort_order are allowlisted; caching would hide newly saved snippets.
	$entries = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}xyz_ips_short_code WHERE title LIKE %s ORDER BY {$field} {$sort_order} LIMIT %d, %d", $search_like, $offset, $limit ) );
}

$xyz_ips_add_url = admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-add');
?>

<div class="xyz_ips_manage_header">
	<div class="xyz_ips_manage_heading">
		<h2>PHP Code Snippets</h2>
		<p>Create, place, and manage the PHP snippets on your site.</p>
	</div>
	<button type="button" class="xyz_ips_btn xyz_ips_btn_primary" onclick='document.location.href="<?php echo esc_url($xyz_ips_add_url);?>"'>
		<svg class="xyz_ips_btn_icon" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false"><path d="M7 1.25v11.5M1.25 7h11.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
		Add New PHP Code Snippet
	</button>
</div>

<?php if (( $xyz_ips_sync_needed != 0 ) && ( $xyz_ips_show_usage == 1 )) { ?>
<div id="ips-sync-notice" class="xyz_ips_sync">
	<div class="xyz_ips_sync_copy">
		<strong>Usage Tracking Sync Required</strong>
		<p>Your site needs a one-time synchronization to build snippet usage records. This helps in displaying accurate usage statistics.</p>
	</div>
	<div class="xyz_ips_sync_actions">
		<button type="button" id="xyz-start-sync" class="xyz_ips_btn xyz_ips_btn_primary" data-offset="<?php echo esc_attr($xyz_ips_sync_needed); ?>"  data-security="<?php echo esc_attr(wp_create_nonce('xyz_ips_sync_usage')); ?>" >
			<?php echo ( $xyz_ips_sync_needed > 1 ) ? 'Resume Sync' : 'Start Sync'; ?>
		</button>
		<span id="sync-progress"></span>
	</div>
</div>
<?php } ?>

<div class="xyz_ips_toolbar">
	<form method="post" id="xyz_ips_bulk_form" class="xyz_ips_bulk_form">
		<?php wp_nonce_field( 'bulk_actions_ips');?>
	</form>
	<div class="xyz_ips_bulk">
		<label for="ips_bulk_actions_snippet">With selected</label>
		<select name="ips_bulk_actions_snippet" id="ips_bulk_actions_snippet" form="xyz_ips_bulk_form">
			<option value="-1">Bulk Actions</option>
			<option value="0">Deactivate</option>
			<option value="1">Activate</option>
			<option value="2">Delete</option>
		</select>
		<button type="submit" name="apply_ips_bulk_actions" value="Apply" form="xyz_ips_bulk_form" class="xyz_ips_btn xyz_ips_btn_secondary">Apply</button>
	</div>

	<form name="manage_snippets" class="xyz_ips_filter_form" action="" method="post">
		<?php wp_nonce_field('snipp-manage_');?>
		<div class="xyz_ips_field">
			<label for="insertionMethod">Snippet Placement</label>
			<select name="insertionMethod" id="insertionMethod">
				<option value="0" <?php if($insertionMethod==0) { echo "selected"; } ?>>All</option>
				<option value="1" <?php if($insertionMethod==1) { echo "selected"; } ?>>Automatic</option>
				<option value="2" <?php if($insertionMethod==2) { echo "selected"; } ?>>Short Code</option>
				<option value="3" <?php if($insertionMethod==3) { echo "selected"; } ?>>Execute On Demand</option>
			</select>
		</div>
		<div class="xyz_ips_field xyz_ips_field_search">
			<label for="xyz_ips_snippet_name">Search</label>
			<input type="text" id="xyz_ips_snippet_name" name="snippet_name" value="<?php if(isset($search_name)){ echo esc_attr($search_name);}?>" placeholder="Search by tracking name">
		</div>
		<button type="submit" name="search" value="Go" class="xyz_ips_btn xyz_ips_btn_secondary">Go</button>
	</form>
</div>

<div class="xyz_ips_table_scroll">
<table class="xyz_ips_table">
	<thead>
		<tr>
			<th scope="col" class="xyz_ips_col_check"><input type="checkbox" id="chkAllSnippets" /></th>
			<th scope="col" class="xyz_ips_col_name">Tracking Name</th>
			<th scope="col" class="xyz_ips_col_placement">Snippet Placement</th>
			<th scope="col" class="xyz_ips_col_details">Placement Details</th>
			<th scope="col" class="xyz_ips_col_status">Status</th>
			<th scope="col" class="xyz_ips_col_actions">Action</th>
		</tr>
	</thead>
	<tbody>
		<?php
		if( !empty($entries) )//if( count($entries)>0 )
		 {
			$count=1;
			$class = '';
			foreach( $entries as $entry ) {
				$class = ( $count % 2 == 0 ) ? ' class="alternate"' : '';
				$snippetId=intval($entry->id);
				?>
		<tr>
		<td class="xyz_ips_col_check">
		<input type="checkbox" class="chk" value="<?php echo esc_attr( $snippetId ); ?>" name="xyz_ips_snippet_ids[]" id="xyz_ips_snippet_ids_<?php echo esc_attr( $snippetId ); ?>" form="xyz_ips_bulk_form" />
		</td>
			<td class="xyz_ips_name" title="<?php echo esc_attr($entry->description); ?>"><?php
			echo esc_html($entry->title);
			?></td>
			<td class="xyz_ips_col_placement">
			<?php
			$placement_text = '';
			if($entry->status == 2){
				$placement_text ='<span class="xyz_ips_muted">NA</span>';
			 } else{
/* AUTOMATIC PLACEMENT */
if ($entry->insertionMethod == 1) {
	$placement_text =
		'<span class="xyz_ips_placement_inline"><span class="ips-badge ips-badge-auto">Automatic</span></span>';
}
/* SHORTCODE PLACEMENT */
elseif ($entry->insertionMethod == 2) {


	$placement_text =
		'<span class="xyz_ips_placement_inline">' .
		'<span class="ips-badge ips-badge-shortcode">Shortcode</span>' .
		'<span onclick="xyz_ips_copy_shortcode(' . (int) $entry->id . ')" ' .
		'class="xyz_ips_copy_shortcode" id="xyz_ips_shortcode_' . (int) $entry->id . '">' .
		'[xyz-ips snippet="' . esc_html($entry->title) . '"]</span>' .
		'<span class="xyz_ips_inline_icon" onclick="xyz_ips_copy_shortcode(' . (int) $entry->id . ')" title="Click to copy">' .
		'<img class="xyz_ips_img xyz_ips_img_table" title="Click to copy" ' .
		'src="' . esc_url(plugins_url('insert-php-code-snippet/images/copy-document.png')) . '">' .
		'</span></span>';
}
elseif ($entry->insertionMethod == 3) {
	$placement_text ='<span class="xyz_ips_placement_inline"><span class="ips-badge ips-badge-ondemand">Execute on demand</span><span class="xyz_ips_inline_icon" onclick="xyz_ips_execute_shortcode('.(int)$entry->id.')" title="Click to execute"><img class="xyz_ips_img xyz_ips_img_table" title="Click to execute" src="'.esc_url(plugins_url('insert-php-code-snippet/images/play-button.png')).'"></span></span>';
}
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Placement markup is assembled from hardcoded HTML and values escaped with esc_html/esc_url/intval.
echo $placement_text;
}?>
</td>
		<td class="xyz_ips_details xyz_ips_col_details">
		<?php
		if ($entry->status == 2) {
			echo '—';
		} elseif ($entry->insertionMethod == 1) {
			if (!empty($entry->insertionLocation)) {
				echo esc_html(
					xyz_ips_get_insertion_location_label($entry->insertionLocation)
				);
			} else {
				echo '—';
			}
		} elseif ($entry->insertionMethod == 2) {
			$post_count=0;
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
			$post_count = $wpdb->get_var($wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->prefix}xyz_ips_usage WHERE snippet_id = %d", 
				$entry->id
			));
			if ($post_count > 0 && (get_option('xyz_ips_show_snippet_usage')==1)) {
			  echo 'Used in ' . absint( $count ) . ' posts/pages';
			}else {
			  if(get_option('xyz_ips_show_snippet_usage')!=1)
			  echo '<span title="Usage details are hidden. Enable &quot;Show Snippet Usage Details&quot; in settings." style="cursor: help;">Hidden</span>';      else
				echo 'Not used';
			}
		}
		elseif ($entry->insertionMethod == 3) {
			echo 'Manually triggered';
		}
		?>
</td>
			<td class="xyz_ips_col_status">
				<?php
					if($entry->status == 2){
						echo '<span class="xyz_ips_status xyz_ips_status_inactive">Inactive</span>';
					}elseif ($entry->status == 1){
						echo '<span class="xyz_ips_status xyz_ips_status_active">Active</span>';
					}

				?>
			</td>
			<td class="xyz_ips_col_actions">
			<div class="xyz_ips_actions">
			<?php
					if($entry->status == 2){
						$stat1 = admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-status&snippetId='.$snippetId.'&status=1&pageno='.$pagenum);
			?>
			<a class="xyz_ips_action xyz_ips_action_activate" href='<?php echo esc_url( wp_nonce_url($stat1,'ips-pstat_'.$snippetId) ); ?>' title="Activate" aria-label="Activate">
				<i class="fa fa-play" aria-hidden="true"></i>
			</a>
				<?php
					}elseif ($entry->status == 1){
						$stat2 = admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-status&snippetId='.$snippetId.'&status=2&pageno='.$pagenum);
					?>
			<a class="xyz_ips_action xyz_ips_action_deactivate" href='<?php echo esc_url( wp_nonce_url($stat2,'ips-pstat_'.$snippetId) ); ?>' title="Deactivate" aria-label="Deactivate">
				<i class="fa fa-pause" aria-hidden="true"></i>
			</a>
					<?php
					}

				?>

			<a class="xyz_ips_action xyz_ips_action_edit" href='<?php echo esc_url( admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-edit&snippetId='.$snippetId.'&pageno='.$pagenum) ); ?>' title="Edit Snippet" aria-label="Edit Snippet">
				<i class="fa fa-pencil" aria-hidden="true"></i>
			</a>

			<?php $delurl = admin_url('admin.php?page=insert-php-code-snippet-manage&action=snippet-delete&snippetId='.$snippetId.'&pageno='.$pagenum);?>
			<a class="xyz_ips_action xyz_ips_action_danger" href='<?php echo esc_url( wp_nonce_url($delurl,'ips-pdel_'.$snippetId) ); ?>' title="Delete Snippet" aria-label="Delete Snippet" onclick="javascript: return confirm('Please click \'OK\' to confirm ');">
				<i class="fa fa-trash" aria-hidden="true"></i>
			</a>

			<?php
			$page_url =xyz_ips_get_link_by_slug('xyz-ics-preview-page');
			$page_url =add_query_arg( 'preview', 'true', $page_url );
			$page_url =add_query_arg( 'snippetId', $snippetId, $page_url );
			$prewurl =esc_url($page_url);
			if($entry->insertionMethod ==2) {?>
			<a class="xyz_ips_action xyz_ips_action_preview" href='<?php echo esc_url( $prewurl ); ?>' target="_blank" title="Preview" aria-label="Preview">
				<i class="fa fa-eye" aria-hidden="true"></i>
			</a>
			<?php }?>
			</div>
			</td>
		</tr>
		<?php
		$count++;
			}
		} else { ?>
		<tr class="xyz_ips_empty_row">
			<td colspan="6">
				<div class="xyz_ips_empty">
					<strong>PHP Code Snippets not found</strong>
					<span>Add a snippet to start placing PHP on your site.</span>
				</div>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>

<div class="xyz_ips_list_footer">
	<button type="button" class="xyz_ips_btn xyz_ips_btn_primary" onclick='document.location.href="<?php echo esc_url($xyz_ips_add_url);?>"'>
		<svg class="xyz_ips_btn_icon" width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false"><path d="M7 1.25v11.5M1.25 7h11.5" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
		Add New PHP Code Snippet
	</button>
	<?php
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
	$total = $wpdb->get_var( "SELECT COUNT(`id`) FROM ".$wpdb->prefix."xyz_ips_short_code" );
	$num_of_pages = ceil( $total / $limit );

	$page_links = paginate_links( array(
			'base' => add_query_arg( 'pagenum','%#%'),
			'format' => '',
			'prev_text' =>  '&laquo;',
			'next_text' =>  '&raquo;',
			'total' => $num_of_pages,
			'current' => $pagenum
	) );

	if ( $page_links ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- paginate_links() output is generated by WordPress core from internally-validated values ($pagenum/$num_of_pages are int, 'base' is built from the current admin URL); wp_kses_post() would strip aria-current (added to KSES's global attributes only in WP 6.3) on the plugin's declared minimum of WP 5.0.
		echo '<div class="xyz_ips_pagination">' . $page_links . '</div>';
	}
	?>
</div>

</div>
<script type="text/javascript">
jQuery(document).ready(function(){
	jQuery("#chkAllSnippets").click(function(){
	jQuery(".chk").prop(
		"checked",
		jQuery("#chkAllSnippets").prop("checked")
	);
    });
// Handle the Sync Button click.
    jQuery(document).on('click', '#xyz-start-sync', function(e) {
    e.preventDefault();
    let btn = jQuery(this);
    let progress = jQuery('#sync-progress');
    btn.prop('disabled', true).text('Syncing...');

	let initialOffset = parseInt(btn.data('offset'), 10) || 0;
	let security = btn.data('security');
    function runSyncBatch(offset) {
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'xyz_ips_sync_usage',
				offset: offset,
				security: security
            },
            success: function(response) {
				if (response.success &&
					response.data.status === 'processing') {
					progress.text(
						'Processed ' + response.data.new_offset + ' posts...'
					);
                    btn.data('offset', response.data.new_offset);
                    runSyncBatch(response.data.new_offset);

				} else if (response.success &&
						   response.data.status === 'complete') {
					progress.text('Sync Complete!');
					btn.prop('disabled', false)
					   .text('Sync Usage Now');
					btn.data('offset', 0);
                    location.reload(); 
				} else {
					progress.text('Sync failed. Please try again.');
					btn.prop('disabled', false)
					   .text('Sync Usage Now');
                }
            },
			error: function(xhr) {
				let message = 'Sync failed. Please try again.';
				if (xhr.status === 403) {
					message = 'Permission denied or security verification failed. Please refresh the page and try again.';
				}
				progress.text(message);
				btn.prop('disabled', false)
				   .text('Sync Usage Now');
            }
        });
    }
    runSyncBatch(initialOffset);
});
});
const xyz_ips_copy_shortcode = (id) => {

    var span = document.getElementById("xyz_ips_shortcode_" + id);
    var tempTextarea = document.createElement("textarea");
    tempTextarea.value = span.textContent;
    document.body.appendChild(tempTextarea);
    tempTextarea.select();
    tempTextarea.setSelectionRange(0, 99999); // For mobile devices
    document.execCommand("copy");
    document.body.removeChild(tempTextarea);


  (typeof xyz_ips_notice === 'function')? xyz_ips_notice('Short code copied successfully',1):null;

};


const xyz_ips_notice = (msg = '', flag = 0) => {


const noticeElement = jQuery('#xyz_ips_system_notice_area');
if (noticeElement.length > 0) 
{

  jQuery('#system_notice_area_common_msg').text(msg);
  if (flag === 0) {
  if(noticeElement.hasClass('xyz_ips_system_notice_area_style1'))
  noticeElement.removeClass('xyz_ips_system_notice_area_style1')
  if(! noticeElement.hasClass('xyz_ips_system_notice_area_style0'))
  noticeElement.addClass('xyz_ips_system_notice_area_style0');

  } else {
  if(noticeElement.hasClass('xyz_ips_system_notice_area_style0'))
  noticeElement.removeClass('xyz_ips_system_notice_area_style0')
  if(! noticeElement.hasClass('xyz_ips_system_notice_area_style1'))
  noticeElement.addClass('xyz_ips_system_notice_area_style1');

  }
  noticeElement.animate({
    opacity: 'show',
    height: 'show'
  }, 500);

}
else{



  let noticeElementString = 
  `<div class="xyz_ips_system_notice_area_style${flag}" id="xyz_ips_system_notice_area">
    <span id="system_notice_area_common_msg">${msg}.&nbsp;&nbsp;&nbsp;</span>
    <span id="xyz_ips_system_notice_area_dismiss">Dismiss</span>
  </div>`;

  let noticeElement = jQuery(noticeElementString);
  jQuery('body').append(noticeElement);
  noticeElement.animate({
    opacity: 'show',
    height: 'show'
  }, 500); 





}

};

function xyz_ips_execute_shortcode(id) {


var nonce= '<?php echo esc_js( wp_create_nonce('xyz_ips_execute_shortcode') );?>';
jQuery.ajax({
    url: ajaxurl, 
    type: 'POST',
    dataType: 'json',
    data: {
        action: 'xyz_ips_execute_shortcode', 
        _wpnonce: nonce,
        id: id
    },
    success: function(response) {
        if (response.status === 1) {
          xyz_ips_notice(response.message,1);

        } else {
          xyz_ips_notice(response.message,0);
        }
    },
    error: function(xhr, status, error) {
      xyz_ips_notice('An error occurred: ' + error, 0);
    }
});
}
</script>
