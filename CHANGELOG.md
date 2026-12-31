
# Change Log
All notable changes to this project will be documented in this file.
 
The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).


#### Performance tests: https://staging.hmo-architects.com/

- Remove unused CSS and JS
 - Whithout minifying CSS and JS files
    - PageSpeed Insights: 41 (mobile)
    - Lighthouse: 58 (mobile)
 - Minifying CSS and JS files but no combining
    - PageSpeed Insights: 48 (mobile)
    - Lighthouse: 58 (mobile)
 - Minifying and combining CSS and JS files
    - PageSpeed Insights: 37 (mobile)
    - Lighthouse: 58 (mobile)

---


## [2.0.1] - 2026-12-31

### Added

- `deploy.py`: builds the theme locally and sends it to staging or live

### Removed

- `public/build/` is not tracked in Git
- `.bak` files are not tracked in Git


## [2.0.0] - 2026-12-31

Local environment moved to Docker, and the theme's framework and build tools upgraded. No intended design or content changes.

### Added

- Docker local environment: WordPress (PHP 8.3), MySQL, phpMyAdmin, Caddy, Node 22, WP-CLI and Composer
- `vite.config.js` and `postcss.config.cjs`

### Changed

- Build tool: Bud 6.24 (webpack) replaced by Vite 8. Compiled files are now in `codigo/public/build/`
- `roots/acorn` updated from `^3.3` to `^6.0` (Laravel 9 to Laravel 13). **PHP 8.3 or higher is now required**
- `log1x/acf-composer` updated to `^3.4.8` and `log1x/sage-directives` to `^2.0.7`
- Composer platform set to PHP 8.3.6, to match the production server
- `functions.php`: Acorn now starts with `Application::configure()`
- `app/setup.php`: theme and block editor assets are loaded with Vite, and `ajaxObject` is printed with `wp_add_inline_script()`
- `resources/scripts/editor.js`: block filters, variations and styles are registered without Bud
- `theme.json` is now the base file. The final version, with the Tailwind colours and font sizes, is generated in `public/build/assets/`
- Tailwind CSS stays on version 3

### Removed

- Bud: `bud.config.js`, its npm packages and its old compiled files in `codigo/public/`
- `public/hot` is not tracked in Git

### Security

- `squizlabs/php_codesniffer` (development only) updated from `3.7.2` to `^3.13.6` to fix CVE-2026-67434



## [1.5.6] - 2026-11-05

### Fixed

- PHP vulnerabilities CVE-2026-109618 and CVE-2026-109619  


## [1.5.5] - 2026-06-03

### Fixed

 - Guide post splitter PHP function

 - Mute jQuery Migrate warnings in the console

 - PHP warnings due some no defined variables in the blade template.


## [1.5.4] - 2026-05-20

### Updated

 - Arrow buttons aspect ratio.

## [1.5.3] - 2026-05-19

### Updated

 - `wayPoint.js` updated to wait until the DOM is fully loaded before initializing.
 - Image horizontal alignment in guide articles
 - Arrow buttons aspect ratio.

## [1.5.2] - 2026-05-19

### Updated

 - Video controls on Home hero clickable
 - Mute jQuery Migrate warnings in the console


## [1.5.1] - 2026-05-19

### Added

 - CRON job to save backups in Storage

## [1.5.0] - 2026-05-19

### Added

 - Custom Admin Notice Hider Plugin
 

## [1.4.4] - 2026-04-28

### Added

 - Compiled Files


## [1.4.3] - 2026-04-28

### Updated

- [Blog: Update CSS](https://app.asana.com/1/355454733208534/project/1205883672693964/task/1211670260330560) 
   - Removing bad CSS added by another developer which was broken the blog post layout.
   - Bringing back the original title sizes:
    - Big desktops:
      - H1: 75px
      - H2: 45px
      - H3: 37px 
      - H4: 28px 
      - H5: 20px 

## [1.4.2] - 2025-11-17


### Fixed

 - [Pop-ups: Fatal error](https://app.asana.com/1/355454733208534/project/1205883672693964/task/1211966554863589)

The issue was caused by recent updates to the following plugins, which were breaking the custom pop-up functionality we implemented:

* **Popup Builder Block**
* **Gutenkit**

To prevent this from happening again, we created a **must-use plugin (MU plugin)** that disables update notifications for these specific plugins, ensuring they cannot be updated accidentally via the WordPress admin.

The file is located at:

```
wp-content/mu-plugins/disable-plugin-updates.php
```

### Updated

- Add 'edit_posts' capability to allow editing pop-ups for non-admin users

## [1.4.1] - 2025-07-18

### Updated

- [Partnerships](https://app.asana.com/1/355454733208534/project/1205883672693964/task/1210844545800042) Add featured field to partner post type

## [1.4.0] - 2025-07-18

### Add

- [Partnerships](https://app.asana.com/1/355454733208534/project/1205883672693964/task/1210844545800042)



## [1.3.2] - 2025-07-18

### Fixes

- Add gap classes

## [1.3.1] - 2025-05-16

### Fix

 - Home full video
 - Home full mobile carousel

### Updated

- Update Libraries
  - `@roots/bud` to `6.24.0`
  - `log1x/acf-composer` to `^3.4`



## [1.3.0] - 2025-05-16

### Added

 - [Hover effect text Plugin](https://app.asana.com/1/355454733208534/project/1205883672693964/task/1210170152146269)


## [1.2.13] - 2025-03-21

### Added

Add custom mime types for font uploads and SVGs


## [1.2.12] - 2025-03-18

### Added

- [Services Updates](https://app.asana.com/0/1205883672693964/1209463884189825) CTAs

- [Services Updates](https://app.asana.com/0/1205883672693964/1209463884189825) Accordion

### Update

- [Header -> Menu](https://app.asana.com/0/1205883672693964/1207312190692564) Make menu background opacity 100 on hover

### Fix

- a tag: no underlined globally


## [1.2.11] - 2025-03-05

### Fix

- [SEO Issue -> Pagination links](https://app.asana.com/0/1205883672693964/1209576838861147)


## [1.2.10] - 2025-03-05

### Updated

- [Single posts -> Jump Menu](https://app.asana.com/0/1205883672693964/1209576838860989) 
- [Single posts -> Bullet points in lists](https://app.asana.com/0/1205883672693964/1209576838860997) 

## [1.2.9] - 2025-02-19

### Fix

- [Fix: Project Features]The Projects Features Strategies and Residents are still not showing up properly. I selected only SA, it shows all 4 strategies, same for Residents. 


## [1.2.8] - 2025-02-14

### Updated

- [Webinar Pop-up Banner](https://app.asana.com/0/1205883672693964/1209330213886840) Add cookie validation for popup


## [1.2.7] - 2025-02-13

### Updated

- [Webinar Pop-up Banner](https://app.asana.com/0/1205883672693964/1209330213886840) Remove Gutenkit menu


## [1.2.6] - 2025-02-11

### Updated

   - [Webinar Pop-up Banner](https://app.asana.com/0/1207467092964715/1209343323865700) 
        - [TS: Webinar Pop-up Banner](https://app.asana.com/0/1205883672693964/1209330213886840) 



## [1.2.5] - 2025-02-11

### Updated

   - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 
    - Full-screen carousel


## [1.2.4] - 2025-02-10

### Updated

   - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 
    - Hero video position
    - Control position

## [1.2.3] - 2025-02-04

### Updated

   - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 
    - Autoplay video
    - Retray to autoplay video 3 times

## [1.2.2] - 2025-02-04

### Updated

   - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 
    - Fix mute/unmute button
    - set/get Volume debug code

## [1.2.1] - 2025-02-03

### Updated

 - Videos
 
    - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 

    - [Video Block](https://app.asana.com/0/1205883672693964/1209224276867084) 


## [1.2.0] - 2025-01-31

### Updated

 - Videos
 
    - [Home Hero](https://app.asana.com/0/1205883672693964/1205883680745805) 

    - [Video Block](https://app.asana.com/0/1205883672693964/1209224276867084) 


## [1.1.5] - 2025-01-24

### Updated

 - [Preloader: Logo animation](https://app.asana.com/0/1205883672693964/1205883680745772) 

### Fixed

 - [Bugs: Wrong "Units" data in Project Features](https://app.asana.com/0/1205883672693964/1209233850990177) 

## [1.1.4] - 2025-01-23

### Updated

 - [Guides: List View](https://app.asana.com/0/1205883672693964/1205883680745814) Add list similar to the Training section
   - [Codigo](https://app.asana.com/0/1207467092964715/1209205823943808) 
   - Extend the link to the whole row
   - Category tags aligned to left
   - Remove switcher in mobile


## [1.1.3] - 2025-01-20

### Updated

 - [Guides: Left Column](https://app.asana.com/0/1205883672693964/1208988462560401) 
   - Move "Switch Colour" block below the profile card
   - Add "Popular Topics"
   - Move Classes block (HMO, Flats, etc...) form the top to the right column
   - Add animated gif to the top of the right column
   - Add a "Move Up" arrow to the right column


## [1.1.2] - 2025-01-19

### Updated

 - [Projects Updates](https://app.asana.com/0/1205883672693964/1205883680745808) Sidebar position

 - [Calculators: Quick access menu](https://app.asana.com/0/1205883672693964/1209001004419053) Sidebar position

## [1.1.1] - 2025-01-17

### Updated

 - [Projects Updates](https://app.asana.com/0/1205883672693964/1205883680745808) Project single page sidebar

  - [Projects Updates: Project Details](https://app.asana.com/0/1205883672693964/1209107181263205)

 

## [1.1.0] - 2025-01-17

### Updated

 - [Calculators: Mortgage Calculator](https://app.asana.com/0/1205883672693964/1208991670558450) 

  - [Calculators: Quick access menu](https://app.asana.com/0/1205883672693964/1209001004419053) 

 
 ### Fixed

 - Poet File


## [1.0.7] - 2025-01-14

### Updated

 - Title with arrow (mobile)

### Fixed

 - Meet the Team block (mobile)

 - [Bugs: Portfolio Builder Button (Mobile)](https://app.asana.com/0/1205883672693964/1208924705040322) 




## [1.0.6] - 2025-01-14

### Fixed

[Bugs: Wrong OG data is Webinars page](https://app.asana.com/0/1205883672693964/1209148237754087) 


## [1.0.5] - 2024-12-20

### Updated

[Calculators -> VAT Calculator](https://app.asana.com/0/1205883672693964/1208996590392681) Increase the space between the title and the subheading

[Calculators -> Stamp Duty Calculator](https://app.asana.com/0/1205883672693964/1208996590392684) Increase the space between the title and the subheading


[Guides -> Add New Header to all posts](https://app.asana.com/0/1205883672693964/1208988462560405) 

[Guides -> Colour Toggle](https://app.asana.com/0/1205883672693964/1209015514448116) Change it from 'Switch Colour' to 'Background Colour'



## [1.0.4] - 2024-12-19

### Updated

[404](https://app.asana.com/0/1205883672693964/1208988457333069)



## [1.0.3] - 2024-12-17

### Updated

[Bugs ->Illustrations Mobile View](https://app.asana.com/0/1205883672693964/1208924705040328)

[Bugs -> Mobile Menu](https://app.asana.com/0/1205883672693964/1208924705040325)

## [1.0.2] - 2024-12-03

### Updated
 
#### Performance tests: https://staging.hmo-architects.com/

- Remove unused CSS and JS
 - Whithout minifying CSS and JS files
    - PageSpeed Insights: 41 (mobile)
    - Lighthouse: 58 (mobile)
 - Minifying CSS and JS files but no combining
    - PageSpeed Insights: 48 (mobile)
    - Lighthouse: 58 (mobile)
 - Minifying and combining CSS and JS files
    - PageSpeed Insights: 37 (mobile)
    - Lighthouse: 58 (mobile)

## [1.0.1] - 2024-11-29

### Updated
 
- Replace `<img>` tags with `<picture>` tags (to take advantage of WebP images)


## [1.0.0] - 2024-11-29

### Go Live



## [0.6.9] - 2024-11-29

### Fixed

 - [Mobile: Illustrations](https://app.asana.com/0/1205883672693964/1208870934480578)


 - [Careers: Empty Module Text](https://app.asana.com/0/1205883672693964/1208870934480564)


 - [Projects Location SEO](https://app.asana.com/0/1205883672693964/1208824594039821)
  - No loading the fields correctly



## [0.6.8] - 2024-11-29

### Updated


 - [Projects Location SEO](https://app.asana.com/0/1205883672693964/1208824594039821)
  - Reseting filters



## [0.6.7] - 2024-11-29

### Updated


 - [Guide Posts: place Jump Menu below the first paragraph](https://app.asana.com/0/1205883672693964/1208863041861518)


 - [Blog | Blog post quick changes](https://app.asana.com/0/1205883672693964/1208737937475295)
    - links in text: not bold + underline
    - jump to links: not bold + no underline + letterspacing 0.5px




## [0.6.6] - 2024-11-28

### Updated


 - [Projects Location SEO](https://app.asana.com/0/1205883672693964/1208824594039821)



## [0.6.5] - 2024-11-26

### Updated

  - [Guide Posts: Dark Background](https://app.asana.com/0/1205883672693964/1208858478520581)

 - [Guide Posts: Jump Menu](https://app.asana.com/0/1205883672693964/1208837622634167)

  - [Guide Posts: Author profile in mobile version](https://app.asana.com/0/1205883672693964/1208837626048149)

### Fixed

 - Close modal button removed from member single page

 - Wrong navigation in single custom post types



## [0.6.4] - 2024-11-24

### Updated


 - [Number counter speed](https://app.asana.com/0/1205883672693964/1208824329826725)

 - [Guides: Toggle Colour box](https://app.asana.com/0/1205883672693964/1208784439805893)

 - [Guides: Text not showing](https://app.asana.com/0/1205883672693964/1208824334449774)

 - [Guides: Open Tag List](https://app.asana.com/0/1205883672693964/1208824334449781)

 - [Guides: Move Animation](https://app.asana.com/0/1205883672693964/1208824334449796)

 - [VAT Calculator: Text Update](https://app.asana.com/0/1205883672693964/1208824334449819)


## [0.6.3] - 2024-11-24

### Updated


 - [Post & Projects filters](https://app.asana.com/0/1207467092964715/1208784082496105) Add selected label to guides & add remove active label functionality
    - [TM: Post & Projects filters](https://app.asana.com/0/1205883672693964/1208784437380125)


## [0.6.2] - 2024-11-21

### Updated


 - [Post & Projects filters](https://app.asana.com/0/1207467092964715/1208784082496105) Add selected label to posts filters
    - [TM: Post & Projects filters](https://app.asana.com/0/1205883672693964/1208784437380125)
    

## [0.6.1] - 2024-11-20

### Updated

 - [JumpTo menu scroll in Guides](https://app.asana.com/0/1207467092964715/1208789217570368) Add scroll to sidebar in the single posts template
    - [TM: JumpTo menu scroll in Guides](https://app.asana.com/0/1205883672693964/1208784439805888)



## [0.6.0] - 2024-11-19

### Updated


- [Small Laptops](https://app.asana.com/0/1205883672693964/1208754695037569) 


## [0.5.46] - 2024-11-19

### Updated

- [Guides: Portfolio Builder Button BG Colour](https://app.asana.com/0/1205883672693964/1208795854730936) 



## [0.5.45] - 2024-11-19

### Updated

- [Developer Tools Updates](https://app.asana.com/0/1205883672693964/1208784437380118) 
     - Deal Analyser (First half)


## [0.5.44] - 2024-11-19

### Updated

- [Developer Tools Updates](https://app.asana.com/0/1205883672693964/1208784437380118) 
     - VAT Calculator
     - Stamp Duty Calculator



## [0.5.43] - 2024-11-19

### Updated

 - [Post & Projects filters](https://app.asana.com/0/1207467092964715/1208784082496105) The rollover should be a black stroke around the button rather than under the text


## [0.5.42] - 2024-11-19

### Updated

 - [Guide left hand tags](https://app.asana.com/0/1207467092964715/1208789217570364) Fix filtering by tag in the guides
    - [TM: Guide left hand tags](https://app.asana.com/0/1205883672693964/1208784437380130)



## [0.5.41] - 2024-11-19

### Updated

 - [Post & Projects filters](https://app.asana.com/0/1207467092964715/1208784082496105) Change hover effect of filters in projects and posts
    - [TM: Post & Projects filters](https://app.asana.com/0/1205883672693964/1208784082496097)


## [0.5.40] - 2024-11-19

### Updated

 - [Guides: Toggle Colour box](https://app.asana.com/0/1207467092964715/1208789217570376) Change color toggle position and set dark mode as default for post
    - [TM: Guides: Toggle Colour box](https://app.asana.com/0/1205883672693964/1208784439805893)



## [0.5.39] - 2024-11-19

### Updated

- [Developer Tools Updates](https://app.asana.com/0/1205883672693964/1208784437380118) Mortgage Calculator

## [0.5.38] - 2024-11-18

### Updated

- [Guides grid](https://app.asana.com/0/1205883672693964/1208784439805895) When scroll reaches bottom of the page, load more posts

- [Guides: Read time bold orange](https://app.asana.com/0/1205883672693964/1208784439805883) 

- [Homepage -> Hero](https://app.asana.com/0/1205883672693964/1207312185548745)  Update homepage animation


## [0.5.37] - 2024-11-18

### Updated

 - [Search Bar](https://app.asana.com/0/1207467092964715/1208784082496100) Add changes to the search results list
    - [Search Bar](https://app.asana.com/0/1205883672693964/1208784082496092) 




## [0.5.36] - 2024-11-17

### Updated

- [About -> Careers: Upload PDF](https://app.asana.com/0/1205883672693964/1208737943957889) 


## [0.5.35] - 2024-11-16

### Updated

- [New logo](https://app.asana.com/0/1205883672693964/1208747582650098) 


## [0.5.34] - 2024-11-15

### Updated

- [About -> Header](https://app.asana.com/0/1205883672693964/1207312190692711) The image at the top of about isn't running full width


## [0.5.33] - 2024-11-14

### Fixed

- [Small Laptops](https://app.asana.com/0/1205883672693964/1208754695037569)  


## [0.5.32] - 2024-11-13

### Updated

- [Homepage -> Hero](https://app.asana.com/0/1205883672693964/1207312185548745)  is it possible for the hover/mouse enter to trigger the GIF to start all over again, rather than only play when the mouse is hovering?



## [0.5.31] - 2024-11-13

### Updated

 - [Projects](https://app.asana.com/0/1205883672693964/1207312190692817) Add hover state colours to filters



## [0.5.30] - 2024-11-13

### Updated

 - [Webinars ](https://app.asana.com/0/1205883672693964/1207312190692828)  Add colour to register button 



## [0.5.29] - 2024-11-13

### Updated

 - [Blog -> Add colour to "Classes" filters ](https://app.asana.com/0/1207467092964715/1208741782540813) Add hover color to classes buttons
    - [TM: Blog -> Add colour to "Classes" filters ](https://app.asana.com/0/1205883672693964/1208737614329534) 


## [0.5.28] - 2024-11-13

### Updated

 - [Homepage -> Hero](https://app.asana.com/0/1207467092964715/1208697436314474) Change gif image block functionality
    - [TM: Homepage -> Hero](https://app.asana.com/0/1205883672693964/1207312185548745) 



## [0.5.27] - 2024-11-12

### Updated

 - [Grid Scroll updates](https://app.asana.com/0/1205883672693964/1208745444144683) 



## [0.5.26] - 2024-11-11

### Updated

 - [Blog post left column updates](https://app.asana.com/0/1205883672693964/1208739908875236) 


## [0.5.25] - 2024-11-11

### Updated

 - [About -> People Grid](https://app.asana.com/0/1207467092964715/1208741213176001) Change people layout
    - [TM: About -> People Grid](https://app.asana.com/0/1205883672693964/1207312190692723)


## [0.5.24] - 2024-11-07

### Updated

 - [Resources -> Deal Analyser Arrow](https://app.asana.com/0/1207467092964715/1208741213175995) 
    - Add bottom arrow to deal analyzer calculator
    - Update field title
    - [TM: Resources -> Deal Analyser Arrow](https://app.asana.com/0/1205883672693964/1207312190692786)


## [0.5.23] - 2024-11-12

 - [Blog post quick changes](https://app.asana.com/0/1205883672693964/1208737937475295)
    - Increase the subheading size to 32px 
    - Add all button next to the status filter, which essentially acts as a 'back to blog' button
    - Add the read time under the title
    - Bold Orange hyperlinks
    - Open up the line spacing from  26px to 32px
    - Extend line width from 780px to 980px

## [0.5.22] - 2024-11-11

 - [Blog "Dark" mode](https://app.asana.com/0/1205883672693964/1208701470133173)
  - Effect extended to `<main>` tag

## [0.5.21] - 2024-11-07

### Fixed

 - [TM: Projects -> Projects Grids](https://app.asana.com/0/1207467092964715/1208714738577576) Fix projects grid when filtering
    - [TM: Projects -> Projects Grids](https://app.asana.com/0/1205883672693964/1208188194253311)


## [0.5.20] - 2024-11-07

### Updated

- [Services -> Body](https://app.asana.com/0/1205883672693964/1207312190692661) Revert the text change size on the services page – they've got a lot more words now than the original design so the big size doesn't work


## [0.5.19] - 2024-11-07

### Updated

 - [Projects -> Projects Grids](https://app.asana.com/0/1205883672693964/1208188194253311) 
     - Auto-load of the grid triggers sooner


## [0.5.18] - 2024-11-07

### Updated

 - [Services](https://app.asana.com/0/1205883672693964/1207312190692658) 
     - Update the card illustration block to fit better in small screens
     - Make the whole button clickable and not just the text



## [0.5.17] - 2024-11-07

### Fixed

 - [Javascript bugs](https://app.asana.com/0/1207467092964715/1208697441412385) Change jquery scroll event


## [0.5.16] - 2024-11-07

### Updated

 - [Homepage -> Hero](https://app.asana.com/0/1207467092964715/1208697436314474) Add new block for gif and image swapping
    - [TM: Homepage -> Hero](https://app.asana.com/0/1205883672693964/1207312185548745)



## [0.5.15] - 2024-11-07

### Updated

 - [About -> People Feedback](https://app.asana.com/0/1207467092964715/1208697441412368) Change members layout & modal image aspect ratio
    - [TM: About -> People](https://app.asana.com/0/1205883672693964/1207312190692723)



## [0.5.14] - 2024-11-07

### Updated

 - [Homepage -> Property Portfolio](https://app.asana.com/0/1207467092964715/1207501990726178) Fix top space to arrow in cards with title & arrow
    - [TM: Homepage -> Property Portfolio](https://app.asana.com/0/1205883672693964/1207312190692533)


## [0.5.13] - 2024-11-07

### Updated

 - [Services -> Body](https://app.asana.com/0/1207467092964715/1207502170122511) Add default font-size to services & projects
    - [TM: Services -> Body](https://app.asana.com/0/1205883672693964/1207312190692661)


## [0.5.12] - 2024-11-06

### Updated

 - [Resources -> Deal Analyser](https://app.asana.com/0/1207467092964715/1208697441412385) Change deal analyser calculator
    - [TM: Resources -> Deal Analyser](https://app.asana.com/0/1205883672693964/1207312190692779)


## [0.5.11] - 2024-11-06

### Updated

 - [Projects -> Project Homepage Block](https://app.asana.com/0/1207467092964715/1208697441412357) Repeat tag pattern in projects
    - [TM: Projects -> Project Homepage Block](https://app.asana.com/0/1205883672693964/1208225496077903)
    - [TM: Projects -> Projects Grid](https://app.asana.com/0/1205883672693964/1208188194253311)


## [0.5.10] - 2024-11-05

### Updated

 - [Blog > Blog post ("guide" post)](https://app.asana.com/0/1205883672693964/1207312190692819)    
    - Rebuild jump menu repeater
    - More space added between the headers on the jump menu 
    - A bit more space added above the headings (about 1.5x) 

- [Blog](https://app.asana.com/0/1205883672693964/1207312190692801) 
    - Little space between the bottom of the GIF and 'Tags' added

## [0.5.9] - 2024-11-05

### Updated

 - [Blog > Blog post ("guide" post)](https://app.asana.com/0/1205883672693964/1207312190692819) 
    - Fix top filter menu

## [0.5.8] - 2024-11-05

### Updated

- [Floating blocks](https://app.asana.com/0/1205883672693964/1207312190692737)
    - Added colours to star buttons and remove background colour on hover

- [Header -> Menu](https://app.asana.com/0/1205883672693964/1207312190692564) 
    - New general option in CMS to set the menu background colour

### Fixed

- There seems to be a bug where the menu text flashes up on loading the homepage


## [0.5.7] - 2024-11-04

### Updated

 - [Blog Post](https://app.asana.com/0/1205883672693964/1207312190692819) 
    - Table matches the width of the text column
    - Change link styling to bold orange
    - Add space before titles. 
    - Change the read time to black
    - Can we add the background colour change option
    - Can we add the GIF to the left column, attached 
 
 - [Blog Index](https://app.asana.com/0/1205883672693964/1207312190692801) 
    - Little animation on the sidebar


## [0.5.6] - 2024-11-04

### Updated

- [Header -> Menu](https://app.asana.com/0/1205883672693964/1207312190692564) 
    - Line spacing on the secondary menu reduced.
    - Fade to the colour on open added
    - Latest Post dynamic menu item added


### Fixed

- [Header -> Menu](https://app.asana.com/0/1205883672693964/1207312190692564) Hover effect fixed


## [0.5.5] - 2024-10-31

### Updated

 - [Blog Post](https://app.asana.com/0/1205883672693964/1207312190692819) 
    - Increase the body copy size to 18px with 26px
    - Title size to 28px on 32px and remove the mid-size of 25px
    - New table design
    - New blockquote design
    -  can we widen the text by a grid column either side?

 - When scrolling down, the post tags are being hidden by the menu bar.


## [0.5.4] - 2024-10-30

### Updated

 - [Resources -> New Design for Tool pages](https://app.asana.com/0/1207467092964715/1208617577108387) Translate Deal Analyser to British English
    - [TM: Resources -> New Design for Tool pages](https://app.asana.com/0/1205883672693964/1207312190692779)

## [0.5.3] - 2024-10-30

### Hotfix

- PHP Fatal error:  Uncaught Error: Attempt to assign property "permalink" on false in codigo/app/Blocks/PostCards.php:177


## [0.5.2] - 2024-10-30

### Updated

 - [Resources -> New Design for Tool pages](https://app.asana.com/0/1207467092964715/1208617577108387) Modify deal analyzer calculator
    - [TM: Resources -> New Design for Tool pages](https://app.asana.com/0/1205883672693964/1207312190692779)

## [0.5.1] - 2024-10-29

### Blog Migration

 - [Blog -> Migration](https://app.asana.com/0/1205883672693964/1208259108347210) 
        - Move Tags to Classes
        - Main Category
        - Sidebar Menu 


## [0.5.0] - 2024-10-17

### Blog Migration

 - [Blog -> Migration](https://app.asana.com/0/1205883672693964/1208259108347210) 
    - Added Post permalinks
    

## [0.4.8] - 2024-10-28

### Updated

 - [Portfolio](https://app.asana.com/0/1207467092964715/1207501679528642) Add custom logo and menu to layout options
    - [TM: Portfolio](https://app.asana.com/0/1205883672693964/1207312190692690)

- [TM: Resources -> New Design for Tool pages](https://app.asana.com/0/1205883672693964/1207312190692779) Card Simple Arrow


## [0.4.7] - 2024-10-25

### Updated

 - [Resources -> New Design for Tool pages](https://app.asana.com/0/1207467092964715/1208617577108387) Modify calculator block & add calculator page template
    - [TM: Resources -> New Design for Tool pages](https://app.asana.com/0/1205883672693964/1207312190692779)



## [0.4.6] - 2024-10-15

### Updated

 - [Add sidebar filters to guides page](https://app.asana.com/0/1207467092964715/1207502422919329) Slide up accordions when reset filters
    - [TM: Add sidebar filters to guides page](https://app.asana.com/0/1205883672693964/1207355583163053)


 - [Arrow button](https://app.asana.com/0/1207467092964715/1208516405488244) Extend arrow link in Last Blog block
    - [TM: Arrow button](https://app.asana.com/0/1205883672693964/1207966637758952)
    


## [0.4.5] - 2024-10-14

### Updated

 - [Arrow button](https://app.asana.com/0/1207467092964715/1208516405488244) Add new style to groups for arrow hover style
    - [TM: Arrow button](https://app.asana.com/0/1205883672693964/1207966637758952)
    - Extend arrow link to the whole element
    - Change title from "With Arrow" to "Extend Arrow" in block style
    - Added same style to column block



## [0.4.4] - 2024-10-14

### Updated

 - [Add sidebar filters to guides page](https://app.asana.com/0/1207467092964715/1207502422919329) Add term select for project cards block
    - [TM: Add sidebar filters to guides page](https://app.asana.com/0/1205883672693964/1207355583163053)




## [0.4.3] - 2024-10-14

### Updated

 - [Services -> Project Case Studies](https://app.asana.com/0/1207467092964715/1207502170122521) Add term select for project cards block
    - [Services -> Project Case Studie](https://app.asana.com/0/1205883672693964/1207312190692663)
    - [About -> Project Case Studie](https://app.asana.com/0/1205883672693964/1207312190692755)



## [0.4.2] - 2024-10-10

### Added

 - [Projects -> Projects Order](https://app.asana.com/0/1207467092964715/1208516405488267) Add functionality for sorting in project page
    - [Projects -> Projects Order](https://app.asana.com/0/1205883672693964/1208417192794602)
    - Display HTML in the projects taxonomy description



 - [Services -> Project Case Studies](https://app.asana.com/0/1207467092964715/1207502170122521) Add new Project cards block
    - [Services -> Project Case Studie](https://app.asana.com/0/1205883672693964/1207312190692663)
    - [About -> Project Case Studie](https://app.asana.com/0/1205883672693964/1207312190692755)



## [0.4.1] - 2024-10-09

### Added

 - [About-> Careers](https://app.asana.com/0/1205883672693964/1207923234375756) 
    - e2PDF plugin
    - Shortcode for Careers PDFs
    - ACF Block to show download button


## [0.4.0] - 2024-10-08

### Added

 - [Learn -> Webinars](https://app.asana.com/0/1205883672693964/1207312190692828) Add Eventbrite API

## [0.3.14] - 2024-10-03

### Added

 - [Resources -> Deal Analyser](https://app.asana.com/0/1207467092964715/1207502170725665) Add Deal Analyser calculator
    - [TM:Resources -> Deal Analyser](https://app.asana.com/0/355454733208540/1207312190692786)


## [0.3.13] - 2024-10-01

### Added

 - [Resources -> Stamp Duty Calculator](https://app.asana.com/0/1207467092964715/1207502170725658) Add stamp duty calculator
    - [TM:Resources -> Stamp Duty Calculator](https://app.asana.com/0/355454733208540/1207312190692785)



 - [Resources -> VAT Calculator](https://app.asana.com/0/1207467092964715/1207502170725651) Add VAT calculator
    - [TM:Resources -> VAT Calculator](https://app.asana.com/0/1205883672693964/1207312190692784)



 - [Resources -> Mortgage Calculator](https://app.asana.com/0/1207467092964715/1208376446992997) Add calculator block & vue component for mortgage calculator
    - [TM:Resources -> Mortgage Calculator](https://app.asana.com/0/1205883672693964/1207312190692782)


## [0.3.12] - 2024-09-24

### Fixed

 - Permalinks:
    - Posts: `/guides/%category%/%postname%/`
    - Projects: `/projects/%project_location%/%project/`
    - Careers: `/career/%career%/`

### Added

 - [Blog -> Author](https://app.asana.com/0/1207467092964715/1208376446992997) Add Author page and link it to posts
    - Change title from "Member" to "Author" in post edition page
    - [TM:Blog -> Blog post ("guide" post)](https://app.asana.com/0/1205883672693964/1207312190692819)


## [0.3.11] - 2024-09-23

### Added

 - [Projects -> Filtering](https://app.asana.com/0/1207467092964715/1208375995461437) Add new taxonomy filter for projects
    - [TM: Projects -> Filtering](https://app.asana.com/0/1205883672693964/1208259108347204)


## [0.3.10] - 2024-09-12

### Added

 - [Training](https://app.asana.com/0/1207467092964715/1208268741186390) Add training CPT & template
 	 - [TM link](https://app.asana.com/0/1205883672693964/1207312190692832)


### Changed

 - [Top Link Nav Follow Down the Page](https://app.asana.com/0/1207467092964715/1208233269307254) Add changes to scroll header and buttons
 	 - [TM link](https://app.asana.com/0/1205883672693964/1208222019922744)


## [0.3.9] - 2024-09-11

### Changed


 - [Blog](https://app.asana.com/0/1205883672693964/1207312190692801) Blog's colour palette:
	 - the filters should follow the same styling as the projects
	 - the block on the learn page (first screenshot) the tags can have a
   yellow box
	 - Once in the blog, can the background be white, the tags can be the
   dark grey/beige (D9D3CD) and the boxes with type in can be the
   lighter beige
	 - Body copy to stay at 16px, but can you increase the line spacing to
   24px
	 - subtitles to be increased to a size of 28px with a line spacing of
   32px


- [Projects -> Projects Grid](https://app.asana.com/0/1205883672693964/1208188194253311) Trigger View more when scrolling


- [Loading Style](https://app.asana.com/0/1205883672693964/1208202534870078) Add loading effects


- [Strategiers -> Past works](https://app.asana.com/0/1205883672693964/1207312190692626) Update title cards to display images with different dimensions


- [Homepage -> Development Strategies](https://app.asana.com/0/1205883672693964/1207312185548746) Update cards to display images with different dimensions



## [0.3.8] - 2024-09-10

### Changed

- [Top links](https://app.asana.com/0/1207467092964715/1207501792504739) Add custom fields for colors of the two header buttons

- [Top Link Nav Follow Down the Page](https://app.asana.com/0/1207467092964715/1208233269307254) Add functionality to preserve navigation when scrolling

- [Project Single Page](https://app.asana.com/0/1207467092964715/1207987578426896) Add back to projects button in single template for projects


## [0.3.7] - 2024-09-04

### Changed

- Add CPT for careers, custom block and single template

## [0.3.6] - 2024-09-03

### Changed

- [Tools](https://app.asana.com/0/1205883672693964/1207853388026996) 
    - Fix calculation modules height
    - Rollover applied to the cards (`card-simple-arrow`)



## [0.3.5] - 2024-09-02

### Changed

- [Homepage -> Projects looping](https://app.asana.com/0/1205883672693964/1208188194253311) Fix cards height in the homepage projects slider


## [0.3.4] - 2024-08-29

### Changed

- [Projects -> Location pages](https://app.asana.com/0/1205883672693964/1208181873461073) Add custom title to project location pages

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Javascript functions to udpate URLs and filters display in closing filters

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Javascript functions to udpate URLs on filtering


## [0.3.3] - 2024-08-29

### Fixed

- [Header -> Top Links](https://app.asana.com/0/1205883672693964/1207312190692776) Hover effect fixed

-  Mobile menu background

### Added

- [Projects -> Location pages](https://app.asana.com/0/1205883672693964/1208181873461073) New Project Location Pages


### Changed

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Make projects taxonomies required, and update some of them to allow only one value

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) New Featured Project Block

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Updates on Project and Porject Loaction URLs


## [0.3.2] - 2024-08-28

### Changed

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Updates on taxonomy labels

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Changed Projects Service taxonomy

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Changed Projects Build taxonomy name and slug to Category

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Changed Projects Units taxonomy

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Changed Projects Tags taxonomy name to Strategy

## [0.3.1] - 2024-08-22

### Fixed

- Remove packageManager from `package.json` to avoid conflicts with other developer's environemnts



## [0.3.0] - 2024-08-22

### Changed

- New Staging Environment: https://staging.hmo-architects.com/

- New Storage Server: https://hmo-storage.ams3.digitaloceanspaces.com/


## [0.2.9] - 2024-08-21

### Fixed

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Change styles of active tag in projects

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) General fixes to the projects template


## [0.2.8] - 2024-08-19

### Fixed

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) JS error caused by isotope


## [0.2.7] - 2024-08-16

### Changed


- [Header -> Menu](https://app.asana.com/0/1205883672693964/1207312190692564) Items and images


- [Services -> Main Page](https://app.asana.com/0/1205883672693964/1207312190692658) Card illustration hover colour
    - Use *Heading Colour* to set the hover colour


- [Project Single page](https://app.asana.com/0/1205883672693964/1208075687105874) Change top menu colour


- [About -> People](https://app.asana.com/0/1205883672693964/1207312190692723) Change background colour


## [0.2.6] - 2024-08-15

### Added

- [Portfolio -> Main Page](https://app.asana.com/0/1205883672693964/1207312190692690) 
    - [Header](https://app.asana.com/0/1205883672693964/1207312190692693) Colour palette updated
    - [Main sections](https://app.asana.com/0/1205883672693964/1207312190692694) New Card Image Arrow added
    - [ Body](https://app.asana.com/0/1205883672693964/1207312190692695) New body added


### Fixed

- [Learn -> Mentoring](https://app.asana.com/0/1205883672693964/1207312190692834) 
    - Columns `no-gap` class updated
    - Form style updated


### Changed

- [Colour palette](https://app.asana.com/0/1205883672693964/1207923237095005) 
    - Menu
    - Search bar
    - Form submit buttons
    - Footer

- [General rules for buttons and boxes](https://app.asana.com/0/1205883672693964/1207966637758952) 
    - `cover.is-style-wrapper` padding updated
    - Buttons hover colour


- [Top links](https://app.asana.com/0/1205883672693964/1207312190692776) New top links



## [0.2.5] - 2024-08-15

### Added

- [Homepage -> Why choose us?](https://app.asana.com/0/1205883672693964/1207312190692530)
    - New counters blocks (ACF)
    - [Waypoints] (http://imakewebthings.com/waypoints/) library installed


## [0.2.4] - 2024-08-15


### Changed

- [Colour palette](https://app.asana.com/0/1205883672693964/1207923237095005) New colour palette


- Card image pattern

- Button staret colours update


## [0.2.3] - 2024-08-15

### Changed

- [Project Single Page](https://app.asana.com/0/inbox/355454733208538/1207987578426896/1208046377800889) Add block for related project, add single template base for projects and add additional custom fields for projects


- [Project Single Page](https://app.asana.com/0/inbox/355454733208538/1207987578426896/1208046377800889) Add class to body of dark/light navigation style and added project selector to related project block



## [0.2.2] - 2024-08-13

### Changed

- **Yarn** version in `package.json` updated from "yarn@4.3.0" to "yarn@4.4.0" due to conflicts in staging

## [0.2.1] - 2024-08-13

### Added

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Add filtering in listing and functionality to remove selected filters

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) Add template for projects, isotope for filtering and for grid of elments


## [0.2.0] - 2024-08-09

### Added

- [Projects](https://app.asana.com/0/1207467092964715/1207987578426872) New custom post type "Projects"

- [Projects looping](https://app.asana.com/0/1207467092964715/1207987578426869) Project section in Homepage

## [0.1.28] - 2024-07-30

### Added

- [Who are we?](https://app.asana.com/0/inbox/355454733208538/1207501990726185/1207918766631136) Add filter for aspect ratio 16:10 in cover element

- [Join Venture](https://app.asana.com/0/inbox/355454733208538/1207853541681190/1207918766631139) Update "P" size of `card-large-illustration`

## [0.1.27] - 2024-07-29

### Added

- [Portfolio -> Main Page -> header](https://app.asana.com/0/1205883672693964/1207312190692693) New button block filter to add style `medium`

- [Portfolio -> Main Page -> header](https://app.asana.com/0/1205883672693964/1207312190692693) New heading block filter to add style `5xl`


## [0.1.26] - 2024-07-26

### Added

- [General rules for buttons and boxes](https://app.asana.com/0/1207467092964715/1207852351883925) New buttons filter to add style `samesize-vertical` 

- [General rules for buttons and boxes](https://app.asana.com/0/1207467092964715/1207852351883925) New columns filter to add style `no-gap` 

- [General rules for buttons and boxes](https://app.asana.com/0/1207467092964715/1207852351883925) New button filter to add styles `large` and ` small`

- New button variations: arrows

### Changed

- [General rules for buttons and boxes](https://app.asana.com/0/1207467092964715/1207852351883925) New padding for cover block with style  `is-style-wrapper` 

- Arrow button in blog cards

## [0.1.25] - 2024-07-25

### Changed

- [Our Services](https://app.asana.com/0/1207467092964715/1207501929812900) Fix h4 font styles to make text look good


- [Header](https://app.asana.com/0/1207467092964715/1207502284755160) Title text changed

- `is-style-contain` class : `object-position` changed to  `bottom`


- [Our Experience](https://app.asana.com/0/1207467092964715/1207502282720077) Flex columns default gap updated for small screens (this affects to image captions below images)


### Added

- `whitespace-nowrap` added to default tailwind classes

## [0.1.24] - 2024-07-22

### Changed

- After the last Wordpress update, a strange default colour has been added to the background of all buttons (#32373c). This colour has been replaced by a transparent background.


## [0.1.23] - 2024-07-22

### Changed

- [New form in Holding page](https://app.asana.com/0/1205883672693964/1207759628359083) API forms removed, form embedded directly from TypeForm:  https://windsorpatania.typeform.com/to/gXGjTUFt


## [0.1.22] - 2024-07-12

### Changed

- [New form in Holding page](https://app.asana.com/0/1205883672693964/1207759628359083) Updating content


## [0.1.21] - 2024-07-10

### Added

- New folder `/cf7models` containing the Contact Form 7 models

### Changed

- [New form in Holding page](https://app.asana.com/0/1205883672693964/1207759628359083) New Holding Page version ready

## [0.1.20] - 2024-07-09

### Added

- [New form in Holding page](https://app.asana.com/0/1205883672693964/1207759628359083) Started building the forms in Contact Form 7 instead of Typeform


## [0.1.19] - 2024-07-08

### Added

- Line Top Column

- Section link list pattern

- Calculator Form

- Button Arrow Direction


## [0.1.18] - 2024-07-05

### Added

- [People](https://app.asana.com/0/1207467092964715/1207501680359242) Create People Section

- Updating readme file with some tips for `Acorn` and `Poet` errors


## [0.1.17] - 2024-07-03

### Added

- [Blog Index page](https://app.asana.com/0/1207467092964715/1207548165315672) Add remaining custom fields:
	-  `codigo/app/Fields/CategorySettings.php`
	-  `wp-content/themes/codigo/app/Fields/SidebarMenu.php`


Add remaining custom fields

## [0.1.16] - 2024-07-03

### Added

- Embed videos (youtube, Vimeo,etc..) as background in Cover Block (by default only allows Video Files saved in the Media folder)

- New Style on Embed Block to allow autoplay (loop no working yet in Youtube)


## [0.1.15] - 2024-07-01

### Added

- [Tiny Slider](https://github.com/ganlanyuan/tiny-slider) Add carousels

- Carousel Image block

### Changed

- Reorganise custom scripts in folder `codigo/resources/scripts/`

- Polish block cards pattern CSS

- Polish block cover CSS

- Move extra fields to sidebar & fix selected tag in the post filters


## [0.1.14] - 2024-07-01

### Changed

- [Blog Index page](https://app.asana.com/0/inbox/355454733208538) Add reading time to post

## [0.1.13] - 2024-06-30

### Changed

- `wp-block-columns` stacked on mobile extended to `lg` breakpoint

- `card-large-illustration` updated

- `card-illustration` updated

- `section-council-relationships` updated


### Added

- Card form pattern added

- Card Title Image pattern added

- Card Simple Image pattern added

## [0.1.12] - 2024-06-29

### Changed

- `wp-block-image` rounded updated CSS

### Added

- Contact form 7 CSS added


## [0.1.11] - 2024-06-29

### Added

- `Two Columns Hero` Pattern added


## [0.1.10] - 2024-06-28

### Added

- `LastBlogPost` added to the Gutenberg Blocks


## [0.1.9] - 2024-06-28

### Added

- `.editorconfig` added to the project

### Fixed

- Add `$post` variable to closure in `handleGetPosts()` function in `codigo/app/Controllers/Ajax.php`

- Remove wrong commas in `codigo/resources/views/partials/categories.blade.php`

## [0.1.8] - 2024-06-28

### Added

- [Blog index page](https://app.asana.com/0/1207467092964715/1207548165315672) Separate code in components

- I’ve removed the post card HTML from `index.blade.php` and include it in the VUE  component `BlogPosts.vue` (note how the extension has changed from `.js` to `.vue`)
Doing that I will be able to reutilize the HTML card anywhere on the site.

- Also I’ve separated the javascript functions for category and tags in two new files `vuecomponents/filterCategories.js` and `vuecomponents/filterTags.js`. That will allow us to use the same filters in other parts of the website (as in Projects)

- I’ve installed a new Node module: `tiny-emitter`, that is really helpful to create our own events and comunicate between JS files


## [0.1.7] - 2024-06-27

### Added

- [Blog index page](https://app.asana.com/0/1207467092964715/1207548165315672) Add filtering functionality


## [0.1.6] - 2024-06-25

### Added

- Custom Functions file

### Changed

- Category templates updated to get the bacqground colour from the custom function `getCategoryColour()`

### Fixed

- Fix category permalinks, color palette and CTAs

## [0.1.5] - 2024-06-24

### Added

- Post card: default background colour (white)


### Changed

- Holding Page: use location.replace() to reload iframe to avoid the changes to be added to window history

- Yarn version updated from "yarn@1.22.22+sha512.a6b2f7906b721bba3d67d4aff083df04dad64c399707841b7acf00f6b133b7ac24255f2652fa22ae3534329dc6180534e98d17432037ff6fd140556e2bb3137e" to "yarn@4.3.0" due to conflicts in production



## [0.1.4] - 2024-06-24

### Changed

- All tag CTAs to redirect to blog index page


## [0.1.3] - 2024-06-20

### Changed

- Blog post template styles


## [0.1.2] - 2024-06-19

### Added

- Blog index page

## [0.1.1] - 2024-06-19

### Fixed

- [Blog post](https://app.asana.com/0/1207467092964715/1207502282261918) Left column on the post page

- [Blog post](https://app.asana.com/0/1207467092964715/1207502282261918) Maximun width of the content in the post page


## [0.1.0] - 2024-06-19

### Holding page live

[HMO Architects](https://hmo-architects.com/)

## [0.0.41] - 2024-06-19

### Changed

- New CTAs to Holding Page

## [0.0.40] - 2024-06-18

### Changed

- Floating effect to Holding Page


## [0.0.39] - 2024-06-17

### Changed

-  Holding Page quick fixes

### Added

- [Single post template ](https://app.asana.com/0/1207467092964715/1207502282261918)

- Default `rounded` class

- ACF blocks

- Post cards

## [0.0.38] - 2024-06-15

### Added

- Large illustration pattern

- New system colour: silver

- Select palette colour in Holding Page

### Changed

-  Holding Page quick fixes


## [0.0.37] - 2024-06-14

### Added

- Number counter pattern

### Changed

-  [Top links](https://app.asana.com/0/1207467092964715/1207501792504739): Hover effect

- Header position absolute
   

## [0.0.36] - 2024-06-13

### Added

- Rounded boxes by default
   
### Changed

- 2xl viewport width changed from 1536px to 1300px

- Block Pattern Section Council Relationships polished

-  [Search bar updates](https://app.asana.com/0/inbox/355454733208538/1207501734297697/1207562647415044)

## [0.0.35] - 2024-06-12
   
### Added

- CHANGELOG.md added

-  [Search functions](https://app.asana.com/0/inbox/355454733208538/1207501679528619/1207548829929167)

### Changed

-  [Header](https://app.asana.com/0/inbox/355454733208538/1207501679528619/1207548829929167)

-  [Footer SCSS](https://app.asana.com/0/inbox/355454733208538/1207501679528622/1207548829929171)

## [0.0.34] - 2024-06-11
   
### Added

- Block Pattern Section Council Relationships added

- SCSS Functions added

- Block Pattern Button Star added

- Block Pattern Card Review added

## [0.0.29] - 2024-06-10
   
### Added

- Spacer block hide in screen.lg and below by default

- Footer styles added

- Block Pattern Title added

- Block Pattern Arrow added

## [0.0.25] - 2024-06-09
   
### Added

- SCSS SVGs added

- Block Pattern Card Image added

- Block Pattern Card Illustration added

- Sytem colours added to the theme

-  Block Styles: New custom styles to Gutenberg Cover Block

## [0.0.20] - 2024-06-08
   
### Added

- Removing custom form from Holding Page

- Block Styles: New custom styles to Gutenberg Spacer Block

- Remove footer from Holding Page template

- Block Styles: New custom styles to Gutenberg Group Block and Gutenberg Image Block

- Block Variations: Add CSS Grids to Gutenberg Group Block

## [0.0.15] - 2024-06-07
   
### Added

- Adding TypeForm to Holding Page

- Holding page added

- Configure collapse menu using VUE

- Add VUE

- Add Logo to the header

## [0.0.10] - 2024-06-06
   
### Added

- Add SCSS 

- Add background colour field to pages

- Install Sage Directives for use with Sage 10.

- Install ACF Composer to manage ACF 

### Changed

- Update screenshot.png

## [0.0.5] - 2024-06-05
   
### Added

- Adding ACF functions

- Adding Nextly Template files

- Setting Up Tailwind

- Setting Up Bud

- Installing Sage

- Installing Wordpress
