<?php

add_action('admin_menu','events_add_speakers_menu');

function events_add_speakers_menu(){

    add_submenu_page(
        'events', // parent slug (your events menu)
        'Event Speakers',
        'Speakers',
        'manage_options',
        'event-speakers',
        'events_speakers_page'
    );

}

function events_speakers_page(){
?>

<div class="wrap">
<h1>Add Event Speaker</h1>

<form method="post">

<label>Event ID</label><br>
<input type="number" name="event_id" required><br><br>

<label>Speaker Name</label><br>
<input type="text" name="speaker_name"><br><br>

<label>Email</label><br>
<input type="email" name="email"><br><br>

<label>Phone</label><br>
<input type="text" name="phone"><br><br>

<input type="submit" name="save_speaker" class="button button-primary" value="Save Speaker">

</form>

</div>

<?php
}