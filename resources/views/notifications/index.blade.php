
@section('title', 'Notifications')
@extends('theme.default')

@section('content')

    <!-- DATA TABLE -->
    <h3 class="title-5 m-b-35">Notifications</h3>
    <div class="table-data__tool">
        <div class="table-data__tool-left">
            <form class="form-header" action="javascript:void(0);" method="POST">
                <input class="au-input au-input--xl au-input-search" type="text" name="search" placeholder="Search for notification...">
                <button class="au-btn--submit" type="submit">
                    <i class="zmdi zmdi-search"></i>
                </button>
            </form>
        </div>
    </div>
    <div class="">
        <table id="table-data2" class="table table-striped hover">
            <thead style="background: #000; color: #fff;">
            <tr>
                <th>#ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Time</th>
                <th class="text-right">Action</th>
            </tr>
            </thead>
            <tbody>
            @if(count($notifications))
                @foreach($notifications as $row)
                    <tr class="tr-shadow">
                        <td>{{$row->id}}</td>
                        <td class="desc {!! $row->read ? "" : "font-weight-bold" !!}">{{ $row->title }}</td>
                        <td class="desc">{!! $row->content !!}</td>
                        <td class="desc">{!! date('D, d M Y h:i A', strtotime($row->created_at)) !!}</td>
                        <td>
                            <div class="table-data-feature">
                                <form class="item" action="{{ route('notifications.view', $row->id) }}" method="post" style="display: inline">
                                    @csrf
                                    @method('GET')
                                    <button class="item " data-toggle="tooltip" data-placement="top" title="Read">
                                        @if($row->read)
                                            <i class="zmdi zmdi-eye"></i>
                                        @else
                                            <i class="zmdi zmdi-eye-off"></i>
                                        @endif

                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @endforeach
            @else
                <tr><td  class="text-center">No process found!</td><td></td><td></td><td></td></tr>
            @endif
            </tbody>
        </table>
    </div>
    <!-- END DATA TABLE -->
    <script>
        $(document).ready( function () {
            //let table = new DataTable('#table-data2');
            let table = $('#table-data2').DataTable({
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                columnDefs: [
                    {
                        target: 2,
                        visible: false
                    }
                ],
                paging: true,
                // info: false,
                searching: true,
                ordering:  false,
                stateSave: true
            });
            document.querySelectorAll('.au-input-search').forEach((el) => {
                el.addEventListener(el.type === 'text' ? 'keyup' : 'change', () =>
                    filterGlobal(table)
                );
            });

            function filterGlobal(table) {
                let filter = document.querySelector('.au-input-search');
                let regex = 0;
                let smart = 1;

                table.search(filter.value, regex.checked, smart.checked).draw();
            }

        });
    </script>
    <style>
        .dataTables_filter,
        .dataTables_length{
            display: none;
        }
    </style>
@endsection
