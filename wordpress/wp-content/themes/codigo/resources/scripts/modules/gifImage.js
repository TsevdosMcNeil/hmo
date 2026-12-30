const gifImage = () => {

  /*
  * 1. Website loads and GIF plays through specified time in CMS
  * 2. GIF stops
  * 3. On hover, the GIF is triggered to start again and should play through in full even if the mouse leaves the area
  */

  document.addEventListener('DOMContentLoaded', function() {

    var gifImg = document.querySelector('.gif-image');

    if (!gifImg) {
      return;
    }

    var gifSrc = gifImg.dataset.gifsrc;
    var imgSrc = gifImg.dataset.staticsrc;
    var timing = gifImg.dataset.timing || 3000;

    var imgTag = document.querySelector('.gif-image > img');


    function loadGifImage() {

      imgTag.src = gifSrc;
      console.log('gifSrc: ', gifSrc);
      console.log('timing: ', timing);

      setTimeout(() => {
        imgTag.src = imgSrc;
      },
      timing);
    }

    //On hover .gif-image , the animation starts again
    gifImg.addEventListener('mouseover', function() {
      //imgTag.src = gifSrc;
      loadGifImage();
    });
    /*
    gifImg.addEventListener('mouseout', function() {
      imgTag.src = imgSrc;
    });
    */

    loadGifImage();

  });
}

export default gifImage;
