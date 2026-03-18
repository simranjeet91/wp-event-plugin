<?php
if (!defined('ABSPATH')) exit;

/**
 * ADD SUBMENU
 */
add_action('admin_menu', function() {
    add_submenu_page(
        'edit.php?post_type=events',
        'Event Settings',
        'Event Settings',
        'manage_options',
        'event-settings',
        'event_settings_page'
    );
});

/**
 * SETTINGS PAGE UI
 */
function event_settings_page() {
    ?>
    <div class="wrap">
        <h1>Event Settings</h1>

        <form method="post" action="options.php">
            <?php
            settings_fields('event_settings_group');
            do_settings_sections('event-settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * REGISTER SETTINGS
 */
add_action('admin_init', function() {

    // Register fields
    register_setting('event_settings_group', 'event_font_family');
    register_setting('event_settings_group', 'event_font_size');
    register_setting('event_settings_group', 'event_title_color');
    register_setting('event_settings_group', 'event_bg_color');
    register_setting('event_settings_group', 'event_count');

    // Section
    add_settings_section(
        'event_main_section',
        'Design Settings',
        null,
        'event-settings'
    );

    // Font Family
    add_settings_field('event_font_family', 'Font Family', function() {
        echo "<input type='text' name='event_font_family' value='".esc_attr(get_option('event_font_family'))."' placeholder='Arial'>";
    }, 'event-settings', 'event_main_section');

    // Font Size
    add_settings_field('event_font_size', 'Font Size', function() {
        echo "<input type='text' name='event_font_size' value='".esc_attr(get_option('event_font_size'))."' placeholder='16px'>";
    }, 'event-settings', 'event_main_section');

    // Title Color
    add_settings_field('event_title_color', 'Title Color', function() {
        echo "<input type='color' name='event_title_color' value='".esc_attr(get_option('event_title_color'))."'>";
    }, 'event-settings', 'event_main_section');

    // Background Color
    add_settings_field('event_bg_color', 'Background Color', function() {
        echo "<input type='color' name='event_bg_color' value='".esc_attr(get_option('event_bg_color'))."'>";
    }, 'event-settings', 'event_main_section');

    // Event Count
    add_settings_field('event_count', 'Event Count', function() {
        echo "<input type='number' name='event_count' value='".esc_attr(get_option('event_count'))."' placeholder='5'>";
    }, 'event-settings', 'event_main_section');

});

add_action('wp_head', function() {

    $font_family = get_option('event_font_family');
    $font_size   = get_option('event_font_size');
    $title_color = get_option('event_title_color');

    ?>

    <style>
        /* Apply on ALL event titles */
        .post-type-archive-events h2,
        .single-events h1,
        .single-events h2 {
            color: <?php echo esc_attr($title_color); ?>;
            font-family: <?php echo esc_attr($font_family); ?>;
            font-size: <?php echo esc_attr($font_size); ?>;
        }
    </style>

    <?php
});
