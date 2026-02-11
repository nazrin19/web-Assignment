# web-Assignment
<html>
<head>
    <title> Electronic Technology Website </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #1a2332;
            padding: 15px 0;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .logo-icon {
            background-color: #f59e0b;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: #1a2332;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 35px;
        }

        .nav-links a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: white;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            background-color: #2d3748;
            border: 1px solid #4a5568;
            border-radius: 6px;
            padding: 10px 15px 10px 40px;
            width: 400px;
            color: #9ca3af;
            font-size: 14px;
        }

        .search-box input::placeholder {
            color: #6b7280;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .user-icon {
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .cart-icon {
            position: relative;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #f59e0b;
            color: #1a2332;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .right-corner {
            position:fixed;
               margin: 800;
               top: 300px;
               right: 400px;
               width: 300px; 
        }

        .one{
            margin: 500px;
        }

    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <div class="logo-icon"> L </div>
                <span> Lumini Store </span>
            </div>
            
            <ul class="nav-links">
                <li><a href="#products">Products</a></li>
                <li><a href="#categories">Categories</a></li>
                <li><a href="#deals">Deals</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#support">Support</a></li>
            </ul>
            
            <div class="nav-right">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="Search products...">
                </div>
                
                <div class="user-icon">👤</div>
                
                <div class="cart-icon">
                    🛒
                    <span class="cart-badge">3</span>
                </div>
            </div>
        </nav>
    </header>

    <div>
       <img src="49406f1fb7bf3769cb322f3ba2692732.jpg" width="500" class="fixed-img" >
    </div>

    <h1 class="one">
        <b>The Future Of <br>
           Technology <br>
           Starts Here</b> 
           <br>

         <h4>Discover cutting-edge electronics and gadgets that enhance <br>
         your digital lifestyle. Premium quality, competitive prices.</h4>
    </h1>

    <div class="three">
        <button> Shop Now </button>
        <button> View Categories </button>
    </div>

    <div class="four">
        <h3> 50K+ </h3>
        <p> products </p>

    <div>
        <h3> 100K+ </h3>
        <p> Happy Customers </p>
    </div>
    
    <div>
        <h3> 4.9★ </h3>
        <p> Rating </p>
    </div>
    </div>

    <center>
        <h3> Shop by Category </h3>
        <p> Browse through our extensive collection of electronics and find exactly what you need </p>
    </center>


    </body>
</html>