<div class="sidebar">
    <div class="sidebar-header">
        <h4>panel admin</h4>
        <p>management system</p>
    </div>

    <ul class="nav-menu">

        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> dashboard
            </a>
        </li>


        <li class="nav-item">
            <a href="{{ route('products.index') }}"
               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> product management
            </a>
        </li>

           <li class="nav-item">
            <a href="{{ route('admin.orders.index') }}"
               class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-cart-check"></i> manage order
            </a>
        </li>


        <li class="nav-item">
            <a href="{{ route('admin.sales') }}"
               class="nav-link {{ request()->routeIs('admin.sales*') ? 'active' : '' }}">
                <i class="bi bi-graph-up"></i> sales reports
            </a>
        </li>
    </ul>
</div>
