<?php
/**
*	Admin Parent Class
*/
class WBG_Admin 
{	
	private $wbg_version;
	private $wbg_assets_prefix;

	function __construct( $version ){
		$this->wbg_version = $version;
		$this->wbg_assets_prefix = substr(WBG_PRFX, 0, -1) . '-';
	}
	
	/**
	*	Loading admin panel assets
	*/
	function wbg_enqueue_assets(){
		if (isset($_GET['page']) && $_GET['page'] == 'wbg-admin-panel'){
			wp_enqueue_style(
								$this->wbg_assets_prefix . 'admin-style',
								WBG_ASSETS . 'css/' . $this->wbg_assets_prefix . 'admin-style.css',
								array(),
								$this->wbg_version,
								FALSE
							);

			if ( !wp_script_is( 'jquery' ) ) {
				wp_enqueue_script('jquery');
			}
			wp_enqueue_script(
								$this->wbg_assets_prefix . 'admin-script',
								WBG_ASSETS . 'js/' . $this->wbg_assets_prefix . 'admin-script.js',
								array('jquery'),
								$this->wbg_version,
								TRUE
							);
		}
	}

	function wbg_custom_post_type(){
		$labels = array(
			'name'                => __( 'Books' ),
			'singular_name'       => __( 'Book'),
			'menu_name'           => __( 'WBG Books'),
			'parent_item_colon'   => __( 'Parent Book'),
			'all_items'           => __( 'All Books'),
			'view_item'           => __( 'View Book'),
			'add_new_item'        => __( 'Add New Book'),
			'add_new'             => __( 'Add New'),
			'edit_item'           => __( 'Edit Book'),
			'update_item'         => __( 'Update Book'),
			'search_items'        => __( 'Search Book'),
			'not_found'           => __( 'Not Found'),
			'not_found_in_trash'  => __( 'Not found in Trash')
		);
		$args = array(
			'label'               => __( 'books'),
			'description'         => __( 'Description For Books'),
			'labels'              => $labels,
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
			'public'              => true,
			'hierarchical'        => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'has_archive'         => true,
			'can_export'          => true,
			'exclude_from_search' => false,
		  	'yarpp_support'       => true,
			'taxonomies' 	      => array('post_tag'),
			'publicly_queryable'  => true,
			'capability_type'     => 'page',
			'menu_icon'           => 'dashicons-book'
		);
		register_post_type( 'books', $args );
	}

	function wbg_taxonomy_for_books(){
		$labels = array(
							'name' => _x( 'Book Categories', 'taxonomy general name' ),
							'singular_name' => _x( 'Book Category', 'taxonomy singular name' ),
							'search_items' =>  __( 'Search Book Categories' ),
							'all_items' => __( 'All Book Categories' ),
							'parent_item' => __( 'Parent Book Category' ),
							'parent_item_colon' => __( 'Parent Book Category:' ),
							'edit_item' => __( 'Edit Book Category' ), 
							'update_item' => __( 'Update Book Category' ),
							'add_new_item' => __( 'Add New Book Category' ),
							'new_item_name' => __( 'New Book Category Name' ),
							'menu_name' => __( 'Book Categories' ),
						); 	
		 
		  register_taxonomy('book_category', array('books'), array(
																		'hierarchical' => true,
																		'labels' => $labels,
																		'show_ui' => true,
																		'show_admin_column' => true,
																		'query_var' => true,
																		'rewrite' => array( 'slug' => 'book-category' ),
																	));
	}

	function wbg_book_details_metaboxes(){
		add_meta_box(
			'wbg_book_details_link',
			'Book Details',
			array( $this, WBG_PRFX . 'book_details_content' ),
			'books',
			'normal',
			'high'
		);
	}

	function wbg_book_details_content(){
		global $post;
		// Nonce field to validate form request came from current site
		wp_nonce_field( basename( __FILE__ ), 'event_fields' );
		$wbg_author 		= get_post_meta( $post->ID, 'wbg_author', true );
		$wbg_download_link 	= get_post_meta( $post->ID, 'wbg_download_link', true );
		$wbg_publisher 		= get_post_meta( $post->ID, 'wbg_publisher', true );
		?>
		<table class="form-table">
			<tr class="saf_subject_line">
               	<th scope="row">
                    <label for="wbg_author"><?php esc_html_e('Author:', WBG_TXT_DOMAIN); ?></label>
               	</th>
               	<td>
			   		<input type="text" name="wbg_author" value="<?php echo esc_attr( $wbg_author ); ?>" class="regular-text">
               	</td>
          	</tr>  
			<tr class="saf_subject_line">
               	<th scope="row">
                    <label for="wbg_download_link"><?php esc_html_e('Download Link:', WBG_TXT_DOMAIN); ?></label>
               	</th>
               	<td>
			   		<input type="text" name="wbg_download_link" value="<?php echo esc_attr( $wbg_download_link ); ?>" class="widefat">
               	</td>
			</tr>
			<tr class="saf_subject_line">
               	<th scope="row">
                    <label for="wbg_publisher"><?php esc_html_e('Publisher:', WBG_TXT_DOMAIN); ?></label>
               	</th>
               	<td>
			   		<input type="text" name="wbg_publisher" value="<?php echo esc_attr( $wbg_publisher ); ?>" class="regular-text">
               	</td>
          	</tr>
		</table>
		<?php
	}

	/**
	* Save the metabox data
	*/
	function wbg_save_book_meta( $post_id ){
		global $post;

		if ( !current_user_can( 'edit_post', $post_id ) ) {
			return $post_id;
		}

		if ( !isset( $_POST['wbg_author'] ) || !wp_verify_nonce( $_POST['event_fields'], basename(__FILE__) ) ) {
			return $post_id;
		}

		$events_meta['wbg_author'] = (!empty($_POST['wbg_author']) && (sanitize_text_field($_POST['wbg_author'])!='')) ? sanitize_text_field($_POST['wbg_author']) : '';
		$events_meta['wbg_download_link'] = (!empty($_POST['wbg_download_link']) && (sanitize_text_field($_POST['wbg_download_link'])!='')) ? sanitize_text_field($_POST['wbg_download_link']) : '';
		$events_meta['wbg_publisher'] = (!empty($_POST['wbg_publisher']) && (sanitize_text_field($_POST['wbg_publisher'])!='')) ? sanitize_text_field($_POST['wbg_publisher']) : '';

		foreach ( $events_meta as $key => $value ) :
			if ( 'revision' === $post->post_type ) {
				return;
			}
			if ( get_post_meta( $post_id, $key, false ) ) {
				update_post_meta( $post_id, $key, $value );
			} else {
				add_post_meta( $post_id, $key, $value);
			}
			if ( !$value ) {
				delete_post_meta( $post_id, $key );
			}
		endforeach;
	}
}
?>