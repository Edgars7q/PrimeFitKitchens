# Prime Fit landing page

Open `index.html` in a browser to view the page. The files work directly on a computer, including the bundled photographs and fonts.

## Uploading

Upload the contents of this folder to your hosting provider's web root, usually `public_html`. PHP 8.1 or later with working outgoing mail is required for the enquiry form. HTTPS should be enabled on the hosting account.

For static-only hosting, the layout, Instagram link and photograph previews work. The form needs a server endpoint. Update the form's `action` in `index.html` if you connect another form provider.

## Enable enquiries

Replace `REPLACE_WITH_RECEIVING_EMAIL` and `REPLACE_WITH_SENDER_ON_YOUR_DOMAIN` in `contact-config.php` with real mailboxes. `to` is the receiving inbox. `from` must use your website's domain and be authorised for outgoing mail by your host. Alternatively, set the environment variables `PRIME_FIT_ENQUIRY_TO` and `PRIME_FIT_ENQUIRY_FROM`.

Ask your hosting provider to enable PHP `mail()` and configure the domain's SPF and DKIM for their mail service. Send a test enquiry after upload and confirm that it reaches the inbox. The bundled handler validates submissions and reports failure if mail has not been configured or the server cannot accept it.

You can optionally add a public contact address in `assets/js/settings.js` to display an alternative email link below the form. That public setting does not configure the server.

No enquiries are sent from a local `file://` preview. The form shows an explanation in that case.

## Edit the page

- `index.html` contains the text, Instagram URL, form and two gallery entrances.
- `assets/css/styles.css` controls the design. Its first `:root` block defines every colour and font.
- `assets/js/settings.js` contains public contact and future gallery URLs.
- `assets/js/main.js` handles the photograph previews and form feedback.
- `contact.php` processes enquiries on PHP hosting.
- `contact-config.php` contains the server-only receiving and sending email settings.

## Gallery pages

The landing page is the requested first stage. Both View gallery links currently open an accessible full-size cover preview. Close it with the Close button, Escape, or a click outside it. Without JavaScript, the links open the image directly.

When the project gallery pages are ready, add their real URLs to `galleryUrls.kitchens` and `galleryUrls.wardrobes` in `assets/js/settings.js`. The existing links will then navigate to those pages.

## Colours and typography

The CSS uses the palette specified for the approved dark concept.

| Element | Value |
| --- | --- |
| Page background | `#1C1D1B` |
| Main text and buttons | `#EEE8DF` |
| Secondary text | `#C4C0B7` |
| Rules and input borders | `#77786F` |
| Input background | `#292A27` |
| Headings and wordmark | Cormorant Garamond Regular |
| Labels, controls and body | Inter Regular |

The concept image was AI-generated and contains no identifiable font file. Cormorant Garamond and Inter reproduce its appearance closely. They are bundled locally as WOFF2 files, so the page makes no requests to a font service. Their original open-font licences are included in `assets/fonts`.

## Photographs and logo

The two supplied photographs are AI-generated illustrations reconstructed from the approved mockup. Replace them with Prime Fit's actual completed work before publishing as a company portfolio. The text wordmark is the proposed logo treatment from the mockup.

Three WebP widths of each photograph are included. Replace each matching kitchen or wardrobe file with a version of your own photograph at the same width. Keep a 4:3 aspect ratio for the layout shown. The full-size file is also used in the photograph preview.

## Responsive layout

The galleries sit side by side above 640px and stack below that width. The contact form also stacks on smaller screens. Images use responsive sources. Motion respects reduced-motion preferences. All user-facing buttons and form controls have a minimum 44px height.

## Current setup

The receiving and sending email addresses use clearly marked placeholders until you add the real details. The supplied images are illustrative, and dedicated project gallery pages are a later stage.
