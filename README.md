# Codigo Wordpress Project for HMO 
A clean slate Wordpress application for HMO.
Based in [sage](https://github.com/roots/sage?tab=readme-ov-file) and in [Nextly](https://github.com/web3templates/nextly-template)

[![version](https://img.shields.io/badge/version-2.0.0-green.svg)](https://semver.org)


---

## Documentation

 - [Sage in this project](docs/SAGE.md): how the theme works, daily commands, styles, JavaScript and blocks
 - [Deployment](docs/DEPLOY.md): how to publish to staging and live, and how to go back
 - [Upgrade to 2.0.0](docs/UPGRADE-2.0.0.md): what changed, tests, next steps and known issues
 - [Backups](docs/BACKUP.md): automatic backups to the storage server
 - [First version](docs/FIRST_VERSION.md): old notes, before Docker and Vite. Kept for reference only


---

### Pop-up Plugin

The PopUps plugin used is:
**[https://wordpress.org/plugins/popup-builder-block/](https://wordpress.org/plugins/popup-builder-block/)**

We are using **version 1.0.5**.
Starting from version **2.0.0**, the plugin is renamed **Popupkit**, and the custom changes we implemented stop working.

Additionally, the custom admin section at:
`wp-admin/edit.php?post_type=gutenkit-popup`
begins to throw the error **“INVALID POST TYPE”**.

For this reason, we have disabled automatic updates for this plugin to ensure it always remains on version **1.0.5**.


#### How to create and manage pop-ups

In the admin area, go to
`wp-admin/edit.php?post_type=gutenkit-popup`
and create a new pop-up (there is already one pop-up created for the Home page).

Pop-up management is handled in the same section.
Open the **PopBuilder** block options in the right-hand column to configure the pop-up.

More information about our changes can be found here:

```
https://app.asana.com/0/inbox/355454733208538/1209343323865700/1209381524765815
```


#### Gutenkit plugin dependency

This version of the PopUps plugin requires an additional plugin to work: **Gutenkit**.

**Important:**
The Gutenkit version we are using is **2.4.2**.
If it is updated to **2.4.3**, the popup design on the frontend breaks.
Therefore, we have also disabled updates for this plugin.


---
## Enable Hover Color

Add hover colors to core blocks in the WordPress block editor (Gutenberg).

Current plugin: 
https://www.reddit.com/r/Wordpress/comments/1iowai7/i_created_a_wordpress_plugin_to_add_color_hover/

Edited by Pablo


---
## Disable plugin updates

We have created a mu-plugin that disables update notifications for specific plugins.

wp-content/mu-plugins/disable-plugin-updates.php

The current plugins disabled are:
* Popup Builder Block
* Gutenkit




---

## Integration with External Tools

### TypeForm

WE would like to include TypeForms in THGE website but with a custom design. However the TypeForm API does not allow automated submissions, so the respondent has to manually click on the button.

However there is way to do it for samall forms. We need to create a form with a single ‘statement’ field. The ‘statement’ field only shows a message and a ‘continue’ button, if that is the only field on the form, the ‘continue’ button is replaced by a ‘submit’ button.

Then we need to add some hidden fields to that form,the hidden fields must to be the same as the custom form fields, and the same name.

In the frontend hid the iframe where TytpeForm is embedded through CSS.
So when the responders load the web, they will just see our custom form. They will fill it in and click on my custom submit button.

Then the data is filled in the hidden fields of the TypeForm via javascript. For that I simply update the URL of the iframe adding the values to the hidden fields and reload it. Then I update the CSS class via  javascript again to show the iframe (and hide my custom form). Here is an example of the code:

        const form     = document.querySelector('.register-form');
        const typeform = document.querySelector('.wp-block-typeform-embed-plugin');

        const refreshIframe = (url) => {
            
            typeform.querySelector('.tf-v1-widget iframe').src = url;
            form.classList.add('invisible');

            //run function after one second
            setTimeout(() => {
                typeform.classList.add('show');
                form.classList.add('hidden');
            }, 1000);
        };
        const submitForm = (event) => {
            event.preventDefault();

            //const name = document.querySelector('#name').value;
            const email = document.querySelector('.register-form .wpcf7-email').value;
            const typeformUrl = `https://engsijc1gzx.typeform.com/to/SEpRzBid#email=${encodeURIComponent(email)}`;
            //window.location.href = typeformUrl;
            refreshIframe(typeformUrl);
        };

        //document.querySelector('.register-form').addEventListener('submit', submitForm);
        form.querySelector('input[type=submit]').addEventListener('click', submitForm)

The TypeForm appears showing only a confirmation message and a submit button. When the user clicks the button, all the data is sent to the TypeForm account


## Compiled files

`wordpress/wp-content/themes/codigo/public/build`

They are in Git, so they must be rebuilt before committing changes to CSS, JS or Blade files. See [Build](docs/SAGE.md#build).

---

## Automatic Backups

There is a CRON job to save backups in the S3 storage server.
The process is explained in this [BACKUP.md](docs/BACKUP.md)

---

## Bugs & Fixes

- [PHP October 2026 vulnerabilities](docs/HMO-Architects-PHP-Security-Verification-2026-11-05.md)

---

## Required Plugins

* [Advanced Custom Fields](https://www.advancedcustomfields.com/pro/)


## Required libraries

* [SAGE](https://github.com/roots/sage?tab=readme-ov-file)
* [Acorn](https://roots.io/acorn/).
* [Nextly](https://github.com/web3templates/nextly-template)
* [ACF Composer](https://github.com/Log1x/acf-composer)
* [Poet](https://github.com/Log1x/poet)
* [Sage Directives](https://log1x.github.io/sage-directives-docs/)


## Copyright and License

Copyright 2023 Codigo Wordpress Theme released under the [MIT](https://github.com/pablorica/hmo/blob/main/LICENSE) license.

## Versioning

We use [SemVer](https://semver.org/) for versioning. For the versions available, [list of tags can be found in this page](https://github.com/pablorica/wordpress_codigo_theme/tags).

### Changelog

[CHANGELOG.md](CHANGELOG.md)
