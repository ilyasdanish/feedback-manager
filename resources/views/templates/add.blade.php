
@if(isset($row->name))
    @section('title', "Edit a template")
@else
    @section('title', "Create a template")
@endif

@extends('theme.default')

@section('content')

    <form  action="{!! route('template.insert') !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="card" >
            <div class="card-header" >
                @if(isset($row->name))
                    <strong>Edit</strong> Template
                @else
                    <strong>Add New</strong> Template
                @endif

            </div>
            <div class="card-body card-block" >
                {{ csrf_field() }}
                @if(isset($row) && $row->id)
                    <input type="hidden" name="template_id" value="{{$row->id}}">
                @endif
                <div class="form-group" >
                    <label for="template_name" class=" form-control-label">Template Name</label>
                    <input type="text" id="template_name" name="template_name" placeholder="Enter template name.." class="form-control" value="{!! $row->name ?? "" !!}" required>
                    <span class="help-block invalid-feedback">Please enter template name</span>
                </div>

                <div class="form-group" >
                    <label for="template_description" class=" form-control-label">Description</label>
                    <textarea id="template_description" name="template_description" rows="3" placeholder="Enter template description.." class="form-control">{!! $row->description ?? "" !!}</textarea>
                </div>
                <div class="form-group">
                    <label for="type" class="form-control-label">Category? <span class="required text-danger">*</span></label>
                    <div class="mb-2">
                        <select class="js-select2 form-control" name="category_id" id="type" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category_type => $group)
                                <optgroup label="{{ $types[$category_type] }}">
                                    @foreach($group as $category)
                                        <option value="{{$category->id}}"
                                            {{ !empty($row->category_id) && $category->id == $row->category_id ? 'selected' : '' }}>
                                            {{$category->name}}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div class="dropDownSelect2"></div>
                        <span class="help-block invalid-feedback">Please select a category</span>
                    </div>
                </div>

                <div id="form-builder-Sections">
                    <ul class="custom-tab" id="tabs">
                            <li><a href="#form_builder">Form Builder</a></li>
                    </ul>
                    <div id="form_builder" class="fb-editor"></div>
                </div>

                <textarea class="sr-only" id="fields_data" name="fields_data"></textarea>
            </div>
            <div class="card-footer" >
                <button id="save-all" type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-dot-circle-o"></i> Save Template
                </button>
            </div>
        </div>

    </form>
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />

    <script src="{{asset('js/jquery-ui.min.js')}}"></script>
    <script src="https://formbuilder.online/assets/js/form-builder.min.js"></script>
    <script>
        jQuery(($) => {
            "use strict";
            var $fbSections = $(document.getElementById("form-builder-Sections")); // tabs
            var fbEditor = document.getElementById('form-builder-Sections');
            var fbInstances = [];

            var options = {
                replaceFields: [
                    {
                        type: "checkbox-group",
                        label: "Multiple Choices",
                        icon: "☑"
                    },
                    {
                        type: "radio-group",
                        label: "Single Choice",
                    }
                ],
                disabledActionButtons: ['data', 'save'],
                disableFields: ['autocomplete', 'button', 'hidden', 'number'],
                disabledAttrs: [
                    'access',
                    'className',
                    'description',
                    'inline',
                    'name',
                    'rows',
                    'step',
                    'style',
                    'toggle'
                ],
                disabledSubtypes: {
                    text: ['password'],
                    textarea: ['tinymce', 'quill'],
                    date: ['datetime-local']
                },
                fields: [
                    {
                        type: 'radio-group',
                        label: 'Yes/No',
                        className: '',
                        values: [
                            {
                                label: 'Yes',
                                value: 'Yes',
                                selected: false
                            },
                            {
                                label: 'No',
                                value: 'No',
                                selected: false
                            }
                        ]
                    },
                    {
                        type: 'radio-group',
                        label: 'Yes/No or NA',
                        className: '',
                        values: [
                            {
                                label: 'Yes',
                                value: 'Yes',
                                selected: false
                            },
                            {
                                label: 'No',
                                value: 'No',
                                selected: false
                            },
                            {
                                label: 'NA',
                                value: 'NA',
                                selected: false
                            }
                        ]
                    },
                ],
            };

            <?php if(isset($row->fields_data)):?>
                options.defaultFields = {!! $row->fields_data !!};
               // $(fbEditor).formBuilder(options);
            <?php endif?>

            var formBuilder = $(fbEditor).formBuilder(options);


           // $("#section-2").formBuilder(options);
            //$("#section-3").formBuilder(options);

            $fbSections.tabs();
            $(document.getElementById("save-all")).click(function () {
                document.getElementById("fields_data").value = formBuilder.actions.getData('json', true);
            });
        });
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                            console.log('please add the required fields');
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);

            // Add Section

        })();
    </script>
@endsection
