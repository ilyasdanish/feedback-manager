<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>

    <link rel="stylesheet" href="{{ asset('css/pdf.css') }}" type="text/css">
</head>
<body>
<div id="exportToPdf">
    <table class="card card-section container-fluid">
        <tr class="card-header">
            <th colspan="2"><strong>{!! strtoupper($type_controller) !!} RESULT REPORT</strong></th>
        </tr>
        <tr class="card-body card-block">
            <td colspan="2">
                <h2>{!! $row[0]->name !!}
                    @if($priorities)
                        <span style=" float:right; font-size:14px; color: {!! $priorities[$row[0]->priority]!!};">Priority: <span style="font-weight: normal">{!! $row[0]->priority !!}</span></span>
                    @endif
                </h2>
                <p class="text-muted mt-2">{!! date('d M Y', strtotime($row[0]->created_at)) !!} / {!! $row[0]->user->name !!}</p>
            </td>
        </tr>
        @if(isset($row[0]->images))
        <tr>
            <td colspan="2" style="text-align: center !important;">
                @foreach(json_decode($row[0]->images) as $image)
                    <a href="{{ asset('images/' . $image) }}" target="_blank" style="text-decoration: none">
                        <img src="{{ asset('images/' . $image) }}" class="upload_img m-2" alt="{{ $image }}" width="80"/>
                    </a>
                @endforeach
            </td>
        </tr>
        @endif
        <tr>
            <td colspan="2" >
                <p style="text-align: right; color:{!! $row[0]->status->color !!};">
                    {!! $row[0]->status->name !!}
                </p>
                <hr>
            </td>
        </tr>
    </table>
    @if(isset($row[0]->form_data) && count(json_decode($row[0]->form_data)))
        <table class="card card-section container-fluid" >
            <tr class="card-header" >
                <th colspan="2">Template Data</th>
            </tr>
            @foreach(json_decode($row[0]->form_data) as $question)
                @if($question->type == 'header')
                    <tr class="row">
                        <td class="col-sm-12" colspan="2">
                            <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                        </td>
                    </tr>
                @endif
                @if($question->type == 'paragraph')
                    <tr class="row">
                        <td class="col-sm-12" colspan="2">
                           <{!! $question->subtype !!}> {!! $question->label !!} </{!! $question->subtype !!}>
                        </td>
                    </tr>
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
                        @if($question->label === 'Comments')
                                <tr class="row">
                                    <td colspan="2"><strong>{!! $question->label !!}</strong><br>
                                        {!! $answerValue !!}
                                    </td>
                                </tr>
                        @else
                            <tr class="row">
                                <th>{!! $question->label !!}</th>
                                <td>
                                    @if($question->type == 'file')
                                        @foreach($answerValue as $fileValue)
                                            <a href="{{ asset('images/' . $fileValue) }}" target="_blank" style="text-decoration: none">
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
                                </td>
                            </tr>
                        @endif
                    @endif
                @endif
            @endforeach
        </table>
    @endif
</div>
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

</body>
</html>

