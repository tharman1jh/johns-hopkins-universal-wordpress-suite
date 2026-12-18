<?php

$homePage = get_page_by_path('/home', '', 'page');

$api_key = get_option( 'jhu_hub_api_key', '' );

//read json file (url)
if (get_field('hub_feed', $homePage) == 1):
    if (get_field('feed_source') == 'Main Feed'):
        $api_url = 'https://api.hub.jhu.edu/articles?key=' . $api_key . '&v=1';
    else:
        $api_url = 'https://api.hub.jhu.edu/articles?key=' . $api_key . '&v=1&source=atwork';

        // $main_source = get_field ;
// $atwork_source = get_field ;
// $api_url = get_field('feed_source');
    endif;
endif;

// Fetch articles via WordPress HTTP API
$articles = array();
if ( ! empty( $api_url ) ) {
    $response = wp_remote_get( $api_url, array( 'timeout' => 10 ) );
    if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
        $json_data = json_decode( wp_remote_retrieve_body( $response ), true );
        if ( isset( $json_data['_embedded']['articles'] ) ) {
            $articles = $json_data['_embedded']['articles'];
        }
    }
}

/*need to display:
- url
- article image
- headline
- author
- date (?)
- excerpt
*/
?>

<div class="feed">
    <h2 class="feed-title"><?php the_field('hub_feed_title', $homePage); ?></h2>
    <hr class="short">
    <div class="feed-articles">
        <?php
        foreach (array_slice($articles, 0, 3) as $article): ?>
            <?php
            $id = $article['id'];
            $link = $article['url'];
            $image = $article['_embedded']['image_thumbnail'][0]['sizes']['full_width'];
            $title = $article['headline'];
            $author = $article['author'];
            $timestamp = $article['publish_date'];
            $excerpt = $article['excerpt'];
            ?>
            <div class="hub-feed">
                <article class="feed-article">
                    <figure class="article-img"><img src="<?php echo esc_url($image); ?>"></figure>
                    <div class="article-text">
                        <div class="article-title">
                            <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener noreferrer">
                                <h3><?php echo esc_html($title); ?></h3>
                            </a>
                        </div>
                        <p class="caption">
                            <span class="icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 22 22" width="14" height="14"
                                    focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2" />
                                    <path d="M12 6v6l4 2" fill="none" stroke="currentColor" stroke-width="2" />
                                </svg>
                            </span>
                            <?php echo date("F j, Y", $timestamp); ?>
                        </p>
                        <p class="article-description"><?php echo esc_html($excerpt); ?></p>


                    </div>
                </article>
            </div>
        <?php endforeach ?>
    </div>
    <a class="hub-button btn btn-primary" href="https://hub.jhu.edu/" target="_blank">More From the Hub</a>

</div>