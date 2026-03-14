<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Main</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);"
                                class="subdrop {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i
                                    data-feather="grid"></i><span>Dashboard</span><span class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="{{ route('admin.dashboard') }}"
                                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Admin
                                        Dashboard</a></li>
                                {{-- <li><a href="sales-dashboard.html">Sales Dashboard</a></li> --}}
                            </ul>
                        </li>

                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">All Pages</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);"
                                class="subdrop {{ in_array($active_page ?? '', ['pages', 'page_banner']) ? 'active' : '' }}">
                                <i data-feather="smartphone"></i>
                                <span>Pages</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('pages') }}"
                                        class="@if (($active_page ?? '') == 'pages') active @endif">All</a>
                                </li>
                                <li><a href="{{ route('page_banner') }}"
                                        class="@if (($active_page ?? '') == 'page_banner') active @endif">Page banner</a>
                                </li>

                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Home page</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'banner') active @endif">
                            <a href="{{ route('admin.banner') }}"><i data-feather="box"></i><span>Banner's</span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'home_section') active @endif">
                            <a href="{{ route('home.section') }}"><i data-feather="box"></i><span>Section manage</span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'home_common_section') active @endif">
                            <a href="{{ route('home.common.section') }}"><i data-feather="box"></i><span>Section Data</span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">About-us page</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'our-story') active @endif">
                            <a href="{{ route('about.our_story') }}"><i data-feather="box"></i><span>Our
                                    Story</span></a>
                        </li>
                        <li class="{{ in_array($active_page ?? '', ['about-us', 'add-about','edit-about']) ? 'active' : '' }}">
                            <a href="{{ route('about.about_us') }}"><i data-feather="box"></i><span>About us</span></a>
                        </li>
                        <li class="{{ in_array($active_page ?? '', ['vmo']) ? 'active' : '' }}">
                            <a href="{{ route('about.vision_mission_value') }}"><i data-feather="box"></i><span>Vision-Mission</span></a>
                        </li>
                        <li class="{{ in_array($active_page ?? '', ['our-team','add-team','edit-team']) ? 'active' : '' }}">
                            <a href="{{ route('about.our_team') }}"><i data-feather="box"></i><span>Our team</span></a>
                        </li>
                    </ul>
                </li>
                <h6 class="submenu-hdr">Services page's</h6>
                <br>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Domestic services</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'domestic_section') active @endif">
                            <a href="{{ route('domestic.section') }}"><i data-feather="box"></i><span>Section manage </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'domestic_common_section') active @endif">
                            <a href="{{ route('domestic.common.section') }}"><i data-feather="box"></i><span>Section data </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'domestic_usps_list') active @endif">
                            <a href="{{ route('domestic.usps_list') }}"><i data-feather="box"></i><span>USPs </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'domestic_review_list') active @endif">
                            <a href="{{ route('domestic.review_list') }}"><i data-feather="box"></i><span>Customer review </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'domestic_faq_list') active @endif">
                            <a href="{{ route('domestic.faq_list') }}"><i data-feather="box"></i><span>Faq's </span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">International services</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'international_section') active @endif">
                            <a href="{{ route('international.section') }}"><i data-feather="box"></i><span>Section manage </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'international_common_section') active @endif">
                            <a href="{{ route('international.common.section') }}"><i data-feather="box"></i><span>Section data </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'international_usps_list') active @endif">
                            <a href="{{ route('international.usps_list') }}"><i data-feather="box"></i><span>USPs </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'international_review_list') active @endif">
                            <a href="{{ route('international.review_list') }}"><i data-feather="box"></i><span>Customer review </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'international_faq_list') active @endif">
                            <a href="{{ route('international.faq_list') }}"><i data-feather="box"></i><span>Faq's </span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">D2C services</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'd2c_section') active @endif">
                            <a href="{{ route('d2c.section') }}"><i data-feather="box"></i><span>Section manage </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'd2c_common_section') active @endif">
                            <a href="{{ route('d2c.common.section') }}"><i data-feather="box"></i><span>Section data </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'd2c_usps_list') active @endif">
                            <a href="{{ route('d2c.usps_list') }}"><i data-feather="box"></i><span>USPs </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'd2c_review_list') active @endif">
                            <a href="{{ route('d2c.review_list') }}"><i data-feather="box"></i><span>Customer review </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'd2c_faq_list') active @endif">
                            <a href="{{ route('d2c.faq_list') }}"><i data-feather="box"></i><span>Faq's </span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Franchise page</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'franchise_section') active @endif">
                            <a href="{{ route('franchise.section') }}"><i data-feather="box"></i><span>Section manage </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'franchise_common_section') active @endif">
                            <a href="{{ route('franchise.common.section') }}"><i data-feather="box"></i><span>Section data </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'franchise_review_list') active @endif">
                            <a href="{{ route('franchise.review_list') }}"><i data-feather="box"></i><span>Customer review </span></a>
                        </li>
                        <li class=" @if (($active_page ?? '') == 'franchise_faq_list') active @endif">
                            <a href="{{ route('franchise.faq_list') }}"><i data-feather="box"></i><span>Faq's </span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">B2B manufacturer</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'b2b_blog') active @endif">
                            <a href="{{ route('b2b.blog_list') }}"><i data-feather="box"></i><span>Blog manage </span></a>
                        </li>
                         <li class=" @if (($active_page ?? '') == 'b2b_usps_list') active @endif">
                            <a href="{{ route('b2b.usps_list') }}"><i data-feather="box"></i><span>USPs </span></a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Policy's</h6>
                    <ul>
                        <li class=" @if (($active_page ?? '') == 'policy') active @endif">
                            <a href="{{ route('policy.list') }}"><i data-feather="box"></i><span>T & C or Policy manage </span></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>


<!-- /Sidebar -->
