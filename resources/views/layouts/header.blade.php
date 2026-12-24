<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="format-detection" content="telephone=no">

        <!-- Mobile Specific -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- PAGE TITLE HERE -->
        <title>Dashboard</title>

        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/assets/teamuran/teamuran.png') }}">

        <link href="{{ asset('public/assets/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet"
            type="text/css" />
        <link href="{{ asset('public/assets/vendor/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet"
            type="text/css" />
        <link href="{{asset('public/assets/vendor/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css"/>
        <link href="{{ asset('public/assets/css/style.css') }}" rel="stylesheet" type="text/css" />

    </head>

    <body>

        <div id="preloader">
            <div class="waviy">

            </div>
        </div>

        <div id="main-wrapper">

            <div class="nav-header">
                <a href="" class="brand-logo">
                    <!-- Logo Abbr -->

                    <!-- Brand Title -->
                    @hasrole('admin')
                        <img class="brand-title" src="{{ asset('public/assets/teamuran/teamuran.png') }}" width="123"
                            height="110" alt="Brand Title">
                    @endhasrole
                    <img class="brand-title" src="{{ $brandLogo }}" width="123" height="110" alt="Brand Logo">
                </a>
                <div class="nav-control">
                    <div class="hamburger">
                        <span class="line"></span><span class="line"></span><span class="line"></span>
                    </div>
                </div>
            </div>

            <div class="header">
                <div class="header-content">
                    <nav class="navbar navbar-expand">
                        <div class="collapse navbar-collapse justify-content-between">
                            <div class="header-left">
                                <div class="dashboard_bar">
                                    @if(auth()->user()->roles->count() > 0)
                                        {{ auth()->user()->roles->pluck('name')->join(', ') }}
                                    @else
                                        Super Admin
                                    @endif
                                </div>
                            </div>
                            <ul class="navbar-nav header-right">

                                <li class="nav-item dropdown header-profile">
                                    <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                                        <img src="{{ asset('public/assets/images/profile/pic1.jpg')}}" alt="">
                                        <div class="header-info ms-3">
                                            <span>{{ auth()->user()->name }}</span>
                                            <small>
                                                @if(auth()->user()->roles->count() > 0)
                                                    {{ auth()->user()->roles->pluck('name')->join(', ') }}
                                                @else
                                                    Super Admin
                                                @endif
                                            </small>
                                        </div>

                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">

                                        <a href="{{ route('logout') }}" class="dropdown-item ai-icon"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger"
                                                    width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                <polyline points="16 17 21 12 16 7"></polyline>
                                                <line x1="21" y1="12" x2="9" y2="12"></line>
                                            </svg>
                                            <span class="ms-2">Logout </span>
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>

                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>

            <div class="deznav">
                <div class="deznav-scroll">
                    <ul class="metismenu" id="menu">

                        @if(auth()->user()->roles->first()->condition_dashboards == 1)
                            <li>
                                <a class="" href="/dashboard">
                                    <i class="flaticon-025-dashboard"></i>
                                    <span class="nav-text">Dashboard</span>
                                </a>
                            </li>

                            <li><a class="ai-icon" href="{{ route('order.home') }}"><i class="flaticon-013-checkmark"></i><span class="nav-text">Orders</span></a></li>
                            <li><a class="ai-icon" href="{{ route('revenue.index') }}"><i class="flaticon-086-star"></i><span class="nav-text">Revenue</span></a></li>

                            <li><a class="has-arrow ai-icon" href="/roles" aria-expanded="false">
                                    <i class="flaticon-072-printer"></i>
                                    <span class="nav-text">Roles</span>
                                </a>

                            </li>
                            <li><a class="has-arrow ai-icon" href="/permission" aria-expanded="false">
                                    <i class="flaticon-072-printer"></i>
                                    <span class="nav-text">Permission</span>
                                </a>

                            </li>
                            <li>
                                <a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                    <i class="flaticon-072-printer"></i>
                                    <span class="nav-text">Restaurant</span>
                                </a>
                                <ul aria-expanded="false">
                                    <li><a href="{{ route('User.create') }}">Create </a></li>
                                    <li><a href="{{ route('User.home') }}">View All</a></li>
                                    <li><a href="{{ route('Banners.home') }}">Banners</a></li>

                                </ul>
                            </li>
                            <li><a class="" href="/Plan" aria-expanded="false">
                                    <i class="flaticon-072-printer"></i>
                                    <span class="nav-text">Plans</span>
                                </a>
                                <li><a class="" href="/Subscriptions" aria-expanded="false">
                                        <i class="flaticon-072-printer"></i>
                                        <span class="nav-text">Subscriptions</span>
                                    </a>

                        @elseif(auth()->user()->roles->first()->condition_dashboards == 2)
                            <li>
                                <a class="" href="/dashboard/restaurant">
                                    <i class="flaticon-025-dashboard"></i>
                                    <span class="nav-text">Dashboard</span>
                                </a>
                            </li>

                            <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                    <i class="flaticon-041-graph"></i>
                                    <span class="nav-text">Menu</span>
                                </a>
                                <ul aria-expanded="false">
                                    <li><a href="{{ route('Category.home') }}">Categries</a></li>
                                    <li><a href="{{ route('Subcategory.home') }}">SubCategries</a></li>

                                    <li><a href="{{ route('Product.home') }}">Product</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="/orders" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Orders</span>
                                </a>
                            </li>
                            <li>
                                <a href="/orders/pos" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Counter</span>
                                </a>
                            </li>
                            <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                    <i class="flaticon-086-star"></i>
                                    <span class="nav-text">Reporting</span>
                                </a>
                                <ul aria-expanded="false">

                                    <li><a href="/orders/report">Today reporting</a></li>
                                    <li><a href="/revenue">Revenue</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="ai-icon" href="javascript:void(0)" onclick="openPrinterSettings()">
                                    <i class="fa fa-print"></i>
                                    <span class="nav-text">Printer Settings</span>
                                    <span id="printer-dot" class="ms-2 badge badge-circle bg-secondary" style="width: 10px; height: 10px; padding: 0;"></span>
                                </a>
                            </li>
                            <li><a href="{{route('index.Branch')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Branches</span>
                                </a>
                            </li>
                            <li><a href="{{route('index.City')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">city</span>
                                </a>
                            </li>
                            <li><a href="{{route('index.Area')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Area</span>
                                </a>
                            </li>
                            <li><a href="{{route('index.RestaurantArea')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">delivery fee</span>
                                </a>
                            </li>
                            <li><a href="{{ route('view.integrations')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">integrations</span>
                                </a>
                            </li>
                            <li><a href="{{ route('restaurant.admin.report')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Reporting</span>
                                </a>
                            </li>
                            <li><a href="{{ route('reviews.index')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Reviews</span>
                                </a>
                            </li>
                            <li><a href="{{ route('admin.top_products')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Top 5 Selling Products </span>
                                </a>
                            </li>
                            <li><a href="{{ route('admin.abandoned_carts')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Abandoned Cart </span>
                                </a>
                            </li>
                            <li><a href="{{ route('restaurant.area.report')}}" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Area Wise Sales</span>
                                </a>
                            </li>

                        @endif
                        @if(auth()->user()->roles->first()->condition_dashboards == 3)
                            <li>
                                <a class="" href="/dashboard/branch">
                                    <i class="flaticon-025-dashboard"></i>
                                    <span class="nav-text">Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="/orders" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Orders</span>
                                </a>
                            </li>
                            <li>
                                <a href="/orders/pos" class="ai-icon" aria-expanded="false">
                                    <i class="flaticon-013-checkmark"></i>
                                    <span class="nav-text">Counter</span>
                                </a>
                            </li>
                            <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                                    <i class="flaticon-086-star"></i>
                                    <span class="nav-text">Reporting</span>
                                </a>
                                <ul aria-expanded="false">

                                    <li><a href="/orders/report">Today reporting</a></li>
                                    <li><a href="/revenue">Revenue</a></li>
                                </ul>
                            </li>
                            <li>
                                <a class="ai-icon" href="javascript:void(0)" onclick="openPrinterSettings()">
                                    <i class="fa fa-print"></i>
                                    <span class="nav-text">Printer Settings</span>
                                    <span id="printer-dot" class="ms-2 badge badge-circle bg-secondary" style="width: 10px; height: 10px; padding: 0;"></span>
                                </a>
                            </li>

                            <!--   <li class="nav-item">-->
                            <!--    <a class="nav-link" href="{{route('index.Staff')}}" onclick="openPrinterSettings()">-->
                            <!--        <i class="fa fa-print"></i>-->
                            <!--        <span>Staffs</span>-->
                            <!--        <span id="printer-dot" class="ms-2 badge badge-circle bg-secondary" style="width: 10px; height: 10px; padding: 0;"></span>-->
                            <!--    </a>-->
                            <!--</li>-->
                            <!--   <li class="nav-item">-->
                            <!--    <a class="nav-link" href="/tables" onclick="openPrinterSettings()">-->
                            <!--        <i class="fa fa-print"></i>-->
                            <!--        <span>Tables </span>-->
                            <!--        <span id="printer-dot" class="ms-2 badge badge-circle bg-secondary" style="width: 10px; height: 10px; padding: 0;"></span>-->
                            <!--    </a>-->
                            <!--</li>-->
                        @endif
                        @if(auth()->user()->roles->first()->condition_dashboards == 6)
                            <li class="nav-item">
                                <a class="nav-link" href="/orders">
                                    <i class="fa fa-list"></i>
                                    <span>Orders</span>
                                </a>
                            </li>

                        @endif
                        @if(auth()->user()->roles->first()->condition_dashboards == 7)
                            <li class="nav-item">
                                <a class="nav-link" href="/orders">
                                    <i class="fa fa-list"></i>
                                    <span>Orders</span>
                                </a>
                            </li>

                        @endif

                    </ul>

                </div>
            </div>
