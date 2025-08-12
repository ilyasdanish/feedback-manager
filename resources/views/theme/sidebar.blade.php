<aside class="menu-sidebar d-none d-lg-block">
    <div class="logo" >
        <a href="{{route('home')}}">
            <img src="{!! asset('theme/images/icon/logo.png') !!}" alt="CoolAdmin">
        </a>
    </div>
    <div class="menu-sidebar__content js-scrollbar1" >
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li class="">
                    <a  href="{{route('home')}}">
                        <i class="fas fa-home"></i>Dashboard</a>
                </li>
                <li>
                    <a href="{{route('notifications')}}">
                        <i class="fas fa-bell"></i>Notifications
                        <span class="notification-count"></span>
                    </a>
                </li>
{{--                <li>--}}
{{--                    <a href="#">--}}
{{--                        <i class="fas fa-search"></i>Search</a>--}}
{{--                </li>--}}
                <div class="dropdown-divider"></div>
{{--                <li>--}}
{{--                    <a href="{{route('inspection.add')}}">--}}
{{--                        <i class="fas fa-calendar-alt"></i>Schedule quality check</a>--}}
{{--                </li>--}}
{{--                <li>--}}
{{--                    <a href="{{route('inspections')}}">--}}
{{--                        <i class="fa fa-check-circle"></i>Quality checks</a>--}}
{{--                </li>--}}
                <li>
                    <a href="{{route('feedback.index')}}">
                        <i class="fa-solid fa-comments"></i>Feedback</a>
                </li>
                <li>
                    <a href="{{route('rma.index')}}">
                        <i class="fas fa-solid fa-right-left"></i>RMA</a>
                </li>
                <li>
                    <a href="{{route('support.index')}}">
                        <i class="fas fa-solid fa-headset"></i>Support</a>
                </li>
                <div class="dropdown-divider"></div>

                <li>
                    <a href="{{route('templates')}}">
                        <i class="fas fa-file-text"></i>Templates</a>
                </li>

                <li>
                    <a href="{{route('reports')}}">
                        <i class="fas fa-solid  fa-bar-chart-o"></i>Reports</a>
                </li>

                <li>
                    <a href="{{route('users')}}">
                        <i class="fas fa-solid  fa-users"></i>Users</a>
                </li>

            </ul>
        </nav>
        </div>
</aside>
<script>
    $(document).ready(function() {
        var currentUrl = window.location.href;

        // Loop through each anchor tag in the sidebar
        $('.navbar__list a, .navbar-mobile__list a').each(function() {
            var linkUrl = $(this).attr('href');

            // Check if the current URL contains the link URL
            if (currentUrl.includes(linkUrl)) {
                // Add the 'active' class to the current <li>
                $(this).closest('li').addClass('active');

                // If the current menu item has a submenu, add 'active' to the parent <li> as well
                if ($(this).closest('li').hasClass('has-sub')) {
                    $(this).closest('.has-sub').addClass('active');
                }
            }
        });
    });
</script>
