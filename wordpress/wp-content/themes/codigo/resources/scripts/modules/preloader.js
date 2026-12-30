
import consoleHello from './consoleHello';
import getCookie from './getCookie';

const preloader = () => {

    //consoleHello('preloader');
    var preloader = document.getElementById("preloader");
    //Get body element
    var body = document.querySelector('body');

    if (preloader) {

      //Get the data-duration attribute and force it to be a number
      var duration = Number(preloader.getAttribute('data-duration'));

      const launchPreloader = () => {
        //consoleHello('Launch preloader');
        preloader.classList.remove('hidden');
        // add class to body to avoid scroll
        body.classList.add('overflow-hidden');

        setTimeout(() => {
          preloader.classList.add('opacity-0');
        }, duration );
        setTimeout(() => {
          preloader.classList.add('hidden');
          body.classList.remove('overflow-hidden');
        }, duration + 1000 );
      }

        var preloaderCookie = getCookie('preloadershowed');
        //var preloaderCookie = null;
        var createCookie = false;

        if( preloaderCookie === null ) {
            createCookie = true;
        }

        if( createCookie ) {
            var now = new Date();
            var created = now.toUTCString();
            var time = now.getTime();
            var expireTime = time + 1000*3600*24*30; //One month
            now.setTime(expireTime);
            document.cookie = 'preloadershowed='+created+';expires='+now.toUTCString()+';path=/;SameSite=Strict';

            //consoleHello(document.cookie);  // 'Wed, 21 Apr 2021 17:42:22 GMT'
            launchPreloader();


        } else {
            //consoleHello('Hide preloader');
            preloader.classList.add('hidden');
            body.classList.remove('overflow-hidden');
        }

        //Temporary Force preloader to show always
        //launchPreloader();

    } else {
        //consoleHello('No preloader');
    }

    body.classList.remove('opacity-0');

}

export default preloader;
