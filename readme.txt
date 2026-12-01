=== Booking And Appointment ===
Contributors: WPMajesty
Tags: booking, appointment, scheduling, calendar, zoom
Requires at least: 5.3
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Appointment booking and scheduling for WordPress. Calendly-style calendar, Google Meet and Zoom links, PayPal, Stripe and offline payments, email reminders.

== Description ==

**Booking And Appointment** turns your WordPress site into a complete scheduling tool. Visitors pick a service, choose a date and time on a clean booking calendar, fill in your booking form, pay if you ask for payment, and receive their confirmation. If the appointment is online, a Google Meet or Zoom link is created for it automatically.

It is built for consultants, coaches, tutors, clinics, salons, agencies, and any business that sells time.

= Booking calendar =

* Add a responsive booking calendar to any page or post with a shortcode.
* Visitors see only the dates and time slots that are really available. Fully booked slots are shown as unavailable.
* Timezone aware: the visitor chooses their timezone and slots are converted for them.
* Works with any theme and keeps the look of your site through the color and label settings.

= Services =

Create as many services as you need and choose how each one is scheduled:

* **Interval**: fixed-length appointments (for example 30 minutes) generated from your weekly availability, with an optional cleanup/buffer time between appointments.
* **Custom**: define your own time slots per weekday, each with its own start and end time, capacity and price.
* **Date**: whole-day bookings, such as events, workshops or rentals.

Each service has a price, a maximum capacity (how many customers can book the same slot), an option to allow multiple bookings in one order, a 12 or 24 hour time format, a logo, and its own booking form. Services also get a public archive and single page, so they can be listed on your site.

= Providers (staff) =

* Add providers and assign them to the services they offer.
* Set each provider's weekly working hours.
* Link a provider to a WordPress user. Users with the **Provider** role can sign in and manage their own appointments.
* Customers can choose a provider when more than one is available for a service.

= Drag and drop booking form builder =

Build your own booking forms from a set of fields: drag fields into the form, set labels, placeholders, required options and choices, and attach the form to one or many services. Collect whatever you need: name, email, phone, notes, file uploads and more.

= Online meetings: Google Meet and Zoom =

* Connect your Google account and a Google Calendar event with a Google Meet link is created for each confirmed booking.
* Connect your Zoom account and a Zoom meeting is created automatically.
* The meeting link is saved with the appointment and can be inserted into emails with the `{meeting_link}` placeholder.
* Group sessions share one meeting link between all customers who book the same slot.

= Payments =

Accept payment when the customer books, or let them pay later.

* **PayPal** with sandbox and live modes and webhook verification.
* **Stripe** (Stripe Checkout) with test and live modes and webhook verification.
* **Bank transfer** with your bank name, account number, IBAN, SWIFT and instructions shown to the customer.
* **Cash on arrival**.
* **Jazz Cash** and **Easy Paisa** manual payment options with your account details and instructions.
* Choose which gateways are enabled, mark one as recommended, and set the currency, currency symbol and its position.
* Set the success and cancel return pages for PayPal and Stripe.

Appointments paid online are marked as paid when the payment is received. Offline payments stay pending until you confirm them.

= Notifications =

* Confirmation email to the customer.
* Reminder emails about 24 hours and again about 1 hour before the appointment, sent for Confirmed and Processing appointments. Reminders rely on WP-Cron, which runs when your site gets visits; for exact timing, trigger WP-Cron from a real server cron job.
* Cancellation and reschedule emails.
* Edit the subject and body of every email. Use placeholders: `{customer_name}`, `{service}`, `{provider}`, `{booking_date}`, `{start_time}`, `{end_time}`, `{timezone}` and `{meeting_link}`. Dates and times are shown in the customer's timezone.
* Branded email template: logo, header and footer text, and colors.
* Set your own "From" name and email address.

= Appointments management =

* A full appointments list in the dashboard with customer, service, provider, date, time and status.
* Add, edit and delete appointments manually, for phone or walk-in customers.
* Customers can cancel from their own account when you allow cancellation.

= Customer account area =

Add the profile shortcode to a page and logged-in customers get a dashboard, an account details page with profile photo, and a list of their appointments.

= Customization and translation =

* Change the colors of the calendar header, dates, time slots, selected items, buttons, loader and navigation.
* Change every label: month names, weekday names (short and full), AM/PM, button texts, price and cost labels and the success and failure messages. Ideal for translating the front end to any language.
* Set the first day of the week.
* Developers can extend the available meeting providers with the `wpmajesty_booking_providers` filter.

= Shortcodes =

* `[wpmajesty_booking_calendar]` displays the booking calendar and form.
* `[wpmajesty_booking_calendar service_id="123"]` shows the calendar for one service.
* `[wpmajesty_booking_calendar form_id="45" service_id="123"]` uses a specific booking form for a specific service.
* `[wpmajesty_booking_profile]` displays the customer account area (login required).

== External services ==

This plugin connects to third-party services only when you enable the related feature. No data is sent to these services until you configure them and a customer books.

= Google (Calendar and Meet) =
Used to create a calendar event with a Google Meet link for an appointment, and to show which Google account is connected. Data sent: the appointment title, date, time, timezone and the customer email address, plus the OAuth credentials you provide.
Service: Google APIs. Terms of Service: https://policies.google.com/terms. Privacy Policy: https://policies.google.com/privacy.

= Zoom =
Used to create a Zoom meeting for an appointment. Data sent: the appointment topic, date, time and timezone, plus the OAuth credentials you provide.
Service: Zoom API. Terms of Service: https://explore.zoom.us/en/terms/. Privacy Policy: https://explore.zoom.us/en/privacy/.

= Stripe =
Used to take card payments through Stripe Checkout. Data sent: the amount, currency and the service name, and the checkout session information needed to confirm payment. Card details are entered on Stripe's own page and never reach your site.
Service: Stripe. Terms of Service: https://stripe.com/legal/ssa. Privacy Policy: https://stripe.com/privacy.

= PayPal =
Used to take payments through PayPal. Data sent: the order amount and currency, and the order information needed to capture and verify payment.
Service: PayPal. Terms of Service: https://www.paypal.com/legalhub/paypal/useragreement-full. Privacy Policy: https://www.paypal.com/legalhub/paypal/privacy-full.

== Installation ==

1. Upload the `booking-and-appointment` folder to the `/wp-content/plugins/` directory, or install the plugin from the Plugins screen in WordPress.
2. Activate the plugin through the **Plugins** screen.
3. Go to **Booking > Settings** and set your currency, week start and display options.
4. Go to **Booking > Booking Forms** and create a form (or use the default fields).
5. Go to **Booking > Services** and add a service: choose its timing type, availability, price, capacity and form.
6. Optional: go to **Booking > Providers** and add staff members and their working hours.
7. Optional: open **Booking > Settings > App Integrations** and connect Google and/or Zoom. Open **Payment Integrations** and enable PayPal, Stripe or an offline method.
8. Add the shortcode `[wpmajesty_booking_calendar]` to a page. Add `[wpmajesty_booking_profile]` to a page for the customer account area.

== Frequently Asked Questions ==

= How do I show the booking calendar? =

Add the shortcode `[wpmajesty_booking_calendar]` to any page or post. To show a single service use `[wpmajesty_booking_calendar service_id="123"]`, where 123 is the service ID.

= How do I connect Google Meet? =

Create OAuth credentials in the Google Cloud Console, enable the Google Calendar API, and copy the Client ID and Client Secret into **Booking > Settings > App Integrations > Google**. Then click **Connect Google** and approve access. Add your site's redirect URL to your Google OAuth client.

= How do I connect Zoom? =

Create an OAuth app in the Zoom App Marketplace and copy its Client ID and Client Secret into **Booking > Settings > App Integrations > Zoom**. Then click **Connect Zoom** and approve access. Add your site's redirect URL to your Zoom app.

= Which payment methods are supported? =

PayPal, Stripe, bank transfer, cash on arrival, Jazz Cash and Easy Paisa. You can enable several at the same time.

= Do I need to set up webhooks for Stripe and PayPal? =

Yes, for the most reliable payment confirmation. Copy the webhook URL shown on each gateway's settings screen into your Stripe or PayPal dashboard. Then paste the Stripe signing secret (starts with `whsec_`) or the PayPal Webhook ID into the same settings screen. Until it is saved, webhook requests are rejected. The URLs are `/wp-json/wpmajesty/v1/stripe/webhook` and `/wp-json/wpmajesty/v1/paypal/webhook`.

= The customer account pages show a 404 error =

The plugin rebuilds its permalinks automatically on activation and after updates, so no manual step is needed. If another plugin or a server cache interferes, go to **Settings > Permalinks** and click **Save Changes** once.

= Can I take bookings without payment? =

Yes. Leave the service price empty or at 0, or enable only an offline payment method.

= Can several people book the same time slot? =

Yes. Set the **Max Capacity** of the service. The slot stays available until the capacity is reached.

= Can customers cancel their appointments? =

Yes, enable **Allow Cancellation** in the settings and customers can cancel from their account area.

= Does it work with my theme? =

Yes. The calendar is added with a shortcode and has color settings so it can match your theme.

= Can I translate the plugin? =

The booking calendar texts (months, weekdays, buttons, messages) can be changed in **Settings > Labels** without any translation file. The plugin is also translation ready.

== Screenshots ==

1. The booking calendar with available dates and time slots.
2. Booking form with the customer details and payment method.
3. Service settings: timing type, availability, price and capacity.
4. App Integrations: Google and Zoom connection.
5. Payment Integrations: PayPal, Stripe and offline methods.
6. Notification settings and email template editor.
7. Appointments list in the dashboard.
8. Customer account area.

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
