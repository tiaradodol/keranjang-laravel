<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
            <a href="{{ route('cart.index') }}" class="nav-link">
            <i class="bi bi-bag-check"></i>
            My Cart
            </a>
        </li>
         <li class="nav_item">
            <a href="{{ route('customer.orders') }}" class="nav-link">
            <i class="bi bi-receipt"></i>
            My Orders
            </a>
        </li>
    </ul>

    <div class="main-content">
        <div class="top-bar">
            <h3>Order History</h3>
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

        </div>
        @if(session())
    </div>

    @if($orders ->count() > 0)
    <div class="orders-table">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>payment</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                  <thead>
                    <tr>
                        <td>{{$order->order_number}}</td>
                        <td>{{$order->created_at->format('d M Y')}}</td>
                        <td>Rp{{number_format($order->total_amount,2,',','.')}}</td>
                        <td class="text-uppercase">{{str_replace('_','',$order->payment_method)}}</td>
                        <td>
                            <span class="badge-status status-{{$order->status}}">
                                {{ucfirst($order->status)}}
                            </span>
                        </td>
                        <td>
                            <a href="{{route('customer.orders.show',$order->id)}}" class="btn-view">
                                View Detail
                            </a>
                        </td>
                    </tr>
                  </thead>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-3">
            {{$order->links()}}
        </div>
    </div>
    @else
    <div class="empty-state">
        <i class="bi bi-clipboard-x"></i>
        <h4>No Orders</h4>
        <a href="{{route('customer.products')}}" class="btn-success mt-3">
            Start Shopping
        </a>
    </div>
    @endif
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
