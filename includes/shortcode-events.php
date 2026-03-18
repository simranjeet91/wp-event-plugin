<?php

if (!defined('ABSPATH')) {
    exit;
}

/* EVENT QUERY FUNCTION */
function events_get_cards($atts, $keyword = '', $event_cat = ''){

/* FIND SPEAKER IDS FROM KEYWORD */

$speaker_ids = array();

if(!empty($keyword)){

$speaker_query = new WP_Query(array(
'post_type' => 'speaker',
'posts_per_page' => -1,
's' => $keyword,
'fields' => 'ids'
));

if($speaker_query->have_posts()){
$speaker_ids = $speaker_query->posts;
}

}

/* META QUERY */

$meta_query = array();

if (!empty($keyword)) {

$keyword_query = array(
'relation' => 'OR',

array(
'key' => '_events_city',
'value' => $keyword,
'compare' => 'LIKE'
),

array(
'key' => '_events_state',
'value' => $keyword,
'compare' => 'LIKE'
),

array(
'key' => '_events_country',
'value' => $keyword,
'compare' => 'LIKE'
)

);

/* ADD SPEAKER SEARCH */

if(!empty($speaker_ids)){
$keyword_query[] = array(
'key' => '_event_speaker',
'value' => $speaker_ids,
'compare' => 'IN'
);
}

$meta_query = $keyword_query;

}

/* CATEGORY FILTER */

$tax_query = array();

if(!empty($event_cat)){

$tax_query[] = array(
'taxonomy' => 'event_category',
'field' => 'slug',
'terms' => $event_cat
);

}

/* QUERY */

$args = array(

'post_type' => 'events',
'posts_per_page' => !empty($atts['posts_per_page']) ? intval($atts['posts_per_page']) : -1,
'meta_key'   => '_events_start_date',
'orderby'    => 'meta_value',
'order'      => 'ASC'

);

/* ADD META QUERY ONLY IF EXISTS */

if(!empty($meta_query)){
$args['meta_query'] = $meta_query;
}

/* TITLE SEARCH */

// if (!empty($keyword)) {
// $args['s'] = $keyword;
// }

/* ADD TAX QUERY */

if(!empty($tax_query)){
$args['tax_query'] = $tax_query;
}

$events_query = new WP_Query($args);

ob_start();

if ($events_query->have_posts()) :

while ($events_query->have_posts()) :
$events_query->the_post();

$city    = get_post_meta(get_the_ID(), '_events_city', true);
$state   = get_post_meta(get_the_ID(), '_events_state', true);
$country = get_post_meta(get_the_ID(), '_events_country', true);
$start   = get_post_meta(get_the_ID(), '_events_start_date', true);

$speaker_id = get_post_meta(get_the_ID(), '_event_speaker', true);
$speaker_name = $speaker_id ? get_the_title($speaker_id) : '';

$location = implode(', ', array_filter([$city,$state,$country]));
?>

<div class="event-card">

<?php if (has_post_thumbnail()) : ?>
<div class="event-image">
<?php the_post_thumbnail('medium_large'); ?>
</div>
<?php endif; ?>

<div class="event-content">

<h3><?php the_title(); ?></h3>

<?php if ($speaker_name) : ?>
<p class="event-speaker">
<strong>Speaker:</strong> <?php echo esc_html($speaker_name); ?>
</p>
<?php endif; ?>

<?php if ($location) : ?>
<p class="event-location">
<strong>Location:</strong> <?php echo esc_html($location); ?>
</p>
<?php endif; ?>

<?php if ($start) : ?>
<p class="event-date">
<strong>Date:</strong> <?php echo esc_html(date('F j, Y', strtotime($start))); ?>
</p>
<?php endif; ?>

<a class="event-btn" href="<?php the_permalink(); ?>">
View Details
</a>

</div>

</div>

<?php

endwhile;

wp_reset_postdata();

else :

echo '<p class="no-events">No events found.</p>';

endif;

return ob_get_clean();

}


/* SHORTCODE */

function events_list_shortcode($atts) {

ob_start();

$atts = shortcode_atts(array(
'posts_per_page' => -1
), $atts);

?>

<section class="events-section">

<div class="events-hero">

<h1>Discover <span>Exceptional</span> Events</h1>

<p>Connect with industry leaders and expand your network.</p>

<form id="events-search-form">

<input
type="text"
name="keyword"
placeholder="Search event, city, country or speaker..."
value="<?php echo isset($_GET['keyword']) ? esc_attr($_GET['keyword']) : ''; ?>">

<select name="event_cat">

<option value="">All Categories</option>

<?php

$categories = get_terms(array(
'taxonomy' => 'event_category',
'hide_empty' => false
));

if(!empty($categories) && !is_wp_error($categories)){

foreach ($categories as $cat) {

?>

<option value="<?php echo esc_attr($cat->slug); ?>"
<?php selected($_GET['event_cat'] ?? '', $cat->slug); ?>>

<?php echo esc_html($cat->name); ?>

</option>

<?php
}

}
?>

</select>

<button type="submit">Search</button>

</form>

</div>

<div id="events-grid" class="events-grid">

<?php echo events_get_cards($atts); ?>

</div>

<div id="events-loader" style="text-align:center; margin:20px 0; display:none;">
   <img src="<?php echo plugins_url('../assets/images/images.png', __FILE__); ?>" alt="Loading..." style="width:50px; height:50px;">
</div>

</section>

<?php

return ob_get_clean();

}

add_shortcode('events_list', 'events_list_shortcode');
