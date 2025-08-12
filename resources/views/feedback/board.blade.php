@section('title', 'Quality Issue')
@extends('theme.default')

@section('content')
    <h2 class="mb-4">{!! strtoupper($type_controller) !!} <small class="text-muted">Board</small><a href="{!! route("{$type_controller}.index") !!}" class="btn btn-outline-secondary float-right" data-toggle="tooltip" data-placement="top" title="" data-original-title="View as list"><i class="fa fa-list"></i> </a></h2>
    <div class="row">
        <div class="col-12">
            <div class="task-kanban-container">
                @php
                $count = 1;
                @endphp
                @foreach($statuses as $column )
                    <!-- card -->
                    <div class="card bg-gray-200 shadow-none rounded-3 d-inline-block mr-4 align-top mb-4 task-card" data-status-label="{!! $column->name !!}" data-status-id="{!! $column->id !!}">
                        <!-- card body -->
                        <div class="card-body p-3">
                            <!-- task list -->
                            <div class="task-list">
                                <!-- content -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <!-- task list -->
                                        <h4 class="mb-0">{!! $column->name !!}</h4>
                                    </div>
                                    @if($count == 1)
                                        <button type="button" class="btn btn-outline-secondary btn-small fs-6"
                                                data-toggle="modal" data-target="#addNewModel">
                                            <i class="fe fe-plus-circle me-1"></i>Add Task
                                        </button>
                                    @endif
                                    @php
                                        $count++;
                                    @endphp
                                </div>
                                <!-- task kanban -->
                                <div class="task-kanban">
                                    <div class="dragula-container" id="kanban{!! str_replace(' ', '', $column->name) !!}" data-column-last="{!! $column->mark_closed !!}">
                                        @foreach($column->feedbacks as $issue)
                                            @if($issue->type != $type)
                                                @continue;
                                            @endif
                                            <!-- card -->
                                            <div class="card rounded-3" data-item="{{$issue->id}}">
                                                <!-- card body -->
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <!-- checkbox -->
                                                            <div class="form-check custom-checkbox">
                                                                <input type="checkbox" class="form-check-input"
                                                                       id="customCheck{!! $issue->id !!}">
                                                                <label class="form-check-label" for="customCheck{!! $issue->id !!}">
                                                                    <strong >{!! $issue->name !!}</strong>
                                                                    <!-- dropdown -->
                                                                    <div class="dropdown dropstart">
                                                                        <span class="statusLabel"
                                                                              id="dropdownStatus{!! $issue->id !!}" data-toggle="dropdown"
                                                                              aria-haspopup="true" aria-expanded="false">
                                                                            <i class="fa fa-dot-circle"></i>
                                                                            {!! $column->name !!}
                                                                        </span>
                                                                        <ul class="dropdown-menu" aria-labelledby="dropdownStatus{!! $column->id !!}"
                                                                        >
                                                                            @foreach($statuses as $status)
                                                                                <li class="dropdown-item d-flex align-items-center fs-6 status-dropdown-item {!! $column->id == $status->id ? "sr-only" : "" !!}" data-status-id="{!! $status->id !!}" >
                                                                                    {!! $status->name !!}
                                                                                </li>
                                                                            @endforeach

                                                                        </ul>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <!-- dropdown -->
                                                            <div class="dropdown dropstart">
                                                                <a class="btn-icon  btn-ghost btn-sm " href="#"
                                                                   id="dropdownTask{!! $issue->id !!}" data-toggle="dropdown"
                                                                   aria-haspopup="true" aria-expanded="false">
                                                                    <i class="zmdi zmdi-more-horiz fs-3"></i>
                                                                </a>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownTask{!! $issue->id !!}"
                                                                    >
{{--                                                                    <a class="dropdown-item d-flex align-items-center fs-6" href="{!! route("{$type_controller}.view.return.board",  [$issue->id]) !!}"><i--}}
{{--                                                                            class="dropdown-item-icon fa fa-pencil mr-1"></i>Edit--}}
{{--                                                                        this feedback--}}
{{--                                                                    </a>--}}

                                                                    <a class="dropdown-item d-flex align-items-center fs-6 dropdown-item-mark-complete {!! $column->mark_closed ? " sr-only " : "" !!}" href="#"><i
                                                                            class="dropdown-item-icon fa fa-check-square-o mr-1"></i>Mark
                                                                        Complete</a>


                                                                    <a class="dropdown-item d-flex align-items-center fs-6" href="{!! route("{$type_controller}.view",  [$issue->id]) !!}"><i
                                                                            class="dropdown-item-icon fa fa-eye mr-1"></i>View
                                                                        Details
                                                                    </a>
                                                                    <a class="dropdown-item d-flex align-items-center fs-6" href="{!! route("{$type_controller}.view",  [$issue->id]) !!}" target="_blank"><i
                                                                            class="dropdown-item-icon fas fa-up-right-and-down-left-from-center mr-1"></i>Open
                                                                        in New Tab</a>
{{--                                                                    <a class="dropdown-item d-flex align-items-center fs-6" href="{!! route("{$type_controller}.duplicate",  [$issue->id]) !!}"><i--}}
{{--                                                                            class="dropdown-item-icon fa fa-copy mr-1"></i>Duplicate--}}
{{--                                                                        task</a>--}}

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center ps-4 mt-3"
                                                        >
                                                        <!-- img -->
                                                        <div class="d-flex align-items-center">
                                                            <!-- text -->
                                                            <h6 class="mb-0 mr-2">
                                                                <i class="fa fa-user text-muted mr-1"></i>
                                                                {!! $issue->user->name !!}
                                                            </h6>

                                                            <!-- text -->
                                                            <div class="ms-2">
                                                                <span class="fs-6"><i class="fa fa-clock text-muted mr-1"></i>
                                                                    {!! date('Y', strtotime($issue->created_at)) == date('Y') ? date('d M', strtotime($issue->created_at)) : date('d M, Y', strtotime($issue->created_at)) !!}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <!-- message count -->
                                                        <div>
                                                            <span class="me-2 align-middle">
                                                              <i class="fa fa-paperclip fa-6 text-muted"></i>
                                                              <span class="fw-semibold fs-6">{!! isset($issue->images) ? count(json_decode($issue->images), true) : "" !!}</span>
                                                            </span>
                                                            <span class="align-middle">
                                                              <i class="fa fa-message fs-6 text-muted"></i>
                                                              <span class="fw-semibold fs-6">{!!  count($issue->comments) ?? 0 !!}</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src='{!! asset('theme/vendor/dragula/dragula.min.js') !!}'></script>
    <link href='{!! asset('theme/vendor/dragula/dragula.css') !!}' rel='stylesheet' type='text/css' />

    <script>
        $(document).ready(function () {
            const lastColumn = $('.dragula-container[data-column-last="1"]');
            var drake = dragula({
                isContainer: function (el) {
                    return el.classList.contains('dragula-container');
                }
            });

            // Add event listener for the "drop" event
            drake.on('drop', function (el, target, source, sibling) {
                var url = "{!! route("{$type_controller}.view.board.update.status") !!}";
                // Get the status ID of the new column
                var newStatusId = $(target).closest('.task-card').data('status-id');

                var oldStatusId = $(source).closest('.task-card').data('status-id');

                if(oldStatusId == newStatusId) return;

                // Get the task ID
                var taskId = $(el).data('item');

                var data = {
                    'task_id': taskId,
                        'status_id': newStatusId
                }

                $(target).closest('.task-card').find('.dropstart .statusLabel').html('<i class="fa fa-dot-circle"></i> ' + $(target).closest('.task-card').data('status-label'));

                var statusItem = $(el).find('.status-dropdown-item[data-status-id="'+newStatusId+'"]');

                checkForStatus(statusItem);
                ajaxCall(data, url);
            });

            // Add event listener for the "Mark Complete" dropdown items
            $('.dropdown-item-mark-complete').click(function (event) {
                event.preventDefault();

                var url = "{!! route("{$type_controller}.view.board.update.status") !!}";

                // Get the parent card element
                var card = $(this).closest('.card');

                var newStatusId = lastColumn.closest('.task-card').data('status-id');

                // Get the task ID
                var taskId = card.data('item');

                // Move the card element to the completed column
                lastColumn.append(card);

                lastColumn.find('.dropstart .statusLabel').html('<i class="fa fa-dot-circle"></i> ' + lastColumn.closest('.task-card').data('status-label'));

                // Check if the item is in the lastColumn
                checkForLastColumn();

                var data = {
                    'task_id': taskId,
                    'status_id': newStatusId
                }
                ajaxCall(data, url);
            });

            $(document).on('click', '.user-name-dropdown-item', function (event){
                event.preventDefault();

                var url = "{!! route("{$type_controller}.view.board.update.user") !!}";

                // Get the parent card element
                var card = $(this).closest('.card');

                // Get the task ID
                var taskId = card.data('item');

                // Get the User info
                var userInfo = $(this).data('user-info');

                var data = {
                    'user': userInfo,
                    'task_id': taskId
                }

                $(this).closest('.dropstart').find('.userName').text($(this).text());

                ajaxCall(data, url)
            });

            // Add event listener for the "Mark Complete" dropdown items
            $(document).on('click', '.status-dropdown-item', function (event){
                event.preventDefault();

                var url = "{!! route("{$type_controller}.view.board.update.status") !!}";

                // Get the parent card element
                var card = $(this).closest('.card');

                var dropColumn = $('.task-card[data-status-id="'+ $(this).data('status-id')+'"]').find('.dragula-container');

                var newStatusId = $(this).data('status-id');

                $(this).closest('.dropstart').find('.statusLabel').html('<i class="fa fa-dot-circle"></i> ' + $(this).text());

                // Get the task ID
                var taskId = card.data('item');

                // Move the card element to the completed column
                dropColumn.append(card);

                checkForStatus(this);

                checkForLastColumn();

                var data = {
                    'task_id': taskId,
                    'status_id': newStatusId
                }
                ajaxCall(data, url);
            });

            function checkForLastColumn(){
                $('.dropdown-item-mark-complete').removeClass('sr-only');
                $('.dropdown-item-mark-complete', lastColumn).addClass('sr-only');
            }

            function checkForStatus(current){
                const $parent = $(current).parent();
                $('.status-dropdown-item', $parent).removeClass('sr-only');
                $(current).addClass('sr-only');
            }
        });



        function ajaxCall(data, url){
            // Send AJAX request to update task status
            $.ajax({
                url: url,
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                },
                data: data,
                success: function (response) {
                    console.log('Task status updated successfully');
                },
                error: function (xhr, status, error) {
                    console.error('Failed to update task status');
                }
            });
        }
    </script>

    <div class="modal fade" id="addNewModel" tabindex="-1" aria-labelledby="addNewModel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{!! route("{$type_controller}.save") !!}" method="post" enctype="multipart/form-data"
                      class="needs-validation" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title" id="addNewModalLabel">Add new feedback</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                {{ csrf_field() }}
                                <input type="hidden" name="returnToBoard" value="1">
                                <div class="form-group" >
                                    <label for="name" class=" form-control-label">Title<span class="required text-danger">*</span></label>
                                    <input type="text" id="name" name="name" placeholder="Enter title" class="form-control" required>
                                    <span class="help-block invalid-feedback">Please enter feedback title</span>
                                </div>
                                <div class="form-group" >
                                    <label for="type" class=" form-control-label">Category? <span class="required text-danger">*</span></label>
                                    <div class="mb-2 ">
                                        <select class="js-select2 form-control" name="category_id" id="category" required>
                                            <option value="">Select a category</option>
                                            @foreach($categories as $category)
                                                <option value="{{$category->id}}" >{{$category->name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="dropDownSelect2"></div>
                                        <span class="help-block invalid-feedback">Please select category</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="location" class=" form-control-label">Location</label>
                                    <div class="mb-2 ">
                                        <select class="js-select2 form-control" name="location" id="location" required>
                                            <option value="">Select a location</option>
                                            @foreach($locations as $key => $location)
                                                <option value="{{$key}}" >{{$location}}</option>
                                            @endforeach
                                        </select>
                                        <div class="dropDownSelect2"></div>
                                        <span class="help-block invalid-feedback">Please select location</span>
                                    </div>
                                </div>
                                <div class="form-group" >
                                    <label for="receiver_id" class=" form-control-label">Assigned to <span class="required text-danger">*</span></label>
                                    <select class="custom-select js-select2" name="receiver_id[]" id="receiver_id" multiple required>
                                        <option disabled value="">Select assignee...</option>
                                        @foreach($users as $id => $name)
                                            <option value="{{$id}}">{{$name}}</option>
                                        @endforeach
                                    </select>
                                    <div class="dropDownSelect2"></div>
                                    <span class="help-block invalid-feedback">Please select assignee</span>
                                </div>
                                <div id="template_data" class="template_data">
                                </div>
                                <fieldset class="upload_dropZone text-center mb-3 p-4">
                                    <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>
                                    <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                        <use href="#icon-imageUpload"></use>
                                    </svg>
                                    <p class="small my-2">Drag &amp; Drop image(s) here<br><i>or</i></p>
                                    <input id="upload_image_background" name="photo[]" data-post-name="image_background"
                                           data-post-url="https://someplace.com/image/uploads/backgrounds/"
                                           class="position-absolute invisible" type="file" multiple
                                           accept="image/jpeg, image/png, image/svg+xml"/>

                                    <label class="btn btn-upload mb-3" for="upload_image_background">Choose
                                        file(s)</label>
                                    <div
                                        class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0"></div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i
                                class="fa fa-times-circle-o"></i> Close
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-dot-circle-o"></i>
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        #map {
            height: 400px;
            width: 100%;
        }

        /* Some basic styling */
        #comment-container {
            max-height: 800px;
            overflow-y: auto;
        }

        .statusLabel,
        .userName{
            padding: 2px 5px;
            border: solid 1px rgba(0,0,0,0);
        }
        .statusLabel:hover,
        .userName:hover{
            border: solid 1px #ddd;
        }

        @media screen and (max-width: 1340px) {
            .col-lg-7,
            .col-lg-5 {
                -ms-flex: 0 0 100%;
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>

    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function(event) {
                        $('html').addClass('loader');
                        let failed = false;
                        $(".checkbox-required").each(function(){
                            let $checkboxGroup = $(this);
                            if($("[type='checkbox']:checked" , $checkboxGroup).length == 0){
                                $("[type='checkbox']" , $checkboxGroup).attr('required', true);
                                failed = true;
                            }else{
                                $("[type='checkbox']" ,$checkboxGroup).attr('required', false);
                            }
                        });
                        if (form.checkValidity() === false) {
                            failed = true;
                        }

                        if (failed == true) {
                            $('html').removeClass('loader');
                            event.preventDefault();
                            event.stopPropagation();
                            console.log('please add the required fields');
                        }

                        form.classList.add('was-validated');

                    }, false);
                });
            }, false);

            $(document).on('change', '#category', function (){
                var url = "{!! route("{$type_controller}.get.template") !!}";
                var data = {
                    'template_id': 0,
                    'category_id': $(this).val()
                }
                ajaxCall(data, url);
            });

            $(document).on('change', '#template', function (){
                var url = "{!! route("{$type_controller}.get.template") !!}";
                var data = {
                    'template_id': $(this).val(),
                    'category_id': 0
                }
                ajaxCall(data, url);
            });

            function ajaxCall(data, url){
                // Send AJAX request to update task status
                $.ajax({
                    url: url,
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Add CSRF token if needed
                    },
                    data: data,
                    success: function (response) {
                        $('#template_data').html(response.data);
                    },
                    error: function (xhr, status, error) {
                        console.log(status, error);
                        alert(xhr.responseJSON.message);
                    }
                });
            }
        })();

        // Drag and drop - single or multiple image files
        // https://www.smashingmagazine.com/2018/01/drag-drop-file-uploader-vanilla-js/
        // https://codepen.io/joezimjs/pen/yPWQbd?editors=1000
        (function () {

            'use strict';

            // Four objects of interest: drop zones, input elements, gallery elements, and the files.
            // dataRefs = {files: [image files], input: element ref, gallery: element ref}

            // An object to store file selections for each section
            let previousSelectionFiles = {};

            const preventDefaults = event => {
                event.preventDefault();
                event.stopPropagation();
            };

            const highlight = event =>
                event.target.classList.add('highlight');

            const unhighlight = event =>
                event.target.classList.remove('highlight');

            const getInputAndGalleryRefs = element => {
                const zone = element.closest('.upload_dropZone') || false;
                const gallery = zone.querySelector('.upload_gallery') || false;
                const input = zone.querySelector('input[type="file"]') || false;
                return {input: input, gallery: gallery};
            }

            const handleDrop = event => {
                const dataRefs = getInputAndGalleryRefs(event.target);
                dataRefs.files = event.dataTransfer.files;
                handleFiles(dataRefs);
            }


            const eventHandlers = zone => {

                const dataRefs = getInputAndGalleryRefs(zone);
                if (!dataRefs.input) return;

                // Prevent default drag behaviors
                ;['dragenter', 'dragover', 'dragleave', 'drop'].forEach(event => {
                    zone.addEventListener(event, preventDefaults, false);
                    document.body.addEventListener(event, preventDefaults, false);
                });

                // Highlighting drop area when item is dragged over it
                ;['dragenter', 'dragover'].forEach(event => {
                    zone.addEventListener(event, highlight, false);
                });
                ;['dragleave', 'drop'].forEach(event => {
                    zone.addEventListener(event, unhighlight, false);
                });

                // Handle dropped files
                zone.addEventListener('drop', handleDrop, false);

                // Handle browse selected files
                dataRefs.input.addEventListener('change', event => {
                    dataRefs.files = event.target.files;
                    handleFiles(dataRefs);
                }, false);

            }


            // Initialise ALL dropzones
            const dropZones = document.querySelectorAll('.upload_dropZone');
            for (const zone of dropZones) {
                eventHandlers(zone);
            }


            // No 'image/gif' or PDF or webp allowed here, but it's up to your use case.
            // Double checks the input "accept" attribute
            const isImageFile = file =>
                ['image/jpeg', 'image/png', 'image/svg+xml'].includes(file.type);


            function previewFiles(dataRefs) {
                if (!dataRefs.gallery) return;

                // Clear existing content in the gallery
                dataRefs.gallery.innerHTML = "";

                for (const file of dataRefs.files) {
                    let reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onloadend = function () {
                        let img = document.createElement('img');
                        img.className = 'upload_img m-2';
                        img.setAttribute('alt', file.name);
                        img.src = reader.result;
                        dataRefs.gallery.appendChild(img);
                    }
                }
            }

            // Based on: https://flaviocopes.com/how-to-upload-files-fetch/
            const imageUpload = dataRefs => {

                // Multiple source routes, so double check validity
                if (!dataRefs.files || !dataRefs.input) return;

                const url = dataRefs.input.getAttribute('data-post-url');
                if (!url) return;

                const name = dataRefs.input.getAttribute('data-post-name');
                if (!name) return;

                const formData = new FormData();
                formData.append(name, dataRefs.files);

                fetch(url, {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('posted: ', data);
                        if (data.success === true) {
                            previewFiles(dataRefs);
                        } else {
                            console.log('URL: ', url, '  name: ', name)
                        }
                    })
                    .catch(error => {
                        console.error('errored: ', error);
                    });
            }


            // Handle both selected and dropped files
            const handleFiles = dataRefs => {
                let newFiles = [...dataRefs.files];

                newFiles = newFiles.filter(item => {
                    if (!isImageFile(item)) {
                        console.log('Not an image, ', item.type);
                    }
                    return isImageFile(item) ? item : null;
                });

                if (!newFiles.length) return;

                // If there are previous files, append new files to them
                console.log(previousSelectionFiles);
                console.log(dataRefs.files);
                if (previousSelectionFiles.length > 0) {
                    dataRefs.files = [...previousSelectionFiles, ...newFiles];
                } else {
                    dataRefs.files = newFiles;
                }

                // Store the selected files for the section
                // sectionData[dataRefs.section] = dataRefs.files;

                // Update the class="upload_input" with the latest files
                updateUploadInput(dataRefs.input, dataRefs.files);

                // Store the selected files for the section
                previousSelectionFiles = dataRefs.files;

                previewFiles(dataRefs);
                //imageUpload(dataRefs);
            }

            // Function to update the class="upload_input" with file data
            const updateUploadInput = (inputElement, files) => {
                console.log("Updating upload input with files:", files); // Add this line for debugging
                // Assuming the inputElement is the input field with class="upload_input"
                if (inputElement) {
                    // Create a new FileList instance
                    const fileList = new DataTransfer();
                    files.forEach(file => {
                        fileList.items.add(file);
                    });
                    inputElement.files = fileList.files;
                }
            };
        })();

    </script>
@endsection
