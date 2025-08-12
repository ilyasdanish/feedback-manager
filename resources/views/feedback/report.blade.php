
@section('title', 'View Feedback Report')
@extends('theme.default')

@section('content')
    @php
        function getTimeAgo($date){
        $timestamp = strtotime($date);

        $strTime = array("second", "minute", "hour", "day", "month", "year");
        $length = array("60","60","24","30","12","10");

        $currentTime = time();
        if($currentTime >= $timestamp) {
            $diff     = time()- $timestamp;
            for($i = 0; $diff >= $length[$i] && $i < count($length)-1; $i++) {
                $diff = $diff / $length[$i];
            }

            $diff = round($diff);
            $s = '';
            if($diff > 1){
                $s = 's';
            }
            return $diff . " " . $strTime[$i] . $s . " ago ";
        }
    }
    @endphp



    <div class="d-block ">
        <h1 class="mb-2 ">
            {!! strtoupper($type_controller) !!} Report
            @if(isset($isReturnToBoard) && $isReturnToBoard)
                <a href="{!! route("{$type_controller}.view.board") !!}" class="btn  rounded-circle btn-small float-right" ><i class="fa fa-times-circle-o"></i> </a>
            @endif
            <a href="{!! route("{$type_controller}.view.report.print", $row[0]->id) !!}" class="btn  btn-small float-right" ><i class="fa fa-file-pdf"></i> Generate PDF</a>

        </h1>
    </div>


    <div class="card card-section">
        <div class="card-header d-flex justify-content-between" >
            <strong>{!! strtoupper($type_controller) !!} RESULT</strong>
            <span class="fa fa-chevron-down"></span>
        </div>
        <div class="card-body card-block">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group" >
                        <h2>{!! $row[0]->name !!}
                            <span class="p-1 px-2 h6 text-white rounded-pill pull-right" style="background-color: {!! $row[0]->status->color  !!}">{!! $row[0]->status->name !!}</span>
                            @if($priorities)
                                <span class="p-1 px-2 h6 text-white rounded-pill pull-right mr-3" style="background-color: {!! $priorities[$row[0]->priority] !!}">{!! $row[0]->priority !!}</span>
                            @endif
                        </h2>
                        <p class="text-muted mt-2">{!! date('d M Y', strtotime($row[0]->created_at)) !!} / {!! $row[0]->user->name !!}</p>
                    </div>
                </div>
            </div>
            @if(isset($row[0]->images))
                <div class="upload_gallery2 d-flex flex-wrap justify-content-center gap-3 mb-0">
                    @foreach(json_decode($row[0]->images) as $image)
                        <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $row[0]->image }}" width="80" style="cursor: pointer" onclick="window.open('{{ asset('images/' . $image) }}', '_blank');"/>
                    @endforeach
                </div>
            @endif


        </div>
    </div>
    @if(isset($row[0]->form_data) && count(json_decode($row[0]->form_data)))
        <div class="card card-section" >
            <div class="card-header d-flex justify-content-between" >
                <strong>Template Data</strong>
            </div>
            <div class="card-body card-block" >
                @foreach(json_decode($row[0]->form_data) as $question)
                    @if($question->type == 'header')
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card bg-transparent border-0">
                                        <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($question->type == 'paragraph')
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card bg-transparent border-0">
                                        <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($question->type == 'text' ||
                                $question->type == 'file' ||
                                $question->type == 'date' ||
                                $question->type == 'textarea' ||
                                $question->type == 'select' ||
                                $question->type == 'radio-group' ||
                                $question->type == 'checkbox-group'
                    )
                        @php
                            $answerValue = $question->value??"";
                        @endphp
                        @if($row[0]->feedback_form_data->isNotEmpty())
                            @foreach($row[0]->feedback_form_data as $answer)
                                @if(isset($question->name) && $question->name == $answer->label_name)
                                    @php
                                        $answerValue = is_array(json_decode($answer->value)) ? json_decode($answer->value) :  $answer->value;
                                        break;
                                    @endphp
                                @endif
                            @endforeach
                        @endif
                        @if(!empty($answerValue))
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card bg-light rounded">
                                        <div class="card-body">
                                            <label for="{!! $question->name !!}" class="card-title font-weight-bold">{!! $question->label !!}</label>
                                            <div class="form-group">
                                                @if($question->type == 'file')
                                                    @foreach($answerValue as $fileValue)
                                                        <a href="{{ asset('images/' . $fileValue) }}" target="_blank">
                                                            <img src="{{ asset('images/' . $fileValue) }}" class="upload_img m-2" alt="{{ $fileValue }}" width="80"/>
                                                        </a>
                                                    @endforeach
                                                @elseif(!empty($question->values))
                                                    @php
                                                    $joinValues = []
                                                    @endphp
                                                    @foreach($question->values as $option)
                                                        @if(($option->selected && empty($answerValue)) || (!empty($answerValue) && (is_array($answerValue) && in_array( $option->value, $answerValue) || (!is_array($answerValue) && $answerValue == $option->value))))
                                                        @php
                                                            $joinValues[] = $option->label
                                                        @endphp
                                                        @endif
                                                    @endforeach
                                                    {!! implode(', ', $joinValues) !!}
                                                @elseif(is_array($answerValue))
                                                    {!! implode(', ', $answerValue) !!}
                                                @else
                                                    {!! $answerValue !!}
                                                @endif
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
    @endif
    <style>
        body {
            font-size: 15px;
            line-height: 1.625;
        }
        .card-header{
            cursor: pointer;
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
        .form-check-input.is-invalid~k bvcx.form-check-label, .was-validated .form-check-input:invalid~.form-check-label{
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


@endsection
