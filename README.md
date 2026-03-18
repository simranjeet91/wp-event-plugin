# 🎉 Events Plugin for WordPress

A custom WordPress plugin to manage events with advanced features like event listings, AJAX filtering, user notifications, and email reminders.

---

## 🚀 Features

* ✅ Custom Post Type for Events
* ✅ Event Categories (Taxonomy)
* ✅ Custom Meta Fields (Date, Location, etc.)
* ✅ AJAX Event Search & Filters
* ✅ Shortcode to Display Events
* ✅ User Notification System ("Notify Me")
* ✅ Automatic Email Reminder (24 hours before event)
* ✅ Custom Admin Settings (Typography & Colors)
* ✅ Custom Database Table for Notifications

---

## 📁 Plugin Structure

```
events-plugin/
│
├── events.php
├── includes/
│   ├── post-type.php
│   ├── taxonomy.php
│   ├── meta-box.php
│   ├── save-meta.php
│   ├── shortcode-events.php
│   ├── user-profile-fields.php
│   ├── settings.php
│
├── templates/
│   ├── single-events.php
│
├── assets/
│   ├── js/events-ajax.js
│   ├── css/events-style.css
```

---

## ⚙️ Installation

1. Download or clone the repository:

   ```
   git clone https://github.com/your-username/events-plugin.git
   ```

2. Upload the plugin folder to:

   ```
   /wp-content/plugins/
   ```

3. Go to WordPress Admin → Plugins

4. Activate **Events Plugin**

---

## 🧩 Usage

### 👉 Display Events

Use shortcode:

```
[events]
```

---

### 👉 AJAX Filters

* Filter by city
* Filter by country
* Search by keyword

---

### 👉 Event Settings (Admin Panel)

Go to:

```
Dashboard → Events → Event Settings
```

You can control:

* Font Family
* Font Size
* Title Color
* Background Color
* Number of Events

---

## 🔔 Notification System

Users can:

* Enter name & email
* Click "Notify Me"

Data is saved in custom table:

```
wp_event_notifications
```

---

## ⏰ Cron Job (Auto Reminder)

* Runs every 30 minutes
* Sends email **24 hours before event**

---

## 🛠️ Technologies Used

* WordPress Plugin API
* PHP
* MySQL
* AJAX (jQuery)
* WP Cron

---

## 📌 Future Improvements

* Admin UI for notification list
* Email templates customization
* Google Fonts integration
* Event calendar view

---

## 👩‍💻 Author

**Simran**

---

## 📄 License

This plugin is open-source and free to use.
