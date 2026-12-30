
import consoleHello from './consoleHello';
import getCookie from './getCookie';

const popup = () => {
  const popup = document.querySelector('.gutenkit-popup-modal');

  if (popup) {
    var preloaderCookie = getCookie('popupshowed');
    //var preloaderCookie = null;
    var createCookie = false;

    if (preloaderCookie === null) {
      createCookie = true;
    }

    if (createCookie) {
      // TODO: Change this to be dynamic
      const cookieDuration = 1000 * 3600 * 24; // one day

      const now = new Date();
      const created = now.toUTCString();
      const time = now.getTime();
      const expireTime = time + cookieDuration;
      now.setTime(expireTime);
      document.cookie = 'popupshowed='+created+';expires='+now.toUTCString()+';path=/;SameSite=Strict';
    } else {
      popup.classList.add('hidden');
    }
  }
}

export default popup;
