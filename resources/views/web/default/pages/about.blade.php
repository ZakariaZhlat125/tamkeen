@extends(getTemplate().'.layouts.app')

@push('styles_top')
<link rel="stylesheet" href="/assets/default/vendors/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="/assets/default/vendors/owl-carousel2/owl.carousel.min.css">
  <link href="/assets/demo/assets/css/flaticon-set.css" rel="stylesheet">
<style>
    .home-sections {
        margin-top:80px !important;
    }
    .about-block-title {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.5;
        color: var(--secondary, #1f3b64);
        margin-bottom: 16px;
    }
    .about-block-text {
        font-size: 17px;
        line-height: 2;
        color: #4b5563;
        text-align: justify;
        margin: 0;
    }
    .about-values-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .about-values-list li {
        line-height: 1.9;
        transition: color 0.35s ease-in-out;
    }
    .modern-services-area .item.about-values-card:is(:hover, :focus, :active)::before {
        opacity: 1;
        height: 100%;
    }
    .modern-services-area .item.about-values-card:is(:hover, :focus, :active) .icon i::after {
        background: #fff;
        opacity: 1;
    }
    .modern-services-area .item.about-values-card:is(:hover, :focus, :active) h4,
    .modern-services-area .item.about-values-card:is(:hover, :focus, :active) .about-values-list li {
        color: #fff;
    }
    @media (max-width: 575px) {
        .about-block-title { font-size: 22px; }
        .about-block-text { font-size: 15px; }
    }
    </style>
@endpush
@section('content')


   <section class="cart-banner position-relative text-center">
        <div class="container h-100">
            <div class="row h-100 align-items-center justify-content-center text-center">
                <div class="col-12 col-md-9 col-lg-7">
                    <h1 class="font-30 text-white font-weight-bold">  {{trans('app.about')}}  </h1>
                </div>
            </div>
        </div>
    </section>
@if( App::getLocale()=='ar')
    <section class="home-sections position-relative">
   <div data-anim-wrap="" class="container animated">
           <div class="row y-gap-50 justify-between items-center">
            <div class="col-12">

                <h2 class="about-block-title">رسالة رئيس مجلس المديرين</h2>

                <div class="composition -type-8">

                     <p class="about-block-text">
                    شكلت السنوات الماضية نقطة تحول رئيسية لمجتمعنا. جنبًا إلى جنب مع رؤية المملكة العربية السعودية الطموحة 2030.  من خلال طرح هذه التغييرات ، فقد اختبرنا القوة الهائلة والقيمة الهائلة لمنظمات التمكين الإيجابي والأشخاص ذوي المعرفة والمهارات القوية ليكونوا متوافقين مع المتطلبات الأساسية والتغييرات الديناميكية..
                </p>
                </div>
            </div>

            {{--<div class="col-lg-4">
    <div class="-el-1" style="position: relative;">
        @if(!empty($generalSettings['about_image']))
                    <img src="{{ $generalSettings['about_image'] }}" class="about_image"  alt="site logo" style="max-height: 300px;">
                    @else
                    <img src="https://ejaabi.com/public/uploads/main/images/28-11-2023/65660a3538bdf.jpeg" alt="image" style="max-height: 300px;">
                @endif
        
        <div class="author-name" style="position: relative; background-color: rgb(240 243 246); color: #1363a1; padding: 10px;max-width:270px;text-align:center">
            دكتور/محمد بن عمر شيخ
        </div>
    </div>
</div>--}}
        </div>
        <br>
        <hr>
        <div class="row y-gap-50 justify-between items-center">
            <div class="col-12">

                <h2 class="about-block-title">نبذة عن تمكين</h2>
                <p class="about-block-text">
                    تمكين للتدريب والاستشارات من أهم بيوت الخبرة في مجال التدريب والاستشارات الإدارية والتعليمية المتكاملة للمؤسسات والأفراد في القطاعين العام والخاص.  مع المهنيين ذوي الخبرة والكفاءات الوطنية والدولية، يواكب تمكين التطورات في مختلف قطاعات الأعمال. هذا تمكين جعلها وجهة موثوقة منذ عام 2011..
                </p>


            </div>
        </div>
    </div>
    </section>

   <section class="home-sections container">
    <div class="text-center my-40">
        <div>
            <h2 class="section-title">من نحن </h2>
            <p class="section-hint"></p>
        </div>


    </div>
             <div class="modern-services-area bottom-less">
        <div class="container">

                <div class="services-box text-center">
                    <div class="row">
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground">
                            <div class="icon">
                                <i class="flaticon-hr"></i>
                            </div>
                            <div class="content">
                                <h4>  	 رؤيتنا   </h4>
                                <p>
                                  أن نكون مرجعاً موثوقاً في مجال التدريب والاستشارات محلياً وإقليمياً.
                                </p>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground about-values-card" tabindex="0">
                            <div class="icon">
                                <i class="flaticon-value"></i>
                            </div>
                            <div class="content">
                                <h4>  قيمنا 	</h4>
                                <ul class="about-values-list">
                                    <li>المسؤولية</li>
                                    <li>التمكين</li>
                                    <li>الالتزام</li>
                                    <li>الابتكار</li>
                                </ul>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground">
                            <div class="icon">

                                <i class="flaticon-start"></i>
                            </div>
                            <div class="content">
                                <h4>   	رسالتنا</h4>
                                <p>
                                 نعمل مع محترفين ذوي خبرة استثنائية لتوفير رأس مال فكري يواكب المتغيرات المحلية والدولية، ونعتمد أفضل الممارسات المهنية في تقديم خدماتنا في كلا المجالين:

 التدريب.

الاستشارات الإدارية والتعليمية.
                                </p>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->

                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
    @else
      <section class="home-sections position-relative">
   <div data-anim-wrap="" class="container animated">
           <div class="row y-gap-50 justify-between items-center">
            <div class="col-12">

                <h2 class="about-block-title">Message from the Chairman of the Board of Directors</h2>

                <div class="composition -type-8">

                     <p class="about-block-text">
                    The past years marked a major turning point for our society. Along with the ambitious 2030 Vision of the Kingdom of Saudi Arabia.  In throwing these changes in, we have experienced the great power and value of empowering organizations and individuals positively with a solid knowledge and skills to be compatible with the basic requirements and dynamic changes.
                </p>
                </div>
            </div>

            {{--<div class="col-lg-4">
    <div class="-el-1" style="position: relative;">
        @if(!empty($generalSettings['about_image']))
                    <img src="{{ $generalSettings['about_image'] }}" class="about_image"  alt="site logo" style="max-height: 300px;">
                    @else
                    <img src="https://ejaabi.com/public/uploads/main/images/28-11-2023/65660a3538bdf.jpeg" alt="image" style="max-height: 300px;">
                @endif
        <div class="author-name" style="position: relative; background-color: rgb(240 243 246); color: #1363a1; padding: 10px;max-width:270px;text-align:center">
            Dr./Mohammed Bin Omar Sheikh
        </div>
    </div>
</div>--}}
        </div>
        <br>
        <hr>
        <div class="row y-gap-50 justify-between items-center">
            <div class="col-12">

                <h2 class="about-block-title">About Us</h2>
                <p class="about-block-text">
                    Tamkeen for training and consulting is one of the most important houses of expertise in the field of training, integrated administrative, and educational consultations for enterprises and individuals in the both public and private sectors.  With experienced professionals, national and international competencies, Tamkeen is keeping pace with developments in various business sectors. This has made Tamkeen a trusted destination since 2011.
                </p>


            </div>
        </div>
    </div>
    </section>

   <section class="home-sections container">
    <div class="text-center my-40">
        <div>
            <h2 class="section-title">About Us   </h2>
            <p class="section-hint"></p>
        </div>


    </div>
             <div class="modern-services-area bottom-less">
        <div class="container">

                <div class="services-box text-center">
                    <div class="row">
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground">
                            <div class="icon">
                                <i class="flaticon-creativity"></i>
                            </div>
                            <div class="content">
                                <h4>  	 Our Vision   </h4>
                                <p>
                                To be a reliable reference in the field of consulting and training locally and regionally.
                                </p>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground about-values-card" tabindex="0">
                            <div class="icon">
                                <i class="flaticon-result"></i>
                            </div>
                            <div class="content">
                                <h4>  Our Values 	</h4>
                                <ul class="about-values-list">
                                    <li>Responsibility</li>
                                    <li>Empowerment</li>
                                    <li>Commitment</li>
                                    <li>Innovation</li>
                                </ul>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="single-item col-md-4 col-sm-6">
                        <div class="item noground">
                            <div class="icon">

                                <i class="flaticon-meeting"></i>
                            </div>
                            <div class="content">
                                <h4>   	Our Mission</h4>
                                <p>


We are working with exceptional experienced professionals to provide an intellectual capital that keeps pace with local and international changes, adopting the best professional practices in providing our services in both fields:

     •Training.

•Administrative and educational consulting.
                                </p>

                            </div>
                        </div>
                    </div>
                    <!-- End Single Item -->

                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
    @endif
@if(!empty($showcasePartners) and !$showcasePartners->isEmpty())
<section class="home-sections container" style="margin-top: 140px !important">
    <div class="text-center my-40">
        <div>
            <h2 class="section-title">{{trans('app.comapny')}} </h2>
            <p class="section-hint"></p>
        </div>


    </div>

    <div class="position-relative mt-20 ltr">
        @include('web.default.includes.branch_showcase_carousel', ['items' => $showcasePartners])
    </div>
</section>
@endif
@if(!empty($showcaseClients) and !$showcaseClients->isEmpty())
<div class="position-relative home-sections testimonials-container">


        <section class="home-sections container">
            <div class="text-center my-40">
                <div>
                    <h2 class="section-title">{{ trans('app.clients') }} </h2>
                    <p class="section-hint"></p>
                </div>


            </div>


            <div class="position-relative mt-20 ltr">

                @include('web.default.includes.branch_showcase_carousel', ['items' => $showcaseClients])
            </div>
        </section>

    <div id="parallax2" class="ltr">
        <div data-depth="0.4" class="gradient-box right-gradient-box"></div>
    </div>

    <div id="parallax3" class="ltr">
        <div data-depth="0.8" class="gradient-box bottom-gradient-box"></div>
    </div>
</div>
@endif

@endsection
@push('scripts_bottom')
<script src="/assets/default/vendors/swiper/swiper-bundle.min.js"></script>
<script src="/assets/default/vendors/owl-carousel2/owl.carousel.min.js"></script>
<script src="/assets/default/js/parts/home.min.js"></script>

@endpush
