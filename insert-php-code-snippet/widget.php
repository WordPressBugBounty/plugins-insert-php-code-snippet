<?php
if ( ! defined( 'ABSPATH' ) )
    exit;
/**
* XYZScripts Insert PHP Snippet Widget Class
*/
////*****************************Sidebar Widget**********************************////
class Xyz_Insert_Php_Widget extends WP_Widget {
    /** constructor -- name this the same as the class above */
    function __construct() {
        parent::__construct(false, $name = 'Insert PHP Snippet');
    }
    /** @see WP_Widget::widget -- do not rename this */
    function widget($args, $instance){
        extract( $args );
        global $wpdb;
        $title    = apply_filters('widget_title', $instance['title']);
        $xyz_ips_id = isset( $instance['message'] ) ? absint( $instance['message'] ) : 0;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; caching could serve stale snippet code.
        $entries = $wpdb->get_results($wpdb->prepare( "SELECT content, title FROM ".$wpdb->prefix."xyz_ips_short_code  WHERE id=%d AND status=%d",$xyz_ips_id, 1 ));
        $entry = ! empty( $entries ) ? $entries[0] : null;
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme-provided widget wrappers must be printed as registered.
        echo $before_widget;
        if ( $title )
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme-provided title wrappers must be printed as registered; the title itself is escaped.
            echo $before_title . esc_html( $title ) . $after_title;
        if ( ! $entry ) {
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme-provided widget wrappers must be printed as registered.
            echo $after_widget;
            return;
        }
        $snippet_name    = $entry->title;
        $content_to_eval=$entry->content;
        /***** to handle old codes : start *****/
        if(get_option('xyz_ips_auto_insert')==1){
            $xyz_ips_content_start='<?php';
            $new_line="\r\n";
            $xyz_ips_content_end='?>';
            if (stripos($content_to_eval, '<?php') !== false)
                $tag_start_position=stripos($content_to_eval,'<?php');
            else
                $tag_start_position="-1";
            if (stripos($content_to_eval, '?>') !== false)
                $tag_end_position=stripos($content_to_eval,'?>');
            else
                $tag_end_position="-1";
            if(stripos($content_to_eval, '<?php') === false && stripos($content_to_eval, '?>') === false)
            {
                $content_to_eval=$xyz_ips_content_start.$new_line.$content_to_eval;
            }
            else if(stripos($content_to_eval, '<?php') !== false)
            {
                if($tag_start_position>=0 && $tag_end_position>=0 && $tag_start_position>$tag_end_position)
                {
                    $content_to_eval=$xyz_ips_content_start.$new_line.$content_to_eval;
                }
            }
            else if(stripos($content_to_eval, '<?php') === false)
            {
                if (stripos($content_to_eval, '?>') !== false)
                {
                    $content_to_eval=$xyz_ips_content_start.$new_line.$content_to_eval;
                }
            }
            $content_to_eval='?>'.$content_to_eval;
        }
        /***** to handle old codes : end *****/
        else{
            if(substr(trim($content_to_eval), 0,5)=='<?php')
                $content_to_eval='?>'.$content_to_eval;
        }
        $exception_occur=0;
        $exception_msg="";
        //////// code for error handling in exception mail////////
          try {
        // phpcs:ignore Squiz.PHP.Eval.Discouraged -- Intentional PHP snippet execution is the core functionality of this plugin.
        eval($content_to_eval);
          } catch (Throwable $e) { // For PHP 7 and later
              $exception_occur = 1;
              $exception_msg = $e->getMessage();
          }
          catch (Exception $e) { // For PHP 5
            $exception_occur = 1;
            $exception_msg = $e->getMessage();
        }
        ///////////////////////////////////////////////////////////
        if($exception_occur==1) {
        //	global $post;
         // $post_slug = $post->post_name;
        //	if($post_slug!="xyz-ics-preview-page" && !is_customize_preview())
          {
            $status=1;
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Custom snippet table has no equivalent WordPress API.
            $wpdb->update($wpdb->prefix.'xyz_ips_short_code', array('exception_status'=>$status), array('title'=>$snippet_name));
            if(get_option('xyz_ips_exception_email')!="0" && get_option('xyz_ips_exception_email')!="" && get_option('xyz_ips_auto_exception')==1)
            {
              $email=get_option('xyz_ips_exception_email');
              $headers= "Content-type: text/html";
              $subject="Exception Report";
              $message="Hi,<br>An exception occurred while running one of the snippet in the widget.The snippet name is ".$snippet_name;
              $message.=".<br>Exception details are given below : <br>";
              $message.=$exception_msg;
              wp_mail($email, $subject, $message,$headers);
            }
          }
        }
        //eval($content_to_eval);
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme-provided widget wrappers must be printed as registered.
        echo $after_widget;
    }
    /** @see WP_Widget::update -- do not rename this */
    function update($new_instance, $old_instance) {
        $instance = $old_instance;
        $instance['title'] = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['message'] = isset( $new_instance['message'] ) ? absint( $new_instance['message'] ) : 0;
        return $instance;
    }
    /** @see WP_Widget::form -- do not rename this */
    function form($instance) {
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query is required for this custom table operation; WordPress APIs do not provide an equivalent operation.
        $entries = $wpdb->get_results($wpdb->prepare( "SELECT * FROM ".$wpdb->prefix."xyz_ips_short_code WHERE status=%d  ORDER BY id DESC",1 ));
        if(isset($instance['title'])){
            $title  = esc_attr($instance['title']);
        }else{
            $title = '';
        }
        if(isset($instance['message'])){
            $message  = esc_attr($instance['message']);
        }else{
            $message = '';
        }
?>
<p>
    <label for="<?php echo esc_attr( $this->get_field_id('title') ); ?>"><?php esc_html_e( 'Title:', 'insert-php-code-snippet' ); ?></label>
    <input class="widefat" id="<?php echo esc_attr( $this->get_field_id('title') ); ?>" name="<?php echo esc_attr( $this->get_field_name('title') ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
</p>
<p>
    <label for="<?php echo esc_attr( $this->get_field_id('message') ); ?>"><?php esc_html_e( 'Choose Snippet :', 'insert-php-code-snippet' ); ?></label>
    <select name="<?php echo esc_attr( $this->get_field_name('message') ); ?>">
        <?php
          if(!empty($entries))//if( count($entries)>0 )
          {
            $count=1;
            $class = '';
            foreach( $entries as $entry ) {
        ?>
        <option value="<?php echo esc_attr( $entry->id );?>" <?php if($message==$entry->id)echo "selected"; ?>><?php echo esc_html( $entry->title );?></option>
        <?php
            }
        }
        ?>
    </select>
</p>
<?php
    }
} // end class Xyz_Insert_Php_Widget

function xyz_ips_add_snippet_widget(){
       register_widget("Xyz_Insert_Php_Widget");
}
add_action('widgets_init','xyz_ips_add_snippet_widget');

?>
