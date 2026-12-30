
import consoleHello from './consoleHello';

const startCounter = (counter) => {

    //consoleHello('counter');

    const updateCount = () => {
      let counterEle = counter.querySelector('span.counter');
      if (!counterEle) return;
      const target    = parseInt(+counterEle.getAttribute("data-target"));
      let speed       = parseInt(+counterEle.getAttribute("data-speed"));
      const count     = parseInt(+counterEle.innerText);
      let increment = parseInt(+counterEle.getAttribute("data-increment"));


      if (!speed) speed = 100;
      if (!increment) increment = 1;

      //consoleHello('updateCount', target, count, increment);
      //consoleHello(target);
      //consoleHello(count);
      //consoleHello(speed);
      //consoleHello(increment);

      if (count < target) {
        counterEle.innerText = count + increment;
        setTimeout(updateCount, speed);
      } else {
        counterEle.innerText = target;
      }
    };

    updateCount();

}

export default startCounter;
