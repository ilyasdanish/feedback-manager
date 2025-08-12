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
@php
    $color = [
        'red',    // color for data at index 0
        'blue',   // color for data at index 1
        'green',  // color for data at index 2
        'black',  // color for data at index 3
        'purple', // color for data at index 4
        'yellow', // color for data at index 5
        'coral',  // color for data at index 6
        'orange', // color for data at index 7
        'pink',   // color for data at index 8
        'aqua',   // color for data at index 9
        'gray',   // color for data at index 10
        'brown'   // color for data at index 11
    ];
    for ($i = 12; $i < 500; $i++) {
        $letters = '0123456789ABCDEF';
        $newcolor = '#';
        for ($j = 0; $j < 6; $j++) {
            $newcolor .= $letters[rand(0, 15)];
        }
        $color[$i] =  $newcolor;
    }

    $imgUrlPrams ='&backgroundColor=white&width=200&height=200&devicePixelRatio=1.0&format=png&version=2.9.3';

@endphp
    <div id="exportToPdf">
        <table class="container-fluid mt-5 page1" cellspacing="10">
            <tr class="pdfrow">
                <td class="col-12" colspan="3"><h2>Feedback<small class="text-muted"> Reports</small></h2></td>
            </tr>
            <tr class="pdfrow mt-3 charts">
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($feedbackByCategory)
                                            @php
                                                $feedbackByCategoryNames = array();
                                                $feedbackByCategoryCounts = array();
                                                $feedbackByCategoryColors = array();
                                            @endphp
                                            @foreach($feedbackByCategory as $key => $item)
                                                @php
                                                    $feedbackByCategoryNames[] = $item->name;
                                                    $feedbackByCategoryCounts[] = $item->count;
                                                    $feedbackByCategoryColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                            $data = [
                                                'type' => 'pie',
                                                'data' => [
                                                    'labels' => $feedbackByCategoryNames,
                                                    'datasets' => [[
                                                        'data' => $feedbackByCategoryCounts,
                                                        'backgroundColor' => $feedbackByCategoryColors,
                                                        'borderWidth' => 0
                                                    ]]
                                                ],
                                                "options" => ["legend" => ["display" => false]]
                                            ];
                                            $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                            $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif

                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($feedbackByCategory)
                                            @foreach($feedbackByCategory as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </td>
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($feedbackByStatus)
                                            @php
                                                $feedbackByStatusNames = array();
                                                $feedbackByStatusCounts = array();
                                                $feedbackByStatusColors = array();
                                            @endphp
                                            @foreach($feedbackByStatus as $key => $item)
                                                @php
                                                    $feedbackByStatusNames[] = $item->name;
                                                    $feedbackByStatusCounts[] = $item->count;
                                                    $feedbackByStatusColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                                $data = [
                                                    'type' => 'pie',
                                                    'data' => [
                                                        'labels' => $feedbackByStatusNames,
                                                        'datasets' => [[
                                                            'data' => $feedbackByStatusCounts,
                                                            'backgroundColor' => $feedbackByStatusColors,
                                                            'borderWidth' => 0
                                                        ]]
                                                    ],
                                                    "options" => ["legend" => ["display" => false]]
                                                ];
                                                $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                                $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($feedbackByStatus)
                                            @foreach($feedbackByStatus as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </td>

            </tr>
        </table>
        <table class="container-fluid mt-5 page2" cellspacing="10">
            <tr class="pdfrow">
                <td class="col-12" colspan="3"><h2>RMA<small class="text-muted"> Reports</small></h2></td>
            </tr>
            <tr class="pdfrow mt-3 charts">
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($rmaByCategory)
                                            @php
                                                $rmaByCategoryNames = array();
                                                $rmaByCategoryCounts = array();
                                                $rmaByCategoryColors = array();
                                            @endphp
                                            @foreach($rmaByCategory as $key => $item)
                                                @php
                                                    $rmaByCategoryNames[] = $item->name;
                                                    $rmaByCategoryCounts[] = $item->count;
                                                    $rmaByCategoryColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                                $data = [
                                                    'type' => 'pie',
                                                    'data' => [
                                                        'labels' => $rmaByCategoryNames,
                                                        'datasets' => [[
                                                            'data' => $rmaByCategoryCounts,
                                                            'backgroundColor' => $rmaByCategoryColors,
                                                            'borderWidth' => 0
                                                        ]]
                                                    ],
                                                    "options" => ["legend" => ["display" => false]]
                                                ];
                                                $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                                $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif

                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($rmaByCategory)
                                            @foreach($rmaByCategory as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </td>
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($rmaByStatus)
                                            @php
                                                $rmaByStatusNames = array();
                                                $rmaByStatusCounts = array();
                                                $rmaByStatusColors = array();
                                            @endphp
                                            @foreach($rmaByStatus as $key => $item)
                                                @php
                                                    $rmaByStatusNames[] = $item->name;
                                                    $rmaByStatusCounts[] = $item->count;
                                                    $rmaByStatusColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                                $data = [
                                                    'type' => 'pie',
                                                    'data' => [
                                                        'labels' => $rmaByStatusNames,
                                                        'datasets' => [[
                                                            'data' => $rmaByStatusCounts,
                                                            'backgroundColor' => $rmaByStatusColors,
                                                            'borderWidth' => 0
                                                        ]]
                                                    ],
                                                    "options" => ["legend" => ["display" => false]]
                                                ];
                                                $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                                $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($rmaByStatus)
                                            @foreach($rmaByStatus as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </td>

            </tr>
        </table>
        <table class="container-fluid mt-5 page3" cellspacing="10">
            <tr class="pdfrow">
                <td class="col-12" colspan="3"><h2>Support<small class="text-muted"> Reports</small></h2></td>
            </tr>
            <tr class="pdfrow mt-3 charts">
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($supportByCategory)
                                            @php
                                                $supportByCategoryNames = array();
                                                $supportByCategoryCounts = array();
                                                $supportByCategoryColors = array();
                                            @endphp
                                            @foreach($supportByCategory as $key => $item)
                                                @php
                                                    $supportByCategoryNames[] = $item->name;
                                                    $supportByCategoryCounts[] = $item->count;
                                                    $supportByCategoryColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                                $data = [
                                                    'type' => 'pie',
                                                    'data' => [
                                                        'labels' => $supportByCategoryNames,
                                                        'datasets' => [[
                                                            'data' => $supportByCategoryCounts,
                                                            'backgroundColor' => $supportByCategoryColors,
                                                            'borderWidth' => 0
                                                        ]]
                                                    ],
                                                    "options" => ["legend" => ["display" => false]]
                                                ];
                                                $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                                $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif

                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($supportByCategory)
                                            @foreach($supportByCategory as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </td>
                <td class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="pdfrow no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($supportByStatus)
                                            @php
                                                $supportByStatusNames = array();
                                                $supportByStatusCounts = array();
                                                $supportByStatusColors = array();
                                            @endphp
                                            @foreach($supportByStatus as $key => $item)
                                                @php
                                                    $supportByStatusNames[] = $item->name;
                                                    $supportByStatusCounts[] = $item->count;
                                                    $supportByStatusColors[] = $color[$key];
                                                @endphp
                                            @endforeach
                                            @php
                                                $data = [
                                                    'type' => 'pie',
                                                    'data' => [
                                                        'labels' => $supportByStatusNames,
                                                        'datasets' => [[
                                                            'data' => $supportByStatusCounts,
                                                            'backgroundColor' => $supportByStatusColors,
                                                            'borderWidth' => 0
                                                        ]]
                                                    ],
                                                    "options" => ["legend" => ["display" => false]]
                                                ];
                                                $imgUrl = 'https://quickchart.io/chart?chart=' . json_encode($data);
                                                $imgUrl .=$imgUrlPrams;
                                            @endphp
                                            <img src='{!! urldecode($imgUrl) !!}' />
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        @if($supportByStatus)
                                            @foreach($supportByStatus as $key => $item)
                                                <div class="chart-note mr-0 d-block">
                                                    <span class="dot dot--{!! $color[$key] !!}" style="background-color: {!! $color[$key] !!};"></span>
                                                    <span>{!! $item->name !!}</span>
                                                    <span class="float-right">{!! $item->count !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </td>

            </tr>
        </table>
    </div>

</body>
</html>
