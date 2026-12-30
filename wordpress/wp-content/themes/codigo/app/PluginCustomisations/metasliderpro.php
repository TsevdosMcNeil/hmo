<?php

/**
 * MetalSider Pro Plugin customisations
 */


/*
Add slider_id, slideid, caption, link and buttontext
*
* @see https://www.metaslider.com/docs/overlay-for-vimeo-slides/
*/

function metaslider_flex_js($javascript, $slider_id) {

	    $javascript .= '
        jQuery(document).ready(function($) {
            // Check if window.checkedSliders exists, and if not, create it
            if (typeof window.checkedSliders === "undefined") {
                window.checkedSliders = [];
            }
            // Check if the slider has a child with the class "ms-vimeo"
            $(".metaslider").each(function() {
                if ($(this).find(".ms-vimeo").length > 0) {
                    const videoSlider = $(this);
                    const sliderId = $(this).attr("id");


                    // Check if the ID is in the array
                    if ($.inArray(sliderId, window.checkedSliders) === -1) {
                        // If not, add it to the array
                        window.checkedSliders.push(sliderId);
                    } else {
                        // If it is, skip the rest of the code
                        return;
                    }

                     console.log("The slider " +sliderId+" has a child with the class ms-vimeo.");

                ';


                $javascript .=	' setTimeout(function () {
                    ';
                        //$javascript .=	'console.log("Hello MetaSlider!");';
                        $javascript .=	'
                        let ariaLabel = videoSlider.attr("aria-label");
                        videoSlider.find(".flexslider > div").after(`
                            <div class="vimeo-custom my-3">
                                <h2>${ariaLabel}</h2>
                            </div>
                        `);
                        ';

                        // Replace the '-[number]x[number].[extension]' part in the URL
                        $javascript .="
                        videoSlider.find('.flex-control-thumbs img').each(function() {
                            let src = $(this).attr('src');
                            let updatedSrc = src.replace(/-\d+x\d+\.(?=\w+$)/, '.');
                            $(this).attr('src', updatedSrc);
                        });
                        ";

                        $javascript .=	'videoSlider.find(".slides .ms-vimeo").each(function (index) {
                        ';
                            //$javascript .=	' var id = $(this).attr("id");';
                            //$javascript .=	'var slideid = 14675;';

                            $javascript .=	'const slideElement = $(this);
                            ';
                            $javascript .=	'const iframeElement = slideElement.find("iframe");
                            if (iframeElement.length) {
                                var player = new Vimeo.Player(iframeElement, { background: true } );
                                iframeElement[0].setAttribute("allow", "autoplay");
                            } else {
                                //console.log("No iframe found inside .ms-vimeo.");
                                return;
                            }
                            ';
                            //$javascript .=	'console.log(player );';

                            $javascript .=	'slideElement.append(`
                                <div class="vimeo-controls absolute">
                                    <button class="btn vimeo-control play hidden">Play</button>
                                    <button class="btn vimeo-control pause">Pause</button>
                                    <button class="btn vimeo-control mute hidden">Mute</button>
                                    <button class="btn vimeo-control unmute">Unmute</button>
                                </div>
                            `);';
                            /*

                            $javascript .=	"
                                const controlsElement = slideElement.find(`.vimeo-controls`);

                                // Add an overlay to catch the first user click on the iframe
                                const overlay = $('<div class=`iframe_overlay`></div>').css({
                                    position: 'absolute',
                                    top: 0,
                                    left: 0,
                                    width: '100%',
                                    height: '100%',
                                    zIndex: 9999,
                                    cursor: 'pointer',
                                    backgroundColor: 'transparent'
                                });

                                slideElement.css('position', 'relative').append(overlay);

                                // Detect the first user click on the overlay
                                overlay.on('click', function() {
                                    console.log('User clicked on the iframe');
                                    $(this).remove();  // Remove overlay after the first click
                                    controlsElement.removeClass('hidden');
                                });
                            ";
                            */

                            $javascript .= "const playbutton = slideElement.find('button.vimeo-control.play'); const pausebutton = slideElement.find('button.vimeo-control.pause'); const mute = slideElement.find('button.vimeo-control.mute'); const unmute = slideElement.find('button.vimeo-control.unmute');
                            ";

                            $javascript .= "playbutton.on('click', function () {
                                $(this).addClass('hidden');
                                pausebutton.removeClass('hidden');
                                player.play().catch(function (error) {  console.log(error); }); });
                            ";

                            $javascript .= "pausebutton.on('click', function () {  $(this).addClass('hidden');  playbutton.removeClass('hidden');  player.pause().catch(function (error) { console.log(error);  });  });
                            ";

                            $javascript .= "mute.on('click', function () { $(this).addClass('hidden');  unmute.removeClass('hidden'); player.setVolume(0).catch(function (error) {  console.log(error);  });  });
                            ";

                            $javascript .= "unmute.on('click', function () {
                                $(this).addClass('hidden');
                                mute.removeClass('hidden');
                                player.setVolume(0.5).catch(function (error) { console.log(error);    });
                            });
                            ";

                        $javascript .=  '
                        });';



                $javascript .=	'
                }, 1000);
                ';

            $javascript .=  '
                }
            });
        });
        ';

    return $javascript;
}
add_filter('metaslider_flex_slider_javascript', 'metaslider_flex_js', 10, 2);
