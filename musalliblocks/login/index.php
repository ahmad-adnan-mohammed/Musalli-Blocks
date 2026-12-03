<?php 
require_once "../includes/layouts/layout-start.php";
require_once "../includes/layouts/components/button.php";
?>

<link rel="stylesheet"
      href="../public/assets/css/login.css">
      
<link rel="stylesheet" 
      href="../public/assets/css/components/button.css">


<body>

<div class="login-container">

    <div class="login-left">

        <div class="brand">

            <div class="logo">

                <i class="bi bi-buildings-fill"></i>

            </div>

            <h1>Musalli Blocks</h1>

            <p>

                Manufacturing & Business

                Management Platform

            </p>

        
        
          <div class="feature">

    <div class="feature-icon">
        <i class="bi bi-gear-fill"></i>
    </div>

    <div>

        <h5>Manufacturing</h5>

        <p>
            Monitor production in real time.
        </p>

    </div>

</div>
        
        <div class="feature">

    <div class="feature-icon">
        <i class="bi bi-box-seam"></i>
    </div>

    <div>

        <h5>Inventory</h5>

        <p>
            Track cement, sand and finished stock.
        </p>

    </div>

</div>
        
        <div class="feature">

    <div class="feature-icon">
        <i class="bi bi-graph-up-arrow"></i>
    </div>

    <div>

        <h5>Business Analytics</h5>

        <p>
            Make decisions with live reports.
        </p>

    </div>

</div>
    <div class="version">

    Version 1.0.0

</div>
        </div>

    </div>

    <div class="login-right">

        <div class="login-card">

            <h2>Welcome Back 👋</h2>

            <p>

                Sign in to continue

            </p>

            <form>

                <div class="input-group-custom">

                    <i class="bi bi-envelope"></i>

                    <input id="email" type="email"
                           placeholder="Email Address">

                </div>

                <div class="input-group-custom">

                    <i class="bi bi-lock"></i>

                    <input type="password"
                           placeholder="Password"
                           id="password">

                    <span id="togglePassword">

                        <i class="bi bi-eye"></i>

                    </span>

                </div>

                <div class="login-options">

                    <label>

                        <input type="checkbox">

                        Remember Me

                    </label>

                    <a href="#">Forgot Password?</a>

                </div>

                <?= Button::make([
    'text' => 'Sign-In',
    'type' => 'warning',
    'icon' => 'bi-trash'
]); ?>
                

            </form>
            

        </div>

    </div>

</div>

<script src="../public/js/login.js"></script>

</body>

</html>