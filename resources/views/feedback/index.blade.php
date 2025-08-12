
@section('title', 'Feedback')
@extends('theme.default')

@section('content')

    <!-- DATA TABLE -->
    <h3 class="title-5 m-b-35">{!! strtoupper($type_controller) !!}
         </h3>
    <div class="table-data__tool flex-row">
        <div class="table-data__tool-left">
            <form class="form-header" action="javascript:void(0);" method="POST">
                <input class="au-input au-input--full au-input-search" type="text" name="search" placeholder="Search for {!! $type_controller !!} form...">
                <button class="au-btn--submit" type="submit">
                    <i class="zmdi zmdi-search"></i>
                </button>
                <button id="archiveButton" class="au-btn-filter mx-2" ><i class="zmdi zmdi-filter-list"></i> Archives</button>
            </form>
        </div>
        <div class="table-data__tool-right d-flex d-xl-block mt-0">
            <button onclick="javascript:window.location='{!! route("{$type_controller}.add") !!}'" class="au-btn au-btn-icon au-btn--green au-btn--small d-none d-xl-inline mb-2">
                <i class="zmdi zmdi-plus"></i>Add New {!! strtoupper($type_controller) !!}</button>
            @if($admin)
                <button onclick="javascript:window.location='{!! route("{$type_controller}.categories") !!}'" class="au-btn au-btn-icon au-btn--blue au-btn--small d-none d-xl-inline mb-2">
                    <i class="zmdi zmdi-view-list"></i>Categories</button>
                <button class="au-btn au-btn-icon au-btn--blue bg-secondary au-btn--small d-none d-xl-inline mb-2" data-toggle="modal" data-target="#statusModal">
                    <i class="fa fa-list-check"></i>Statuses</button>
            @endif
            <button onclick="javascript:window.location='{!! route("{$type_controller}.view.board") !!}'" class="au-btn au-btn-icon au-btn--blue2 au-btn--small mb-2" data-toggle="tooltip" data-placement="top" title="View kanban Board">
                <i class="zmdi zmdi-view-column" style="font-size: 32px;    vertical-align: middle;"></i></button>

            <div class="d-flex d-xl-none">
                <!-- dropdown -->
                <div class="dropdown dropstart">
                    <button class="au-btn au-btn-icon au-btn--blue2 au-btn--small bg-secondary" href="javascript:void(0);" id="qualityAlertActionButtons"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="zmdi zmdi-more-vert" style="font-size: 32px;    vertical-align: middle;"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="qualityAlertActionButtons">
                        <a class="dropdown-item d-flex align-items-center" href="{!! route("{$type_controller}.add") !!}"><i
                                class="dropdown-item-icon zmdi zmdi-plus"></i> Add New {!! strtoupper($type_controller) !!}
                        </a>
                        @if($admin)
                            <a class="dropdown-item d-flex align-items-center" href="{!! route("{$type_controller}.categories") !!}"><i
                                    class="dropdown-item-icon zmdi zmdi-view-list"></i> Categories</a>
                            <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);"  data-toggle="modal" data-target="#statusModal"><i
                                    class="dropdown-item-icon fa fa-list-check"></i> Statuses</a>
                        @endif
                        <a class="dropdown-item d-flex align-items-center" href="{!! route("{$type_controller}.view.board") !!}"><i
                                class="dropdown-item-icon zmdi zmdi-view-column"></i> Kanban Board
                        </a>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="alertMessage" class="alertMessage alert alert-success" style="display: none;">
        Your data has been saved successfully!
    </div>
    <div class="">
        <table id="table-data2" class="table table-striped hover">
            <thead style="background: #000; color: #fff;">
            <tr>
                <th>Closed?</th>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Modify by</th>
                @if($priorities)
                    <th>Priority</th>
                @endif
                <th>Modify date</th>
                <th class="text-center">Comments</th>
                <th class="text-right">Action</th>
            </tr>
            </thead>
            <tbody>
            @if($rows->isNotEmpty())
                @foreach($rows as $row)
                    <tr class="tr-shadow">
                        <td>{!! $row->status ? $row->status->mark_closed : 0 !!}</td>
                        <td>{{ $row->id }}</td>
                        <td class="desc">
                            <a href="{{ route("{$type_controller}.view", $row->id) }}">
                                {{ $row->name }}
                            </a>
                                @if($row->user)
                                    <small class="d-block mt-3">{!! $row->user->name !!}</small>
                                @endif

                        </td>
                        @if($row->category)
                            <td>{!! $row->category->name !!}</td>
                        @else
                            <td></td>
                        @endif
                        <td >
                            @if($admin)
                                <!-- dropdown -->
                                <div class="dropdown dropstart">
                                    @php
                                    $stId = $row->status->id ?? rand(100000, 100000);
                                    @endphp
                                <span class="statusLabel role"
                                      id="dropdownStatus{!! $stId  !!}" data-toggle="dropdown"
                                      aria-haspopup="true" aria-expanded="false" style="background: {!! $row->status->color ?? "#000" !!};">
                                    {!! $row->status->name?? "N/A" !!} <i class="fa fa-chevron-down"></i>
                                </span>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownStatus{!! $stId !!}"
                                    >
                                        @foreach($statuses as $status)
                                            @if(!$status->status)
                                                @continue;
                                            @endif
                                            <li class="dropdown-item d-flex align-items-center fs-6 status-dropdown-item {!! $row->status && ($row->status->id == $status->id  ) ? "sr-only" : "" !!}" data-item-id="{!! $row->id !!}" data-status-id="{!! $status->id !!}" data-background-color="{{$status->color}}">
                                                {!! $status->name !!}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <span class="role" style="background: {!! $row->status->color !!};">{{ $row->status->name??"" }}</span>
                            @endif
                        </td>
                        <td>{!! $row->lastUserEdit ? $row->lastUserEdit->name : "" !!}</td>
                        @if($priorities)
                            <td><span class="priority" style="color: {!! $priorities[$row->priority]?? '#000'!!};">{!! $row->priority !!}</span></td>
                        @endif
                        <td>{!! date('Y', strtotime($row->updated_at)) == date('Y') ? date('D jS, F', strtotime($row->updated_at)) : date('jS F, Y', strtotime($row->updated_at)) !!}</td>
                        <td class="desc text-center">{!! count($row->comments) ? '<i class="zmdi zmdi-comments"></i> ' . count($row->comments) : "" !!}</td>

                        <td>
                            <div class="table-data-feature">
{{--                                <button class="item" data-toggle="tooltip" data-placement="top" title="Send">--}}
{{--                                    <i class="zmdi zmdi-mail-send"></i>--}}
{{--                                </button>--}}
                                <form class="item" action="{{route("{$type_controller}.view.report", $row->id)}}" method="post" style="display: inline">
                                    @csrf
                                    @method('GET')
                                    <button class="item" data-toggle="tooltip" data-placement="top" title="View report">
                                        <i class="zmdi zmdi-flag"></i>
                                    </button>
                                </form>
                                <form class="item" action="{{ route("{$type_controller}.edit", $row->id) }}" method="post" style="display: inline">
                                    @csrf
                                    @method('GET')
                                    <button class="item" data-toggle="tooltip" data-placement="top" title="Edit issue">
                                        <i class="zmdi zmdi-edit"></i>
                                    </button>
                                </form>
                                @if($admin)
                                    <form class="item" action="{{ route("{$type_controller}.delete", $row->id) }}" method="post" style="display: inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="item" data-toggle="tooltip" data-placement="top" title="Delete">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </form>
                                @endif
{{--                                <button class="item" data-toggle="tooltip" data-placement="top" title="More">--}}
{{--                                    <i class="zmdi zmdi-more"></i>--}}
{{--                                </button>--}}
                            </div>
                        </td>
                    </tr>

                @endforeach
            @else
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td  class="text-center">No {{$type_controller}} found!</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    @if($priorities)
                        <td></td>
                    @endif
                </tr>
            @endif
            </tbody>
        </table>
    </div>
    @if($admin)
        <!-- Status Modal -->
        <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">Manage Statuses</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="alertMessage" class="popopModel alert alert-success" style="display: none;">
                            Your data has been saved successfully!
                        </div>
                        <div class="card bg-light shadow-none rounded-3 d-block me-4 align-top mb-4 task-card" >
                            <form action="{!! route("{$type_controller}.status.save") !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                                @csrf <!-- Include CSRF token -->
                                <!-- card body -->
                                <div class="card-body p-3" >
                                    <!-- task list -->
                                    <div class="task-list" >
                                        <!-- content -->
                                        <div class="d-flex justify-content-between" >
                                            <!-- checkbox -->
                                            <div class="custom-checkbox ml-4" >
                                                <span class="p">Status</span>
                                            </div>
                                            <div class="form-check custom-checkbox" >
                                                <span class="p">Mark Complete?</span>
                                            </div>
                                        </div>
                                        <!-- task kanban -->
                                        <div class="task-kanban" >
                                            <div id="kanbanDo" >
                                                @if(count($statuses))
                                                    @php
                                                    $order = 1;
                                                    @endphp
                                                    @foreach($statuses as $statusRow)
                                                        <div class="input-group align-items-center mb-3" data-row-id="{!! $statusRow->id !!}">

                                                            <span class="badge badge-light mr-2 sort-order sr-only" >{!! $order !!}</span>
                                                            <span class="fa fa-grip-vertical mr-2" ></span>
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="checkbox" name="status" class="custom-control-input" value="{!! $statusRow->status !!}" {!! $statusRow->status ? "checked" : "" !!} id="customStatusCheck{!! $statusRow->id !!}">
                                                                        <label class="custom-control-label customStatusCheck" for="customStatusCheck{!! $statusRow->id !!}"></label>
                                                                    </div>
                                                                </span>
                                                            </div>
                                                            <input type="text" name="title" class="form-control" style="min-height: 38px" placeholder="Please type status label here..." value="{!! $statusRow->name !!}">
                                                            <div class="input-group-append">
                                                                <span class="input-group-text colorpicker-input-addon">
                                                                    <div class="color-box" id="cp{!! $statusRow->id !!}">
                                                                      <input type="hidden" class="sr-only" name="color" value="{!! $statusRow->color !!}"/>
                                                                      <span class="input-group-append">
                                                                        <span class="input-group-text colorpicker-input-addon" style="padding: 0;"><i></i></span>
                                                                      </span>
                                                                    </div>
                                                                </span>
                                                                <span class="input-group-text">
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="checkbox" name="mark" class="custom-control-input"  value="{!! $statusRow->mark_closed !!}" {!! $statusRow->mark_closed ? "checked" : "" !!} id="customCheck{!! $statusRow->id !!}">
                                                                        <label class="custom-control-label customCheck"  for="customCheck{!! $statusRow->id !!}"></label>
                                                                    </div>
                                                                </span>
                                                                @if($admin)
                                                                    <span class="input-group-text">
                                                                        <a href="javascript:void(0)" class="delete-status" data-toggle="tooltip" data-placement="top" title="Delete" data-status-id="{!! $statusRow->id !!}"><span class="fa fa-trash"></span></a>
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @php
                                                            $order++;
                                                        @endphp
                                                    @endforeach
                                                @else
                                                <div class="input-group align-items-center mb-3">
                                                    <span class="badge badge-light mr-2 sort-order" >1</span>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="status" class="custom-control-input" value="1" checked id="customStatusCheck1">
                                                                <label class="custom-control-label customStatusCheck" for="customStatusCheck1"></label>
                                                            </div>
                                                        </span>
                                                    </div>
                                                    <input type="text" name="title" class="form-control" placeholder="Please type status label here..." value="">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text colorpicker-input-addon">
                                                            <div class="color-box" id="cp1">
                                                              <input type="hidden" class="sr-only" name="color" value=""/>
                                                              <span class="input-group-append">
                                                                <span class="input-group-text colorpicker-input-addon" style="padding: 0;"><i></i></span>
                                                              </span>
                                                            </div>
                                                        </span>
                                                        <span class="input-group-text">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" name="mark" class="custom-control-input" value="0" id="customCheck1">
                                                                <label class="custom-control-label customCheck" for="customCheck1"></label>
                                                            </div>
                                                        </span>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mt-5 ml-4" >
                                            <!-- button -->
                                            <div class="d-grid" >
                                                <div class="d-grid" >
                                                    <button type="button" id="addTaskBtn" class="btn btn-outline-secondary btn-sm" >
                                                        <i class="fa fa-plus-circle  mr-2"></i>Add new row
                                                    </button>
                                                    <button type="button" id="saveAllBtn" class="btn btn-primary btn-sm float-right" >
                                                        <i class="fa fa-save mr-2"></i>Save all
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .table-data__tool .table-data__tool-right > button{
                margin-right: 12px !important;
            }
            .dropdown-item-icon {
                display: inline-block;
                font-size: .8125rem;
                opacity: .7;
                width: 1.5rem;
            }
            .dropdown-item {
                align-items: center;
                display: flex;
                font-size: .875rem;
                font-weight: 500;
                line-height: 28px;
                padding: 0.125rem 1.2rem;
            }

            .input-group{
                cursor: move;
            }
        </style>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/3.4.0/js/bootstrap-colorpicker.min.js" integrity="sha512-94dgCw8xWrVcgkmOc2fwKjO4dqy/X3q7IjFru6MHJKeaAzCvhkVtOS6S+co+RbcZvvPBngLzuVMApmxkuWZGwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-colorpicker/3.4.0/css/bootstrap-colorpicker.css" integrity="sha512-HcfKB3Y0Dvf+k1XOwAD6d0LXRFpCnwsapllBQIvvLtO2KMTa0nI5MtuTv3DuawpsiA0ztTeu690DnMux/SuXJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src='{!! asset('theme/vendor/dragula/dragula.min.js') !!}'></script>
        <link href='{!! asset('theme/vendor/dragula/dragula.css') !!}' rel='stylesheet' type='text/css' />

        <script>
            $(function () {
                @if(count($statuses))
                    @foreach($statuses as $statusRow)
                        $('#cp{!! $statusRow->id !!}').colorpicker();
                    @endforeach
                @else
                    $('#cp1').colorpicker();
                @endif
            });
        </script>
        <!-- JavaScript/jQuery for Dynamic Row Creation and Drag-and-Drop Sorting -->
        <script>
            $(document).ready(function () {
                // Add Task button click event
                $("#addTaskBtn").click(function () {
                    // Clone the first task row
                    var newTaskRow = $("#kanbanDo .input-group").first().clone();

                    // Clear input values
                    newTaskRow.attr('data-row-id', '');
                    newTaskRow.find("input[type=text]").val('');

                    // Update IDs and names to ensure uniqueness
                    var newIndex = $("#kanbanDo .input-group").length + 1;
                    newTaskRow.find("input[name='status']").attr("id", "customStatusCheck" + newIndex);
                    newTaskRow.find("label.customStatusCheck").attr("for", "customStatusCheck" + newIndex);
                    newTaskRow.find("input[name='mark']").attr("id", "customCheck" + newIndex);
                    newTaskRow.find("label.customCheck").attr("for", "customCheck" + newIndex);

                    newTaskRow.find(".color-box").attr("id", "cp" + newIndex).colorpicker();
                    //newTaskRow.find("label.customCheck").attr("for", "customCheck" + newIndex);

                    // Increase the sort order
                    newTaskRow.find(".sort-order").text(newIndex);
                    newTaskRow.find(".delete-status").attr('data-status-id', '');

                    // Append the cloned row to the kanban board
                    $("#kanbanDo").append(newTaskRow);
                });

                $(document).on('change', 'input[name="status"], input[name="mark"]', function (){
                    if($(this).prop("checked")){
                        $(this).val(1);
                    }else {
                        $(this).val(0);
                    }
                });

                // Save All button click event
                $("#saveAllBtn").click(function () {
                    var taskData = [];

                    // Iterate through each task row
                    $("#kanbanDo .input-group").each(function () {
                        var status = $(this).find("input[name='status']").prop("checked") ? 1 : 0;
                        var rowId = $(this).data('row-id') ?? null;
                        var title = $(this).find("input[name='title']").val();
                        var color = $(this).find("input[name='color']").val();
                        var mark = $(this).find("input[name='mark']").prop("checked") ? 1 : 0;

                        // Construct task object
                        var task = {
                            rowId : rowId,
                            status: status,
                            title: title,
                            mark: mark,
                            color: color
                        };

                        taskData.push(task);
                    });

                    // Send AJAX request to save task data
                    $.ajax({
                        url: "{!! route("{$type_controller}.status.save") !!}",
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                        },
                        data: {
                            tasks: taskData
                        },
                        success: function (response) {
                            console.log(response);
                            if(response.success){
                                $("#kanbanDo .input-group").each(function () {

                                });
                            }
                            // Display success alert
                            $("#alertMessage.popopModel").removeClass("alert-danger").addClass("alert-success").html("Your data has been saved successfully!").show();

                            // Hide alert after 5 seconds
                            setTimeout(function() {
                                $("#alertMessage.popopModel").hide();
                                //window.location.reload();
                            }, 5000);
                        },
                        error: function (xhr, status, error) {
                            // Display error alert
                            $("#alertMessage.popopModel").removeClass("alert-success").addClass("alert-danger").html("An error occurred while saving your data.").show();
                        }
                    });
                });

                // Enable drag and drop sorting using jQuery UI sortable
                // Initialize Dragula
                var kanbanDo = document.getElementById('kanbanDo');
                var drake = dragula([kanbanDo]);

                // Listen to the 'drop' event
                drake.on('drop', function (el) {
                    // Rearrange the sorting counters
                    $('#kanbanDo .badge').each(function (index) {
                        $(this).text(index + 1);
                    });
                });

                // Add event listener for the "Mark Complete" dropdown items
                $(document).on('click', '.status-dropdown-item', function (event){
                    event.preventDefault();
                    var $parentUl = $(this).parents('ul');
                    var $LI = $(this);
                    var url = "{!! route("{$type_controller}.view.board.update.status") !!}";
                    var newStatusId = $(this).data('status-id');
                    $(this).closest('.dropstart').find('.statusLabel').css('background', $(this).data('background-color')).html($(this).text() + ' <i class="fa fa-chevron-down"></i>');

                    // Get the task ID
                    var taskId = $(this).data('item-id');

                    var data = {
                        'task_id': taskId,
                        'status_id': newStatusId
                    }
                    // Send AJAX request to save task data
                    $.ajax({
                        url: url,
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                        },
                        data: data,
                        success: function (response) {

                            $parentUl.find('.sr-only').removeClass('sr-only');
                            $LI.addClass('sr-only');
                            // Display success alert
                            $(".alertMessage").removeClass("alert-danger").addClass("alert-success").html("Status updated successfully!").show();

                            // Hide alert after 5 seconds
                            setTimeout(function() {
                                $(".alertMessage").hide();
                                //window.location.reload();
                            }, 5000);
                        },
                        error: function (xhr, status, error) {
                            // Display error alert
                            $(".alertMessage").removeClass("alert-success").addClass("alert-danger").html("An error occurred while processing your data.").show();
                        }
                    });
                });
                $(document).on('click', '.delete-status', function (event){
                    event.preventDefault();
                    var $thisRow = $(this).parents('.input-group');
                    var statusId = $(this).data('status-id');
                    if(statusId == '' ) {
                        $thisRow.remove();
                        return;
                    }

                    var result = confirm("Are you sure? You want to delete this status?");
                    if (result !==true) {
                        return;
                    }


                    var url = "{!! route("{$type_controller}.status.delete") !!}";



                    var data = {
                        'status_id': statusId
                    }
                    // Send AJAX request to save task data
                    $.ajax({
                        url: url,
                        method: "POST",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                        },
                        data: data,
                        success: function (response) {
                            if(response.success) {
                                $thisRow.remove();
                                // Rearrange the sorting counters
                                $('#kanbanDo .badge').each(function (index) {
                                    $(this).text(index + 1);
                                });
                                // Display success alert
                                $("#alertMessage.popopModel").removeClass("alert-danger").addClass("alert-success").html("Status delete successfully!").show();

                                // Hide alert after 5 seconds
                                setTimeout(function () {
                                    $("#alertMessage.popopModel").hide();
                                    //window.location.reload();
                                }, 5000);
                            }else{
                                $("#alertMessage.popopModel").removeClass("alert-success").addClass("alert-danger").html(response.message).show();
                            }
                        },
                        error: function (xhr, status, error) {
                            // Display error alert
                            $("#alertMessage.popopModel").removeClass("alert-success").addClass("alert-danger").html("An error occurred while processing your data.").show();
                        }
                    });
                });
            });
        </script>
    @endif
    <!-- END DATA TABLE -->
    <script>
        $(document).ready( function () {
            //let table = new DataTable('#table-data2');
            let table = $('#table-data2').DataTable({
                columnDefs: [
                    {
                        targets: [7,8],
                        orderable: false,
                    },
                    {
                        target: [0],
                        visible: false
                    }
                ],
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                paging: {!!  count($rows) ? 'true' : 'false' !!},
                info: {!!  count($rows) ? 'true' : 'false' !!},
                searching: true,
                stateSave: false
            });

            // Hide rows where archive column equals 1 by default
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var archive = data[0]; // Adjust index according to your archive column position (0-based index)
                    return archive !== '1'; // Hide rows where archive column equals '1'
                }
            );

            // Draw the table with the initial filter
            table.draw();

            var showArchive = false;

            // Event listener for the archive button
            $('#archiveButton').on('click', function() {
                $.fn.dataTable.ext.search.pop(); // Remove the existing filter

                // Toggle filter to show/hide archived rows

                if (!showArchive) {
                    $.fn.dataTable.ext.search.push(
                        function(settings, data, dataIndex) {
                            var archive = data[0]; // Adjust index according to your archive column position
                            return archive === '1'; // Show only rows where archive column equals '1'
                        }
                    );

                    showArchive = true;
                }else{
                    $.fn.dataTable.ext.search.push(
                        function(settings, data, dataIndex) {
                            var archive = data[0]; // Adjust index according to your archive column position
                            return archive !== '1'; // Hide rows where archive column equals '1'
                        }
                    );

                    showArchive = false;
                }

                // Redraw the table
                table.draw();

                // Optionally change the button text to indicate current state
               $(this).html(!showArchive ? '<i class="zmdi zmdi-filter-list"></i> Archives' : '<i class="zmdi zmdi-close"></i> Archives');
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
