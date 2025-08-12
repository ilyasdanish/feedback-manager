
@section('title', 'Users')
@extends('theme.default')

@section('content')

    <!-- DATA TABLE -->
    <h3 class="title-5 m-b-35">Users Management</h3>
    <div class="table-data__tool">
        <div class="table-data__tool-left">
            <form class="form-header" action="javascript:void(0);" method="POST">
                <input class="au-input au-input--xl au-input-search" type="text" name="search" placeholder="Search for user...">
                <button class="au-btn--submit" type="submit">
                    <i class="zmdi zmdi-search"></i>
                </button>
            </form>
        </div>
        <div class="table-data__tool-right">
            <button onclick="javascript:window.location='{!! route('user.insert') !!}'" class="au-btn au-btn-icon au-btn--green au-btn--small sync-users">
                <i class="fas fa-users"></i>Synchronize users</button>
            <button style="display: none" class="btn au-btn au-btn-icon au-btn--green au-btn--small sync-loading" type="button" disabled >
                <span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
                Loading...
            </button>
        </div>
    </div>
    <div class="">
        <table id="table-data2" class="table table-striped hover">
            <thead style="background: #000; color: #fff;">
            <tr>
                <th>#ID</th>
                <th>Name</th>
                <th>Email Address</th>
                <th class="text-center">
                    Permissions<br>
                    @foreach($types as $key => $resource)
                    <span class="fs-6 mx-2">{{$resource}}</span>

                    @endforeach
                </th>
                <th class="text-right">Registered</th>
            </tr>
            </thead>
            <tbody>
            @if(count($rows))
                @foreach($rows as $row)
                    <tr class="tr-shadow" data-row="{{$row->id}}">
                        <td>{{$row->id}}</td>
                        <td class="desc">{{ $row->name }}</td>
                        <td>{{ $row->email }}: ({{ $row->account_type }})</td>
                        <td class="text-center">
                            <form method="post" action="javascript:void(0)" >
                                <input type="hidden" name="user_id" value="{{$row->id}}">
                                @php
                                 $userPermission = $row->resources ? json_decode($row->resources) : [1 => 1];
                                @endphp
                                @foreach($types as $key => $resource)
                                    <input class="mx-3 checkbox" type="checkbox" name="resources[]" data-toggle="tooltip" data-placement="top" title="{{$resource}}" value="{{$key}}" {!! in_array($key, $userPermission) ? "checked" : "" !!}>
                                @endforeach
                            </form>
                        </td>
                        <td class="text-right">{{ $row->created_at }}</td>
                    </tr>

                @endforeach
            @else
                <tr><td></td><td  class="text-center">No user found!</td><td></td></tr>
            @endif
            </tbody>
        </table>
    </div>
    <div id="sync-popup" style="display: none;" class="btn btn-danger">
        <p>Sync in progress. Please wait...</p>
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
                pageLength: 50,
                paging: true,
               // info: false,
                searching: true,
                ordering:  false,
                stateSave: false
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

            $('.sync-users').on('click', function (){
                $(this).hide();
                $('.sync-loading').show();
            });

            $(document).on('change', 'input.checkbox', function (){
                var form = $(this).parents('form');
                form.submit();
            });

            $(document).on('submit', 'form', function (){
                var url = "{!! route("user.update") !!}";

               var data = $(this).serializeArray();

                //return false;
                ajaxCall(data, url);
            });

            function ajaxCall(data, url) {
                // Send AJAX request to update resources
                $.ajax({
                    url: url,
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                    },
                    data: data,
                    success: function (response) {
                        if (!response.success) {
                            console.error('Error:', response.message);
                            alert(response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', xhr.responseJSON ? xhr.responseJSON.message : 'Unknown error');
                        alert(xhr.responseJSON ? xhr.responseJSON.message : 'An unexpected error occurred.');
                    }
                });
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
