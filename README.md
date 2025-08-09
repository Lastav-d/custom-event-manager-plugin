# Custom Event Manager Plugin for WordPress

## Overview

This plugin adds a custom event management system to WordPress.  
It allows site admins to create and manage events with additional details like date and location.  
Events can be displayed on any page or post using a shortcode.

## Features

- Custom Post Type: `Event` for managing event content separately.  
- Custom Meta Boxes: Add event date and location in admin editor.  
- Shortcode `[list_events]` to display a list of latest events on frontend.

## Installation

1. Copy the `custom-event-manager` folder into your WordPress installation under:  
   `wp-content/plugins/`

2. Go to WordPress Admin Dashboard → Plugins.

3. Find **Custom Event Manager** and click **Activate**.

4. Add events via the new **Events** menu in admin.

5. To display events on a page, add the shortcode:  

[list_events]


## Usage

- Create new events by going to **Events → Add New**.  
- Enter the event title, description, and use the meta boxes on the right to add the date and location.  
- Publish the event.  
- Insert the `[list_events]` shortcode on any page to display recent events.

## Example

```php
// Use this shortcode in a WordPress page or post to show events
[list_events]

Contributing
Feel free to fork this plugin and submit pull requests to add features or improvements.

License
This project is open source and available under the MIT License.


---

Just save this text as **README.md** inside your plugin folder before pushing to GitHub.

If you want me to help with a full zip including this file, just say!
