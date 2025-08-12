<!-- resources/views/quality/alerts/partials/comments.blade.php -->
@inject('timeToGo', 'App\Http\Services\PublicFunctions')
@foreach ($comments as $comment)
    <div class="comment">
        <div class="media  mt-3 {!! $comment->parent_id > 0 ? "pl-5" :"" !!}">
            <div class="media-body">
                <h5 class="mt-0 mb-2">
                    {!! $comment->user->name !!}
                    @if($current_user->id != $comment->user->id)
                        <button type="button" class="float-right replyTo fas fa-reply ml-2" data-toggle="tooltip" data-placement="top" title="Reply" user_name="{!! $comment->user->name !!}" parent_id="{!! $comment->id !!}"></button>
                    @endif
                    <small class="float-right timeago" data-timeago="{!! date('Y-m-d H:i:s', strtotime($comment->created_at)) !!}">{!! $timeToGo::getTimeAgo($comment->created_at) !!}</small>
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
                    @include('feedback.partials.comments', ['comments' => $comment->replies, 'current_user' => $current_user])
                @endif
            </div>
        </div>
    </div>
@endforeach
