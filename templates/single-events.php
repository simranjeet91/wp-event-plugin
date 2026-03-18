<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<?php
$city        = get_post_meta(get_the_ID(), '_events_city', true);
$state       = get_post_meta(get_the_ID(), '_events_state', true);
$country     = get_post_meta(get_the_ID(), '_events_country', true);
$start_date  = get_post_meta(get_the_ID(), '_events_start_date', true);
$speaker_id  = get_post_meta(get_the_ID(), '_event_speaker', true);

$speaker_name = $speaker_id ? get_the_title($speaker_id) : '';
$location = implode(', ', array_filter([$city, $state, $country]));
?>

<!-- BACK BUTTON -->
<div class="back-to-events">
   <a href="javascript:void(0);" onclick="history.back();" class="back-btn">
    ← Back to Events
</a>
</div>

<!-- HERO IMAGE -->
<div class="event-hero">
    <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('full'); ?>
    <?php endif; ?>

    <div class="event-hero-inner">
        <div class="event-badge">
            <?php
            $terms = get_the_terms(get_the_ID(), 'event_category');
            if ($terms && !is_wp_error($terms)) {
                echo esc_html($terms[0]->name);
            }
            ?>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="event-container">

    <div class="event-header">

        <div class="event-left">
            <h1><?php the_title(); ?></h1>

            <div class="event-info">

                <?php if ($start_date): ?>
                <span class="event-meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M7 2V5M17 2V5M3 9H21M5 5H19C20.1 5 21 5.9 21 7V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V7C3 5.9 3.9 5 5 5Z"
                              stroke="#5a4bff" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <?php echo esc_html(date('F j, Y', strtotime($start_date))); ?>
                </span>
                <?php endif; ?>

                <?php if ($location): ?>
                <span class="event-meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M12 21C12 21 5 14 5 9C5 5.13 8.13 2 12 2C15.87 2 19 5.13 19 9C19 14 12 21 12 21Z"
                              stroke="#5a4bff" stroke-width="2"/>
                        <circle cx="12" cy="9" r="2.5" stroke="#5a4bff" stroke-width="2"/>
                    </svg>
                    <?php echo esc_html($location); ?>
                </span>
                <?php endif; ?>

                <?php if ($speaker_name): ?>
                <span class="event-meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="7" r="4" stroke="#5a4bff" stroke-width="2"/>
                        <path d="M4 21C4 17 8 15 12 15C16 15 20 17 20 21"
                              stroke="#5a4bff" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <?php echo esc_html($speaker_name); ?>
                </span>
                <?php endif; ?>

            </div>
        </div>

        <div class="event-right">
            <a href="#" class="reserve-btn">Reserve a Spot</a>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="event-body">

        <div class="event-description">
        
            <?php the_content(); ?>
        </div>

        <!-- SIDEBAR -->
        <div class="event-sidebar">

            <!-- REMINDER CARD -->
            <div class="reminder-card">
                <h3 class="reminder-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M18 8C18 5 16 3 12 3C8 3 6 5 6 8V12C6 14 5 15 4 16H20C19 15 18 14 18 12V8Z"
                              stroke="#5a4bff" stroke-width="2" stroke-linecap="round"/>
                        <path d="M10 21H14"
                              stroke="#5a4bff" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Event Reminders
                </h3>

                <p>Don't miss out! Get notified 24 hours before the event starts.</p>

               <button id="notifyBtn" class="notify-btn">Notify Me</button>
            </div>

            <!-- HELP CARD -->
            <div class="help-card">
                <h3>Need Help?</h3>
                <p>Have questions about this event? Our team is here to help.</p>
                <a href="#" class="contact-link">Contact Organizer</a>
            </div>

        </div>

    </div>

</div>


<?php endwhile; endif; ?>
<!-- Notify Popup -->
<div id="notifyPopup" class="notify-popup" style="display:none;">
    <div class="notify-content">
        <span class="close-popup">&times;</span>
        <h2>Stay Updated</h2>
        <p>Enter your email to receive a notification 24 hours before the event starts.</p>

       <form id="notifyForm">
    <input type="text" name="name" placeholder="Your Name">
    <input type="email" name="email" placeholder="Your Email" required>

    <input type="hidden" name="event_id" value="<?php echo get_the_ID(); ?>">

    <button type="submit">Notify Me</button>
</form>
    </div>
</div>
<!-- SUCCESS TOAST -->
<div id="successToast" class="toast">
    <div class="toast-content">
        <span class="toast-icon">✔</span>
        <div>
            <strong>Success!</strong>
            <p id="toastMessage">Notification sent!</p>
        </div>
        <span class="toast-close">&times;</span>
    </div>
</div>
<?php get_footer(); ?>