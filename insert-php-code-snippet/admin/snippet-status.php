<?php
if ( ! defined( 'ABSPATH' ) )
    exit;

global $wpdb;
if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( esc_html__( 'You are not allowed to perform this action.', 'insert-php-code-snippet' ) );
}
$xyz_ips_snippetId = isset( $_GET['snippetId'] ) ? absint( wp_unslash( $_GET['snippetId'] ) ) : 0;
$xyz_ips_snippetStatus = isset( $_GET['status'] ) ? absint( wp_unslash( $_GET['status'] ) ) : 0;
$xyz_ips_pageno = isset( $_GET['pageno'] ) ? absint( wp_unslash( $_GET['pageno'] ) ) : 1;

if (! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'ips-pstat_'.$xyz_ips_snippetId )) {
    wp_nonce_ays( 'ips-pstat_'.$xyz_ips_snippetId );
    exit;
} 
else{
    if($xyz_ips_snippetId=="" || !is_numeric($xyz_ips_snippetId)){
        wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage'));
        exit();
    }

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
    $snippetCount = $wpdb->query($wpdb->prepare( 'SELECT * FROM '.$wpdb->prefix.'xyz_ips_short_code WHERE id=%d LIMIT 0,1' ,$xyz_ips_snippetId)) ;
    
    if($snippetCount==0){
        wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=2'));
        exit();
    }
    else{
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom snippet table has no equivalent WordPress API.
        $wpdb->update($wpdb->prefix.'xyz_ips_short_code', array('status'=>$xyz_ips_snippetStatus), array('id'=>$xyz_ips_snippetId));
        wp_safe_redirect(admin_url('admin.php?page=insert-php-code-snippet-manage&xyz_ips_msg=4&pagenum='.$xyz_ips_pageno));
        exit();
    }
}
?>