
@section('title', 'Feedback')
@extends('theme.default')

@section('content')
    @if(isset($isReturnToBoard) && $isReturnToBoard)
        <div class="d-block text-right mb-2 ">
            <a href="{!! route("{$type_controller}.view.board") !!}" class="btn  rounded-circle btn-small"><i class="fa fa-times-circle-o"></i> </a>
        </div>

    @endif
    <div class="row">
        <div class="col-12 col-lg-7">
            <form action="{!! route("{$type_controller}.save") !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>

            <div class="card" >
                <div class="card-header text-uppercase" >
                    @if(isset($row[0]->name))
                        <strong>Edit</strong> {{$type_controller}}
                    @else
                        <strong>Add </strong> {{$type_controller}}
                    @endif
                        <button type="submit" class="btn btn-primary float-right">
                            <i class="fa fa-save"></i>
                            @if(isset($row[0]->id))
                                Update
                            @else
                                Submit
                            @endif
                        </button>
                </div>
                <div class="card-body card-block" >
                    {{ csrf_field() }}
                    @if(isset($isReturnToBoard) && $isReturnToBoard)
                        <input type="hidden" name="return_to_board" value="{!! $isReturnToBoard !!}">
                    @endif
                    @if(!empty($row[0]->id))
                        <input type="hidden" name="feedback_id" value="{{$row[0]->id}}">
                    @endif
                    <div class="form-group" >
                        <label for="name" class=" form-control-label">Title<span class="required text-danger">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Enter title" class="form-control" value="{!! $row[0]->name ?? "" !!}" required>
                        <span class="help-block invalid-feedback">Please enter feedback title</span>
                    </div>
                    <div class="form-group" >
                        <label for="type" class=" form-control-label">Category? <span class="required text-danger">*</span></label>
                        <div class="mb-2 ">
                            <select class="js-select2 form-control" name="category_id" id="category" {!! !empty($row[0]->id) ? 'readonly' : '' !!} required>
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                    @if(!empty($row[0]->category_id) && $category->id == $row[0]->category_id)
                                        <option value="{{$category->id}}"  selected>{{$category->name}}</option>
                                    @else
                                        <option value="{{$category->id}}" >{{$category->name}}</option>
                                    @endif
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
                                    @if(!empty($row[0]->location) && $key == $row[0]->location)
                                        <option value="{{$key}}"  selected>{{$location}}</option>
                                    @else
                                        <option value="{{$key}}" >{{$location}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                            <span class="help-block invalid-feedback">Please select location</span>
                        </div>
                    </div>
                    @if($priorities)
                        <div class="form-group" >
                            <label for="priority" class=" form-control-label">Priority <span class="required text-danger">*</span></label>
                            <select class="custom-select js-select2" name="priority" id="priority" required>
                                <option disabled value="">Select priority...</option>
                                @foreach($priorities as $key => $color)
                                    @if(isset($row[0]->priority) && $row[0]->priority == $key)
                                        <option value="{{$key}}" selected>{{$key}}</option>
                                    @else
                                        <option value="{{$key}}">{{$key}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                            <span class="help-block invalid-feedback">Please select priority</span>
                        </div>
                    @endif
                    <div class="form-group" >
                        <label for="receiver_id" class=" form-control-label">Assigned to <span class="required text-danger">*</span></label>
                        <select class="custom-select js-select2" name="receiver_id[]" id="receiver_id" multiple required>
                            <option disabled value="">Select assignee...</option>
                            @foreach($users as $id => $name)
                                @if(isset($row[0]->receiver_id) && (in_array($id, json_decode($row[0]->receiver_id))))
                                    <option value="{{$id}}" selected>{{$name}}</option>
                                @else
                                    <option value="{{$id}}">{{$name}}</option>
                                @endif
                            @endforeach
                        </select>
                        <div class="dropDownSelect2"></div>
                        <span class="help-block invalid-feedback">Please select assignee</span>
                    </div>
                    <div id="template_data" class="template_data">
                        @if(isset($row[0]->feedback_form_data) && count($row[0]->feedback_form_data))
                            @php
                                $row[0]->fields_data = $row[0]->form_data;
                            @endphp
                            @include('feedback.template-data', ['rows' => $row, 'form_data' => $row[0]->feedback_form_data, 'dropdown' => 0])
                        @endif
                    </div>
                    <fieldset class="upload_dropZone text-center mb-3 p-4">

                        <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                        <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                            <use href="#icon-imageUpload"></use>
                        </svg>

                        <p class="small my-2">Drag &amp; Drop image(s) here<br><i>or</i></p>

                        <input id="upload_image_background" name="photo[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" class="position-absolute invisible" type="file" multiple  accept="image/jpeg, image/png, image/svg+xml" />

                        <label class="btn btn-upload mb-3" for="upload_image_background">Choose file(s)</label>

                        @if(isset($row[0]->images))
                            <div class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mb-0">
                                @foreach(json_decode($row[0]->images) as $image)
                                    <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $row[0]->image }}" width="80" style="cursor: pointer" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                                @endforeach
                            </div>
                        @endif
                        <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0"></div>

                    </fieldset>
                </div>
                <div class="card-footer text-right" >
                    @if(!isset($row[0]->id))
                        <button type="reset" onclick="history.back()" class="btn btn-danger">
                            <i class="fa fa-ban"></i> Cancel
                        </button>
                    @endif
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i>
                        @if(isset($row[0]->id))
                            Update
                        @else
                            Submit
                        @endif
                    </button>

                </div>
            </div>
            </form>
        </div>
        @if(isset($row[0]->id))
            <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-header">
                    Comments
                </div>
                <div class="card-body" id="comment-container">
                    @if(isset($row[0]->comments) && count($row[0]->comments))
                        @include('feedback.partials.comments', ['comments' => $row[0]->comments, 'current_user' => $current_user])
                    @else
                        <p class="text-center">No discussion found!</p>
                    @endif
                </div>
                <div class="card-footer">
                    <form action="{!! route("{$type_controller}.comment.save") !!}" method="post" id="frm-comments" enctype="multipart/form-data" class="needs-validation" novalidate>
                        {{ csrf_field() }}
                        <input type="hidden" name="parent_id" value="">
                        <input type="hidden" name="feedback_id" value="{{$row[0]->id}}">
                        <input type="file" multiple name="comments-media[]" id="comments-media" class="sr-only" />
                        <div class="replyToUserName" style="display: none"></div>
                        <div class="d-flex justify-content-between ">
                            <textarea rows="2" class="mt-3 mr-2 form-control flex-grow-1 tribute-textarea" placeholder="Add a comment. Use # to link a previous ticket or @ to mention a person." name="comments" required></textarea>
                            <button type="button" class="mt-3 mr-2 mb-0 attachments btn btn-outline-secondary" title="Add attachment"  data-toggle="tooltip" data-placement="top" for="comments-media"><i class="fas fa-paperclip"></i> </button>
                            <button type="submit" class="mt-3  btn btn-secondary" >Add</button>
                        </div>
                        <div id="uploadWrapper" class="wrapper"></div>
                    </form>

                </div>
            </div>
        </div>
        @endif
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
        @media screen and (max-width: 1340px) {
            .col-lg-7,
            .col-lg-5{
                -ms-flex: 0 0 100%;
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />

    <script src="{{asset('js/jquery-ui.min.js')}}"></script>
    <script src="https://formbuilder.online/assets/js/form-builder.min.js"></script>

    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function(form) {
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


            // Array of users from PHP
            var users = <?php echo json_encode($users); ?>;

            // Convert user names by removing spaces
            var tributeValues = Object.keys(users).map(function(userId) {
                var nameWithoutSpaces = users[userId].replace(/\s+/g, ''); // Remove all spaces
                return { key: nameWithoutSpaces, value: users[userId], id: userId };
            });

            // Initialize Tribute.js
            var tribute = new Tribute({
                trigger: '@',
                values: tributeValues,
                selectTemplate: function(item) {
                    console.log(item.original.id, item.original.key, item.original.value);
                    return '@' + item.original.key; // What gets inserted into the textarea
                }
            });

            // Attach Tribute.js to each textarea with the class `discussion-textarea`
            $('.tribute-textarea').each(function() {
                tribute.attach(this);
            });



            @if(isset($links) && !empty($links))
                // Array of users from PHP
                var links = <?php echo json_encode($links); ?>;

                // Transform links array to tributeLinksValues
                var tributeLinksValues = links.map(function(link) {
                    return { value: link.name, id: link.id };
                });

                console.log(tributeLinksValues);

                // Initialize Tribute.js
                var tributeLinks = new Tribute({
                    trigger: '#',
                    values: tributeLinksValues,
                    menuItemTemplate: function(item) {
                        return '<div class="tribute-menu-item">' + item.original.value + '</div>';
                    },
                    selectTemplate: function(item) {
                        console.log('Selected ID:', item.original.id);
                        console.log('Selected Value:', item.original.value);
                        return '#' + item.original.id; // This is what gets inserted into the textarea
                    }
                });



                // Attach Tribute.js to each textarea with the class `tribute-textarea`
                $('.tribute-textarea').each(function() {
                    tributeLinks.attach(this);
                });

            @endif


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
                    reader.onloadend = function() {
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


        @if(isset($row[0]->id))
            var uploadWrapper = document.getElementById('uploadWrapper');
            var allFiles = []; // Global array to store all files
            function getFileName(file){
                /** @namespace file.fileName */
                return file ? (file.fileName || file.name || '') : ''; // some confusion in different versions of Firefox
            }
            function uploadFilesFun(fileList){
                var count = uploadWrapper.childElementCount - 1;
                for (let file of fileList) {
                    count++;
                    let uploadedDiv = document.createElement("div");
                    uploadedDiv.id = "upload_progress" + count;

                    uploadedDiv.classList.add("uploaded");
                    uploadedDiv.innerHTML = '' +
                        '                    <div class="file">\n' +
                        '                        <div class="file__name">\n' +
                        '                            <p>'+getFileName(file)+'</p>\n' +
                        '                        </div>\n' +
                        '                        <div class="progress">\n' +
                        '                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" ria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:0%"></div>\n' +
                        '                        </div>\n' +
                        '                    </div>';

                    uploadWrapper.classList.add("mt-5");
                    uploadWrapper.appendChild(uploadedDiv);

                    const progress = document.getElementById('upload_progress' + count);
                    const progressBar = progress.querySelector(".progress-bar");

                    // progressBar.animate({
                    //     width: '100%'
                    // }, {
                    //     duration: 2000,
                    //     complete:  onComplete ,
                    // });

                    // progressBar.animate({
                    //     width: '100%'}, {
                    //     easing: console.log("upload started..."),
                    //     duration: 5000,
                    //     complete: onComplete()
                    // });

                    setTimeout(function() {
                        progressBar.style.width = '100%';
                    }, Math.floor(Math.random() * 500)); // WAIT 1 second
                }
                // Upload files into server
                //sendFilesToServer(fileList);



            }
            const inputElement = document.getElementById("comments-media");
            inputElement.addEventListener("change", handleFiles, false);
            function handleFiles() {
                const fileList = this.files;
                if (fileList.length == 0) {
                    return false;
                }
                // Concatenate new files with existing ones
                allFiles = allFiles.concat(Array.from(fileList));
                console.log(fileList);
                console.log(allFiles);
                updateUploadInput(inputElement, allFiles);
                uploadFilesFun(fileList); // Pass allFiles to the upload function
            }

            function updateUploadInput (inputElement, files){
                if (inputElement) {
                    // Create a new FileList instance
                    const fileMediaList = new DataTransfer();
                    files.forEach(file => {
                        fileMediaList.items.add(file);
                    });
                    inputElement.files = fileMediaList.files;
                }
            }
            (function() {
                'use strict';
                $(document).on('click', 'button.attachments', function (){
                    inputElement.click();
                });

                $(document).on('click', 'button.removeReply', function (){
                    $('input[name="parent_id"]').val('');
                    $('.replyToUserName').html('').hide();
                    $('textarea[name="comments"]').attr('placeholder', 'Please type your comments here...');
                });

                $(document).on('click', '.replyTo', function (){
                    $('input[name="parent_id"]').val($(this).attr('parent_id'));
                    $('.replyToUserName').html('<strong>Reply To:</strong> ' + $(this).attr('user_name') + ' <button class="removeReply fas fa-times ml-2"></button>').show();
                    $('textarea[name="comments"]').attr('placeholder', 'Please type your reply to ' + $(this).attr('user_name'));
                });

                // Scroll to the bottom
                $('#comment-container').scrollTop($('#comment-container')[0].scrollHeight);
            })();
        @endif
    </script>
@endsection
