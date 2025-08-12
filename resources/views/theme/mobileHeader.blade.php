<header class="header-mobile d-block d-lg-none">
    <div class="header-mobile__bar" >
        <div class="container-fluid" >
            <div class="header-mobile-inner" >
                <a class="logo" href="{{route('home')}}">
                    <img src="{!! asset('theme/images/icon/logo.png') !!}" alt="CoolAdmin">
                </a>
                <div class="d-flex flex-row justify-content-between ">
                    <div class="noti-wrap" >
                        <div class="noti__item js-item-menu" >
                            <i class="zmdi zmdi-notifications"></i>
                            <span class="quantity">0</span>
                            <div class="notifi-dropdown js-dropdown" >
{{--                                <div class="notifi__title" >--}}
{{--                                    <p>You have 0 Notifications</p>--}}
{{--                                </div>--}}
{{--                                <div class="notifi__item" >--}}
{{--                                    <div class="bg-c1 img-cir img-40" >--}}
{{--                                        <i class="zmdi zmdi-email-open"></i>--}}
{{--                                    </div>--}}
{{--                                    <div class="content" >--}}
{{--                                        <p>You got a email notification</p>--}}
{{--                                        <span class="date">April 12, 2018 06:50</span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="notifi__item" >--}}
{{--                                    <div class="bg-c2 img-cir img-40" >--}}
{{--                                        <i class="zmdi zmdi-account-box"></i>--}}
{{--                                    </div>--}}
{{--                                    <div class="content" >--}}
{{--                                        <p>Your account has been blocked</p>--}}
{{--                                        <span class="date">April 12, 2018 06:50</span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="notifi__item" >--}}
{{--                                    <div class="bg-c3 img-cir img-40" >--}}
{{--                                        <i class="zmdi zmdi-file-text"></i>--}}
{{--                                    </div>--}}
{{--                                    <div class="content" >--}}
{{--                                        <p>You got a new file</p>--}}
{{--                                        <span class="date">April 12, 2018 06:50</span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="notifi__footer" >--}}
{{--                                    <a href="#">All notifications</a>--}}
{{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                    <button class="hamburger hamburger--slider ml-4" type="button">
<span class="hamburger-box">
<span class="hamburger-inner"></span>
</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
    <nav class="navbar-mobile">
        <div class="container-fluid" >
            <ul class="navbar-mobile__list list-unstyled">
            <li >
                <a  href="{{route('home')}}">
                    <i class="fas fa-home"></i>Dashboard</a>
            </li>
                <li>
                    <a href="{{route('notifications')}}">
                        <i class="fas fa-bell"></i>Notifications</a>
                </li>
{{--            <li>--}}
{{--                <a href="#">--}}
{{--                    <i class="fas fa-search"></i>Search</a>--}}
{{--            </li>--}}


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

            <li>
                <a href="{{route('templates')}}">
                    <i class="fas fa-newspaper"></i>Templates</a>
            </li>



{{--                <li>--}}
{{--                    <a href="{{route('reports')}}">--}}
{{--                        <i class="fas fa-solid  fa-bar-chart-o"></i>Reports</a>--}}
{{--                </li>--}}
                <li>
                    <a href="{{route('users')}}">
                        <i class="fas fa-solid  fa-users"></i>Users</a>
                </li>

        </ul>
        </div>
    </nav>

</header>
