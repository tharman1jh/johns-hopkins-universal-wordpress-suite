<?php
/**
 * Johns Hopkins Universal functions and definitions
 *
 * @package Johns Hopkins Medicine child
 */
require 'plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$myUpdateChecker = PucFactory::buildUpdateChecker(
	'https://github.com/JH-TIC/Johns-Hopkins-Medicine-child',
	__FILE__,
	'Johns-Hopkins-Medicine-child'
);

//Set the branch that contains the stable release.
$myUpdateChecker->setBranch('main');

//Optional: If you're using a private repository, specify the access token like this:
// $myUpdateChecker->setAuthentication(''); // Token removed for security
//function themeslug_filter_front_page_template( $template ) {
//    return is_home() ? '' : $template;
//}
//add_filter( 'frontpage_template', 'themeslug_filter_front_page_template' );
/* ========== ENSURE DEFAULT PAGES EXIST (parent theme handles creation; child adds resilience) ==========*/
function jhu_ensure_default_pages() {
	$pages = array(
		'Home'                 => array('template' => 'front-page.php',             'status' => 'publish'),
		'Contact'              => array('template' => 'page-contact.php',           'status' => 'publish'),
		'Site Profile'         => array('template' => 'page-site-profile.php',      'status' => 'private'),
		'Post Tiles Settings'  => array('template' => 'page-post-tiles-settings.php', 'status' => 'private'),
		'Display Settings'     => array('template' => 'page-display-settings.php',  'status' => 'private'),
	);

	$home_id = null;

	foreach ($pages as $title => $config) {
		$existing = get_page_by_title($title, OBJECT, 'page');

		if (isset($existing->ID)) {
			if ($title === 'Home') {
				$home_id = $existing->ID;
			}
			continue;
		}

		$page_id = wp_insert_post(array(
			'post_type'   => 'page',
			'post_title'  => $title,
			'post_status' => $config['status'],
			'post_author' => 1,
		));

		if (is_wp_error($page_id) || !$page_id) {
			continue;
		}

		if ($title === 'Home') {
			$home_id = $page_id;
		}

		if (!empty($config['template'])) {
			update_post_meta($page_id, '_wp_page_template', $config['template']);
		}
	}

	if ($home_id) {
		update_option('page_on_front', $home_id);
		update_option('show_on_front', 'page');
	}
}



add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );

function enqueue_parent_styles() {
   wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
}
function load_share_js()
{
	wp_register_script('customSharejs', get_stylesheet_directory_uri().'/assets/js/sharer.min.js', array('jquery'), 1, true);
	wp_enqueue_script('customSharejs');
	wp_register_script('navigation-js', get_stylesheet_directory_uri().'/assets/js/navigation.js', array('jquery'), 1, true);
	wp_enqueue_script('navigation-js');
}
add_action('wp_enqueue_scripts', 'load_share_js');

add_filter('script_loader_tag', function($tag, $handle) {
	$defer_scripts = array('navigation-js');
	if (in_array($handle, $defer_scripts)) {
		return str_replace(' src=', ' defer src=', $tag);
	}
	return $tag;
}, 10, 2);
add_action( 'wp_ajax_demo-pagination-load-posts', 'cvf_demo_pagination_load_posts' );

add_action( 'wp_ajax_nopriv_demo-pagination-load-posts', 'cvf_demo_pagination_load_posts' ); 
function cvf_demo_pagination_load_posts() {

    check_ajax_referer('cvf_pagination_nonce', 'security');

    global $wpdb;
    // Set default variables
    $msg = '';

    if(isset($_POST['page'])){
        // Sanitize the received page   
        $page = sanitize_text_field($_POST['page']);
        $cur_page = $page;
        $page -= 1;
        // Set the number of results to display
        $per_page = 10;
        $previous_btn = true;
        $next_btn = true;
        $first_btn = true;
        $last_btn = true;
        $start = $page * $per_page;

        // Set the table where we will be querying data
        $table_name = $wpdb->prefix . "posts";

        // Query the necessary posts
        $all_blog_posts = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM " . $table_name . " WHERE post_type = 'post' AND post_status = 'publish' ORDER BY post_date DESC LIMIT %d, %d", $start, $per_page ) );

        // At the same time, count the number of queried posts
        $count = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(ID) FROM " . $table_name . " WHERE post_type = 'post' AND post_status = 'publish'", array() ) );

        /**
         * Use WP_Query:
         *
        $all_blog_posts = new WP_Query(
            array(
                'post_type'         => 'post',
                'post_status '      => 'publish',
                'orderby'           => 'post_date',
                'order'             => 'DESC',
                'posts_per_page'    => $per_page,
                'offset'            => $start
            )
        );

        $count = new WP_Query(
            array(
                'post_type'         => 'post',
                'post_status '      => 'publish',
                'posts_per_page'    => -1
            )
        );*/
        

        // Loop into all the posts
        foreach($all_blog_posts as $key => $post): 
		$author_id = $post->post_author;
		$post_id = $post->ID;
		$cats = array();
		$post_categories = wp_get_post_categories( $post_id, array( 'fields' => 'names' ) );
		$homeURL = home_url();
		$permalinkURL = get_permalink();
		
            // Set the desired output into a variable
            $msg .= '
            <div class="blog-post-container">
			<script src="/wp-content/themes/Johns-Hopkins-Medicine-child/assets/js/sharer.min.js" type="application/javascript" language="javascript"></script>
				<div class="row">
					<div class="col post-thumbnail"><a href="' . get_permalink($post->ID) . '">' . get_the_post_thumbnail($post->ID) . '</a></div> 
						<div class="col post-content">
							<h2><a class="permalink" href="' . get_permalink($post->ID) . '">' . $post->post_title . '</a></h2>
							<div class="post-meta"><span><a href="'. get_author_posts_url($author_id) .'">'. get_the_author_meta( 'first_name', $author_id ) . ' ' . get_the_author_meta( 'last_name', $author_id ) .'</a></span> / <span>'. get_the_date('F j, Y', $post_id) .'</span> / <div class="categories-list">' . get_the_category_list($separator = '', $parents = '', $post->ID) . '</div>
							<a class="more" href="' . get_permalink($post->ID) . '"> More</a>
						</div>
						<div class="share-wrapper clickSlide">
						<button class="share-dropdown" aria-expanded="false" aria-controls="share-options-' . $post->ID . '" type="button">Share:</button>
						<div class="sharing-options" id="share-options-' . $post->ID . '">
							<h4>Share Blog Post</h4>
						<ul>
						<li class="share-link"><button class="copy-link" type="button" data-url="' . get_permalink($post->ID) . '">Copy Link</button></li>
						<li class="share-email"><a href="mailto:?subject=Check out this post from ' . get_bloginfo( 'name' ) . '&amp;body=Hi, I found this great article and wanted to share it with you! Article from ' . get_bloginfo( 'name' ) . ': ' . get_permalink($post->ID) . '" title="Share by Email">
						  Email
						</a></li>
						<li class="share-facebook">
							<button type="button" class="facebook" data-sharer="facebook"
								data-url="' . get_permalink($post->ID) . '">Facebook</button>
						</li>
						<li class="share-twitter"><button type="button" class="twitter" data-sharer="twitter"
								data-url="' . get_permalink($post->ID) . '">Twitter</button>
						</li>
						<li class="share-linkedin"><button type="button" class="linkedin" data-sharer="linkedin"
								data-url="' . get_permalink($post->ID) . '">LinkedIn</button></li>
						</ul>
						</div>
						</div>
						<div class="blog-excerpt">' . get_the_excerpt($post->ID) . '</div><a class="read-more-link" href="' . get_permalink($post->ID) . '">Read more</a>
					</div>
				</div>
			</div>';
		
		

        endforeach;

        // Optional, wrap the output into a container
        $msg = "<div class='cvf-universal-content'>" . $msg . "</div><br class = 'clear' />";

        // This is where the magic happens
        $no_of_paginations = ceil($count / $per_page);

        if ($cur_page >= 7) {
            $start_loop = $cur_page - 3;
            if ($no_of_paginations > $cur_page + 3)
                $end_loop = $cur_page + 3;
            else if ($cur_page <= $no_of_paginations && $cur_page > $no_of_paginations - 6) {
                $start_loop = $no_of_paginations - 6;
                $end_loop = $no_of_paginations;
            } else {
                $end_loop = $no_of_paginations;
            }
        } else {
            $start_loop = 1;
            if ($no_of_paginations > 7)
                $end_loop = 7;
            else
                $end_loop = $no_of_paginations;
        }

        // Pagination Buttons logic     
        $pag_container = "";
        $pag_container .= "
        <div class='cvf-universal-pagination'>
            <ul>";

        if ($first_btn && $cur_page > 1) {
            $pag_container .= "<li p='1' class='active' tabindex='0' role='button' aria-label='Go to first page'><i class='fas fa-angle-left'></i><i class='fas fa-angle-left'></i></li>";
        } else if ($first_btn) {
            $pag_container .= "<li p='1' class='inactive' tabindex='0' role='button' aria-label='Go to first page'><i class='fas fa-angle-left'></i><i class='fas fa-angle-left'></i></li>";
        }

        if ($previous_btn && $cur_page > 1) {
            $pre = $cur_page - 1;
            $pag_container .= "<li p='$pre' class='active' tabindex='0' role='button' aria-label='Go to page $pre'><i class='fas fa-angle-left'></i></li>";
        } else if ($previous_btn) {
            $pag_container .= "<li class='inactive' tabindex='0' role='button' aria-label='Previous page'><i class='fas fa-angle-left'></i></li>";
        }
        for ($i = $start_loop; $i <= $end_loop; $i++) {

            if ($cur_page == $i)
                $pag_container .= "<li p='$i' class = 'selected' tabindex='0' role='button' aria-current='page' aria-label='Page $i, current page'>{$i}</li>";
            else
                $pag_container .= "<li p='$i' class='active' tabindex='0' role='button' aria-label='Go to page $i'>{$i}</li>";
        }

        if ($next_btn && $cur_page < $no_of_paginations) {
            $nex = $cur_page + 1;
            $pag_container .= "<li p='$nex' class='active' tabindex='0' role='button' aria-label='Go to page $nex'><i class='fas fa-angle-right'></i></li>";
        } else if ($next_btn) {
            $pag_container .= "<li class='inactive' tabindex='0' role='button' aria-label='Next page'><i class='fas fa-angle-right'></i></li>";
        }

        if ($last_btn && $cur_page < $no_of_paginations) {
            $pag_container .= "<li p='$no_of_paginations' class='active' tabindex='0' role='button' aria-label='Go to last page'><i class='fas fa-angle-right'></i><i class='fas fa-angle-right'></i></li>";
        } else if ($last_btn) {
            $pag_container .= "<li p='$no_of_paginations' class='inactive' tabindex='0' role='button' aria-label='Go to last page'><i class='fas fa-angle-right'></i><i class='fas fa-angle-right'></i></li>";
        }

        $pag_container = $pag_container . "
            </ul>
        </div>";

        // We echo the final output
        echo 
        '<div class = "cvf-pagination-content">' . $msg . '</div>' . 
        '<div class = "cvf-pagination-nav">' . $pag_container . '</div><script type="text/javascript" language="javascript">
						jQuery(function($) {
							if($(".cvf-pagination-nav").find("li").length === 1){
								$(".cvf-pagination-nav").hide();
							}
							$(".cvf-universal-pagination li").on("click keydown", function(event){
								if (event.type === "keydown" && event.key !== "Enter" && event.key !== " ") return;
								if (event.key === " ") event.preventDefault();
							$("html, body").animate({ scrollTop: 600 }, "slow");
							})
						});
						jQuery(function($) {
				$.fn.reverse = [].reverse;
				var target = ".post-categories li:nth-child(n+4)";
					var invert = ":not(" + target + ")";
					let wrap = "<div class=overflow><div class=group-wrapper>";
					breakpoints = $(".post-categories > *"+invert);
				breakpoints.each(function(){
					$(this).nextUntil(invert).wrapAll( wrap ); // get the matching elements efter this breakpoint and wrap them
				});

				breakpoints.first().prevUntil(invert).reverse().wrapAll( wrap ); // wrap the elements before the first breakpoint
					$(".overflow").addClass("hidden-overflow");
					
				$(".post-categories").each(function(index, obj){
						//you can use this to access the current item
						if ($(this).closest("div").find(".overflow").length) {
							$(this).closest("div").next(".more").css("display", "inline-block");
						}else{
						
						}
					});
					$(".blog-post-container").each(function(index, obj){
						//you can use this to access the current item
						if ($(this).find(".post-thumbnail > a > img").length) {
							$(this).closest("div").find(".post-thumbnail").css("display", "inline-block");
						}else{
						$(this).closest("div").find(".post-thumbnail").css("display", "none");
						}
					});
			});
			
			$(".more").on("click", function(evt) {
				evt.preventDefault();
				if($(this).closest("div").find(".overflow").hasClass("hidden-overflow")){
					evt.preventDefault();
				$(this).closest("div").find(".overflow").removeClass("hidden-overflow");
				}else{
					evt.preventDefault();
					$(this).closest("div").find(".overflow").addClass("hidden-overflow");
				}
})
						</script>
						';

    }
    // Always exit to avoid further execution
    exit();}

function customize_post_admin_menu_labels() {
 global $menu;
 global $submenu;
 $menu[5][0] = 'Home Blog';
 $submenu['edit.php'][5][0] = 'Home Blog';
 $submenu['edit.php'][10][0] = 'Add Home Blog Post';
 echo '';
 }
 add_action( 'admin_menu', 'customize_post_admin_menu_labels' );
function new_excerpt_more( $more ) {
    return ' ...<a class="read-more-link" href="'. get_permalink( get_the_ID() ) . '" aria-label="' . __('Read more about ', 'your-text-domain') . esc_attr(get_the_title()) . '">' . __('Read More', 'your-text-domain') . '</a>';
}
add_filter( 'excerpt_more', 'new_excerpt_more' );

function my_excerpt_length($length){
	return 42;
};

add_filter('excerpt_length', 'my_excerpt_length');

add_filter('block_editor_settings_all', function($settings) {
    if (isset($settings['__experimentalFeatures']['color']['palette']) && !is_array($settings['__experimentalFeatures']['color']['palette'])) {
        $settings['__experimentalFeatures']['color']['palette'] = array();
    }
    if (isset($settings['__experimentalFeatures']['color']['gradients']) && !is_array($settings['__experimentalFeatures']['color']['gradients'])) {
        $settings['__experimentalFeatures']['color']['gradients'] = array();
    }
    if (isset($settings['__experimentalFeatures']['typography']['fontSizes']) && !is_array($settings['__experimentalFeatures']['typography']['fontSizes'])) {
        $settings['__experimentalFeatures']['typography']['fontSizes'] = array();
    }
    return $settings;
});

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'post.php') {
        return;
    }
    $post_id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    if (!$post_id) {
        return;
    }
    $is_front = $post_id === (int) get_option('page_on_front');
    if (!$is_front) {
        $is_front = get_page_template_slug($post_id) === 'front-page.php';
    }
    if (!$is_front) {
        return;
    }
    $css = '
        .edit-post-meta-boxes-main {
            height: auto !important;
            max-height: 60vh !important;
            overflow-y: auto !important;
            border: 2px solid #2271b1 !important;
            border-radius: 4px !important;
            background: #f0f6fc !important;
        }
        .edit-post-meta-boxes-main__presenter {
            display: none !important;
        }
        .edit-post-meta-boxes-main__liner {
            display: block !important;
            visibility: visible !important;
            padding: 8px !important;
        }
        .edit-post-meta-boxes-main::before {
            content: "Homepage Settings";
            display: block !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            padding: 8px 12px !important;
            background: #2271b1 !important;
            color: #fff !important;
        }
        .postbox .handlediv,
        .postbox .handle-order-higher,
        .postbox .handle-order-lower {
            display: none !important;
        }
        .postbox.closed .inside {
            display: block !important;
        }
        #addBlock1, #addBlock2, #addBlock3 {
            display: inline-block !important;
            margin: 16px 0 !important;
            padding: 8px 16px !important;
            background: #2271b1 !important;
            color: #fff !important;
            border: none !important;
            border-radius: 4px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            cursor: pointer !important;
        }
        #addBlock1:hover, #addBlock2:hover, #addBlock3:hover {
            background: #135e96 !important;
        }
    ';
    wp_add_inline_style('common', $css);
    $js = '
    console.log("JH: front page fix running");
    window.addEventListener("load", function() {
        var i, el, liner;
        el = document.querySelector(".edit-post-meta-boxes-main");
        if (el) { el.style.height = "auto"; }
        liner = document.querySelector(".edit-post-meta-boxes-main__liner");
        if (liner) { liner.removeAttribute("hidden"); liner.style.display = "block"; }
        var toggles = document.querySelectorAll(".postbox .handlediv, .postbox .handle-order-higher, .postbox .handle-order-lower");
        for (i = 0; i < toggles.length; i++) { toggles[i].remove(); }
        var boxes = document.querySelectorAll(".postbox.closed");
        for (i = 0; i < boxes.length; i++) { boxes[i].classList.remove("closed"); }
    });
    ';
    wp_add_inline_script('common', $js);
});