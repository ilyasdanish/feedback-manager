<!-- resources/views/quality/alerts/partials/comments.blade.php -->
@inject('timeToGo', 'App\Http\Services\PublicFunctions')
@foreach ($comments as $comment)
    <div class="comment">
        <div class="media {!! $comment->replies->count() > 0 ? "pl-5" :"" !!}">
            <div class="media-body">
                <h5 class="mt-0 mb-3">
                    {!! $comment->user->name !!}
                    <small class="float-right timeago" data-timeago="{!! $comment->created_at !!}">{!! $timeToGo::getTimeAgo($comment->created_at) !!}</small>
                    @if($current_user->id != $comment->user->id)
                        <span class="reply fas fa-reply" data-toggle="tooltip" data-placement="top" title="Reply" parent_id="{!! $comment->id !!}"></span>
                    @endif
                </h5>

                <p>{!! $comment->body !!}</p>

                <!-- Display media files if exist -->
                @if ($comment->media->isNotEmpty())
                    <div class="comment-attachments mt-3">
                        @foreach ($comment->media as $media)
                            @php
                                $filePath = asset('images/' . $media->file_path);
                                $fileExtension = pathinfo($media->file_path, PATHINFO_EXTENSION);
                                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
                            @endphp

                            @if(in_array(strtolower($fileExtension), $imageExtensions))
                                <!-- Display image -->
                                <a href="{{ $filePath }}" target="_blank">
                                    <img src="{{ $filePath }}" width="50" height="50" alt="Media">
                                </a>
                            @else
                                <!-- Display file name for non-image files -->
                                <a href="{{ $filePath }}" target="_blank">
                                    <span>{{ basename($media->file_path) }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif


                <!-- Render child comments if exist -->
                @if ($comment->replies->count() > 0)
                    @include('quality.alerts.partials.comments.replies', ['comments' => $comment->replies, 'current_user' => $current_user])
                @endif
            </div>
        </div>
    </div>
@endforeach
