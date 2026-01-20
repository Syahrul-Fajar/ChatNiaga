
    <section class="trending-categories">
        <div class="container">
            <div class="common-title">
                <h3>{{ $trending_categories_three['single']['title'] }}</h3>
            </div>
            <div class="categories-carousol">
                <div class="six-item-carousel swiper-container">
                    <div class="swiper-wrapper">
                        @foreach($homeStyleWiseCategories as $item)
                            <div class="swiper-slide">
                                <div class="trending-categories-content  wow fadeInUp" data-wow-delay="100ms" data-wow-duration="1500ms">
                                    <div class="trending-categories-content-inner">
                                        <div class="trending-categories-image">
                                            <a href="javascript:void(0)" class="category-select" data-id="{{ $item->id }}">
                                                <img src="{{ getFile($item->category_image_driver, $item->category_image) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="categories-info">
                                            <h5>{{ $item->name }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedCategories = [];

            document.querySelectorAll('.category-select').forEach(function(categoryItem) {
                categoryItem.addEventListener('click', function() {
                    let categoryId = this.getAttribute('data-id');
                    selectedCategories = [];

                    if (selectedCategories.includes(categoryId)) {
                        selectedCategories = selectedCategories.filter(id => id !== categoryId);
                    } else {
                        selectedCategories.push(categoryId);
                    }
                    submitFilterForm(selectedCategories);
                });
            });
        });

        function submitFilterForm(categoryIds) {
            let queryString = '';

            if (categoryIds.length > 0) {
                queryString += 'category=' + categoryIds.join(',') + '&';
            }

            if (queryString.endsWith('&')) {
                queryString = queryString.slice(0, -1);
            }

            let url = "{{ route('products') }}";
            if (queryString !== '') {
                url += '?' + queryString;
            }
            window.location.href = url;
        }
    </script>
