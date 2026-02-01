<!-- Page Sidebar Start-->
<div class="sidebar-wrapper" data-layout="stroke-svg">
    <div class="logo-wrapper">
        <a href="{{ route('home') }}">
            <img class="img-fluid" src="{{ asset('public/assets/images/logo/logo.png') }}" alt="">
        </a>
        <div class="back-btn">
            <i class="fa fa-angle-left"> </i>
        </div>
        <div class="toggle-sidebar">
            <i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i>
        </div>
    </div>
    <div class="logo-icon-wrapper">
        <a href="{{ route('home') }}">
            <img class="img-fluid" src="{{ asset('public/assets/images/logo/logo-icon.png') }}" alt="">
        </a>
    </div>
    <nav class="sidebar-main">
        <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
        <div id="sidebar-menu">
            <ul class="sidebar-links" id="simple-bar">
                <li class="back-btn">
                    <a href="{{ route('home') }}">
                        <img class="img-fluid" src="{{ asset('public/assets/images/logo/logo-icon.png') }}" alt="">
                    </a>
                    <div class="mobile-back text-end"> <span>Back </span>
                        <i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                    </div>
                </li>
                <li></li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('home') }}">
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('hospitals.index') }}">
                        <span>Hospitals</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('departments.index') }}">
                        <span>Departments</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('designations.index') }}">
                        <span>Designations</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('doctors.index') }}">
                        <span>Doctors</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('packages.index') }}">
                        <span>Packages</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('ambulances.index') }}">
                        <span>Ambulances</span>
                    </a>
                </li>
                <li class="sidebar-list">
                    <i class="fa fa-thumb-tack"> </i>
                    <a class="sidebar-link sidebar-title link-nav" href="{{ route('drivers.index') }}">
                        <span>Drivers</span>
                    </a>
                </li>
            </ul>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </div>
    </nav>
</div>
<!-- Page Sidebar Ends-->