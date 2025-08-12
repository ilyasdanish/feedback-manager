
@section('title', 'Start Inspection')
@extends('theme.default')

@section('content')
    <ul class="nav nav-tabs nav-justified m-b-35" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active text-center text-nowrap" id="tab0" data-toggle="pill" href="#section0" data-section="0">INSPECTION RESULT</a>
        </li>

        @php
        $sectionNo = 1;
        @endphp
        @foreach($row->sections as $section)
            <li class="nav-item" role="presentation">
                <a class="nav-link text-center text-nowrap" id="tab{{$sectionNo}}" data-toggle="pill" href="#section{{$sectionNo}}" data-section="{{$sectionNo}}">{{$section->name}}</a>
            </li>
            @php
                $sectionNo++;
            @endphp
        @endforeach
    </ul>
    <form action="{!! route('template.create.inspection') !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        {{ csrf_field() }}
        @if(!empty($row->id))
            <input type="hidden" name="template_id" value="{{$row->id}}">
            <select class="custom-select sr-only" name="template_id" id="template_id">
                <option value="{{$row->id}}" selected>{{$row->name}}</option>
            </select>
        @endif
        <input type="hidden" id="current_section" value="1">
        <input type="hidden" id="total_section" value="{!! count($row->sections) + 1 !!}">
        <div class="card card-section" style="display: none">
            <div class="card-header" >
                <strong>Section </strong> INSPECTION RESULT
            </div>
            <div class="card-body card-block">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-light rounded">
                            <div class="card-body">
                                <div class="form-group mt-3" >
                                    <label for="work_order" class=" form-control-label">WO# <span class="required text-danger">*</span></label>
                                    <input type="text" id="work_order" name="work_order" placeholder="Enter work order number.." class="form-control" value="" required>
                                    <span class="help-block invalid-feedback">Please enter inspection work order number</span>
                                </div>

                                <div class="form-group" >
                                    <label for="when_date" class=" form-control-label">Conducted on <span class="required text-danger">*</span></label>
                                    <input type="date" id="when_date" name="when_date" placeholder="Select date..." class="form-control" value="{!! date('Y-m-d') !!}" required>
                                    <span class="help-block invalid-feedback">Please select date</span>
                                </div>
                                <div class="form-group" >
                                    <label for="product_id" class=" form-control-label">Product <span class="required text-danger">*</span></label>
                                    <select class="custom-select" name="product_id" id="product_id" required>
                                        <option selected value="">Choose product...</option>
                                        @foreach($products as $product)
                                                <option value="{{$product->id}}">{{$product->sku}} - {{$product->name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="help-block invalid-feedback">Please select product</span>
                                </div>

                                <div class="form-group" >
                                    <label for="process_id" class=" form-control-label">Process <span class="required text-danger">*</span></label>
                                    <select class="custom-select" name="process_id" id="process_id" required>
                                        <option selected disabled value="">Choose product...</option>
                                        @foreach($processes as $process)
                                            <option value="{{$process->id}}">{{$process->name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="help-block invalid-feedback">Please select process</span>
                                </div>

                                <div class="form-group" >
                                    <label for="prepared_by" class=" form-control-label">Prepared by <span class="required text-danger">*</span></label>
                                    <input readonly type="text" id="prepared_by" name="prepared_by" placeholder="{!! $current_user !!}" class="form-control" value="{!! $current_user !!}">
                                </div>
                                <div class="form-group" >
                                    <label for="approved_by" class=" form-control-label">Approved by <span class="required text-danger">*</span></label>
                                    <select class="custom-select" name="approved_by" id="approved_by" required>
                                        <option selected disabled value="">Select assignee...</option>
                                        @foreach($users as $email => $name)
                                           <option value="{{$name}}|{{$email}}">{{$name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="help-block invalid-feedback">Please select assignee</span>
                                </div>
                                <div class="form-group" >
                                    <label for="inspection_name" class=" form-control-label">Title <span class="required text-danger">*</span></label>
                                    <input type="text" id="inspection_name" name="name" placeholder="Enter title.." class="form-control" value="" required>
                                    <span class="help-block invalid-feedback">Please enter inspection title</span>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="card-footer" >
                <button type="button" class="btn btn-secondary btn-sm float-left btn-prev" style="display: none;">
                    <i class="fa fa-chevron-left"></i> Prev
                </button>
                <button type="button" class="btn btn-primary btn-sm float-right btn-next" style="display: none;">
                    Next <i class="fa fa-chevron-right"></i>
                </button>
                <button type="submit" class="btn btn-primary btn-sm float-right btn-complete" style="display: none;">
                    <i class="fa fa-plus"></i> Complete
                </button>
            </div>
        </div>
        @foreach($row->sections as $section)
            <div class="card card-section" style="display: none">
                <div class="card-header" >
                    <strong>Section </strong> {{$section->name}}
                </div>
                <div class="card-body card-block" >
                    @foreach(json_decode($section->section_data) as $question)
                        @if($question->type == 'header')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-transparent border-0">
                                        <div class="">
                                            <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($question->type == 'paragraph')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-transparent border-0">
                                        <div class="">
                                            <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($question->type == 'text')
                            <div class="row {!! $question->subtype === 'qty' ? "d-none" : "" !!}" data-question-type="{{$question->subtype}}">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-group {!! $question->subtype !== 'qty' ? "mb-0" : "" !!}">
                                                @if($question->subtype === 'products')
                                                    <select class="js-select2 form-control col-sm-12 col-md-12" id="{!! $question->name !!}" name="{!! $question->name !!}" {!! $question->required ? 'required' : '' !!}>
                                                        <option value="">Select product</option>
                                                        @foreach($products as $product)
                                                          <option value="{{$product->name}}">{{$product->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="dropDownSelect2"></div>
                                                @elseif($question->subtype === 'qty')
                                                    <input value="" id="{!! $question->name !!}" name="{!! $question->name !!}" type="number" class="form-control col-sm-12 col-md-12" {!! $question->required ? 'required' : '' !!}>
                                                @else
                                                    <input value="" id="{!! $question->name !!}" name="{!! $question->name !!}" type="{!! $question->subtype !!}" class="form-control col-sm-12 col-md-12" {!! $question->required ? 'required' : '' !!}>
                                                @endif
                                            </div>
                                        </div>
                                        @if($question->subtype !== 'qty')
                                            <div class="card-footer border-0 bg-transparent text-muted text-right">
                                                <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                    <i class="fas fa-comment"></i> Add note
                                                </button>
                                                <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                    <i class="fas fa-photo-film"></i> Attach media
                                                </button>
                                                <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                    <i class="fas fa-envelope"></i> Send notification
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                            @if($question->subtype !== 'qty')
                                <!-- Vertically centered modal -->
                                <!-- Modal -->
                                <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Add Note</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Attach Media</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                 <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                    <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                    <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                        <use href="#icon-imageUpload"></use>
                                                    </svg>

                                                    <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                    <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                    <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                    <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">
                                                    </div>

                                                </fieldset>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                        @if(isset($row->user_email) && $email == $row->user_email)
                                                            <option value="{{$name}}|{{$email}}" selected>{{$name}} <{{$email}}></option>
                                                        @else
                                                            <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endif
                        @if($question->type == 'date')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-group">
                                                <input id="{!! $question->name !!}" name="{!! $question->name !!}" type="{!! $question->subtype !!}" class="form-control {!! $question->subtype !!}" {!! $question->required ? 'required' : '' !!}>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endif
                        @if($question->type == 'file')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-group mb-0">
                                                <input id="{!! $question->name !!}" name="{!! $question->name !!}" type="file" class="form-control col-sm-12 col-md-12" {!! $question->required ? 'required' : '' !!}>
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 bg-transparent text-muted text-right">
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                <i class="fas fa-comment"></i> Add note
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                <i class="fas fa-photo-film"></i> Attach media
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                <i class="fas fa-envelope"></i> Send notification
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Vertically centered modal -->
                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Attach Media</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                             <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                    <use href="#icon-imageUpload"></use>
                                                </svg>

                                                <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                 <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">
                                                 </div>

                                            </fieldset>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                        @if(isset($row->user_email) && $email == $row->user_email)
                                                            <option value="{{$name}}|{{$email}}" selected>{{$name}} <{{$email}}></option>
                                                        @else
                                                            <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($question->type == 'textarea')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-group mb-0">
                                                <textarea id="{!! $question->name !!}" name="{!! $question->name !!}" type="{!! $question->subtype !!}" class="form-control col-sm-12 col-md-12 {!! $question->subtype !!}" rows="3" {!! $question->required ? 'required' : '' !!}></textarea>
                                            </div>

                                        </div>
                                        <div class="card-footer border-0 bg-transparent text-muted text-right">
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                <i class="fas fa-comment"></i> Add note
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                <i class="fas fa-photo-film"></i> Attach media
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                <i class="fas fa-envelope"></i> Send notification
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Vertically centered modal -->
                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Attach Media</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                             <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                    <use href="#icon-imageUpload"></use>
                                                </svg>

                                                <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                 <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">

                                                 </div>

                                            </fieldset>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                       <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($question->type == 'select')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-group mb-0">
                                                <select class="custom-select form-control col-sm-12 col-md-12" id="{!! $question->name !!}" name="{!! $question->name !!}" {!! $question->required ? 'required' : '' !!}>
                                                    <option selected value="">Select</option>
                                                    @foreach($question->values as $option)
                                                        @if($option->selected)
                                                            <option value="{{$option->value}}" selected>{{$option->label}}</option>
                                                        @else
                                                            <option value="{{$option->value}}">{{$option->label}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 bg-transparent text-muted text-right">
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                <i class="fas fa-comment"></i> Add note
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                <i class="fas fa-photo-film"></i> Attach media
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                <i class="fas fa-envelope"></i> Send notification
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Vertically centered modal -->
                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Attach Media</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                             <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                    <use href="#icon-imageUpload"></use>
                                                </svg>

                                                <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                 <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">

                                                 </div>

                                            </fieldset>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                        @if(isset($row->user_email) && $email == $row->user_email)
                                                            <option value="{{$name}}|{{$email}}" selected>{{$name}} <{{$email}}></option>
                                                        @else
                                                            <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($question->type == 'radio-group')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-row mr-md-n5">
                                                @foreach($question->values as $option)
                                                    <div class="form-group col pr-md-5">
                                                        @if($option->selected)
                                                            <input class="form-check-input sr-only" name="{!! $question->name !!}" id="{!! $question->name !!}--{{$option->value}}" type="radio" value="{{$option->value}}" checked {!! $question->required ? 'required' : '' !!}/>
                                                            <label class="form-check-label btn btn-primary btn-block btn-md" for="{!! $question->name !!}--{{$option->value}}">{{$option->label}} </label>
                                                        @else
                                                            <input class="form-check-input sr-only" name="{!! $question->name !!}" id="{!! $question->name !!}--{{$option->value}}" type="radio" value="{{$option->value}}" {!! $question->required ? 'required' : '' !!}/>
                                                            <label class="form-check-label btn btn-outline-secondary btn-block btn-md" for="{!! $question->name !!}--{{$option->value}}">{{$option->label}} </label>
                                                        @endif
                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                        <div class="card-footer border-0 bg-transparent text-muted text-right">
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                <i class="fas fa-comment"></i> Add note
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                <i class="fas fa-photo-film"></i> Attach media
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                <i class="fas fa-envelope"></i> Send notification
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Vertically centered modal -->
                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Attach Media</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                             <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                    <use href="#icon-imageUpload"></use>
                                                </svg>

                                                <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                 <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">
                                                 </div>

                                            </fieldset>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                        @if(isset($row->user_email) && $email == $row->user_email)
                                                            <option value="{{$name}}|{{$email}}" selected>{{$name}} <{{$email}}></option>
                                                        @else
                                                            <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($question->type == 'checkbox-group')
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title">{!! $question->label !!} {!! $question->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                                            <div class="form-row mr-md-n5  {!! $question->required ? 'checkbox-required' : '' !!}">
                                                @foreach($question->values as $option)
                                                    <div class="form-group col pr-md-5">
                                                        @if($option->selected)
                                                            <input class="form-check-input sr-only" name="{!! $question->name !!}[]" id="{!! $question->name !!}--{{$option->value}}" type="checkbox" value="{{$option->value}}" checked/>
                                                            <label class="form-check-label btn btn-outline-secondary btn-block btn-md" for="{!! $question->name !!}--{{$option->value}}"><i class="fas fa-square-check"></i> {{$option->label}} </label>
                                                        @else
                                                            <input class="form-check-input sr-only" name="{!! $question->name !!}[]" id="{!! $question->name !!}--{{$option->value}}" type="checkbox" value="{{$option->value}}" />
                                                            <label class="form-check-label btn btn-outline-secondary btn-block btn-md" for="{!! $question->name !!}--{{$option->value}}"><i class="fas fa-square"></i> {{$option->label}} </label>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="card-footer border-0 bg-transparent text-muted text-right">
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--note">
                                                <i class="fas fa-comment"></i> Add note
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--media">
                                                <i class="fas fa-photo-film"></i> Attach media
                                            </button>
                                            <button type="button" class="btn-sm" data-toggle="modal" data-target="#{!! $question->name !!}--notify">
                                                <i class="fas fa-envelope"></i> Send notification
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Vertically centered modal -->
                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--note" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--note" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Note</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea name="{!! $question->name !!}--note" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--media" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--media" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Attach Media</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                             <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="question-{!! $question->name !!}">

                                                <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                                                <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                                    <use href="#icon-imageUpload"></use>
                                                </svg>

                                                <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                                                <input class="upload_input position-absolute invisible" id="{!! $question->name !!}--media-input"  name="{!! $question->name !!}--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                                                <label class="btn btn-upload mb-3" for="{!! $question->name !!}--media-input">Choose Photo(s)</label>

                                                 <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">

                                                 </div>

                                            </fieldset>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Add</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="{!! $question->name !!}--notify" role="dialog" tabindex="-1" aria-labelledby="{!! $question->name !!}--notify" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Notification</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group" >
                                                <label for="{!! $question->name !!}--notify-to" class=" form-control-label">Send to</label>
                                                <select class="custom-select" name="{!! $question->name !!}--notify-to" id="{!! $question->name !!}--notify-to">
                                                    <option selected disabled value="">Select assignee...</option>
                                                    @foreach($users as $email => $name)
                                                        @if(isset($row->user_email) && $email == $row->user_email)
                                                            <option value="{{$name}}|{{$email}}" selected>{{$name}} <{{$email}}></option>
                                                        @else
                                                            <option value="{{$name}}|{{$email}}">{{$name}} <{{$email}}></option>
                                                        @endif

                                                    @endforeach
                                                </select>
                                                <span class="help-block invalid-feedback">Please select assignee</span>
                                            </div>
                                            <div class="form-group" >
                                                <label for="name" class=" form-control-label">Comments</label>
                                                <textarea name="{!! $question->name !!}--notify-message" class="form-control" rows="3"></textarea>
                                                <span class="help-block invalid-feedback">Please enter asset name</span>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <svg style="display:none">
                        <defs>
                            <symbol id="icon-imageUpload" clip-rule="evenodd" viewBox="0 0 96 96">
                                <path d="M47 6a21 21 0 0 0-12.3 3.8c-2.7 2.1-4.4 5-4.7 7.1-5.8 1.2-10.3 5.6-10.3 10.6 0 6 5.8 11 13 11h12.6V22.7l-7.1 6.8c-.4.3-.9.5-1.4.5-1 0-2-.8-2-1.7 0-.4.3-.9.6-1.2l10.3-8.8c.3-.4.8-.6 1.3-.6.6 0 1 .2 1.4.6l10.2 8.8c.4.3.6.8.6 1.2 0 1-.9 1.7-2 1.7-.5 0-1-.2-1.3-.5l-7.2-6.8v15.6h14.4c6.1 0 11.2-4.1 11.2-9.4 0-5-4-8.8-9.5-9.4C63.8 11.8 56 5.8 47 6Zm-1.7 42.7V38.4h3.4v10.3c0 .8-.7 1.5-1.7 1.5s-1.7-.7-1.7-1.5Z M27 49c-4 0-7 2-7 6v29c0 3 3 6 6 6h42c3 0 6-3 6-6V55c0-4-3-6-7-6H28Zm41 3c1 0 3 1 3 3v19l-13-6a2 2 0 0 0-2 0L44 79l-10-5a2 2 0 0 0-2 0l-9 7V55c0-2 2-3 4-3h41Z M40 62c0 2-2 4-5 4s-5-2-5-4 2-4 5-4 5 2 5 4Z"/>
                            </symbol>
                        </defs>
                    </svg>
                </div>
                <div class="card-footer" >
                    <button type="button" class="btn btn-secondary btn-sm float-left btn-prev" style="display: none;">
                        <i class="fa fa-chevron-left"></i> Prev
                    </button>
                    <button type="button" class="btn btn-primary btn-sm float-right btn-next" style="display: none;">
                        Next <i class="fa fa-chevron-right"></i>
                    </button>
                    <button type="button" class="btn btn-primary btn-sm float-right btn-complete" data-toggle="modal" data-target="#quality-alert" style="display: none;">
                        <i class="fa fa-plus"></i> Complete
                    </button>
                </div>
            </div>
        @endforeach
        <!-- Modal -->
        <div class="modal fade" id="quality-alert" role="dialog" tabindex="-1" aria-labelledby="quality-alert" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign/Creat Quality Alert</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group" >
                            <label for="quality_alert_id" class=" form-control-label">Select from an existing Quality alerts</label>
                            <select class="custom-select js-select2" name="quality_alert_id" id="quality_alert_id">
                                <option value="">Select an Quality Alert</option>
                                @foreach($qualityAlerts as $alert)
                                    <option value="{!! $alert->id !!}">{{$alert->name}}</option>
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                        </div>
                        <hr>
                        <p class="text-center d-block">--OR--</p>
                        <hr>
                        <div class="form-group" >
                            <label for="quality_alert_when_due_date" class=" form-control-label">When is this action due? <span class="required text-danger">*</span></label>
                            <input type="date" id="when_due_date" name="quality_alert_when_due_date" placeholder="Select date..." class="form-control" value="" required>
                            <span class="help-block invalid-feedback">Please select date</span>
                        </div>
                        <div class="form-group" >
                            <label for="quality_alert_type" class=" form-control-label">What type of issue? <span class="required text-danger">*</span></label>
                            <div class="mb-2 ">
                                <select class="js-select2 form-control" name="quality_alert_type_id" id="quality_alert_type" required>
                                    <option disabled value="">Select a category</option>
                                    @foreach($types as $type)
                                        <option value="{{$type->id}}" data-question="{!! $type->custom_question !!}">{{$type->name}}</option>
                                    @endforeach
                                </select>
                                <div class="dropDownSelect2"></div>
                                <span class="help-block invalid-feedback">Please select category</span>
                            </div>
                        </div>
                        <div class="form-group" >
                            <label for="quality_alert_product_id" class=" form-control-label">Product (SKU)<span class="required text-danger">*</span></label>
                            <select class="js-select2 custom-select" name="quality_alert_product_id" id="quality_alert_product_id" required>
                                <option selected disabled value="">Choose product...</option>
                                @foreach($products as $product)
                                    <option value="{{$product->id}}">{{$product->sku}} - {{$product->name}}</option>
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                            <span class="help-block invalid-feedback">Please select product</span>
                        </div>
                        <div class="form-group" >
                            <label for="quality_alert_name" class=" form-control-label">Issue title<span class="required text-danger">*</span></label>
                            <input type="text" id="quality_alert_name" name="quality_alert_name" placeholder="Enter issue title" class="form-control" value="" required>
                            <span class="help-block invalid-feedback">Please enter issue title</span>
                        </div>
                        <div class="form-group" >
                            <label for="quality_alert_description" class=" form-control-label">Description<span class="required text-danger">*</span></label>
                            <textarea id="quality_alert_description" name="quality_alert_description" placeholder="Enter description" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="quality_alert_location" class=" form-control-label">Location</label>
                            <div class="d-flex">
                                <input type="text" id="addressInput" name="quality_alert_location" placeholder="Type of you address..." class="form-control" value="">
                            </div>
                        </div>
                        <div class="form-group" >
                            <label for="quality_alert_assigned_to_name" class=" form-control-label">Assigned to <span class="required text-danger">*</span></label>
                            <select class="custom-select js-select2" name="quality_alert_assigned_to_name" id="quality_alert_assigned_to_name" required>
                                <option disabled value="">Select assignee...</option>
                                @foreach($users as $email => $name)
                                    <option value="{{$name}}|{{$email}}">{{$name}}</option>
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                            <span class="help-block invalid-feedback">Please select assignee</span>
                        </div>

                        <h3 class="form-group custom_question mt-5" style="display: {!! isset($row->question1) ? 'block' : 'none' !!}">Custom Questions</h3>
                        <div class="form-group custom_question" style="display: {!! isset($row->question1) ? 'block' : 'none' !!}">
                            <label for="question1" class=" form-control-label sr-only">What products are affected</label>
                            <textarea name="question1" id="question1" class="form-control" placeholder="What products are affected"></textarea>
                        </div>
                        <div class="form-group custom_question" style="display: {!! isset($row->question2) ? 'block' : 'none' !!}">
                            <label for="question2" class=" form-control-label sr-only">What is the reason for rejection</label>
                            <textarea name="question2" id="question2" class="form-control" placeholder="What is the reason for rejection"></textarea>
                        </div>
                        <div class="form-group custom_question" style="display: {!! isset($row->question3) ? 'block' : 'none' !!}">
                            <label for="question3" class=" form-control-label sr-only">Immediate action taken</label>
                            <textarea name="question3" id="question3" class="form-control" placeholder="Immediate action taken"></textarea>
                        </div>
                        <div class="form-group custom_question" style="display: {!! isset($row->question4) ? 'block' : 'none' !!}">
                            <label for="question4" class=" form-control-label sr-only">WO# affected</label>
                            <textarea name="question4" id="question4" class="form-control" placeholder="WO# affected"></textarea>
                        </div>
                        <fieldset class="upload_dropZone text-center mb-3 p-4" data-section="quality_alert_photos">

                            <legend class="visually-hidden sr-only sr-only-focusable">Image uploader</legend>

                            <svg class="upload_svg" width="60" height="60" aria-hidden="true">
                                <use href="#icon-imageUpload"></use>
                            </svg>

                            <p class="small my-2">Drag &amp; Drop Images here<br><i>or</i></p>

                            <input class="upload_input position-absolute invisible" id="quality-alert-photos--media-input"  name="quality-alert-photos--media[]" data-post-name="image_background" data-post-url="https://someplace.com/image/uploads/backgrounds/" multiple  type="file"  accept="image/jpeg, image/png, image/svg+xml" />

                            <label class="btn btn-upload mb-3" for="quality-alert-photos--media-input">Choose Photo(s)</label>

                            <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">

                            </div>

                        </fieldset>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-secondary btn-form-submit">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- Modal -->
    <div class="modal fade" id="googleMapModel" tabindex="-1" aria-labelledby="googleMapModel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Choose address from map</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="map"></div>
                </div>

            </div>
        </div>
    </div>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
        input[type="radio"]:checked ~ label{
            color: #fff!important;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        input[type="checkbox"]:checked ~ label{
            color: #fff !important;
            background-color: #6c757d;
            border-color: #6c757d;
        }
        input[type="checkbox"] ~ label i:before {
            content: "\f096";
        }
        input[type="checkbox"]:checked ~ label i:before{
            content: "\f14a";
        }
        .form-check-input.is-invalid~.form-check-label, .was-validated .form-check-input:invalid~.form-check-label{
            border-color: #dc3545;
            color: #dc3545 !important;
        }
        .form-check-input.is-valid~.form-check-label, .was-validated .form-check-input:valid~.form-check-label{
            color: #6c757d;
        }
        .btn-outline-secondary:hover{
            color: #fff !important;
        }
    </style>
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />
    <script src="{{asset('js/jquery-ui.min.js')}}"></script>
    <script loading=async defer src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAP_API_KEY')}}&libraries=places&callback=initMap"></script>
    <script>
        var map;
        var geocoder;
        var infowindow;
        var marker;


        // Initialize Google Places Autocomplete
        function initializeAutocomplete() {
            var input = document.getElementById('addressInput');
            var autocomplete = new google.maps.places.Autocomplete(input);
            // Limit results to addresses only
            autocomplete.setTypes(['address']);
            // Listen for the 'place_changed' event
            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                if (!place.geometry) {
                    window.alert("Autocomplete's returned place contains no geometry");
                    return;
                }
                // Handle address components as needed
                console.log('Formatted Address:', place.formatted_address);
                console.log('Address Components:', place.address_components);
                console.log('Latitude:', place.geometry.location.lat());
                console.log('Longitude:', place.geometry.location.lng());
            });
        }

        // Load the Autocomplete function when the window loads
        window.onload = function() {
            // Initialize Autocomplete
            initializeAutocomplete();

            // Get current location using Geolocation API
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var geocoder = new google.maps.Geocoder();
                    var latlng = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    // Geocode the coordinates to get the address
                    geocoder.geocode({'location': latlng}, function(results, status) {
                        if (status === 'OK') {
                            if (results[0]) {
                                // Set the input field value to the current address
                                document.getElementById('addressInput').value = results[0].formatted_address;
                            } else {
                                window.alert('No results found');
                            }
                        } else {
                            window.alert('Geocoder failed due to: ' + status);
                        }
                    });
                });
            } else {
                window.alert('Geolocation is not supported by this browser.');
            }
        };

        function initMap() {
            // Initialize map
            map = new google.maps.Map(document.getElementById('map'), {
                center: {lat: 0, lng: 0},
                zoom: 4
            });

            // Initialize geocoder
            geocoder = new google.maps.Geocoder();

            // Initialize infowindow
            infowindow = new google.maps.InfoWindow();

            // Add click event listener to map
            map.addListener('click', function(event) {
                placeMarker(event.latLng);
            });

            // Get current country and center the map
            getCurrentCountry();
        }

        function getCurrentCountry() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var latlng = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    // Reverse geocode the coordinates to get the country
                    geocoder.geocode({'location': latlng}, function(results, status) {
                        if (status === 'OK') {
                            if (results[0]) {
                                for (var i = 0; i < results[0].address_components.length; i++) {
                                    var component = results[0].address_components[i];
                                    if (component.types.includes('country')) {
                                        // Center the map on the country
                                        map.setCenter(results[0].geometry.location);
                                        map.setZoom(6); // Adjust zoom level as needed
                                        return;
                                    }
                                }
                            } else {
                                window.alert('No results found');
                            }
                        } else {
                            window.alert('Geocoder failed due to: ' + status);
                        }
                    });
                });
            } else {
                window.alert('Geolocation is not supported by this browser.');
            }
        }

        function placeMarker(location) {
            // Remove existing marker if present
            if (marker) {
                marker.setMap(null);
            }

            // Add marker to the selected location
            marker = new google.maps.Marker({
                position: location,
                map: map
            });

            // Reverse geocode the selected location to get the address
            geocoder.geocode({'location': location}, function(results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        // Set the input field value to the selected address
                        document.getElementById('addressInput').value = results[0].formatted_address;
                    } else {
                        window.alert('No results found');
                    }
                } else {
                    window.alert('Geocoder failed due to: ' + status);
                }
            });
        }

        function getAddressFromMap() {
            // Open infowindow to instruct user to click on the map
            infowindow.setContent('Click on the map to select an address');
            infowindow.open(map, marker);
        }
    </script>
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
                        var failed = false;

                        $(".checkbox-required").each(function(){
                            let $checkboxGroup = $(this);
                            if($("[type='checkbox']:checked" , $checkboxGroup).length == 0){
                                $("[type='checkbox']" , $checkboxGroup).attr('required', true);
                                failed = true;
                            }else{
                                $("[type='checkbox']" ,$checkboxGroup).attr('required', false);
                            }
                        });


                        if($('[name="quality_alert_id"]').val()=='')
                            $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', true);
                        else
                            $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', false);

                        if (form.checkValidity() === false) {
                            failed = true;
                        }

                        if (failed == true) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);

            //$( "#when_date" ).datepicker();

            $(document).on('change', '#template_id, #product_id, #process_id', function (){
                const titleText = [];
                $('#template_id, #product_id, #process_id').each(function (){
                    var sel = this;
                    if(sel.options[sel.selectedIndex].value != '')
                        titleText.push(sel.options[sel.selectedIndex].text);
                });
                $('#inspection_name').val(titleText.join(' - '));
            });

            $(".checkbox-required [type='checkbox']").on('change', function(){
                let $checkboxGroup = $(this).parents('.checkbox-required');
                if($("[type='checkbox']:checked" , $checkboxGroup).length == 0){
                    $("[type='checkbox']" , $checkboxGroup).attr('required', true);
                }else{
                    $("[type='checkbox']" ,$checkboxGroup).attr('required', false);
                }
            });

            $(document).on('change', '#product_id, #process_id', function (){
                const titleText = [];
                $('#template_id, #product_id, #process_id').each(function (){
                    var sel = this;
                    if(sel.options[sel.selectedIndex].value != '')
                        titleText.push(sel.options[sel.selectedIndex].text);
                });
                $('#inspection_name').val(titleText.join(' - '));
            });
        })();

        // Drag and drop - single or multiple image files
        // https://www.smashingmagazine.com/2018/01/drag-drop-file-uploader-vanilla-js/
        // https://codepen.io/joezimjs/pen/yPWQbd?editors=1000
        (function () {
            'use strict';

            // An object to store file selections for each section
            const sectionData = {};

            const preventDefaults = event => {
                event.preventDefault();
                event.stopPropagation();
            };

            const highlight = event => event.target.classList.add('highlight');
            const unhighlight = event => event.target.classList.remove('highlight');

            const getInputAndGalleryRefs = element => {
                const zone = element.closest('.upload_dropZone') || false;
                const gallery = zone.querySelector('.upload_gallery') || false;
                const input = zone.querySelector('.upload_input') || false;
                return { input: input, gallery: gallery, section: zone.dataset.section};
            };

            const handleDrop = event => {
                const dataRefs = getInputAndGalleryRefs(event.target);
                dataRefs.files = event.dataTransfer.files;
                handleFiles(dataRefs);
            };

            const eventHandlers = zone => {
                const dataRefs = getInputAndGalleryRefs(zone);
                if (!dataRefs.input) return;

                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(event => {
                    zone.addEventListener(event, preventDefaults, false);
                    document.body.addEventListener(event, preventDefaults, false);
                });

                ['dragenter', 'dragover'].forEach(event => {
                    zone.addEventListener(event, highlight, false);
                });

                ['dragleave', 'drop'].forEach(event => {
                    zone.addEventListener(event, unhighlight, false);
                });

                zone.addEventListener('drop', handleDrop, false);

                // Handle browse selected files
                dataRefs.input.addEventListener('change', event => {
                    dataRefs.files = event.target.files;
                    console.log(dataRefs.files);
                    handleFiles(dataRefs);
                }, false);
            };

            // Initialize ALL drop zones
            const dropZones = document.querySelectorAll('.upload_dropZone');
            for (const zone of dropZones) {
                eventHandlers(zone);
            }

            const isImageFile = file =>
                ['image/jpeg', 'image/png', 'image/svg+xml'].includes(file.type);

            function previewFiles(dataRefs) {
                if (!dataRefs.gallery) return;
                // Clear existing content in the gallery
                dataRefs.gallery.innerHTML = "";

                $('button[data-target="#'+dataRefs.input.name+'"] .badge').remove();
                $('button[data-target="#'+dataRefs.input.name+'"]').append('<span class="badge badge-danger">'+dataRefs.files.length+'</span>');
                for (const file of dataRefs.files) {
                    let reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onloadend = function () {
                        let img = document.createElement('img');
                        img.className = 'upload_img mt-2';
                        img.setAttribute('alt', file.name);
                        img.src = reader.result;
                        dataRefs.gallery.appendChild(img);
                    };
                }
            }

            const imageUpload = dataRefs => {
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
                            console.log('URL: ', url, '  name: ', name);
                        }
                    })
                    .catch(error => {
                        console.error('errored: ', error);
                    });
            };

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
                if (dataRefs.section in sectionData) {
                    dataRefs.files = [...sectionData[dataRefs.section], ...newFiles];
                } else {
                    dataRefs.files = newFiles;
                }

                // Store the selected files for the section
                console.log(dataRefs.files);

                // Update the class="upload_input" with the latest files
               updateUploadInput(dataRefs.input, dataRefs.files);

                sectionData[dataRefs.section] = dataRefs.files;

                previewFiles(dataRefs);
            };

            // Function to update the class="upload_input" with file data
            const updateUploadInput = (inputElement, files) => {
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

            const $cardSections = $('.card-section');
            const sectionLength = $cardSections.length;
            let currentSection = 0;

            $cardSections.eq(currentSection).show();

            // Initial setup
            updateButtons();

            // Function to update button visibility
            function updateButtons() {
                console.log(sectionLength);
                $('.btn-complete').toggle(currentSection === sectionLength - 1);
                $('.btn-next').toggle(currentSection < sectionLength - 1);
                $('.btn-prev').toggle(currentSection > 0);
            }

            // Function to validate the required fields in the current section
            function validateCurrentSection() {
                // Add your validation logic here
                // For example, check if all required fields in the current section are filled

                $(".checkbox-required").each(function(){
                    let $checkboxGroup = $(this);
                    if($("[type='checkbox']:checked" , $checkboxGroup).length == 0){
                        $("[type='checkbox']" , $checkboxGroup).attr('required', true);
                    }else{
                        $("[type='checkbox']" ,$checkboxGroup).attr('required', false);
                    }
                });

                const $currentSection = $cardSections.eq(currentSection);
                const $requiredFields = $currentSection.find('[required]');

                let isValid = true;

                $requiredFields.each(function() {
                    const $field = $(this);

                    if ($field.is(':checkbox') || $field.is(':radio')) {
                        // For checkboxes and radio buttons, at least one option must be selected
                        const name = $field.attr('name');
                        const $group = $currentSection.find('[name="' + name + '"]:checked');
                        if ($group.length === 0) {
                            isValid = false;
                            return false; // Break out of the loop
                        }
                    } else {
                        // For other input types, check if the field is not empty
                        if ($field.val().trim() === '') {
                            isValid = false;
                            return false; // Break out of the loop
                        }
                    }
                });

                return isValid;
            }

            // Button event handlers
            $('.btn-next').on('click', function() {
                if (validateCurrentSection() && currentSection < sectionLength - 1) {
                    currentSection++;
                    $cardSections.hide().eq(currentSection).show();
                    $('.nav-tabs .nav-item .nav-link').removeClass('active');
                    $('.nav-tabs .nav-item').eq(currentSection).find('.nav-link').addClass('active');
                    updateButtons();
                }else{
                    alert('Please fill in all required fields before next section.');
                }
            });

            $('.btn-prev').on('click', function() {
                if (currentSection > 0) {
                    currentSection--;
                    $cardSections.hide().eq(currentSection).show();
                    $('.nav-tabs .nav-item .nav-link').removeClass('active');
                    $('.nav-tabs .nav-item').eq(currentSection).find('.nav-link').addClass('active');
                    updateButtons();
                }
            });

            $('.btn-complete').on('click', function() {
                // Validate the last section before completing
                if (!validateCurrentSection()) {
                    const form = $('.needs-validation');
                    form.addClass('was-validated');

                    alert('Please fill in all required fields before completing.');
                    //return false;
                }
            });

            $('.btn-form-submit').on('click', function() {
                if($('[name="quality_alert_id"]').val()=='')
                    $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', true);
                else
                    $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', false);
            });

            $('[name="quality_alert_id"]').on('change', function() {
                if($(this).val()=='')
                    $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', true);
                else
                    $('[name="quality_alert_when_due_date"], [name="quality_alert_type_id"], [name="quality_alert_name"], [name="quality_alert_description"], [name="quality_alert_assigned_to_name"]').attr('required', false);
            });

            $('.nav-tabs .nav-item .nav-link').on('click', function() {
                // Validate the last section before completing
                currentSection = $(this).data('section');
                $cardSections.hide().eq(currentSection).show();
                updateButtons();
            });

            $(document).on('change', 'select[name="quality_alert_type_id"]', function (){
                if($(this).children('option:selected').data('question')){
                    $('.form-group.custom_question').show();
                }else{
                    $('.form-group.custom_question').hide();
                }
            });


            // Event handler for radio buttons
            $('input[type="radio"]').on('change', function() {
                // Determine if the radio button with value 'Yes' is checked
                if ($(this).val() === 'Yes') {
                    // Find the next .row with data-question-type="qty" within the same card-section
                    var currentRow = $(this).closest('.row');
                    var found = false;

                    // Iterate over next sibling elements until the next 'qty' row is found
                    while (currentRow.next().length > 0 && !found) {
                        currentRow = currentRow.next();
                        if (currentRow.data('question-type') === 'qty') {
                            currentRow.removeClass('d-none');
                            found = true;
                            // Make the input field within this row required
                            currentRow.find('input, select').attr('required', true);
                        }
                    }
                } else {
                    // Handle the case when 'No' or another value is selected
                    var currentRow = $(this).closest('.row');
                    var found = false;

                    // Similar iteration to hide and remove required
                    while (currentRow.next().length > 0 && !found) {
                        currentRow = currentRow.next();
                        if (currentRow.data('question-type') === 'qty') {
                            currentRow.addClass('d-none');
                            found = true;
                            // Remove the required attribute from the input field
                            currentRow.find('input, select').removeAttr('required');
                        }
                    }
                }
            });
        })();
    </script>

@endsection
