@extends($theme.'layouts.user')
@section('title',trans('View Ticket'))
@section('content')



    <div class="content container-fluid" id="create_ticket">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.dashboard') }}">@lang("Dashboard")</a></li>
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('user.ticket.list') }}">@lang("Support Tickets")</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@lang("Support Ticket View")</li>
                        </ol>
                    </nav>
                    <h1 class="page-header-title">@lang("Support Ticket View")</h1>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 m-auto">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                @if($ticket->status == 0)
                                    <span class="badge bg-soft-warning text-warning">
                                                    <span class="legend-indicator bg-warning"></span>@lang("Open")
                                                </span>
                                @elseif($ticket->status == 1)
                                    <span class="badge bg-soft-success text-success">
                                                     <span class="legend-indicator bg-success"></span>@lang("Answered")
                                                </span>
                                @elseif($ticket->status == 2)
                                    <span class="badge bg-soft-info text-info">
                                                    <span class="legend-indicator bg-info"></span>@lang("Customer Reply")
                                                </span>
                                @elseif($ticket->status == 3)
                                    <span class="badge bg-soft-danger text-danger">
                                                    <span class="legend-indicator bg-danger"></span>@lang("Closed")
                                                </span>
                                @endif
                                <span>[{{trans('Ticket#'). __($ticket->ticket) }}] {{ __($ticket->subject) }}</span>
                            </div>
                            <div>
                                <button class="btn btn-white set" type="button"
                                        data-route=""
                                        data-bs-toggle="modal"
                                        data-bs-target="#CloseTicketModal">
                                    @lang("Close")
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="message-wrapper">
                            <div class="row g-lg-0">
                                <div class="col-lg-12">
                                    <div class="inbox-wrapper">
                                        <form class="form-row mt-4" action="{{ route('user.ticket.reply', $ticket->id)}}"
                                              method="post"
                                              enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <!-- chats -->
                                            @if(count($ticket->messages) > 0)
                                                <div class="chats">
                                                    @foreach($ticket->messages as $item)
                                                        @if($item->admin_id == null)
                                                            <div class="chat-box this-side">
                                                                <div class="chat-box this-side">
                                                                    <div class="text-wrapper">
                                                                        <div class="text">
                                                                            <p>
                                                                                {{$item->message}}
                                                                            </p>
                                                                        </div>
                                                                        @if(0 < count($item->attachments))
                                                                            <div class="attachment-wrapper">
                                                                                @foreach($item->attachments as $k=> $file)
                                                                                    <a
                                                                                        class="attachment"
                                                                                        href="{{route('user.ticket.download',encrypt($file->id))}}"
                                                                                        data-fancybox="gallery">
                                                                                        <i class="fa fa-file"></i> @lang('File') {{++$k}}
                                                                                    </a>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                        <small class="time"> {{dateTime($item->created_at, 'd M, y h:i A')}}</small>
                                                                    </div>
                                                                    <div class="img">
                                                                        <img class="img-fluid" src="{{ getFile($user->image_driver, $user->image) }}" alt="" />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="chat-box opposite-side">
                                                                <div class="img">
                                                                    <img class="img-fluid" src="{{ getFile($item->image_driver, $item->image) }}" alt="" />
                                                                </div>
                                                                <div class="text-wrapper">
                                                                    <div class="text">
                                                                        <p>
                                                                            {{$item->message}}
                                                                        </p>
                                                                    </div>
                                                                    <div class="attachment-wrapper">
                                                                        @foreach($item->attachments as $k=> $file)
                                                                            <a
                                                                                class="attachment"
                                                                                href="{{route('user.ticket.download',encrypt($image->id))}}"
                                                                                data-fancybox="gallery">
                                                                                <i class="fa fa-file"></i> @lang('File') {{++$k}}
                                                                            </a>
                                                                        @endforeach
                                                                    </div>
                                                                    <small class="time">{{dateTime($item->created_at, 'd M, y h:i A')}}</small>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif

                                            <div class="typing-area">
                                                <div class="img-preview">
                                                    <button type="button" class="delete" onclick="deleteImage()">
                                                        <i class="fal fa-times"></i>
                                                    </button>
                                                    <img id="attachment" src="" alt="" class="img-fluid"/>
                                                    <div class="img-info">
                                                        <span class="name">Filename.png</span>
                                                        <br/>
                                                        <span class="size">0 KB</span>
                                                    </div>
                                                </div>
                                                <div class="input-group">
                                                    <div>
                                                        <button class="upload-img send-file-btn">
                                                            <i class="fal fa-paperclip"></i>
                                                            <input class="form-control" name="attachments[]" accept="image/*" type="file" onchange="previewImage('attachment')"/>
                                                        </button>
                                                    </div>
                                                    <input type="text" class="form-control" name="message"/>
                                                    <button class="submit-btn" name="replayTicket" value="1">
                                                        <i class="fal fa-paper-plane"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Close Modal -->
    <div class="modal fade" id="CloseTicketModal" tabindex="-1" role="dialog" aria-labelledby="CloseTicketModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accountAddCardModalLabel"><i
                            class="fal fa-check-square"></i> @lang("Confirmation")</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <span>@lang("Do you want to closed this ticket?")</span>
                </div>
                <form action="{{ route('user.ticket.closed', $ticket->id) }}" method="post" class="setRoute">
                    @csrf
                    @method('post')
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white" data-bs-dismiss="modal">@lang("Close")</button>
                        <button type="submit" class="btn btn-primary">@lang("Confirm")</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        //upload image preview
        function previewImage(imgId) {
            const input = document.querySelector('input[type="file"]');
            const img = document.getElementById(imgId);
            const nameSpan = document.querySelector('.img-info .name');
            const sizeSpan = document.querySelector('.img-info .size');

            const file = input.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    img.src = e.target.result;
                    nameSpan.textContent = file.name;
                    sizeSpan.textContent = (file.size / 1024).toFixed(2) + ' KB';
                };

                reader.readAsDataURL(file);
            }
        }

        function deleteImage() {
            const img = document.getElementById('attachment');
            const nameSpan = document.querySelector('.img-info .name');
            const sizeSpan = document.querySelector('.img-info .size');

            img.src = '';
            nameSpan.textContent = 'Filename.png';
            sizeSpan.textContent = '0 KB';

            // Clear the file input
            document.querySelector('input[type="file"]').value = '';
        }
    </script>
@endpush

