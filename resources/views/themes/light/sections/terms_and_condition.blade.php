
<section class="faq-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="faq-page-container">
                    <div class="accordion faq_accordion" id="accordionExample">
                        @foreach(collect($terms_and_condition['multiple'])->toArray() as  $key => $item)
                            <div class="accordion-item">
                                <h1 class="accordion-header" id="heading{{$key}}">
                                    <button class="accordion-button p-0" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{$key}}" aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{$key}}">
                                        {!! $item['heading'] !!}
                                    </button>
                                </h1>
                                <div id="collapse{{$key}}" class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                     aria-labelledby="heading{{$key}}" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>{!! $item['description'] !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
