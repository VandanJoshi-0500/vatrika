<div class="leftside-menu">

    <!-- Brand Logo Light -->
    <a href="{{route('admin.dashboard')}}" class="logo logo-light">
        <span class="logo-lg">
            <img src="{{url('frontend/images/biglogowhite.png')}}" alt="logo">
        </span>
        <span class="logo-sm">
            <img src="{{url('frontend/images/smalllogowhite.png')}}" alt="small logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="{{route('admin.dashboard')}}" class="logo logo-dark">
        <span class="logo-lg">
            <img src="{{url('frontend/images/biglogowhite.png')}}" alt="dark logo">
        </span>
        <span class="logo-sm">
            <img src="{{url('frontend/images/smalllogowhite.png')}}" alt="small logo">
        </span>
    </a>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!--- Sidemenu -->
        <ul class="side-nav">

            <li class="side-nav-item">
                <a href="{{route('admin.dashboard')}}" class="side-nav-link">
                    <i class="ri-dashboard-3-line"></i>
                    <span> Dashboard </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarPages1" aria-expanded="false" aria-controls="sidebarPages" class="side-nav-link">
                    <i class="ri-user-settings-line"></i>
                    <span> Customers </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarPages1">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{route('admin.users')}}">Manage Customer</a>
                        </li>
                        {{-- <li>
                            <a href="{{route('admin.user.groups')}}">Manage Group</a>
                        </li> --}}
                        {{-- <li>
                            <a href="{{route('admin.wishlists')}}">Wishlists</a>
                        </li> --}}
                    </ul>
                </div>
            </li>

            {{-- <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarPages" aria-expanded="false" aria-controls="sidebarPages" class="side-nav-link">
                    <i class="ri-share-line"></i>
                    <span> Catalog </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarPages">
                    <ul class="side-nav-second-level">
                        <li>
                            <a href="{{route('admin.products')}}">Products</a>
                        </li>
                        <li>
                            <a href="{{route('admin.categories')}}">Categories</a>
                        </li>
                        <li>
                            <a href="{{route('admin.subcategory')}}">Sub-Categories</a>
                        </li>
                        <li>
                            <a href="{{route('admin.collections')}}">Collection</a>
                        </li>

                        <li>
                            <a href="{{route('admin.occassion')}}">Occassions</a>
                        </li>
                        <li>
                            <a href="{{route('admin.banners')}}">Banner</a>
                        </li>
                    </ul>
                </div>
            </li> --}}
        </ul>
        <!--- End Sidemenu -->

        <div class="clearfix"></div>
    </div>
</div>
<div class="content-page">
    <div class="content">

        <!-- Start Content-->
        <div class="container-fluid mt-3">
