<!DOCTYPE html>
<html>
<head>
<title>W3.CSS Template</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link href="https://fonts.googleapis.com/css?family=Raleway" rel="stylesheet" type="text/css">
<style>
body {font-family: "Raleway", Arial, sans-serif}
.w3-row img {margin-bottom: -8px}
</style>
</head>
<body>

<div class="w3-content" style="max-width:1500px">

  <header class="w3-container w3-xlarge w3-padding-24">
    <a href="#" class="w3-left w3-button w3-white">Showcase your Art</a>
    <a href="#about" class="w3-right w3-button w3-white">About</a>
  </header>

  
<div class="w3-row">
    <div class="w3-half">  
      <img src="https://upload.wikimedia.org/wikipedia/commons/2/2e/View_from_Mount_Holyoke%2C_Northampton%2C_Massachusetts%2C_after_a_Thunderstorm—The_Oxbow_MET_DP-12550-007.jpg" style="width:100%">
      <img src="https://skyryedesign.com/wp-content/uploads/2016/06/10linda1-famous-artist-watercolor-artists-new-artists-painting-artists-art-painting-painter-artist.jpg"  style="width:100%" >
      <img src="https://lh3.googleusercontent.com/w8cNll7fwNbQ1P8Tz8GiiSlTxvslyvrww4b5IRtp9n57TM0T0kGdgp6AAXiG_g3L=s1200"  style="width:100%">
      </div>
    
    <div class="w3-half">
      <img src="https://lh3.googleusercontent.com/KN-s1oR70kA_H9ADsvlBIv6XchLPOF7js9-XygWNf0wySbQxSyU6pT2ZUrJCKQ3k4g=s1200" style="width:100%">
      <img src="https://en.mng.hu/app/uploads/2023/05/339116.jpg"  style="width:100%">
      <img src="https://lh3.googleusercontent.com/_o9Mo1BthU_UT2-k9WR6TEkW368jNhea5xO9pvNVIChIbY35KyFQiTI9q-38iBj-ZA=s1200" style="width:100%">
    </div>
    
</div>

<footer class="w3-light-grey w3-padding-64 w3-center" id="about">
  <h2>About</h2>
  <img src="https://cdn.dribbble.com/users/5470970/screenshots/12675780/allure-logo-jpeg.jpg" class="w3-image w3-padding-32" width="300" height="300">
  <form style="margin:auto;width:60%" action="artist.php" method="post">
    <p>Art is the way to know yourself, all about exploring your inner world. It's about the creativity of your mind and soul which reflects on to a canvas. The famous quote by Anne Frank, 'Paper has more patience than people', it is indeed true that a single piece of paper listens to what is inside our mind, heart and soul with a single brush!</p>
    <p>So go on and flaunt your artistry and vision!</p>
    <p class="w3-large w3-text-pink">Do not hesitate to contact us!</p>
    <input type="hidden" id="artist_id" name="artist_id" value="artist_id">
    <div class="w3-section">
      <label><b>Artist_name</b></label>
      <input class="w3-input w3-border" type="text" id="artist_name" name="artist_name" required>
    </div>
    <div class="w3-section">
      <label><b>Artwork_name</b></label>
      <input class="w3-input w3-border" type="text" id="artwork_name" name="artwork_name"required>
    </div>
    <div class="w3-section">
      <label><b>Theme</b></label>
      <input class="w3-input w3-border" type="text" id="theme" name="theme" required>
    </div>
    <div class="w3-section">
      <label><b>Approx_cost</b></label>
      <input class="w3-input w3-border" type="text" id="aprxcost" name="aprxcost" required>
    </div>
    <button type="submit" class="w3-button w3-block w3-dark-grey">Send</button>
  </form>
  <br>
 
</body>
</html>
