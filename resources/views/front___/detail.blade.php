
@extends('front.layouts.front-layouts')

@section('content')

<link rel="stylesheet" id="color33" href="{{asset('assets/front')}}/css/default.css">
<!-- <section class="breadcrumb-outer" style="background: linear-gradient(rgba(14, 18, 68, 0.3), rgba(14, 18, 68, 0.3)), url({{url('assets/images/property')}}/{{$detail['feature_image']}}) no-repeat scroll center center;">
            <div class="container">
                <div class="detail-title">
                    <div class="detail-title-inner">
                        <div class="row">
                            <div class="col-lg-7 col-md-12 col-sm-12">
                               
                                <h2 class="white"><span>{{$detail['name'] ?? '' }}</span></h2>
                                <div class="list-single-contacts">
                                    <ul>
                                        <li class="white"><i class="fa fa-phone mr-2"></i><a href="tel:{{$detail['user']['contact_no'] ?? '' }}" class="white"> {{$detail['user']['contact_no'] ?? '' }}</a></li>
                                        <li class="white"><i class="fa fa-map-marker mr-2"></i><a href="#" class="white">{{$detail['region']['name'] ?? $detail['location']['name'] }}</a></li>
                                        <li class="white the-last"><i class="fa fa-envelope mr-2"></i><a href="mailto:{{$detail['user']['email'] ?? ''}}" class="white">{{$detail['user']['email'] ?? ''}}</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-12 col-sm-12">
                                <div class="list-single-details text-right">
                                   
                                    <div class="list-single-links w-100 mt-1">
                                        <a class="nir-btn nir-btn1 mr-3" href="#">For Sale:� AED {{ number_format($detail['price'], 0, '.', ',')}}</a>
                                        <a class="nir-btn-black nir-btn1" href="#"> {{ number_format($detail['size'], 0, '.', ',')}} / sq ft</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

        <!-- START SECTION PROPERTIES LISTING -->
        <section class="single-proper blog details">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12 blog-pots">
                        <div class="row">
                            <div class="col-md-12">
                               <section class="headings-2 pt-0">
                                    <div class="pro-wrapper">
                                        <div class="detail-wrapper-body">
                                            <div class="listing-title-bar">
                                                <h4>{{$detail['name'] ?? '' }} <span class="mrg-l-5 category-tag">{{$detail['type'] == 'sale' ? 'For Sale' : 'For Rent'}}</span></h4>
                                                <div class="mt-0">
                                                    <a href="#listing-location" class="listing-address">
                                                        <i class="fa fa-map-marker pr-2 ti-location-pin mrg-r-5" style="color: #c2a46f"></i>{{$detail['region']['name'] ?? $detail['location']['name'] }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="single detail-wrapper mr-2">
                                            <div class="detail-wrapper-body">
                                                <div class="listing-title-bar">
                                                    <h4>AED {{ number_format($detail['price'], 0, '.', ',')}}</h4>
                                                    <div class="mt-0">
                                                        <a href="#listing-location" class="listing-address">
                                                            <p>
                                                            {{number_format($detail['size'], 0, '.', ',')}} /sq ft
                                                        </p>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                                <!-- main slider carousel items -->
                                <div id="listingDetailsSlider" class="carousel listing-details-sliders slide mb-30">
                                    <h5 class="mb-4">Gallery</h5>
                                    <div class="carousel-inner">
                                        @if(count($detail['galleries']))
                                        @php
                                        $i = 0;
                                        @endphp
                                        @foreach($detail['galleries'] as $gal)
                                        <div class=" {{$i == 0 ? 'active' : ''}} item carousel-item" data-slide-number="{{$i}}">
                                            <img src="{{url('assets/images/property')}}/{{$gal['image']}}" class="img-fluid" alt="slider-listing">
                                        </div>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                                        @endif
                                       

                                        <a class="carousel-control left" href="#listingDetailsSlider" data-slide="prev"><i class="fa fa-angle-left"></i></a>
                                        <a class="carousel-control right" href="#listingDetailsSlider" data-slide="next"><i class="fa fa-angle-right"></i></a>

                                    </div>
                                    <!-- main slider carousel nav controls -->
                                    <ul class="carousel-indicators smail-listing list-inline">
                                     
                                    @if(count($detail['galleries']))
                                        @php
                                        $i = 0;
                                        @endphp
                                        @foreach($detail['galleries'] as $gal2)
                                        <li class="list-inline-item {{ $i == 0 ? 'active' : '' }}">
                                            <a id="carousel-selector-{{ $i }}" class="{{ $i == 0 ? 'selected' : '' }}" data-slide-to="{{ $i }}" data-target="#listingDetailsSlider">
                                                <img src="{{ url('assets/images/property') }}/{{ $gal2['image'] }}" class="img-fluid" alt="listing-{{$gal2['image']}}">
                                            </a>
                                        </li>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                                    @endif

                                    
                                    </ul>
                                    <!-- main slider carousel items -->
                                </div>
                                <div class="blog-info details mb-30">
                                    <h5 class="mb-4">Description</h5>
                                        {!!$detail['description'] ?? '' !!}
                                </div>
                            </div>
                        </div>
                        <div class="single homes-content details mb-30">
                            <!-- title -->
                            <h5 class="mb-4">Property Details</h5>
                            <ul class="homes-list clearfix">
                                <!-- <li>
                                    <span class="font-weight-bold mr-1">Property ID:</span>
                                    <span class="det">V254680</span>
                                </li> -->
                                <li>
                                    <span class="font-weight-bold mr-1">Property Type:</span>
                                    <span class="det">{{$detail['category']['name'] ?? '' }}</span>
                                </li>
                                <li>
                                    <span class="font-weight-bold mr-1">Property status:</span>
                                    <span class="det">For {{$detail['type']}}</span>
                                </li>
                                <li>
                                    <span class="font-weight-bold mr-1">Property Price:</span>
                                    <span class="det">AED {{ number_format($detail['price'], 0, '.', ',')}}</span>
                                </li>
                                <!-- <li>
                                    <span class="font-weight-bold mr-1">Rooms:</span>
                                    <span class="det">6</span>
                                </li> -->
                                <li>
                                    <span class="font-weight-bold mr-1">Bedrooms:</span>
                                    <span class="det">{{$detail['bed']}}</span>
                                </li>
                                <li>
                                    <span class="font-weight-bold mr-1">Bath:</span>
                                    <span class="det">{{$detail['bath']}}</span>
                                </li>
                                <li>
                                    <span class="font-weight-bold mr-1">Garages:</span>
                                    <span class="det">{{$detail['garage']}}</span>
                                </li>
                                <!-- <li>
                                    <span class="font-weight-bold mr-1">Year Built:</span>
                                    <span class="det">10/6/2020</span>
                                </li> -->
                            </ul>
                            <!-- title -->
                             @if(count($detail['amenities']))
                            <h5 class="mt-5">Amenities</h5>
                            <!-- cars List -->
                            <ul class="homes-list clearfix">
                                @foreach($detail['amenities'] as $amenity)
                                <li>
                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                    <span>{{$amenity['name']}}</span>
                                </li>
                                @endforeach
                              
                            </ul>
                              @endif
                        </div>
                      
                        @if(!empty($detail['floor_plan']))
                        <div class="floor-plan property wprt-image-video w50 pro">
                            <h5>Floor Plans</h5>
                            <img alt="image" src="{{url('assets/images/property')}}/{{$detail['floor_plan']}}">
                        </div>
                        @endif

                        @if(!empty($detail['faq']))
                        <div class="single homes-content details mb-30">
                            <!-- title -->
                            <h5 class="mb-4">FAQ</h5>
                            @php
                            	$faqs = json_decode($detail['faq'],true);
                            	$i = 1;
                            @endphp
                          
                            <div id="faq-accordion">


@foreach($faqs as $key => $faq)
  <div class="card mb-2">
    <div class="card-header" style="background-color: #c2a46f">
      <a class="card-link" data-toggle="collapse" href="#faq{{$key}}" style="color: #fff">
       {{$faq['question']}}
      </a>
    </div>
    <div id="faq{{$key}}" class="collapse {{$i == 1 ? 'show' : '' }}" data-parent="#faq-accordion">
      <div class="card-body">
         {{$faq['answer']}}
      </div>
    </div>
  </div>
  @php
  $i++;
  @endphp
  @endforeach

<!--   <div class="card mb-2">
    <div class="card-header">
      <a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">
        Collapsible Group Item #2
      </a>
    </div>
    <div id="collapseTwo" class="collapse" data-parent="#accordion">
      <div class="card-body">
        Lorem ipsum..
      </div>
    </div>
  </div>

  <div class=" mb-2">
    <div class="card-header">
      <a class="collapsed card-link" data-toggle="collapse" href="#collapseThree">
        Collapsible Group Item #3
      </a>
    </div>
    <div id="collapseThree" class="collapse" data-parent="#accordion">
      <div class="card-body">
        Lorem ipsum..
      </div>
    </div>
  </div> -->

</div>
                          

                        </div>
                        @endif
                        <!-- <div class="floor-plan property wprt-image-video w50 pro">
                            <h5>What's Nearby</h5>
                            <div class="property-nearby">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="nearby-info mb-4">
                                            <span class="nearby-title mb-3 d-block text-info">
                                               <i class="fas fa-graduation-cap mr-2"></i><b class="title">Education</b>
                                            </span>
                                            <div class="nearby-list">
                                                <ul class="property-list list-unstyled mb-0">
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Education Mandarin</h6>
                                                        <span>(15.61 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Marry's Education</h6>
                                                        <span>(15.23 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">The Kaplan</h6>
                                                        <span>(15.16 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="nearby-info mb-4">
                                            <span class="nearby-title mb-3 d-block text-success">
                                              <i class="fas fa-user-md mr-2"></i><b class="title">Health & Medical</b>
                                            </span>
                                            <div class="nearby-list">
                                                <ul class="property-list list-unstyled mb-0">
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Natural Market</h6>
                                                        <span>(13.20 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Food For Health</h6>
                                                        <span>(13.22 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">A Matter of Health</h6>
                                                        <span>(13.34 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="nearby-info">
                                            <span class="nearby-title mb-3 d-block text-danger">
                                                <i class="fas fa-car mr-2"></i><b class="title">Transportation</b>
                                            </span>
                                            <div class="nearby-list">
                                                <ul class="property-list list-unstyled mb-0">
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Airport Transportation</h6>
                                                        <span>(11.36 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">NYC Executive Limo</h6>
                                                        <span>(11.87 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                    <li class="d-flex">
                                                        <h6 class="mb-3 mr-2">Empire Limousine</h6>
                                                        <span>(11.52 miles)</span>
                                                        <ul class="list-unstyled list-inline ml-auto">
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="fas fa-star-half fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                            <li class="list-inline-item m-0 text-warning"><i class="far fa-star fa-xs"></i></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="property wprt-image-video w50 pro vid-si6">
                            <h5>Property Video</h5>
                            <img alt="image" src="images/home-slider-4.jpg">
                            <a class="icon-wrap popup-video popup-youtube" href="https://www.youtube.com/watch?v=14semTlwyUY">
                                <i class="fa fa-play"></i>
                            </a>
                            <div class="iq-waves">
                                <div class="waves wave-1"></div>
                                <div class="waves wave-2"></div>
                                <div class="waves wave-3"></div>
                            </div>
                        </div>
                        <div class="property-location map">
                            <h5>Location</h5>
                            <div class="divider-fade"></div>
                            <div id="map-contact" class="contact-map"></div>
                        </div> -->
                        <!-- Star Reviews -->
                        <!-- <section class="reviews comments">
                            <h3 class="mb-5">3 Reviews</h3>
                            <div class="row mb-5">
                                <ul class="col-12 commented pl-0">
                                    <li class="comm-inf">
                                        <div class="col-md-2">
                                            <img src="images/ts-5.jpg" class="img-fluid" alt="">
                                        </div>
                                        <div class="col-md-10 comments-info">
                                            <div class="conra">
                                                <h5 class="mb-2">Mary Smith</h5>
                                                <div class="rating-box">
                                                    <div class="detail-list-rating mr-0">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="mb-4">May 30 2020</p>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras aliquam, quam congue dictum luctus, lacus magna congue ante, in finibus dui sapien eu dolor. Integer tincidunt suscipit erat, nec laoreet ipsum vestibulum sed.</p>
                                            <div class="rest"><img src="images/s-1.jpg" class="img-fluid" alt=""></div>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <div class="row">
                                <ul class="col-12 commented pl-0">
                                    <li class="comm-inf">
                                        <div class="col-md-2">
                                            <img src="images/ts-4.jpg" class="img-fluid" alt="">
                                        </div>
                                        <div class="col-md-10 comments-info">
                                            <div class="conra">
                                                <h5 class="mb-2">Abraham Tyron</h5>
                                                <div class="rating-box">
                                                    <div class="detail-list-rating mr-0">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="mb-4">june 1 2020</p>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras aliquam, quam congue dictum luctus, lacus magna congue ante, in finibus dui sapien eu dolor. Integer tincidunt suscipit erat, nec laoreet ipsum vestibulum sed.</p>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                            <div class="row mt-5">
                                <ul class="col-12 commented mb-0 pl-0">
                                    <li class="comm-inf">
                                        <div class="col-md-2">
                                            <img src="images/ts-3.jpg" class="img-fluid" alt="">
                                        </div>
                                        <div class="col-md-10 comments-info">
                                            <div class="conra">
                                                <h5 class="mb-2">Lisa Williams</h5>
                                                <div class="rating-box">
                                                    <div class="detail-list-rating mr-0">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="mb-4">jul 12 2020</p>
                                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras aliquam, quam congue dictum luctus, lacus magna congue ante, in finibus dui sapien eu dolor. Integer tincidunt suscipit erat, nec laoreet ipsum vestibulum sed.</p>
                                            <div class="resti">
                                                <div class="rest"><img src="images/s-2.jpg" class="img-fluid" alt=""></div>
                                                <div class="rest"><img src="images/s-3.jpg" class="img-fluid" alt=""></div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </section> -->
                        <!-- End Reviews -->
                        <!-- Star Add Review -->
                        <!-- <section class="single reviews leve-comments details">
                            <div id="add-review" class="add-review-box">
                               
                                <h3 class="listing-desc-headline margin-bottom-20 mb-4">Add Review</h3>
                                <span class="leave-rating-title">Your rating for this listing</span>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                    
                                        <div class="clearfix"></div>
                                        <div class="leave-rating margin-bottom-30">
                                            <input type="radio" name="rating" id="rating-1" value="1">
                                            <label for="rating-1" class="fa fa-star"></label>
                                            <input type="radio" name="rating" id="rating-2" value="2">
                                            <label for="rating-2" class="fa fa-star"></label>
                                            <input type="radio" name="rating" id="rating-3" value="3">
                                            <label for="rating-3" class="fa fa-star"></label>
                                            <input type="radio" name="rating" id="rating-4" value="4">
                                            <label for="rating-4" class="fa fa-star"></label>
                                            <input type="radio" name="rating" id="rating-5" value="5">
                                            <label for="rating-5" class="fa fa-star"></label>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="col-md-6">
                                       
                                        <div class="add-review-photos margin-bottom-30">
                                            <div class="photoUpload">
                                                <span><i class="sl sl-icon-arrow-up-circle"></i> Upload Photos</span>
                                                <input type="file" class="upload">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 data">
                                        <form action="#">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="name" class="form-control" placeholder="First Name" required="">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="name" class="form-control" placeholder="Last Name" required="">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="email" name="email" class="form-control" placeholder="Email" required="">
                                                </div>
                                            </div>
                                            <div class="col-md-12 form-group">
                                                <textarea class="form-control" id="exampleTextarea" rows="8" placeholder="Review" required=""></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-lg mt-2">Submit Review</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </section> -->
                        <!-- End Add Review -->
                    </div>
                    <aside class="col-lg-4 col-md-12 car">
                        <div class="single widget">
                           
                            <!-- <div class="schedule widget-boxed mt-30">
                                <div class="widget-boxed-header">
                                    <h4><i class="fa fa-calendar pr-3 padd-r-10"></i>Schedule a Tour</h4>
                                </div>
                                <div class="widget-boxed-body">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-12 book">
                                            <input type="text" id="reservation-date" data-lang="en" data-large-mode="true" data-min-year="2017" data-max-year="2020" data-disabled-days="08/17/2017,08/18/2017" data-id="datedropper-0" data-theme="my-style" class="form-control" readonly="">
                                        </div>
                                        <div class="col-lg-6 col-md-12 book2">
                                            <input type="text" id="reservation-time" class="form-control" readonly="">
                                        </div>
                                    </div>
                                    <div class="row mrg-top-15 mb-3">
                                        <div class="col-lg-6 col-md-12 mt-4">
                                            <label class="mb-4">Adult</label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
										 <button type="button" class="btn counter-btn theme-cl btn-number" disabled="disabled" data-type="minus" data-field="quant[1]">
											 <i class="fa fa-minus"></i>
										 </button>
									        </span>
                                                <input type="text" name="quant[1]" class="border-0 text-center form-control input-number" data-min="0" data-max="10" value="0">
                                                <span class="input-group-btn">
											 <button type="button" class="btn counter-btn theme-cl btn-number" data-type="plus" data-field="quant[1]">
											  <i class="fa fa-plus"></i>
											 </button>
									        </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-12 mt-4">
                                            <label class="mb-4">Children</label>
                                            <div class="input-group">
                                                <span class="input-group-btn">
										 <button type="button" class="btn counter-btn theme-cl btn-number" disabled="disabled" data-type="minus" data-field="quant[2]">
											 <i class="fa fa-minus"></i>
										 </button>
									        </span>
                                                <input type="text" name="quant[2]" class="border-0 text-center form-control input-number" data-min="0" data-max="10" value="0">
                                                <span class="input-group-btn">
											 <button type="button" class="btn counter-btn theme-cl btn-number" data-type="plus" data-field="quant[2]">
											  <i class="fa fa-plus"></i>
											 </button>
									        </span>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="payment-method.html" class="btn reservation btn-radius theme-btn full-width mrg-top-10">Submit Request</a>
                                </div>
                            </div> -->
                            <!-- End: Schedule a Tour -->
                            <!-- end author-verified-badge -->
                            <div class="sidebar">
                                <div class="widget-boxed mt-33 mt-5">
                                    <div class="widget-boxed-header">
                                        <h4>Agent Information</h4>
                                    </div>
                                    <div class="widget-boxed-body">
                                        <div class="sidebar-widget author-widget2">
                                            <div class="author-box clearfix">
                                                @if(!empty($detail['user']['profile_image'] ))
                                                <img src="{{url('assets/images/profile')}}/{{$detail['user']['profile_image']}}" alt="author-image" class="author__img">
                                                @else
                                                <img src="{{url('assets/images/profile/profile.png')}}" alt="author-image" class="author__img">
                                                @endif
                                                <h4 class="author__title">{{$detail['user']['name'] ?? ''}}</h4>
                                                <p class="author__meta">Agent of Property</p>
                                            </div>
                                            <ul class="author__contact">
                                                <li><a href="https://wa.me/{{$detail['user']['whatsapp_no'] ?? ''}}"><span class="la la-map-marker"><i class="fa fa-whatsapp"></i></span>{{$detail['user']['whatsapp_no'] ?? ''}}</a></li>

                                                <li><a href="tel:{{$detail['user']['contact_no'] ?? ''}}"><span class="la la-phone"><i class="fa fa-phone" aria-hidden="true"></i></span>{{$detail['user']['contact_no'] ?? ''}}</a></li>

                                                <li><a href="mailto:{{$detail['user']['email'] ?? ''}}"><span class="la la-envelope-o"><i class="fa fa-envelope" aria-hidden="true"></i></span>{{$detail['user']['email'] ?? ''}}</a></li>
                                            </ul>
                                            <div class="agent-contact-form-sidebar">
                                                <h4>Request Inquiry</h4>
                                                <form id="propery-enquiry-form" >
                                                    @csrf
                                                    <input type="text" id="name" name="name" placeholder="Full Name" required="">
                                                    <input type="text" id="pnumber" name="contact_no" placeholder="Phone Number" required="">
                                                    <input type="email" id="emailid" name="email" placeholder="Email Address" required="">
                                                    <textarea placeholder="Message" name="msg" required=""></textarea>
                                                    <input type="hidden" name="user_id" value="{{$detail['user']['id']}}">
                                                    <input type="hidden" name="property_id" value="{{$detail['id']}}">
                                                    <input type="submit" name="sendmessage" class="multiple-send-message" value="Submit Request">
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="main-search-field-2">
                                    @if(count($recent_props))
                                    <div class="widget-boxed mt-5">
                                        <div class="widget-boxed-header">
                                            <h4>Recent Properties</h4>
                                        </div>
                                        <div class="widget-boxed-body">
                                            <div class="recent-post">
                                                @php
                                                $i = 1;
                                                @endphp
                                                @foreach($recent_props as $re_post)
                                                <div class="recent-main {{$i > 1 ? 'my-4' : '' }}">
                                                    <div class="recent-img">
                                                        <a href="{{url('detail')}}/{{$re_post['slug']}}"><img src="{{url('assets/images/property')}}/{{$re_post['feature_image']}}" alt=""></a>
                                                    </div>
                                                    <div class="info-img">
                                                        <a href="{{url('detail')}}/{{$re_post['slug']}}"><h6>{{$re_post['name']}}</h6></a>
                                                        <p>AED {{ number_format($re_post['price'], 0, '.', ',')}}</p>
                                                    </div>
                                                </div>
                                                @php
                                                $i++;
                                                @endphp
                                                @endforeach
                                                <!-- <div class="recent-main my-4">
                                                    <div class="recent-img">
                                                        <a href="blog-details.html"><img src="images/fp-2.jpg" alt=""></a>
                                                    </div>
                                                    <div class="info-img">
                                                        <a href="blog-details.html"><h6>Family Home</h6></a>
                                                        <p>$230,000</p>
                                                    </div>
                                                </div>
                                                <div class="recent-main">
                                                    <div class="recent-img">
                                                        <a href="blog-details.html"><img src="images/fp-3.jpg" alt=""></a>
                                                    </div>
                                                    <div class="info-img">
                                                        <a href="blog-details.html"><h6>Family Home</h6></a>
                                                        <p>$230,000</p>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @if(count($faeture_props))
                                    <div class="widget-boxed mt-5">
                                        <div class="widget-boxed-header mb-5">
                                            <h4>Feature Properties</h4>
                                        </div>
                                        <div class="widget-boxed-body">
                                            <div class="slick-lancers">
                                                @if(count($faeture_props))
                                                @php 
                                                $i = 1;
                                                @endphp
                                                @foreach($faeture_props as $fprop)
                                                <div class="agents-grid mr-0 ">
                                                    <div class="listing-item  compact">
                                                        <a href="{{url('detail')}}/{{$fprop['slug']}}" class="listing-img-container">
                                                            <div class="listing-badges">
                                                                <span class="featured">AED {{ number_format($fprop['price'], 0, '.', ',') }}</span>
                                                                <span>For {{$fprop['type']}}</span>
                                                            </div>
                                                            <div class="listing-img-content">
                                                                <span class="listing-compact-title">{{$fprop['name']}} <i>{{$fprop['location']['name']}}</i></span>
                                                                <ul class="listing-hidden-content">
                                                                    <li>Area <span>{{ number_format($fprop['size'], 0, '.', ',') }} sq ft</span></li>
                                                                    
                                                                    <li>Beds <span>{{$fprop['bed']}}</span></li>
                                                                    <li>Baths <span>{{$fprop['bath']}}</span></li>
                                                                    <li>Garage <span>{{$fprop['garage']}}</span></li>
                                                                </ul>
                                                            </div>
                                                            <img src="{{url('assets/images/property')}}/{{$fprop['feature_image']}}" alt="">
                                                        </a>
                                                    </div>
                                                </div>
                                                @php
                                                $i++; 
                                                @endphp
                                                @endforeach
                                                @endif
                                               
                                           
                                               
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @endif
                                    <!-- Start: Specials offer -->
                                    <div class="widget-boxed popular mt-5">
                                        <div class="widget-boxed-header">
                                            <h4>Specials of the day</h4>
                                        </div>
                                        <div class="widget-boxed-body">
                                            <div class="banner"><img src="images/banner.jpg" alt=""></div>
                                        </div>
                                    </div>
                                    <!-- End: Specials offer -->
                                    <!-- <div class="widget-boxed popular mt-5">
                                        <div class="widget-boxed-header">
                                            <h4>Popular Tags</h4>
                                        </div>
                                        <div class="widget-boxed-body">
                                            <div class="recent-post">
                                                <div class="tags">
                                                    <span><a href="#" class="btn btn-outline-primary">Houses</a></span>
                                                    <span><a href="#" class="btn btn-outline-primary">Real Home</a></span>
                                                </div>
                                                <div class="tags">
                                                    <span><a href="#" class="btn btn-outline-primary">Baths</a></span>
                                                    <span><a href="#" class="btn btn-outline-primary">Beds</a></span>
                                                </div>
                                                <div class="tags">
                                                    <span><a href="#" class="btn btn-outline-primary">Garages</a></span>
                                                    <span><a href="#" class="btn btn-outline-primary">Family</a></span>
                                                </div>
                                                <div class="tags">
                                                    <span><a href="#" class="btn btn-outline-primary">Real Estates</a></span>
                                                    <span><a href="#" class="btn btn-outline-primary">Properties</a></span>
                                                </div>
                                                <div class="tags no-mb">
                                                    <span><a href="#" class="btn btn-outline-primary">Location</a></span>
                                                    <span><a href="#" class="btn btn-outline-primary">Price</a></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
                <!-- START SIMILAR PROPERTIES -->
                <section class="similar-property featured portfolio p-0 bg-white-inner">
                    <div class="container">
                        <h5>Similar Properties</h5>
                        <div class="row portfolio-items">
                            @if(count($similer_props))
                                @foreach($similer_props as $prop)
                                <div class="item col-lg-4 col-md-6 col-xs-12 landscapes sale">
                        <div class="project-single" data-aos="fade-up">
                            <div class="project-inner project-head">
                                <div class="project-bottom">
                                    <h4><a href="{{url('detail')}}/{{$prop['slug']}}">View Property</a><span class="category">{{$prop['category']['name']}}</span></h4>
                                </div>
                                <div class="homes">
                                    
                                    <a href="{{url('detail')}}/{{$prop['slug']}}" class="homes-img">
                                        @if($prop['feature'])
                                        <div class="homes-tag button alt featured">Featured</div>
                                        @endif
                                        <div class="homes-tag button alt sale">For {{$prop['type']}}</div>
                                        <div class="homes-price">{{$prop['category']['name']}}</div>
                                        <img src="{{url('assets/images/property')}}/{{$prop['feature_image']}}" alt="{{$prop['name']}}" class="img-responsive">
                                    </a>
                                </div>
                                <div class="button-effect">
                                    <!-- <a href="single-property-1.html" class="btn"><i class="fa fa-link"></i></a> -->
                                    <!-- <a href="https://www.youtube.com/watch?v=2xHQqYRcrx4" class="btn popup-video popup-youtube"><i class="fas fa-video"></i></a> -->
                                    <a href="javascript:void(0)" class="img-poppu btn"><i class="fa fa-photo"></i></a>
                                </div>
                            </div>
                           
                            <div class="homes-content">
                                
                                <h3><a href="{{url('detail')}}/{{$prop['slug']}}">{{$prop['name'] ?? '' }}</a></h3>
                                <p class="homes-address mb-3">
                                    <a href="{{url('detail')}}/{{$prop['slug']}}">
                                        <i class="fa fa-map-marker"></i><span>{{$prop['location']['name'] ?? '' }},{{$prop['region']['name'] ?? '' }}</span>
                                    </a>
                                </p>
                               
                                <ul class="homes-list clearfix pb-3">
                                    <li class="the-icons">
                                        <i class="flaticon-bed mr-2" aria-hidden="true"></i>
                                        <span>{{$prop['bed']}} Bedrooms</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-bathtub mr-2" aria-hidden="true"></i>
                                        <span>{{$prop['bath']}} Bathrooms</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-square mr-2" aria-hidden="true"></i>
                                        <span>{{$prop['size']}} sq ft</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-car mr-2" aria-hidden="true"></i>
                                        <span>{{$prop['garage']}} Garages</span>
                                    </li>
                                </ul>
                               
                                <div class="price-properties">
                                    <h3 class="title mt-3">
                                <a href="{{url('detail')}}/{{$prop['slug']}}">AED {{ number_format($prop['price'], 0, '.', ',') }} </a>
                                </h3>
                                    <div class="compare">
                                        <!-- <a href="#" title="Compare">
                                            <i class="fas fa-exchange-alt"></i>
                                        </a> -->
                                        <a href="#" title="Share">
                                            <i class="fas fa-share-alt"></i>
                                        </a>
                                        <a href="javascript:void(0)" class="wishlists" title="Wishlist" title="wishlist" data-id="{{$prop['id']}}">
                                            <i class="fa fa-heart-o"></i>
                                        </a>
                                    </div>
                                </div>
                                    <div class="buttons-properties">
                                    <a  href="tel:{{$prop['user']['contact_no'] ?? ''}}" target="_blank" class="btn btn-outline-primary">&nbsp;&nbsp;<i class="fa fa-phone"></i>&nbsp; Call&nbsp;&nbsp;</a>
                                    <a  href="mailto:{{$prop['user']['email']}}" target="_blank" class="btn btn-outline-secondary">&nbsp;<i class="fa fa-envelope"></i>&nbsp; Email&nbsp;</a>
                                    <a  href="https://wa.me/{{$prop['user']['whatsapp_no']}}" target="_blank" class="btn btn-outline-success"><i class="fa fa-whatsapp"></i>&nbsp; WhatsApp</a>
                                </div> 
                                <div class="footer">
                                    <a href="{{url('agent')}}/{{md5($prop['user']['id'])}}">
                                        @if(!empty($prop['user']['profile_image']))
                                        <img src="{{url('assets/images/profile')}}/{{$prop['user']['profile_image']}}" width="40">
                                        @else
                                         <img src="{{url('assets/images/profile/profile.png')}}" width="40">
                                        @endif
                                         
                                    </a>
                                    <span>
                                <i class="fa fa-calendar"></i> 2 months ago
                            </span>
                                </div>
                            </div>
                        </div>
                    </div>
                                @endforeach
                            @endif
                       
                        </div>
                    </div>
                </section>
                <!-- END SIMILAR PROPERTIES -->
            </div>
        </section>
        <!-- END SECTION PROPERTIES LISTING -->
@endsection

@push('scripts')
<script src="{{url('assets/front')}}/js/slick4.js"></script>
      <script>
        $(function(){
          // alert('testtt');
        });
      </script>

<script>
            $('.slick-carousel').each(function() {
                var slider = $(this);
                $(this).slick({
                    infinite: true,
                    dots: false,
                    arrows: false,
                    centerMode: true,
                    centerPadding: '0'
                });

                $(this).closest('.slick-slider-area').find('.slick-prev').on("click", function() {
                    slider.slick('slickPrev');
                });
                $(this).closest('.slick-slider-area').find('.slick-next').on("click", function() {
                    slider.slick('slickNext');
                });
            });


        </script>

        <script type="text/javascript">
            $(function(){
                //Submit Request
                $(document).on('submit', '#propery-enquiry-form', function(e){
                    e.preventDefault();
                    let _this = $(this);
                    let form_data = $(this).serialize();
                     $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                 $.ajax({
                    type:'POST',
                    url : "{{route('front.property_enquiry')}}",
                    data:form_data,
                    beforeSend:function(){
                        _this.find('[type="submit"]').prop('disabled', true);
                        _this.find('[type="submit"]').val('Please Wait...');
                    },
                    success:function(res){
                        if(res.status){
                            toastr.success(res.msg, 'Success');
                            _this[0].reset();
                        }else{
                            toastr.error(res.msg, 'Error');
                        }
                    },
                    complete:function(){
                         _this.find('[type="submit"]').prop('disabled', false);
                        _this.find('[type="submit"]').val('Submit Request');
                    }
                 });
               // alert('wishlist');
            });
                
            });
        </script>
@endpush