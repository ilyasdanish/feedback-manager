<header class="header-desktop d-none d-lg-block">
    <div class="section__content section__content--p30" >
        <div class="container-fluid" >
            <div class="header-wrap" >
                <form class="form-header" action="" method="POST">
{{--                    <input class="au-input au-input--xl" type="text" name="search" placeholder="Search for datas &amp; reports...">--}}
{{--                    <button class="au-btn--submit" type="submit">--}}
{{--                        <i class="zmdi zmdi-search"></i>--}}
{{--                    </button>--}}
                    <h1 >e-Feedback</h1>
                </form>

                <div class="header-button" >
                    <div class="noti-wrap" >
                        <div class="noti__item js-item-menu" >
                            <i class="zmdi zmdi-notifications"></i>
                            <span class="quantity">0</span>
                            <div class="notifi-dropdown js-dropdown" >
{{--                                <div class="notifi__title" >--}}
{{--                                    <p>You have 3 Notifications</p>--}}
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

                </div>
            </div>
        </div>
    </div>
</header>
<script>
    // Fetch last 3 unread notifications of a specific type with total count using AJAX
    function fetchUnreadNotifications() {
        $.get("{{ url('/notifications/latest') }}", function (data) {
            displayNotifications(data);
        });
    }

    // Display notifications and total count in the UI
    function displayNotifications(data) {
        const container = $(".notifi-dropdown");
        const containerCount = $(".noti-wrap .quantity");
        container.empty();

        if (data.notifications.length > 0) {
            container.append(`<div class="notifi__title" ><p>Last ${data.notifications.length} Unread Notifications</p></div>`);

            data.notifications.forEach(function (notification) {
                var now = new Date(`${notification.timestamp}`);
                const notificationHtml = `
                    <div onclick="window.location='{!! url('/notifications') !!}/${notification.id}'" class="notifi__item" >
                        <div class="bg-c1 type-${notification.type} img-cir img-40" >
                            <i class="zmdi zmdi-${notification.type}"></i>
                        </div>
                        <div class="content" >
                            <p>${notification.title}</p>
                            <span class="date">${now.toDateString()}</span>
                        </div>
                    </div>
                `;
                container.append(notificationHtml);
            });
            container.append(`<div class="notifi__footer" ><a href="{!! url('/notifications') !!}">All notifications</a></div>`);
        } else {
            container.append(`<div class="notifi__item" ><div class="content" ><p>No unread notifications.</p></div></div>`);
        }
        containerCount.text(`${data.unreadCount}`);
        $('.notification-count').addClass('badge badge-danger').text(`${data.unreadCount}`);
    }

    // Fetch last 3 unread notifications of a specific type with total count on page load
    $(document).ready(function () {
        // Specify the notification type you want to fetch
        fetchUnreadNotifications();
    });
</script>
