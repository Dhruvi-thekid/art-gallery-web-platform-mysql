<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Image Gallery</title>

<link rel="stylesheet" href="gallerycss.css">

</head>
<body>
    <div class="title-box">
        <div class="center">
            <h1 class="title">The place where art speaks</h1>
        </div>
    </div>
    

  <div class="gallery-container">
    <div class="image">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Raja_Ravi_Varma%2C_Goddess_Saraswati.jpg/1489px-Raja_Ravi_Varma%2C_Goddess_Saraswati.jpg" alt="Image 1">
      <div class="image-info">
        <h2>Goddess Saraswati by Raja Ravi Varma</h2>
        <div class="desc">
            <h3>Cost: $900000</h3>
        </div>
        <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="Goddess Saraswati">
            <input type="hidden" name="cost" value="900000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
      </div>
    </div>
    
    <div class="image">
        <img src="https://lh3.googleusercontent.com/KVtuP1ZLnptT1zh2cpknyLLCb6T-3e9_9QQvLMZ26Lg299Cw77cZ-OmQqQaAFKLFktM=s1200" alt="Image 1" width="600" height="400">
        <div class="image-info">
           <h2>The Storm on the Sea of Galilee by Rembrandt van Rijn</h2>
          <div class="desc">
              <h3>Cost: $600000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="The Storm on the Sea">
            <input type="hidden" name="cost" value="600000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

      <div class="image">
        <img src="https://smarthistory.org/wp-content/uploads/2022/08/versailles-1st-version-scaled.jpg" alt="Image 1">
        <div class="image-info">
          <h2>Napoleon Crossing the Alps by acques-Louis David</h2>
          <div class="desc">
              <h3>Cost: $900000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="Napolean Crossing the Alps">
            <input type="hidden" name="cost" value="900000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>


      <div class="image">
        <img src="https://lh3.googleusercontent.com/LPrRZS1rj90qW2vbaBNH4r7KxXJHmIKs6rdSmN0sBI5zjwNDjMgP3fF06ZzXQtnf5Q=s1200" alt="Image 1" width="600" height="400">
        <div class="image-info">
          <h2>The Lady of Shalott by John William Waterhouse</h2>
          <div class="desc">
              <h3>Cost: $640000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="The Lady of Shalott">
            <input type="hidden" name="cost" value="640000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

      <div class="image">
        <img src="https://t1.gstatic.com/licensed-image?q=tbn:ANd9GcQxnlxp5FK9ikepoS0LubI615okihy173IvhqJ3MaHLWXfxat7PTAol3oJeshLJqlmS" alt="Image 1">
        <div class="image-info">
          <h2>The School of Athens by Raphael</h2>
          <div class="desc">
              <h3>Cost: $570000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="The School Of Athens">
            <input type="hidden" name="cost" value="570000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
    </div>


      <div class="image">
        <img src="https://lh3.googleusercontent.com/SJLEbv4oyGqlo8EJ38z0xD9O95re0WF-iuQfO5HyL4v6czZ20hFbAUTIzGaHSq4UJ9s=s1200" alt="Image 1">
        <div class="image-info">
          <h2>Paris Street; Rainy Day by Gustave Caillebotte</h2>
          <div class="desc">
              <h3>Cost: $680000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="Paris Street; Rainy Day">
            <input type="hidden" name="cost" value="680000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

      <div class="image">
        <img src="https://lh3.googleusercontent.com/ci/AL18g_Rgn91iU7NrKxkIh-7iM81RYemEyGshWEwsVgUdowjx66oV3rgGOjmHfXLOmkOHU2Eea9wJyYvj=s1200" alt="Image 1">
        <div class="image-info">
          <h2>Yashoda Krishna by Raja Ravi Varma</h2>
          <div class="desc">
              <h3>Cost: $870000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="Yashoda Krishna">
            <input type="hidden" name="cost" value="870000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

      <div class="image">
        <img src="https://upload.wikimedia.org/wikipedia/commons/e/eb/Fragonard%2C_The_Swing.jpg" alt="Image 1">
        <div class="image-info">
          <h2>The Swing by Jean-Honoré Fragonard</h2>
          <div class="desc">
              <h3>Cost: $380000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="The Swing">
            <input type="hidden" name="cost" value="380000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

      <div class="image">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/Raja_Ravi_Varma_-_Mahabharata_-_Shakuntala.jpg/500px-Raja_Ravi_Varma_-_Mahabharata_-_Shakuntala.jpg" alt="Image 1">
        <div class="image-info">
          <h2>Shakuntala looking for Dushyanta.</h2>
          <div class="desc">
              <h3>Cost: $770000</h3>
          </div>
          <form action="add-to-cart.php" method="post">
            <input type="hidden" name="artwork_name" value="Shakuntala">
            <input type="hidden" name="cost" value="770000">
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </form>
        </div>
      </div>

  </div>
</body>
</html>
