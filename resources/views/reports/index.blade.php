
@section('title', 'Issue Types')
@extends('theme.default')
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
        function getRandomColor($index) {
            global $color;
            return $color[$index];
        }

        $urlPath = $_SERVER['QUERY_STRING'];
@endphp
@section('content')
    <!-- Form for Date Range Filters -->
    <form method="GET" action="{{ route('reports') }}">
        @csrf
        <div class="form-group row container">
            <label for="date_range" class="col-md-2 col-form-label text-md-right">Filter by:</label>
            <div class="col-md-4">
                <select id="date_range" class="form-control" name="date_range">
                    <option value="">Select frequency</option>
                    <option value="monthly" @if($dateRange == 'monthly') selected @endif>Monthly</option>
                    <option value="weekly" @if($dateRange == 'weekly') selected @endif>Weekly</option>
                    <option value="quarterly" @if($dateRange == 'quarterly') selected @endif>Quarterly</option>
                    <option value="yearly" @if($dateRange == 'yearly') selected @endif>Yearly</option>
                    <option value="range" @if($dateRange == 'range') selected @endif>Range</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
            <div class="col-md-4">

                <a href="{{route('reports.generate.pdf', $urlPath)}}" class="btn btn-outline-secondary float-right btn-export">Download PDF</a>
            </div>
        </div>
        <div class="form-group row range {!! $dateRange != 'range' ? "d-none" : "" !!}">
            <label for="start_date" class="col-md-2 col-form-label text-md-right">Start Date:</label>
            <div class="col-md-4">
                <input id="start_date" type="date" class="form-control" name="start_date" value="{{ $startDate }}">
            </div>

            <label for="end_date range {!! $dateRange == 'range' ? "d-block" : "d-none" !!}" class="col-md-2 col-form-label text-md-right">End Date:</label>
            <div class="col-md-4">
                <input id="end_date" type="date" class="form-control" name="end_date" value="{{ $endDate }}">
            </div>
        </div>


    </form>
    <div id="exportToPdf">
        <div class="container-fluid mt-5" >
            <div class="row">
                <div class="col-12"><h2>Feedback<small class="text-muted"> Reports</small></h2></div>
            </div>
            <div class="row mt-3 charts with-50-percentage">
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="feedbackByCategoryChart"></canvas>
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
                </div>
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="feedbackByStatusChart"></canvas>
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
                </div>
        </div>
    </div>
        <div class="container-fluid mt-5" >
            <div class="row">
                <div class="col-12"><h2>RMA<small class="text-muted"> Reports</small></h2></div>
            </div>
            <div class="row mt-3 charts with-50-percentage">
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="rmaByCategoryChart"></canvas>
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
                </div>
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="rmaByStatusChart"></canvas>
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
                </div>
            </div>
        </div>
        <div class="container-fluid mt-5" >
            <div class="row">
                <div class="col-12"><h2>Support<small class="text-muted"> Reports</small></h2></div>
            </div>
            <div class="row mt-3 charts with-50-percentage">
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Category</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="supportByCategoryChart"></canvas>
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
                </div>
                <div class="au-card m-b-30 col-md-6 col-xl-4">
                    <div class="">
                        <div class="au-card-inner">
                            <h3 class="title-2 m-b-40">Tickets by Status</h3>
                            <div class="row no-gutters">
                                <div class="col-12">
                                    <div class="chart-note-wrap">
                                        <canvas id="supportByStatusChart"></canvas>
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
                </div>
            </div>
        </div>
    <div id="editor"></div>
{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>--}}
    <script src="{{asset('theme/vendor/chartjs/Chart.bundle.min.js')}}"></script>
    <script>
        $(document).ready( function () {
           $(document).on('change', '#date_range', function (event){
               if($(this).val() == 'range'){
                   $('.row.range').removeClass('d-none');
               }else{
                   $('.row.range').addClass('d-none').find('input').val('');
               }
           });
        });

        var feedbackByCategory = {!! json_encode($feedbackByCategory) !!};
        var feedbackByStatus = {!! json_encode($feedbackByStatus) !!};

        var rmaByCategory = {!! json_encode($rmaByCategory) !!};
        var rmaByStatus = {!! json_encode($rmaByStatus) !!};

        var supportByCategory = {!! json_encode($supportByCategory) !!};
        var supportByStatus = {!! json_encode($supportByStatus) !!};

        // Function to prepare chart data
        function prepareChartData(data) {
            var labels = [];
            var counts = [];
            var bgs = [];
            data.forEach(function(item, index) {
                labels.push(item.name);
                counts.push(item.count);
                bgs.push(item.color ?? getRandomColor(index))
            });
            return {
                labels: labels,
                counts: counts,
                bgs: bgs
            };
        }

        // Draw charts
        var ctx1 = document.getElementById('feedbackByCategoryChart').getContext('2d');
        var ctx2 = document.getElementById('feedbackByStatusChart').getContext('2d');

        var data1 = prepareChartData(feedbackByCategory);
        var data2 = prepareChartData(feedbackByStatus);


        var ctx3 = document.getElementById('rmaByCategoryChart').getContext('2d');
        var ctx4= document.getElementById('rmaByStatusChart').getContext('2d');

        var data3 = prepareChartData(rmaByCategory);
        var data4 = prepareChartData(rmaByStatus);

        var ctx5 = document.getElementById('supportByCategoryChart').getContext('2d');
        var ctx6= document.getElementById('supportByStatusChart').getContext('2d');

        var data5 = prepareChartData(supportByCategory);
        var data6 = prepareChartData(supportByStatus);


        ctx1.height = 200;
        ctx2.height = 200;
        ctx3.height = 200;
        ctx4.height = 200;
        ctx5.height = 200;
        ctx6.height = 200;

        var chart1 = new Chart(ctx1, {
            type: 'pie',
            data: {
                labels: data1.labels,
                datasets: [{
                    label: 'Number of tickets per Category',
                    data: data1.counts,
                    backgroundColor: data1.bgs,
                    borderColor: data1.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    position: 'bottom',
                    display: false,

                },
                responsive: true
            }
        });

        var chart2 = new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: data2.labels,
                datasets: [{
                    label: 'Number of tickets per Status',
                    data: data2.counts,
                    backgroundColor: data2.bgs,
                    borderColor: data2.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    display: false,
                    position: 'bottom'

                },
                responsive: true
            }
        });


        var chart3 = new Chart(ctx3, {
            type: 'pie',
            data: {
                labels: data3.labels,
                datasets: [{
                    label: 'Number of tickets per Category',
                    data: data3.counts,
                    backgroundColor: data3.bgs,
                    borderColor: data3.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    position: 'bottom',
                    display: false,

                },
                responsive: true
            }
        });

        var chart4 = new Chart(ctx4, {
            type: 'pie',
            data: {
                labels: data4.labels,
                datasets: [{
                    label: 'Number of tickets per Category',
                    data: data4.counts,
                    backgroundColor: data4.bgs,
                    borderColor: data4.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    position: 'bottom',
                    display: false,

                },
                responsive: true
            }
        });

        var chart5 = new Chart(ctx5, {
            type: 'pie',
            data: {
                labels: data5.labels,
                datasets: [{
                    label: 'Number of tickets per Category',
                    data: data5.counts,
                    backgroundColor: data5.bgs,
                    borderColor: data5.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    position: 'bottom',
                    display: false,

                },
                responsive: true
            }
        });

        var chart6 = new Chart(ctx6, {
            type: 'pie',
            data: {
                labels: data6.labels,
                datasets: [{
                    label: 'Number of tickets per Category',
                    data: data6.counts,
                    backgroundColor: data6.bgs,
                    borderColor: data6.bgs,
                    borderWidth: 0
                }]
            },
            options: {
                legend: {
                    position: 'bottom',
                    display: false,

                },
                responsive: true
            }
        });

        function getRandomColor(index) {

            var color = <?php echo json_encode($color)?>;
            return color[index];


        }
    </script>

@endsection
