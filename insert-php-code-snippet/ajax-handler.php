<?php
if ( ! defined( 'ABSPATH' ) )
    exit;


add_action("wp_ajax_xyz_ips_execute_shortcode","xyz_ips_execute_shortcode");
function xyz_ips_execute_shortcode() {
    global $wpdb;

    // Only administrators can execute stored PHP snippets.
    if ( ! current_user_can('manage_options') ) {
        wp_send_json([
        'status' => 0,
            'message' => 'You are not allowed to perform this action.',
            'data' => []
        ], 403);
    }
    // Verify request nonce.
    check_ajax_referer('xyz_ips_execute_shortcode', '_wpnonce');
    // Validate snippet ID.
    $id = isset($_POST['id']) ? absint(wp_unslash($_POST['id'])) : 0;
    if ( ! $id ) {
        wp_send_json([
            'status' => 0,
            'message' => 'Invalid snippet ID.',
            'data' => []
        ]);
    }
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
    $shortcodeDetails = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}xyz_ips_short_code
             WHERE id = %d AND insertionMethod = %d AND status = %d",
            $id,
            3,
            1
        )
    );
    if ( empty($shortcodeDetails) ) {
        wp_send_json([
            'status' => 0,
            'message' => 'Invalid snippet ID.',
            'data' => []
        ]);
    }

    try {



				$shortcode =$shortcodeDetails[0];

        $content_to_eval = xyz_ips_prepare_content_to_eval(
            $shortcode->content
        );
				
        // phpcs:ignore Squiz.PHP.Eval.Discouraged -- Intentional PHP snippet execution is the core functionality of this plugin.
					eval($content_to_eval);
        wp_send_json([
            'status' => 1,
            'message' => 'You have successfully executed the code in background',
            'data' => []
        ]);
						} catch (Throwable $e) { 
							
        wp_send_json([
            'status' => 0,
            'message' => 'An error occurred while executing the snippet.',
            'data' => []
        ]);



			}
			}
		

add_action('wp_ajax_ips_backlink', 'xyz_ips_ajax_backlink');

	
function xyz_ips_ajax_backlink() {

    // Verify nonce.
	check_ajax_referer('xyz-ips-blink','security');
    // Only administrators with the required capability.
    if ( ! current_user_can('manage_options') ) {
        wp_die('Unauthorized', '', ['response' => 403]);
    }
    $enable = isset($_POST['enable'])
        ? intval(wp_unslash($_POST['enable']))
        : 0;
    if ($enable === 1) {
                update_option('xyz_credit_link','ips');
        echo '1';

    } elseif ($enable === -1) {
                update_option('xyz_ips_credit_dismiss','dis');
        echo '-1';
    } else {
        wp_die('Invalid request', '', ['response' => 400]);
            }
    wp_die();
        }
add_action('wp_ajax_xyz_ips_sync_usage', function() {
    // Only administrators with the required capability can run usage synchronization.
    if ( ! current_user_can('manage_options') ) {
        wp_send_json_error(
            ['message' => __('You are not allowed to perform this action.', 'insert-php-code-snippet')],
            403
        );
}

    // Verify the AJAX nonce to prevent CSRF requests.
    check_ajax_referer('xyz_ips_sync_usage', 'security');
    global $wpdb;
    $offset = isset($_POST['offset']) ? absint(wp_unslash($_POST['offset'])) : 0;
    $batch_size = 100;
    $table_name = $wpdb->prefix . 'xyz_ips_usage';
    // Get published posts starting from the supplied offset.
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Batched post scan is required to rebuild custom usage records; caching would skip remaining posts.
    $posts = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT ID, post_content, post_type
             FROM {$wpdb->posts}
         WHERE post_status = 'publish' 
         ORDER BY ID ASC 
         LIMIT %d, %d", 
            $offset,
            $batch_size
        )
    );
    if (empty($posts)) {
        // Synchronization completed.
        update_option('xyz_ips_sync_needed', 0);
        wp_send_json_success([
            'status' => 'complete'
        ]);
    }
    foreach ($posts as $post) {
        xyz_ips_update_usage_for_post(
            $post->ID,
            $post->post_content,
            $post->post_type
        );
    }
    $new_offset = $offset + count($posts);

    update_option('xyz_ips_sync_needed', $new_offset);
    wp_send_json_success([
        'status' => 'processing',
        'new_offset' => $new_offset
    ]);
});
?>
