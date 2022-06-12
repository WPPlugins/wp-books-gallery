<?php

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
/**
* Widget Master Class
*/
class Wbg_Widget extends WP_Widget
{
    //use Cab_Core, Hmcab_Personal_Settings, Hmcab_Social_Settings, Hmcab_Template_Settings, Hmcab_Styles_Post_Settings;
    function __construct()
    {
        parent::__construct( 'wbg-widget', __( 'Books Gallery', WBG_TXT_DOMAIN ), array(
            'description' => __( 'Books Gallery Widget', WBG_TXT_DOMAIN ),
        ) );
    }
    
    /**
     * Front-end display of widget.
     *
     * @see WP_Widget::widget()
     *
     * @param array $args Widget arguments.
     * @param array $instance Saved values from database.
     */
    function widget( $args, $instance )
    {
        echo  $args['before_widget'] ;
        if ( !empty($instance['title']) ) {
            echo  $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'] ;
        }
        _e( 'Upgrade to professional', WBG_TXT_DOMAIN );
        //==========================
        echo  $args['after_widget'] ;
    }
    
    /**
     * Widget Form
     *
     * @see WP_Widget::form()
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance )
    {
        
        if ( isset( $instance['title'] ) ) {
            $title = $instance['title'];
        } else {
            $title = __( 'Books Gallery', WBG_TXT_DOMAIN );
        }
        
        ?>
		<p>
			<label for="<?php 
        echo  $this->get_field_id( 'title' ) ;
        ?>"><?php 
        _e( 'Title', WBG_TXT_DOMAIN );
        ?>:</label>
			<input class="widefat" id="<?php 
        echo  $this->get_field_id( 'title' ) ;
        ?>" name="<?php 
        echo  $this->get_field_name( 'title' ) ;
        ?>" type="text" value="<?php 
        esc_attr_e( $title );
        ?>">
		</p>
		<?php 
    }
    
    /*
     * Update Widget Value
     *
     * @see WP_Widget::update()
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update( $new_instance, $old_instance )
    {
        $instance = array();
        $instance['title'] = ( !empty($new_instance['title']) ? strip_tags( $new_instance['title'] ) : __( 'Books Gallery', WBG_TXT_DOMAIN ) );
        return $instance;
    }

}