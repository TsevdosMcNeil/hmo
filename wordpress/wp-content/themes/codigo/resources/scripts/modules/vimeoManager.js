
import consoleHello from './consoleHello';

//https://github.com/vimeo/player.js
//You can install the Vimeo Player API through  npm: npm install @vimeo/player
import Player from '@vimeo/player';


const vimeoManager = () => {
    //consoleHello('vimeoManager');
    (function($) {
        if ($(".wp-block-embed-vimeo iframe").length) {

          //console.log('Vimeo active' );

          //const iframe = document.querySelector('iframe');
          const iframe = $(".wp-block-embed-vimeo iframe");
          const player = new Player(iframe);



          const playbutton = $(".wp-block-embed-vimeo button.vimeo-control.play");
          const pausebutton = $(".wp-block-embed-vimeo button.vimeo-control.pause");
          const mute = $(".wp-block-embed-vimeo button.vimeo-control.mute");
          const unmute = $(".wp-block-embed-vimeo button.vimeo-control.unmute");

          player.getVideoTitle().then(function(title) {
              //console.log('title:', title);
          }).catch(function(error) {
              console.log(error);
          });



          /*
          player.getLoop().then(function(loop) {
              // loop = whether loop is turned on or not
              //console.log('loop: '+ loop );

              // if(loop === true) {
              //     console.log('setting loop to true via js' );

              //     player.setLoop(true).then(function(sloop) {
              //         console.log('loop was turned on: ' +sloop);
              //     }).catch(function(error) {
              //         console.log(error);
              //     });
              // }
          }).catch(function(error) {
              console.log(error);
          });
          */

          player.on('playing', function(data) {
              //console.log('Video is playing');
              //console.log(data);
              playbutton.addClass('hidden');
              pausebutton.removeClass('hidden');
          });

          // player.on('timeupdate', function(data) {
          //     console.log('timeupdate');
          //     console.log(data);
          // });

          // player.on('ended', function(data) {
          //     console.log('ended');
          //     console.log(data);
          // });
          // player.on('pause', function(data) {
          //       console.log('Video is paused');
          //       console.log(data);
          // });

          player.on('error', function(data) {
              console.log('error');
              console.log(data);
          });



          playbutton.on('click', function() {
            // Note: on iOS and some other mobile devices, you cannot programmatically trigger play
            $(this).addClass('hidden');
            pausebutton.removeClass('hidden');
            //console.log('playbutton clicked!');
            player.play().then(function() {
                //console.log('the video is being played!');
            }).catch(function(error) {
                console.log(error);
            });
          });

          pausebutton.on('click', function() {
            $(this).addClass('hidden');
            playbutton.removeClass('hidden');
            player.pause().then(function() {
                // the video was played
            }).catch(function(error) {
                console.log(error);
            });
          });

          mute.on('click', function() {
            $(this).addClass('hidden');
            unmute.removeClass('hidden');
            player.setVolume(0).then(function() {
              /*
              console.log('muted was turned on!');
              player.getVolume().then(function(volume) {
                console.log('volume: '+ volume );
              });
              */
            }).catch(function (error) {
              switch (error.name) {
                case 'RangeError':
                    console.log('The volume is less than 0 or greater than 1', error);
                    break;
                default:
                    console.log(error);
                    break;
              }
            });
            /*
            player.setMuted(true).then(function(muted) {
                // muted was turned on
                console.log('muted clicked!');
            }).catch(function(error) {
                console.log(error);
            });
            */
          });

          unmute.on('click', function() {
            $(this).addClass('hidden');
            mute.removeClass('hidden');
            player.setVolume(0.5).then(function() {
              /*
              console.log('muted was turned off!');
              player.getVolume().then(function(volume) {
                console.log('volume: '+ volume );
              });
              */
            }).catch(function (error) {
              switch (error.name) {
                case 'RangeError':
                    console.log('The volume is less than 0 or greater than 1', error);
                    break;
                default:
                    console.log(error);
                    break;
              }
            });
            /*
            player.setMuted(false).then(function(muted) {
                // muted was turned off
                console.log('unmuted clicked!');
            }).catch(function(error) {
                console.log(error);
            });
            */
          });

          let autoplay = iframe.data('autoplay');

          if ( typeof autoplay !== 'undefined'
            && autoplay === true
            && playbutton
            && playbutton.length
          ) {

            function attemptPlay(retries) {
              setTimeout(function() {
                  playbutton.click();
                  mute.click();

                  // After triggering the click, check if an error occurs during playback
                  player.play().then(function() {
                      //console.log('Video is playing successfully!');
                  }).catch(function(error) {
                      console.log('Error occurred:', error);
                      if (retries > 0) {
                          console.log('Retrying in 1 second...');
                          attemptPlay(retries - 1);
                      } else {
                          console.log('Max retries reached.');
                      }
                  });
              }, 2000);
            }

            // Start the initial play attempt with 3 retries
            attemptPlay(3);

          } else {
              //console.log("The 'allow' attribute does NOT contain 'autoplay'.");
          }

        }

    })( jQuery );

}
export default vimeoManager;
