{{--
  Template Name: Holding Page
  see https://log1x.github.io/sage-directives-docs/usage/acf.html
--}}

<!-- /codigo/resources/views/holding-page.blade.php -->
<div id="holdingWrapper" class="min-h-screen
            relative
            overflow-hidden">
    <div id="holdingWrapperBgColour"
        class="absolute
                    h-full w-full
                    top-0 left-0
                    -z-10
                    transition-all"
        style="background-color: @field('bg_bw')" data-bgbw="@field('bg_bw')" data-bgorange="@field('bg_orange')"
        data-bggreen="@field('bg_green')"></div>
    <div id="holdingWrapperBgTopLeft" style="background-image: url(@field('bg_bw_top_left', 'url'))"
        class="absolute
                h-1/2 w-1/2
                max-w-[450px]
                top-0 left-0
                bg-no-repeat
                bg-[position:-1px_-1px]
                bg-contain
                -z-1
                transition-all
                animate-floatingtopleft"
        data-bgbw="@field('bg_bw_top_left', 'url')" data-bgorange="@field('bg_orange_top_left', 'url')" data-bggreen="@field('bg_green_top_left', 'url')"></div>
    <div id="holdingWrapperBgTopRight" style="background-image: url(@field('bg_bw_top_right', 'url'))"
        class="absolute
                h-1/2 w-1/2
                max-w-[450px]
                top-0 right-0
                bg-no-repeat
                bg-[right_center]
                bg-contain
                -z-1
                transition-all
                animate-floatingtopright"
        data-bgbw="@field('bg_bw_top_right', 'url')" data-bgorange="@field('bg_orange_top_right', 'url')" data-bggreen="@field('bg_green_top_right', 'url')"></div>
    <div id="holdingWrapperBgBottomLeft" style="background-image: url(@field('bg_bw_bottom_left', 'url'))"
        class="absolute
                h-1/2 w-1/2
                max-w-[450px]
                max-h-[350px]
                bottom-0 left-0
                bg-no-repeat
                bg-[right_bottom]
                bg-contain
                -z-1
                transition-all
                animate-floatingbottomleft"
        data-bgbw="@field('bg_bw_bottom_left', 'url')" data-bgorange="@field('bg_orange_bottom_left', 'url')" data-bggreen="@field('bg_green_bottom_left', 'url')"></div>
    <div id="holdingWrapperBgBottomRight" style="background-image: url(@field('bg_bw_bottom_right', 'url'))"
        class="absolute
                h-1/2 w-1/2
                max-w-[450px]
                max-h-[500px]
                bottom-0 right-0
                bg-no-repeat
                bg-[right_top]
                bg-contain
                -z-1
                transition-all
                animate-floatingbottomright"
        data-bgbw="@field('bg_bw_bottom_right', 'url')" data-bgorange="@field('bg_orange_bottom_right', 'url')" data-bggreen="@field('bg_green_bottom_right', 'url')"></div>
    @include('sections.header', ['show_nav' => false])

    <main id="main" class="main max-w-[1024px] mx-auto">
        @while (have_posts())
            @php(the_post())
            @include('partials.page-header')
            @include('partials.content-page')
        @endwhile
    </main>
    <script>
        const holdingWrapperBgColour = document.querySelector('#holdingWrapperBgColour');
        const orangeButton           = document.querySelector('#orangePalette');
        const greenButton            = document.querySelector('#greenPalette');
        const orangeColumn           = document.querySelector('.column-orange');
        const wrapperForms           = document.querySelector('.holding-wrapper-forms');
        const greenColumn            = document.querySelector('.column-green');
        const typeform               = document.querySelector('.wp-block-typeform-embed-plugin');

        const floatingBackgrounds = [
            document.querySelector('#holdingWrapperBgTopLeft'),
            document.querySelector('#holdingWrapperBgTopRight'),
            document.querySelector('#holdingWrapperBgBottomLeft'),
            document.querySelector('#holdingWrapperBgBottomRight')
        ];

        const wrapperheight = typeform.querySelector('div[data-tf-height]').dataset.tfHeight;
        wrapperForms.style.height = wrapperheight;
        var typeFormId = typeform.querySelector('div[data-tf-widget]').dataset.tfWidget;
        //console.log(typeFormId);

        const changeLinkButtonColor = (change) => {
            const linkButton = document.querySelectorAll('.current-site-block .wp-element-button');
            //foreach elements in linkButton
            linkButton.forEach((element) => {
                if (change === true) {
                    element.classList.remove('has-silver-background-color');
                    element.classList.add('has-pink-background-color');
                } else {
                    element.classList.remove('has-pink-background-color');
                    element.classList.add('has-silver-background-color');
                }

            });
        }

        const changeBackground = (datakey, change) => {

            holdingWrapperBgColour.style.backgroundColor = holdingWrapperBgColour.dataset[datakey];

            floatingBackgrounds.forEach((element) => {
                element.style.backgroundImage = `url(${element.dataset[datakey]})`;
            });

            changeLinkButtonColor(change);

            const color = datakey.slice(2);
            //console.log('.column-' +color);
            orangeColumn.style.opacity = 0;
            greenColumn.style.opacity = 0;
            if (color != 'bw') {
                document.querySelector('.column-' + color).style.opacity = 1;
            }
        }

        const scaleWrapperForms = () => {
          wrapperForms.classList.add('scaleup');
        }

        const showForm = (currentForm) => {
          setTimeout(() => {
            currentForm.classList.add('show');
          }, 600);
          setTimeout(() => {
            currentForm.classList.add('visibleup');
          }, 1000);
        }

        /**
         * Options:  https://windsorpatania.typeform.com/to/gXGjTUFt#color=xxxxx
         * https://form.typeform.com/to/iQMIjp8n?typeform-embed-id=6410895671989727&typeform-embed=embed-widget&typeform-source=localhost&typeform-medium=snippet&typeform-medium-version=next&embed-opacity=0&typeform-embed-handles-redirect=1&typeform-embed-no-heading=true
         *
         * Developer:
         * https://engsijc1gzx.typeform.com/to/iQMIjp8n?embed-opacity=0#color=${encodeURIComponent(color)}
         */
        const updateTypeForm = (color) => {
          const typeformUrl = `https://windsorpatania.typeform.com/to/${encodeURIComponent(typeFormId)}?embed-opacity=0#color=${encodeURIComponent(color)}`;
          //console.log('loading: ', typeformUrl);
          refreshIframe(typeformUrl);
        };

        const refreshIframe = (url) => {
          //replace iframe src with new url, use location.replace() to avoid the change to be added to window history
          typeform.querySelector('.tf-v1-widget iframe').contentWindow.location.replace(url);
          //Show current form
          showForm(typeform);
        };

        orangeButton.addEventListener('click', () => {
          changeBackground('bgorange', true);
          scaleWrapperForms();
          updateTypeForm('orange');
          orangeButton.classList.add('active');
          greenButton.classList.remove('active');
        });
        orangeButton.addEventListener('mouseover', () => {
            if (!orangeButton.classList.contains('active')) {
                //orangeColumn.style.opacity = 1;
                changeBackground('bgorange', true);
            }
        });
        orangeButton.addEventListener('mouseout', () => {

            if (!orangeButton.classList.contains('active')) {
                let key = 'bgbw';
                let changeLink = false;
                if (greenButton.classList.contains('active')) {
                    key = 'bggreen';
                    changeLink = true;
                }
                changeBackground(key, changeLink);
            }

        });

        greenButton.addEventListener('click', () => {
          changeBackground('bggreen', true);
          scaleWrapperForms();
          updateTypeForm('green');
          greenButton.classList.add('active');
          orangeButton.classList.remove('active');
        });
        greenButton.addEventListener('mouseover', () => {
          if (!greenButton.classList.contains('active')) {
            changeBackground('bggreen', true);
          }
        });
        greenButton.addEventListener('mouseout', () => {
          if (!greenButton.classList.contains('active')) {
            let key = 'bgbw';
            let changeLink = false;
            if (orangeButton.classList.contains('active')) {
              key = 'bgorange';
              changeLink = true;
            }
            changeBackground(key, changeLink);
          }
        });
    </script>

    {{-- @include('sections.footer') --}}
    <!-- End /codigo/resources/views/holding-page.blade.php -->
</div>
