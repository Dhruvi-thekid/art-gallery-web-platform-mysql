<?php
  session_start();
?>

<html>
    <head>
      <link rel="stylesheet" href="homecss.css">
    </head>
<body>
  <div class="homepage">
      <img src="https://quotefancy.com/media/wallpaper/3840x2160/177097-Vincent-van-Gogh-Quote-Paintings-have-a-life-of-their-own-that.jpg" alt="Homepage Image">
      <div class="container">
        <h1 class="header">The Allure</h1> 

        <div class="paragraph-container" style="background-color: rgba(255, 252, 252, 0.841);">
          <h4><img src="https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvcGR2YW5nb2doLXNudmdyb2IuanBn.jpg" alt="Pineapple" style="width:500px;height:500px;margin-right:15px;">What Does It Really Mean to Make Art?</h4>
          <h4>When we set aside our romantic notions, we see that creativity is continuous, and fueled by life itself.
            For decades, Western culture has been reluctant to assign an inherent value or a purpose to art—even as it continues to hold art in high esteem. 
            Though we no longer seem comfortable saying so, our reverence for art must be founded on a timeless premise: that art is good for us. 
            If we don't believe this, then our commitment—in money, time, and study—makes little sense.</h4>
        </div>
        <div class="paragraph-container" style="background-color: rgba(225, 225, 225, 0.841);">
          <h4>In what way might art be good for us? The answer, I believe, is that art is a therapeutic instrument: its value lies in its capacity to exhort, console, 
            and guide us toward better versions of ourselves and to help us live more flourishing lives, individually and collectively.</h4>
          <h4>The idea that art's value should be understood in therapeutic terms is not new. In fact, it is the most enduring way of thinking about art, having its roots in Aristotle’s philosophical reflections on poetry and drama. In the Poetics, Aristotle argued that tragic drama can elevate how we experience fear and pity—two emotions that help shape our experience of life.</h4>
        </div>
        <div class="paragraph-container" style="background-color: rgba(255, 252, 252, 0.841);">
          <h4>The broad implication is that the task of art is to help us flourish, to be “virtuous,” in Aristotle's special sense of that word: that is, to be good at living, even in challenging circumstances.</h4>
          <h4>Just like Vincent Van Gogh's Starry Nights, our art pieces should be a starry everyday. The Allure is here to showcase the splendour of history in art. After all art is the way to capture the attention of anyone. The beauty of art is to understand the truth of it, its richness by all means. Allure gives you an experience of this richness, so what are you waiting for, go find your beauty to experience and buy what makes you feel!</h4>
        </div>
      </div>
    </div>

    <nav>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="services.php">Services</a></li>
    </ul>
  </nav>

    <div class="container">
        <h1 class="header">Go find your beauty to experience and buy what makes you feel!</h1>  
    </div>  

<div class="w3-content w3-section"style="width:100%">
  <img class="mySlides" src="https://www.marrakechsunset.com/images/blog/the_best_art_galleries_in_marrakech.jpg">
  <img class="mySlides" src="https://assets.architecturaldigest.in/photos/645dccfd296ee8bf229265c3/3:2/w_1620,h_1080,c_limit/Untitled%20design%20(57).png">
  <img class="mySlides" src="https://images.squarespace-cdn.com/content/v1/59677ff172af650907583658/1585926958818-LHIFFH8D0LZTB1JYX8MF/02.jpg">
</div>

<script>
var myIndex = 0;
carousel();

function carousel() {
  var i;
  var x = document.getElementsByClassName("mySlides");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";  
  }
  myIndex++;
  if (myIndex > x.length) {myIndex = 1}    
  x[myIndex-1].style.display = "block";  
  setTimeout(carousel, 2000); 
}
</script>

<footer class="footer">
  <div class="footer__addr">
    <h1 class="footer__logo">Find us here</h1>
        
    <h2>Contact</h2>
    
    <address>
      5534 Somewhere In. The World 22193-10212<br>
          
      <a class="footer__btn" href="mailto:allure@gmail.com">Email Us</a>
    </address>
  </div>
  
  <ul class="footer__nav">
    <li class="nav__item">
      <h2 class="nav__title">Media</h2>

      <ul class="nav__ul">
        <li>
          <a href="#">Facebook</a>
        </li>

        <li>
          <a href="#">Instagram</a>
        </li>
            
        <li>
          <a href="#">Twitter</a>
        </li>
      </ul>
    </li>
    
    <li class="nav__item nav__item--extra">
      <h2 class="nav__title">Technology for arts</h2>
      
      <ul class="nav__ul nav__ul--extra">
        <li>
          <a href="#">AR technology</a>
        </li>
        
        <li>
          <a href="#">LED custom lights acc. to painting </a>
        </li>
        
        <li>
          <a href="#">Digital Signage</a>
        </li>
        
        <li>
          <a href="#">Automation</a>
        </li>
        
        <li>
          <a href="#">Artificial Intelligence</a>
        </li>
        
        <li>
          <a href="#"></a>
        </li>
      </ul>
    </li>
    
    <li class="nav__item">
      <h2 class="nav__title">Legal</h2>
      
      <ul class="nav__ul">
        <li>
          <a href="#">Privacy Policy</a>
        </li>
        
        <li>
          <a href="#">Terms of Use</a>
        </li>
        
        <li>
          <a href="#">Sitemap</a>
        </li>
      </ul>
    </li>
  </ul>
  
  <div class="legal">
    <p>&copy; 2019 Something. All rights reserved.</p>
    
  </div>
</footer>

</body>
</html>







