\# Event Registration Module (Drupal 10)



\## Overview

This project is a custom Drupal 10 module created for an internship screening task.

It allows users to register for events using a custom form, stores registrations

in custom database tables, and supports admin configuration and listing.



\## Requirements

\- Drupal 10.x

\- PHP 8.2+

\- MySQL / MariaDB

\- XAMPP (Windows)

\- Composer



\## Installation Steps

1\. Install XAMPP and start Apache \& MySQL.

2\. Install Drupal using Composer:

&nbsp;  composer create-project drupal/recommended-project drupal-event-registration

3\. Place the custom module inside:

&nbsp;  web/modules/custom/event\_registration

4\. Enable the module from:

&nbsp;  Admin → Extend → Custom → Event Registration



\## URLs

\- Event Registration Form:

&nbsp; /event-registration

\- Event Configuration (Admin):

&nbsp; /admin/config/event-registration

\- Admin Listing Page:

&nbsp; /admin/reports/event-registrations



\## Database Tables

\### event\_registration\_event

Stores event configuration:

\- id

\- event\_name

\- category

\- event\_date

\- registration\_start\_date

\- registration\_end\_date



\### event\_registration\_entries

Stores user registrations:

\- id

\- name

\- email

\- college\_name

\- department

\- event\_date

\- event\_id (foreign key)

\- created



\## Validation Logic

\- Prevent duplicate registrations using Email + Event Date

\- Validate email format

\- Block special characters in text fields

\- Display user-friendly error messages



\## Email Notifications

\- Sends confirmation email to user

\- Sends notification email to admin

\- Uses Drupal Mail API

\- Admin email configurable via Config API



\## Permissions

\- Custom permission required to view admin listing page



\## Notes

\- No contributed modules used

\- Follows Drupal coding standards

\- Uses Dependency Injection and PSR-4 autoloading



