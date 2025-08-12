@inject('timeToGo', 'App\Http\Services\PublicFunctions')
@section('title', 'View Notification')
@extends('theme.default')

@section('content')
    <div class="card" >
        <div class="card-header" >
            {!! $notification->title !!}
{{--            <a onclick="history.back()" href="javascript:void(0);" class="btn btn-outline-secondary btn-sm float-right">--}}
{{--                <i class="fa fa-arrow-circle-left pr-2"></i> Back--}}
{{--            </a>--}}
            <small class="float-right pr-2 pt-1 text-right"><strong>{!! $timeToGo::getTimeAgo($notification->created_at) !!}</strong><br> {!! date('D, d M Y h:i A', strtotime($notification->created_at)) !!}</small>
        </div>
        <div class="card-body card-block" >
            {!! $notification->content !!}
        </div>
        <div class="card-footer" >
            <a href="{{route('notifications')}}" class="btn btn-outline-secondary btn-sm float-right">
                <i class="fa fa-arrow-circle-left pr-2"></i> Goto Notifications
            </a>

        </div>
    </div>
@endsection
