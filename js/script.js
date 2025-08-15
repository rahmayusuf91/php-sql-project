// Set the date we're counting down to
var countDownDate = new Date("Aug 30, 2025 11:37:25").getTime();

// Update the count down every 1 second
var x = setInterval(function() {
    var counter = document.querySelector("#countdown");

  // Get today's date and time
  var now = new Date().getTime();

  // Find the distance between now and the count down date
  var distance = countDownDate - now;

  // Time calculations for days, hours, minutes and seconds
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  // Display the result in the element with id="demo"
  counter.innerHTML = days + "يوم " + hours + "ساعة "
  + minutes + "دقيقة " + seconds + "ثانية ";

  // If the count down is finished, write some text
  // if (distance < 0) {
  //   clearInterval(x);
  //   counter.innerHTML = "لقد وصلت متأخرا";
  // }

  if (distance < 0) {
    clearInterval(x);
    counter.innerHTML = "لقد وصلت متأخرا";
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("announcement").style.display = "none";
    document.getElementById("winner").style.display = "block";


  }

}, 1000);

var announcement = document.getElementById("announcement");

var announceDate = new Date(countDownDate);
announcement.innerHTML = "📢 سيتم الإعلان عن الرابح يوم " 
    + announceDate.toLocaleDateString("ar-EG") 
    + " الساعة " + announceDate.toLocaleTimeString("ar-EG");

  
// تشغيل الكونفيتي
document.getElementById("winner").addEventListener("click", function() {
  // بعد 3 ثواني
  setTimeout(function() {
    let duration = 10 * 1000;
    let end = Date.now() + duration;

    (function frame() {
      confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 } });
      confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 } });
      if (Date.now() < end) {
          requestAnimationFrame(frame);
      }
    })();
  }, 5500);
});

