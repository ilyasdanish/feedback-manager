{{--@extends('layouts.app')--}}

@section('title', 'Dashboard')
@extends('theme.default')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="overview-wrap">
                    <h2 class="title-1">overview</h2>
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('home') }}">
                            @csrf
                            <div class="form-group row">
                                <label for="frequency" class="col-sm-2 col-form-label">Filter:</label>
                                <div class="col-sm-10">
                                    <select id="frequency" class="form-control" name="frequency" onchange="this.form.submit()">
                                        <option value="This Month" @if($dateRange == 'This Month' || empty($dateRange)) selected @endif>This Month</option>
                                        <option value="Last Month" @if($dateRange == 'Last Month') selected @endif>Last Month</option>
                                        <option value="Last 3 Months" @if($dateRange == 'Last 3 Months') selected @endif>Last 3 Months</option>
                                        <option value="Last 6 Months" @if($dateRange == 'Last 6 Months') selected @endif>Last 6 Months</option>
                                        <option value="Last 9 Months" @if($dateRange == 'Last 9 Months') selected @endif>Last 9 Months</option>
                                        <option value="Total" @if($dateRange == 'Total') selected @endif>Total</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row m-t-25">
            @if($feedbackReport)
                <div class="col-sm-6 col-lg-4">
                    <div class="overview-item overview-item--c1">
                        <div class="overview__inner">
                            <div class="overview-box clearfix">
                                <div class="icon">
                                    <i class="fa-solid fa-comments"></i>
                                </div>
                                <div class="text">
                                    <h2>{{ $feedbackReport->sum('total') }}</h2>
                                    <span>total feedback tickets</span>
                                </div>
                            </div>
                            <div class="overview-chart">
                                <canvas id="totalFeedbackChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($rmaReport)
                <div class="col-sm-12 col-lg-4">
                    <div class="overview-item overview-item--c2">
                        <div class="overview__inner">
                            <div class="overview-box clearfix">
                                <div class="icon">
                                    <i class="fas fa-solid fa-right-left"></i>
                                </div>
                                <div class="text">
                                    <h2>{{ $rmaReport->sum('total') }}</h2>
                                    <span>total RMA tickets</span>
                                </div>
                            </div>
                            <div class="overview-chart">
                                <canvas id="totalRmaChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($supportReport)
                <div class="col-sm-12 col-lg-4">
                    <div class="overview-item overview-item--c3">
                        <div class="overview__inner">
                            <div class="overview-box clearfix">
                                <div class="icon">
                                    <i class="fas fa-solid fa-headset"></i>
                                </div>
                                <div class="text">
                                    <h2>{{ $supportReport->sum('total') }}</h2>
                                    <span>total support tickets</span>
                                </div>
                            </div>
                            <div class="overview-chart">
                                <canvas id="totalSupportChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endif


        </div>
        <div class="row justify-content-between">
            <div class="col-sm-6">
                <h2 class="title-2 {!! !$admin ? " pb-4" : "" !!}">News</h2>

            </div><!-- .col -->
            <div class="col-sm-5 text-right">
                @if($admin)
                    <button class="btn btn-small btn-primary mb-3 " data-toggle="modal" data-target="#addNewModel"><i class="zmdi zmdi-plus"></i> Add</button>
                @endif
            </div><!-- .col -->
        </div>
        <div class="row">
            <div class="col-sm-6 left-side">
                <div class="au-card d-flex flex-column align-items-center justify-content-center news-block " >
                    @if($admin && $leftSideNews)
                        <a class="fa fa-pencil-alt edit-news" href="javascript:void(0)" data-id="{{$leftSideNews->id}}" data-location="{{$leftSideNews->location}}"  data-toggle="tooltip" data-placement="top" title="Edit"></a>
                        <a class="fa fa-trash-alt deleted-news" href="javascript:void(0)" data-url="{{route('news.delete', [$leftSideNews->id])}}" data-toggle="tooltip" data-placement="top" title="Delete"></a>
                    @endif
                    @if($leftSideNews)
                        <h2 class="title-2 text-center edit-title">{{$leftSideNews->title}}</h2>
                        @php
                            $content = strip_tags($leftSideNews->content);
                            $words = explode(' ', $content);
                        @endphp

                        @if(count($words) > 50)
                            <p class="text-center py-3">{{ implode(' ', array_slice($words, 0, 50)) }}...</p>
                            <p class="text-center">
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#readMoreModal">Read More</button>
                            </p>

                            <!-- Bootstrap Modal -->
                            <div class="modal fade" id="readMoreModal" tabindex="-1" aria-labelledby="readMoreModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title edit-title" id="readMoreModalLabel">{{ $leftSideNews->title }}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Display media files if they exist -->
                                            @if (!empty($leftSideNews->images))
                                                <h3>Media</h3>
                                                <div class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mb-0">
                                                    @foreach(json_decode($leftSideNews->images) as $image)
                                                        <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $leftSideNews->image }}" width="50" style="cursor: pointer" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                                                    @endforeach
                                                </div>
                                                <hr>
                                            @endif
                                            <div class="edit-content">
                                                {!! $leftSideNews->content !!}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-center py-3 edit-content">{!! $leftSideNews->content !!}</p>
                        @endif
                        <div class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mt-5 mb-0 row">
                            @if($leftSideNews->images)
                                @foreach(json_decode($leftSideNews->images) as $image)
                                    <div class="col-3">
                                        <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $leftSideNews->image }}"  style="cursor: pointer; width: 100%; height: auto;" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                    @else
                        <h2 class="title-2"><i class="fa fa-message"></i> News</h2>
                        <p class="text-center py-3 h6 w-75" >Keep your team engaged by sharing content and updates</p>
                        @if($admin)
                            <p class="text-center"><button class="btn btn-primary btn-medium" data-toggle="modal" data-target="#addNewModel">Add News</button></p>
                        @endif
                    @endif


                </div>
            </div><!-- .col -->
            <div class="col-sm-6 mt-4 mt-sm-0 news right-side">
                @if(!empty($rightSideNews->isNotEmpty()))
                    @foreach($rightSideNews as $news)
                        <div class="au-card position-relative">
                            @if($admin)
                                <a class="fa fa-pencil-alt edit-news" href="javascript:void(0)" data-id="{{$news->id}}" data-location="{{$news->location}}" data-toggle="tooltip" data-placement="top" title="Edit"></a>
                                <a class="fa fa-trash-alt deleted-news" href="javascript:void(0)" data-url="{{route('news.delete', [$news->id])}}" data-toggle="tooltip" data-placement="top" title="Delete"></a>
                            @endif
                            <h2 class="title-2 text-left edit-title">{{$news->title}}</h2>
                            @php
                                $content = strip_tags($news->content);
                                $words = explode(' ', $content);
                            @endphp

                            @if(count($words) > 10)
                                <p class="text-left pt-3 d-inline-block text-truncate" style="max-width: 400px;">{{ implode(' ', array_slice($words, 0, 10)) }}</p>
                                <p class="text-center">
                                    <button class="btn btn-link btn-sm" data-toggle="modal" data-target="#readMoreModal{{$news->id}}">Read More</button>
                                </p>

                                <!-- Bootstrap Modal -->
                                <div class="modal fade" id="readMoreModal{{$news->id}}" tabindex="-1" aria-labelledby="readMoreModal{{$news->id}}Label" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title edit-title" id="readMoreModal{{$news->id}}Label">{{ $news->title }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Display media files if they exist -->
                                                @if (!empty($news->images))
                                                    <h3>Media <small class="text-muted font-weight-light">Click to enlarge</small></h3>
                                                    <div class="upload_gallery2 d-flex flex-wrap justify-content-start gap-3 mb-0">
                                                        @foreach(json_decode($news->images) as $image)
                                                            <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $news->image }}" width="50" style="cursor: pointer" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                                                        @endforeach
                                                    </div>
                                                    <hr>
                                                @endif
                                                <div class="edit-content">
                                                    {!! $news->content !!}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif(!empty($news->content) || count($words))
                                <p class="text-left py-3 edit-content">{!! $news->content !!}</p>
                            @endif
                            <!-- Display media files if they exist -->
                            @if (!empty($news->images))
                                <div class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mb-0 mt-3">
                                    @foreach(json_decode($news->images) as $image)
                                        <img src="{{ asset('images/' . $image) }}" class="upload_img--sm m-2" alt="{{ $news->image }}" width="50" style="cursor: pointer" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <hr>
                    @endforeach
                @else
                    <p class="d-flex text-center flex-column justify-content-center h-100" >No news found!</p>
                @endif
            </div><!-- .col -->
        </div>
        @if (!empty($slider->images) && count(json_decode($slider->images)) > 2)
        <div class="row mt-5">
            <div class="col-sm-12 left-side">
                <div class="au-card d-flex flex-column align-items-center justify-content-center news-block " >
                    @if($admin && $slider)
                        <a class="fa fa-trash-alt deleted-news" href="javascript:void(0)" data-url="{{route('news.delete', [$slider->id])}}" data-toggle="tooltip" data-placement="top" title="Delete"></a>
                    @endif
                    <div class="slick-slider" style="width: 100%;">
                        @foreach(json_decode($slider->images) as $image)
                            <div>
                                <img src="{{ asset('images/' . $image) }}"  alt="{{ $slider->image }}"  style="cursor: pointer;"/>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    @if($admin)
        <div class="modal fade" id="addNewModel" tabindex="-1" aria-labelledby="addNewModel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{!! route("news.save") !!}" method="post" enctype="multipart/form-data"
                      class="needs-validation" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title" id="addNewModalLabel">Add news</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                {{ csrf_field() }}
                                <input name="news_id" id="news_id" type="hidden" value="">
                                <div class="form-group" >
                                    <label for="title" class=" form-control-label sr-only">Title<span class="required text-danger">*</span></label>
                                    <input type="text" id="title" name="title" placeholder="Enter title" class="form-control" required>
                                    <span class="help-block invalid-feedback">Please enter news title</span>
                                </div>
                                <div class="form-group">
                                    <label for="location" class=" form-control-label sr-only">Location<span class="required text-danger">*</span></label>
                                    <div class="mb-2 ">
                                        <select class="js-select2 form-control" name="location" id="location" required>
                                            <option value="" disabled selected>Select location</option>
                                            <option value="right">Right side</option>
                                            <option value="left" >Left side</option>
                                            <option value="slider">Slider</option>
                                        </select>
                                        <div class="dropDownSelect2"></div>
                                        <span class="help-block invalid-feedback">Please select location</span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="content" class=" form-control-label sr-only">Content</label>
                                    <div class="mb-2">
                                        <textarea class="form-control" id="content" name="content" placeholder="Please enter details..." rows="3"></textarea>
                                    </div>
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
                                        image(s)</label>
                                    <div
                                        class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mb-0"></div>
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
    @endif
    <script src="{{asset('theme/vendor/chartjs/Chart.bundle.min.js')}}"></script>
    <script src='{!! asset('theme/vendor/tinymce/tinymce.min.js') !!}'></script>
    <script src='{!! asset('theme/vendor/slick/slick.js') !!}'></script>
    <link rel="stylesheet" type="text/css" href="{!! asset('theme/vendor/slick/slick.css') !!}"/>
    <link rel="stylesheet" type="text/css" href="{!! asset('theme/vendor/slick/slick-theme.css') !!}"/>
    <style>
        .slick-slide img{
            opacity: 0.4;
            transition: all 300ms ease-in-out;
            margin: 10px;
            padding: 2%;

        }
        .slick-slide.slick-center img{
            -moz-transform: scale(1.08);
            -ms-transform: scale(1.08);
            -o-transform: scale(1.08);
            -webkit-transform: scale(1.08);
            opacity: 1;
            transform: scale(1.08);
            border-radius: 10px;
        }
        .slick-dots li button:before{
            font-size: 12px;
            line-height: 30px;
        }
        .slick-dots li.slick-active button:before{
            color: #00a2e3;
        }
    </style>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict';
            window.addEventListener('load', function () {
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.getElementsByClassName('needs-validation');
                // Loop over them and prevent submission
                var validation = Array.prototype.filter.call(forms, function (form) {
                    form.addEventListener('submit', function (event) {
                        $('html').addClass('loader');
                        let failed = false;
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

            $(document).ready(function() {
                if($(".slick-slider").length ) {
                    $(".slick-slider").slick({
                        centerMode: true,
                        centerPadding: '200px',
                        slidesToShow: 1,
                        adaptiveHeight: true,
                        dots: true,
                        prevArrow: "<i class=\"fa fa-chevron-left slick-prev\"></i>",
                        nextArrow: "<i class=\"fa fa-chevron-right slick-next\"></i>",
                        responsive: [
                            {
                                breakpoint: 3000,
                                settings: {
                                    centerPadding: '200px',
                                    slidesToShow: 3
                                }
                            },
                            {
                                breakpoint: 1600,
                                settings: {
                                    centerPadding: '200px',
                                    slidesToShow: 1
                                }
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    centerPadding: '50px',
                                    slidesToShow: 1
                                }
                            },
                            {
                                breakpoint: 480,
                                settings: {
                                    centerPadding: '50px',
                                    slidesToShow: 1
                                }
                            }
                        ]
                    });
                }

                function matchHeight() {
                    var leftSideHeight = $('.left-side .news-block').outerHeight();
                    $('.right-side').height(leftSideHeight);

                    var contentMaxWidth = $('.right-side .au-card').outerWidth();
                    $('.right-side .text-truncate').css('max-width', contentMaxWidth - 80);
                }

                // Run the function when the document is ready
                matchHeight();

                // Update the height on window resize
                $(window).resize(function() {
                    matchHeight();
                });


            });

            @if($admin)
                tinymce.init({
                    selector: '#content',
                    height: 300,
                    readonly: false,
                    plugins: [
                        'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor', 'pagebreak',
                        'searchreplace', 'wordcount', 'visualblocks', 'visualchars', 'code', 'fullscreen', 'insertdatetime',
                        'media', 'table', 'emoticons'
                    ],
                    toolbar: 'bold italic | bullist numlist | fontsize | link | forecolor backcolor | align | outdent indent | fontfamily lineheight | table code removeformat',
                    menubar: false,
                });

                //$("#content").htmlarea();

                $('.deleted-news').on('click', function(e) {
                    e.preventDefault();
                    const url = $(this).data('url');

                    if (confirm('Are you sure you want to delete this news item?')) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(result) {
                                // Handle success, like removing the news item from the page
                                if(result.success)
                                    location.reload();
                            },
                            error: function(err) {
                                // Handle error
                                alert('There was an error deleting the news item.');
                            }
                        });
                    }
                });

            $('.edit-news').on('click', function(e) {
                e.preventDefault();
                const $this = $(this);
                const $parent = $this.parents('.au-card');
                const id = $this.data('id');
                const title = $parent.find('.edit-title:first-child').text();
                const content = $parent.find('.edit-content').html();
                const location = $this.data('location');
                const images = $parent.find('.upload_gallery2').html();
                //
                const model = document.getElementById('addNewModel');
                $(model).find('[name="news_id"]').val(id);
                $(model).find('[name="title"]').val(title);
                // Update the TinyMCE editor content
                tinymce.get('content').setContent(content); // Replace 'content-editor-id' with the correct ID
               // $(model).find('[name="content"]').val(content);
                $(model).find('[name="location"]').val(location).change();
                $(model).find('.upload_gallery2').html(images);
                $('.btn[data-target="#addNewModel"]').trigger('click');
            });
            @endif

        })();
        @if($admin)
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
        @endif
    </script>
    <script>
        var isGroupedByDays = {!! $dateRange == 'This Month' || empty($dateRange) || $dateRange == 'Last Month' ? 1: 0 !!};
        var totals = 0;
        var months;
        // Map numerical month values to month names
        var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var labels;
        @if(!empty($feedbackReport))
            var ctx = document.getElementById("totalFeedbackChart");
             totals = {!! json_encode($feedbackReport->pluck('total')) !!};
            // if days
            if(isGroupedByDays){
                labels = {!! json_encode($feedbackReport->pluck('date')) !!};
                //labels = labels.map(label => label.split('-')[2]) ;
                if (ctx) {
                    ctx.height = 130;
                    var myChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                type: 'line',
                                data: totals,
                                label: 'Total Ticket(s)',
                                backgroundColor: 'transparent',
                                borderColor: 'rgba(255,255,255,.55)',
                            },]
                        },
                        options: {

                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            responsive: true,
                            tooltips: {
                                mode: 'index',
                                titleFontSize: 12,
                                titleFontColor: '#000',
                                bodyFontColor: '#000',
                                backgroundColor: '#fff',
                                titleFontFamily: 'Montserrat',
                                bodyFontFamily: 'Montserrat',
                                cornerRadius: 3,
                                intersect: false,
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: 'transparent',
                                        zeroLineColor: 'transparent'
                                    },
                                    ticks: {
                                        fontSize: 2,
                                        fontColor: 'transparent'
                                    }
                                }],
                                yAxes: [{
                                    display: false,
                                    ticks: {
                                        display: false,
                                    }
                                }]
                            },
                            title: {
                                display: false,
                            },
                            elements: {
                                line: {
                                    tension: 0.00001,
                                    borderWidth: 1
                                },
                                point: {
                                    radius: 4,
                                    hitRadius: 10,
                                    hoverRadius: 4
                                }
                            }
                        }
                    });
                }

            }else{
                months = {!! json_encode($feedbackReport->pluck('month')) !!};

                labels = months.map(function(month) {
                    var parts = month.split('-');
                    var numericMonth = parseInt(parts[1], 10) - 1; // Month index is 0-based
                    return monthNames[numericMonth] + ' ' + parts[0]; // Concatenate month name and year
                });


                if (ctx) {
                    ctx.height = 115;
                    var myChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: "Total Ticket(s)",
                                    data: totals,
                                    borderColor: "transparent",
                                    borderWidth: "0",
                                    backgroundColor: "rgba(255,255,255,.3)"
                                }
                            ]
                        },
                        options: {
                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            scales: {
                                xAxes: [{
                                    display: false,
                                    categoryPercentage: 1,
                                    barPercentage: 0.33
                                }],
                                yAxes: [{
                                    display: false
                                }]
                            }
                        }
                    });
                }

            }

        @endif
        @if($rmaReport)
            var ctx2 = document.getElementById("totalRmaChart");

            totals = {!! json_encode($rmaReport->pluck('total')) !!};



            // if days
            if(isGroupedByDays){
                labels = {!! json_encode($rmaReport->pluck('date')) !!};
                //labels = labels.map(label => label.split('-')[2]) ;
                if (ctx2) {
                    ctx2.height = 130;
                    var myChart = new Chart(ctx2, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                type: 'line',
                                data: totals,
                                label: 'Total Ticket(s)',
                                backgroundColor: 'transparent',
                                borderColor: 'rgba(255,255,255,.55)',
                            },]
                        },
                        options: {

                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            responsive: true,
                            tooltips: {
                                mode: 'index',
                                titleFontSize: 12,
                                titleFontColor: '#000',
                                bodyFontColor: '#000',
                                backgroundColor: '#fff',
                                titleFontFamily: 'Montserrat',
                                bodyFontFamily: 'Montserrat',
                                cornerRadius: 3,
                                intersect: false,
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: 'transparent',
                                        zeroLineColor: 'transparent'
                                    },
                                    ticks: {
                                        fontSize: 2,
                                        fontColor: 'transparent'
                                    }
                                }],
                                yAxes: [{
                                    display: false,
                                    ticks: {
                                        display: false,
                                    }
                                }]
                            },
                            title: {
                                display: false,
                            },
                            elements: {
                                line: {
                                    tension: 0.00001,
                                    borderWidth: 1
                                },
                                point: {
                                    radius: 4,
                                    hitRadius: 10,
                                    hoverRadius: 4
                                }
                            }
                        }
                    });
                }

            }else{
                months = {!! json_encode($rmaReport->pluck('month')) !!};
                labels = months.map(function(month) {
                    var parts = month.split('-');
                    var numericMonth = parseInt(parts[1], 10) - 1; // Month index is 0-based
                    return monthNames[numericMonth] + ' ' + parts[0]; // Concatenate month name and year
                });


                if (ctx2) {
                    ctx2.height = 115;
                    var myChart = new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: "Total Ticket(s)",
                                    data: totals,
                                    borderColor: "transparent",
                                    borderWidth: "0",
                                    backgroundColor: "rgba(255,255,255,.3)"
                                }
                            ]
                        },
                        options: {
                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            scales: {
                                xAxes: [{
                                    display: false,
                                    categoryPercentage: 1,
                                    barPercentage: 0.33
                                }],
                                yAxes: [{
                                    display: false
                                }]
                            }
                        }
                    });
                }

            }
        @endif
        @if($supportReport)
            var ctx3 = document.getElementById("totalSupportChart");

            totals = {!! json_encode($supportReport->pluck('total')) !!};
            console.log(totals);
            // if days
            if(isGroupedByDays){
                labels = {!! json_encode($supportReport->pluck('date')) !!};
                //labels = labels.map(label => label.split('-')[2]) ;
                if (ctx3) {
                    ctx3.height = 130;
                    var myChart = new Chart(ctx3, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                type: 'line',
                                data: totals,
                                label: 'Total Ticket(s)',
                                backgroundColor: 'transparent',
                                borderColor: 'rgba(255,255,255,.55)',
                            },]
                        },
                        options: {

                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            responsive: true,
                            tooltips: {
                                mode: 'index',
                                titleFontSize: 12,
                                titleFontColor: '#000',
                                bodyFontColor: '#000',
                                backgroundColor: '#fff',
                                titleFontFamily: 'Montserrat',
                                bodyFontFamily: 'Montserrat',
                                cornerRadius: 3,
                                intersect: false,
                            },
                            scales: {
                                xAxes: [{
                                    gridLines: {
                                        color: 'transparent',
                                        zeroLineColor: 'transparent'
                                    },
                                    ticks: {
                                        fontSize: 2,
                                        fontColor: 'transparent'
                                    }
                                }],
                                yAxes: [{
                                    display: false,
                                    ticks: {
                                        display: false,
                                    }
                                }]
                            },
                            title: {
                                display: false,
                            },
                            elements: {
                                line: {
                                    tension: 0.00001,
                                    borderWidth: 1
                                },
                                point: {
                                    radius: 4,
                                    hitRadius: 10,
                                    hoverRadius: 4
                                }
                            }
                        }
                    });
                }

            }else{
                months = {!! json_encode($supportReport->pluck('month')) !!};
                labels = months.map(function(month) {
                    var parts = month.split('-');
                    var numericMonth = parseInt(parts[1], 10) - 1; // Month index is 0-based
                    return monthNames[numericMonth] + ' ' + parts[0]; // Concatenate month name and year
                });
                if (ctx3) {
                    ctx3.height = 115;
                    var myChart = new Chart(ctx3, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: "Total Ticket(s)",
                                    data: totals,
                                    borderColor: "transparent",
                                    borderWidth: "0",
                                    backgroundColor: "rgba(255,255,255,.3)"
                                }
                            ]
                        },
                        options: {
                            maintainAspectRatio: false,
                            legend: {
                                display: false
                            },
                            scales: {
                                xAxes: [{
                                    display: false,
                                    categoryPercentage: 1,
                                    barPercentage: 0.33
                                }],
                                yAxes: [{
                                    display: false
                                }]
                            }
                        }
                    });
                }

            }
        @endif
    </script>
    <script type="text/javascript">
        $(function() {


            // build trival night events for example data
            var events ={!! json_encode($calendarData) !!};
            // setup a few events
            if($('#calendar').length) {
                $('#calendar').fullCalendar({
                    header: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'month,agendaWeek,agendaDay,listWeek'
                    },
                    events: events
                });
            }
        });
    </script>
@endsection
