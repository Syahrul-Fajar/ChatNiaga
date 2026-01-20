<?php
return [

    'hero_one' => [
        'multiple' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details'=> 'textarea',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|string|max:100',
                'details.*' => 'required|string',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png'
            ]
        ],
        'size'=>[
            'image' => '632x746',
        ],
        'preview' => [
            'Home style one Hero Section'=>'assets/global/images/sections/hero/hero.png',
        ],
    ],


    'hero_two' => [
        'multiple' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details'=> 'textarea',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
                'image_one'=>'file',
                'image_two'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|string|max:100',
                'details.*' => 'required|string',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
                'image_one.*' => 'required|image|mimes:jpg,jpeg,png',
                'image_two.*' => 'required|image|mimes:jpg,jpeg,png',
            ]
        ],
        'size'=>[
            'image' => '632x746',
            'image_one' => '285x317',
            'image_two' => '307x332',
        ],
        'preview' => [
            'Home style two Hero Section'=>'assets/global/images/sections/hero/hero2.png',
        ],
    ],

    'hero_three' => [
        'single' => [
            'field_name' => [
                'block_one_heading' => 'text',
                'block_one_title' => 'text',
                'block_one_price_text' => 'text',
                'block_one_price' => 'text',
                'image_one'=>'file',
                'block_two_heading' => 'text',
                'block_two_title' => 'text',
                'block_two_price_text' => 'text',
                'block_two_price' => 'text',
                'image_two'=>'file',
            ],
            'validation' => [
                'block_one_heading.*' => 'required|max:80',
                'block_one_title.*' => 'required|max:80',
                'block_one_price_text.*' => 'required|max:80',
                'block_one_price.*' => 'required|max:50',
                'image_one.*' => 'required|image|mimes:jpg,jpeg,png',
                'block_two_heading.*' => 'required|max:80',
                'block_two_title.*' => 'required|max:80',
                'block_two_price_text.*' => 'required|max:80',
                'block_two_price.*' => 'required|max:50',
                'image_two.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
            'size'=>[
                'image_one' => '477x308',
                'image_two' => '477x308',
            ]
        ],
        'multiple' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details'=> 'textarea',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|string|max:100',
                'details.*' => 'required|string',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
            'size'=>[
                'image' => '406x454',
            ]
        ],
        'preview' => [
            'Home style three Hero Section'=>'assets/global/images/sections/hero/hero3.png',
        ],
    ],

    'latest_collection_two' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ],
        ],
        'preview' => [
            'Home style two latest collection'=>'assets/global/images/sections/home_two_latest_collection.png',
        ],
    ],

    'trending_product_two' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
                'title' => 'text',
                'sub_title' => 'text',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
                'title.*' => 'required|max:150',
                'sub_title.*' => 'required|max:100',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
        ],
        'size'=>[
            'image' => '730x860',
        ],
        'preview' => [
            'Home style two trending product'=>'assets/global/images/sections/home_two_trending_product.png',
        ],
    ],


    'collection_two' => [
        'multiple' => [
            'field_name' => [
                'title' => 'text',
                'title_two' => 'text',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
                'title_two.*' => 'required|max:150',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
        ],
        'size'=>[
            'image' => '332x373',
        ],
        'preview' => [
            'Home style two collection'=>'assets/global/images/sections/collection.png',
        ],
    ],


    'about' => [
        'multiple' => [
            'field_name' => [
                'title' => 'text',
                'Sub_title' => 'text',
                'description' => 'textarea',
                'image' => 'file'
            ],
            'validation' => [
                'title.*' => 'required|max:100',
                'Sub_title.*' => 'required|max:50',
                'description.*' => 'required|max:1000',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
            'size'=>[
                'image' => '730x564'
            ]
        ],
        'preview' => [
            'about'=>'assets/global/images/sections/about/about1.png',
        ],
    ],

    'testimonial' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ],
        ],
        'multiple' => [
            'field_name' => [
                'name' => 'text',
                'description' => 'textarea',
                'ratings' => 'text',
                'image' => 'file',
            ],
            'validation' => [
                'name.*' => 'required|max:50',
                'description.*' => 'required|max:300',
                'ratings.*' => 'required|numeric|between:1,5',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ],
        ],
        'size'=>[
            'image' => '66x66',
        ],
        'preview' => [
            'testimonial'=>'assets/global/images/sections/testimonial/testimonial1.png',
        ],
    ],


    'blog' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'blog'=>'assets/global/images/sections/blog/blog1.png',
        ],
    ],

    'blog_grid_view' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'blog grid view'=>'assets/global/images/sections/blog/blog_grid_view.png',
        ],
    ],

    'blog_list_view' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'blog list view'=>'assets/global/images/sections/blog/blog_list_view.png',
        ],
    ],

    'contact' => [
        'single' => [
            'field_name' => [
                'hotline' => 'text',
                'map_location' => 'text',
            ],
            'validation' => [
                'hotline.*' => 'required',
                'map_location.*' => 'required',
            ]
        ],
        'multiple' => [
            'field_name' => [
                'title' => 'text',
                'details_one' => 'text',
                'details_two' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
                'details_one.*' => 'required|max:2000',
            ],
        ],
        'preview' => [
            'contact'=>'assets/global/images/sections/contact/contact1.png',
        ],
    ],

    'discount_one' => [
        'single' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details' => 'text',
                'button' => 'text',
                'button_route' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|max:100',
                'details.*' => 'required',
                'button.*' => 'required',
                'button_route.*' => 'required',
                'image.*' => 'required|image|mimes:jpg,jpeg,png'
            ]
        ],
        'size'=>[
            'image' => '1490x500',
        ],
        'preview' => [
            'Home style one discount'=>'assets/global/images/sections/discount/home_one_discount.png',
        ],
    ],

    'partner' => [
        'multiple' => [
            'field_name' => [
                'image'=>'file',
            ],
            'validation' => [
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
            ]
        ],
        'size'=>[
            'image' => '171x48',
        ],
        'preview' => [
            'partner'=>'assets/global/images/sections/partner/partner.png',
        ],
    ],

    'big_sale_one' => [
        'single' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details' => 'text',
                'price' => 'text',
                'button_text' => 'text',
                'button_url' => 'text',
                'image'=>'file',
                'image_two'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|max:100',
                'details.*' => 'required|max:200',
                'price.*' => 'required|max:50',
                'button_text.*' => 'required|max:50',
                'button_url.*' => 'required|max:500',
                'image.*' => 'required|image|mimes:jpg,jpeg,png',
                'image_two.*' => 'required|image|mimes:jpg,jpeg,png'
            ]
        ],
        'size'=>[
            'image' => '628x477',
            'image_two' => '1490x477',
        ],
        'preview' => [
            'home style one big sale'=>'assets/global/images/sections/big_sale/big_sale.png',
        ],
    ],


    'discount_three' => [
        'single' => [
            'field_name' => [
                'name' => 'text',
                'title' => 'text',
                'details' => 'text',
                'price_text' => 'text',
                'price' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'name.*' => 'required|max:100',
                'title.*' => 'required|max:100',
                'details.*' => 'required|max:200',
                'price_text.*' => 'required|max:50',
                'price.*' => 'required|max:50',
                'image.*' => 'required|image|mimes:jpg,jpeg,png'
            ]
        ],
        'size'=>[
            'image' => '1490x600',
        ],
        'preview' => [
            'home style three discount'=>'assets/global/images/sections/discount/home_three_discount.png',
        ],
    ],


    'trending_categories_one' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style one trending categories'=>'assets/global/images/sections/trending_categories/home_one_trending_categories.png',
        ],
    ],

    'trending_categories_three' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style three trending categories'=>'assets/global/images/sections/trending_categories/home_three_trending_categories.png',
        ],
    ],


    'trending_products_one' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style one trending products'=>'assets/global/images/sections/trending_products/home_one_trending_products.png',
        ],
    ],

    'trending_products_three' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style three trending products'=>'assets/global/images/sections/trending_products/home_three_trending_products.png',
        ],
    ],

    'special_products_one' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style one special products'=>'assets/global/images/sections/home_one_special_products.png',
        ],
    ],

    'week_deal_three' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'home style three week deal products'=>'assets/global/images/sections/home_three_week_deal.png',
        ],
    ],


    'about_quality' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
            ]
        ],
        'multiple' => [
            'field_name' => [
                'title' => 'text',
                'sub_title' => 'text',
                'image'=>'file',
            ],
            'validation' => [
                'title.*' => 'required|max:50',
                'sub_title.*' => 'required|max:50',
                'image.*' => 'required|image|mimes:jpg,jpeg,png'
            ]
        ],
        'size'=>[
            'image' => '50x50',
        ],
        'preview' => [
            'about page quality'=>'assets/global/images/sections/about/about_quality.png',
        ],
    ],


    'login' => [
        'single' => [
            'field_name' => [
                'image' => 'file',
            ],
            'validation' => [
                'image.*' => 'required|mimes:jpg,jpeg,png'
            ],
            'size'=>[
                'image' => '603x591'
            ]
        ],
        'preview' => [
            'login page'=>'assets/global/images/sections/login/login1.png',
        ],
    ],


    'register' => [
        'single' => [
            'field_name' => [
                'image' => 'file',
            ],
            'validation' => [
                'image.*' => 'required|mimes:jpg,jpeg,png'
            ],
            'size'=>[
                'image' => '669x669'
            ]
        ],
        'preview' => [
            'register page'=>'assets/global/images/sections/register/register1.png',
        ],
    ],


    'footer' => [
        'single' => [
            'field_name' => [
                'about_company' => 'text',
                'address' => 'text',
                'email' => 'text',
                'phone' => 'text',
                'copyright_date' => 'text',
                'company_name' => 'text',
                'copyright_text' => 'text',
                'follow_title' => 'text',
                'facebook_link' => 'text',
                'twitter_link' => 'text',
                'linkedin_in_link' => 'text',
                'pinterest_link' => 'text',
                'messenger_link' => 'text',
            ],
            'validation' => [
                'about_company.*' => 'required|max:200',
                'address.*' => 'required|max:200',
                'email.*' => 'required|email',
                'phone.*' => 'required|numeric',
                'copyright_date.*' => 'required|max:100',
                'company_name.*' => 'required|max:100',
                'copyright_text.*' => 'required|max:200',
                'facebook_link.*' => 'required',
                'twitter_link.*' => 'required',
                'linkedin_in_link.*' => 'required',
                'pinterest_link.*' => 'required',
                'messenger_link.*' => 'required',
            ]
        ],
        'preview' => [
            'page footer'=>'assets/global/images/sections/footer/footer1.png',
        ],
    ],


    'offer_alert' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
                'sub_title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:250',
                'sub_title.*' => 'required|max:200',
            ]
        ],
        'preview' => [
            'offer alert'=>'assets/global/images/sections/offer_alert/offer_alert1.png',
        ],
    ],

    'news_letter' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
                'sub_title' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:200',
                'sub_title.*' => 'required|max:400',
            ]
        ],
        'preview' => [
            'news letter'=>'assets/global/images/sections/news_letter.png',
        ],
    ],

    'discount_wheel' => [
        'single' => [
            'field_name' => [
                'title' => 'text',
                'sub_title' => 'text',
                'button' => 'text',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
                'sub_title.*' => 'required|max:200',
                'button.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'news letter'=>'assets/global/images/sections/discount_wheel.png',
        ],
    ],

    'service' => [
        'multiple' => [
            'field_name' => [
                'title' => 'text',
                'sub_title' => 'text',
                'image' => 'file',
            ],
            'validation' => [
                'title.*' => 'required|max:100',
                'sub_title.*' => 'required|max:100',
                'image.*' => 'required',
            ]
        ],
        'size' => [
            'icon' => '50x50'
        ],
        'preview' => [
            'services'=>'assets/global/images/sections/service/service1.png',
        ],
    ],


    'faq' => [
        'multiple' => [
            'field_name' => [
                'question' => 'text',
                'answer' => 'text'
            ],
            'validation' => [
                'question.*' => 'required|max:300',
                'answer.*' => 'required|max:1500'
            ]
        ],
        'preview' => [
            'faq'=>'assets/global/images/sections/faq/faq.png',
        ],
    ],

    'privacy_policy' => [
        'multiple' => [
            'field_name' => [
                'heading' => 'text',
                'description' => 'textarea'
            ],
            'validation' => [
                'heading.*' => 'required|max:150',
                'description.*' => 'required|max:5000'
            ]
        ],
        'preview' => [
            'privacy policy'=>'assets/global/images/sections/privacy/privacy.png',
        ],
    ],

    'terms_and_condition' => [
        'multiple' => [
            'field_name' => [
                'heading' => 'text',
                'description' => 'textarea'
            ],
            'validation' => [
                'heading.*' => 'required|max:150',
                'description.*' => 'required|max:5000'
            ]
        ],
        'preview' => [
            'terms and condition'=>'assets/global/images/sections/terms_condition/terms_condition.png',
        ],
    ],


    'product_list_style_1' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'product list style one'=>'assets/global/images/sections/product/product_list_style_1.png',
        ],
    ],

    'product_list_style_2' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'product list style two'=>'assets/global/images/sections/product/product_list_style_2.png',
        ],
    ],
    'product_list_style_3' => [
        'single' => [
            'field_name' => [
                'heading' => 'text',
            ],
            'validation' => [
                'heading.*' => 'required|max:100',
            ]
        ],
        'preview' => [
            'product list style two'=>'assets/global/images/sections/product/product_list_style_3.png',
        ],
    ],


    'message' => [
        'required' => 'This field is required.',
        'min' => 'This field must be at least :min characters.',
        'max' => 'This field may not be greater than :max characters.',
        'image' => 'This field must be image.',
        'mimes' => 'This image must be a file of type: jpg, jpeg, png.',
        'integer' => 'This field must be an integer value',
    ],

    'content_media' => [
        'image' => 'file',
        'image_one' => 'file',
        'image_two' => 'file',
        'contact_form_image' => 'file',
        'banner_image_one' => 'file',
        'banner_image_two' => 'file',
        'my_link' => 'url',
        'icon' => 'icon',
        'count_number' => 'number',
        'start_date' => 'date'
    ]
];

