
<!-- contact-page -->
<section class="contact-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <div class="contact-page-left-container">
                    <div class="comments-form my-account-form">
                        <h4 class="contact-page-title">@lang('Sent A Message')</h4>
                        <form action="{{ route('contact.send.message') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="name" class="cmn-input" placeholder="@lang('Enter Your Name')" value="{{ old('name') }}" />
                                    @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" name="email" class="cmn-input" placeholder="@lang('Enter Your Email')" value="{{ old('email') }}" />
                                    @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" name="subject" class="cmn-input" placeholder="@lang('Enter Your subject')" value="{{ old('subject') }}" />
                                    @error('subject')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <textarea name="message" class="cmn-input" placeholder="@lang('Write your message here...')"></textarea>
                                    @error('message')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <button class="btn-1" type="submit"> @lang('Send A Message') <span></span></button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 offset-lg-1 col-md-4">
                <div class="contact-page-right-container">
                    <h4 class="contact-page-title">@lang('Find Us Here')</h4>
                    @foreach(collect($contact['multiple'])->toArray() as $item)
                        <div class="contact-page-right-time mb-2">
                            <h6>@lang($item['title']) </h6>
                            <p>@lang($item['details_one'])</p>
                            <p>@lang($item['details_two'])</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- contact-page -->

<!-- contact-map -->
<div class="contact-map">
    <iframe src="{{ $contact['single']['map_location'] }}" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<!-- contact-map -->


