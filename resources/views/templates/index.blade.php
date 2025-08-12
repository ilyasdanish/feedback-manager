
@section('title', 'Templates')
@extends('theme.default')

@section('content')

    <!-- DATA TABLE -->
    <h3 class="title-5 m-b-35">Templates Management</h3>
    <div class="table-data__tool">
        <div class="table-data__tool-left">
            <form class="form-header" action="javascript:void(0);" method="POST">
                <input class="au-input au-input--xl au-input-search" type="text" name="search" placeholder="Search for template...">
                <button class="au-btn--submit" type="submit">
                    <i class="zmdi zmdi-search"></i>
                </button>
            </form>
        </div>
        <div class="table-data__tool-right">
            <button onclick="javascript:window.location='{!! route('template.add') !!}'" class="au-btn au-btn-icon au-btn--green au-btn--small">
                <i class="zmdi zmdi-plus"></i>Create a template</button>
        </div>
    </div>
    <div class="">
        <table id="table-data2" class="table table-striped hover">
            <thead style="background: #000; color: #fff;">
            <tr>
                <th>#ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Created</th>
                <th class="text-right">Action</th>
            </tr>
            </thead>
            <tbody>
            @if(count($rows))
                @foreach($rows as $row)
                    <tr class="tr-shadow">
                        <td>{{$row->id}}</td>
                        <td class="desc">{{ $row->name }}</td>
                        <td class="desc">{!! $row->category? $row->category->name : "N/A" !!}</td>
                        <td ><small>{{ $row->description }}</small></td>
                        <td>{!! date('d/m/Y', strtotime($row->created_at))  !!}</td>
                        <td>
                            <div class="table-data-feature">
{{--                                <button class="item" data-toggle="tooltip" data-placement="top" title="Send">--}}
{{--                                    <i class="zmdi zmdi-mail-send"></i>--}}
{{--                                </button>--}}

                                <form class="item" action="{{ route('template.edit', $row->id) }}" method="post" style="display: inline">
                                    @csrf
                                    @method('GET')
                                    <button class="item" data-toggle="tooltip" data-placement="top" title="Edit">
                                        <i class="zmdi zmdi-edit"></i>
                                    </button>
                                </form>
                                <form class="item" action="{{ route('template.duplicate', $row->id) }}" method="post" style="display: inline">
                                    @csrf
                                    @method('GET')
                                    <button class="item" data-toggle="tooltip" data-placement="top" title="Duplicate">
                                        <i class="zmdi zmdi-copy"></i>
                                    </button>
                                </form>
                                <form class="item" action="{{ route('template.delete', $row->id) }}" method="post" style="display: inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="item" data-toggle="tooltip" data-placement="top" title="Delete">
                                        <i class="zmdi zmdi-delete"></i>
                                    </button>
                                </form>
{{--                                <button class="item" data-toggle="tooltip" data-placement="top" title="More">--}}
{{--                                    <i class="zmdi zmdi-more"></i>--}}
{{--                                </button>--}}
                            </div>
                        </td>
                    </tr>

                @endforeach
            @else
                <tr><td  class="text-center">No process found!</td><td></td><td></td><td></td><td></td></tr>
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
