<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product  Customer</title>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Customer Portal</h4>
            <p>Shopping portal</p>
        </div>
    </div>
    <ul class="nav_menu">
        <li class="nav_item">
            <a href="{{ route('customer.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            Dashboard
            </a>
        </li>
         <li class="nav_item">
            <a href="{{ route('customer.dashboard') }}" class="nav-link">
            <i class="bi bi-speedometer2"></i>
            Browser Products
            </a>
        </li>
         <li class="nav_item">
            <a href="{{ route('customer.dashboard') }}" class="nav-link">
            <i class="bi bi-bag-check"></i>
            My Cart
            </a>
        </li>
         <li class="nav_item">
            <a href="{{ route('customer.dashboard') }}" class="nav-link">
            <i class="bi bi-receipt"></i>
            My Order
            </a>
        </li>
    </ul>

    <div class="main-content">
        <div class="top-bar">
            <h3>product</h3>
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

        </div>
        @if(session())
    </div>

</body>
</html>
