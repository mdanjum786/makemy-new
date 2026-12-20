
@extends('front.layouts.front-layouts')

@section('content')
<style>
    .mobile-social-share {
        background: transparent;
        display: block !important;
        min-height: auto !important;
        margin: 0;
    }
    
    .mobile-social-share h3 {
        color: inherit;
        float: left;
        font-size: 15px;
        line-height: 20px;
        margin: 25px 25px 0 25px;
    }
    
    .mobile-social-share.share-group {
        float: left;
        margin: 0;
    }
    
    .mobile-social-share.btn-group {
        display: inline-block;
        font-size: 0;
        position: relative;
        vertical-align: middle;
        white-space: nowrap;
    }
    
    .mobile-social-share ul {
        float: right;
        list-style: none outside none;
        margin: 0;
        min-width: 40px;
        padding: 0;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, .075), 0 0 8px rgba(102, 175, 233, .6);
    }
    
    .mobile-social-share .share {
        min-width: 17px;
    }
    
    .mobile-social-share li {
        display: block;
        font-size: 18px;
        list-style: none outside none;
        margin-bottom: 3px;
        margin-left: 4px;
        margin-top: 3px;
    }
    
    .mobile-social-share .btn-share {
        background-color: #BEBEBE;
        border-color: #CCCCCC;
        color: #333333;
    }
    
    .mobile-social-share a {
        width: 90%;
        padding: 3px 2px !important;
    }
    
    .mobile-social-share .btn-twitter {
        background-color: #3399CC !important;
        color: #FFFFFF!important;
    }
    
    .mobile-social-share .btn-facebook {
        background-color: #3D5B96 !important;
        color: #FFFFFF!important;
    }
    
    .mobile-social-share .btn-facebook {
        background-color: #3D5B96 !important;
        color: #FFFFFF!important;
    }
    
    .mobile-social-share .btn-google {
        background-color: #DD3F34 !important;
        color: #FFFFFF!important;
    }
    
    .mobile-social-share .btn-linkedin {
        background-color: #1884BB !important;
        color: #FFFFFF!important;
    }
    
    .mobile-social-share .btn-pinterest {
        background-color: #CC1E2D !important;
        color: #FFFFFF!important;
    }
    .mobile-social-share .dropdown-menu{
        min-width: 45px !important;
        max-width: 45px;
    }
    .mobile-social-share .btn-mail {
        background-color: #FFC90E !important;
        color: #FFFFFF!important;
    }
    
    @media (max-width: 320px) {
        .mobile-social-share h3 {
            margin-left: 0;
            margin-right: 0;
        }
        .mobile-social-share h3 {
            font-size: 15px;
        }
    }
    
    @media (max-width: 238px) {
        .mobile-social-share h3 {
            font-size: 12px;
        }
    }

</style>
     <!-- START SECTION PROPERTIES LISTING -->
     <section class="properties-list featured portfolio blog">
            <div class="container">
                <section class="headings-2 pt-0 pb-0">
                    <div class="pro-wrapper">
                        <div class="detail-wrapper-body">
                            <div class="listing-title-bar">
                                <div class="text-heading text-left">
                                    <p><a href="{{url('/')}}">Home </a>/<span>Listings</span></p>
                                </div>
                                <!-- <h3>Grid View</h3> -->
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Search Form -->
                <div class="col-12">
            <div class="banner-search-wrap">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabs_1">
                        <div class="rld-main-search">
                            <div class="row align-items-center home-page-search-container">
                                <div class="col-md-2 custom-padding">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button type="button" class="btn btn-secondary btn-group1 btn-anis {{$type == 'sale' ? ' active' : ''}}  home-btn-type" data-type="sale">Sale</button>
                                        <button type="button" class="btn btn-secondary btn-anis  home-btn-type {{$type == 'rent' ? ' active' : ''}}" data-type="rent" >Rent</button>
                                    </div>
                                </div>
                                <div class="rld-single-select col-md-3 custom-padding bg-white">
                                   <select class="select single-select mr-0 property-locations" name="location">
                                                              <option value="">Location</option>
                                                            @if(count($locations))
                                                            @foreach($locations as $location)
                                                              <option value="{{$location['slug']}}" {{$location_slug == $location['slug'] ? 'selected' : '' }}>{{$location['name']}}</option>
                                                            @endforeach
                                                            @endif
                                                                
                                                            </select>
                                 
                                </div>
                                <div class="rld-single-select col-md-2 custom-padding bg-white">
                                 <select class="select single-select property-type" name="type">
                                                              <option value="">Property Type</option>
                                                              @if(count($propety_types))
                                                              @foreach($propety_types as $propety_type)
                                                              <option value="{{$propety_type['slug']}}" {{$ptype == $propety_type['slug'] ? 'selected' : '' }}>{{$propety_type['name']}}</option>
                                                              @endforeach
                                                              @endif
                                    </select>
                                </div>
                                <div class="col-md-3 rld-single-input custom-padding bg-white">
                                    <input type="text" placeholder="Enter Keyword..." name="keysearch" class="property-keysearch" value="{{$keysearch ?? '' }}">
                                </div>

                                <div class="col-md-2 custom-padding">
                                    <a class="btn btn-yellow w-100 home-search-btn" href="javascript:void(0);">Search Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tabs_2">
                        <div class="rld-main-search">
                            <div class="row">
                                <div class="rld-single-input">
                                    <input type="text" placeholder="Enter Keyword...">
                                </div>
                                <div class="rld-single-select ml-22">
                                    <select class="select single-select" style="display: none;">
                                        <option value="1">Property Type</option>
                                        <option value="2">Family House</option>
                                        <option value="3">Apartment</option>
                                        <option value="3">Condo</option>
                                    </select>
                                    <div class="nice-select select single-select" tabindex="0"><span class="current">Property Type</span>
                                        <ul class="list">
                                            <li data-value="1" class="option selected">Property Type</li>
                                            <li data-value="2" class="option">Family House</li>
                                            <li data-value="3" class="option">Apartment</li>
                                            <li data-value="3" class="option">Condo</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="rld-single-select">
                                    <select class="select single-select mr-0" style="display: none;">
                                        <option value="1">Location</option>
                                        <option value="2">Los Angeles</option>
                                        <option value="3">Chicago</option>
                                        <option value="3">Philadelphia</option>
                                        <option value="3">San Francisco</option>
                                        <option value="3">Miami</option>
                                        <option value="3">Houston</option>
                                    </select>
                                    <div class="nice-select select single-select mr-0" tabindex="0"><span class="current">Location</span>
                                        <ul class="list">
                                            <li data-value="1" class="option selected">Location</li>
                                            <li data-value="2" class="option">Los Angeles</li>
                                            <li data-value="3" class="option">Chicago</li>
                                            <li data-value="3" class="option">Philadelphia</li>
                                            <li data-value="3" class="option">San Francisco</li>
                                            <li data-value="3" class="option">Miami</li>
                                            <li data-value="3" class="option">Houston</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="dropdown-filter"><span>Advanced Search</span></div>
                                <div class="col-xl-2 col-lg-2 col-md-4 pl-0">
                                    <a class="btn btn-yellow" href="#">Search Now</a>
                                </div>
                                <div class="explore__form-checkbox-list full-filter">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 py-1 pr-30 pl-0">
                                            <!-- Form Property Status -->
                                            <div class="form-group categories">
                                                <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-home"></i>Property Status</span>
                                                    <ul class="list">
                                                        <li data-value="1" class="option selected ">For Sale</li>
                                                        <li data-value="2" class="option">For Rent</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <!--/ End Form Property Status -->
                                        </div>
                                        <div class="col-lg-4 col-md-6 py-1 pr-30 pl-0 ">
                                            <!-- Form Bedrooms -->
                                            <div class="form-group beds">
                                                <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bed" aria-hidden="true"></i> Bedrooms</span>
                                                    <ul class="list">
                                                        <li data-value="1" class="option selected">1</li>
                                                        <li data-value="2" class="option">2</li>
                                                        <li data-value="3" class="option">3</li>
                                                        <li data-value="3" class="option">4</li>
                                                        <li data-value="3" class="option">5</li>
                                                        <li data-value="3" class="option">6</li>
                                                        <li data-value="3" class="option">7</li>
                                                        <li data-value="3" class="option">8</li>
                                                        <li data-value="3" class="option">9</li>
                                                        <li data-value="3" class="option">10</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <!--/ End Form Bedrooms -->
                                        </div>
                                        <div class="col-lg-4 col-md-6 py-1 pl-0 pr-0">
                                            <!-- Form Bathrooms -->
                                            <div class="form-group bath">
                                                <div class="nice-select form-control wide" tabindex="0"><span class="current"><i class="fa fa-bath" aria-hidden="true"></i> Bathrooms</span>
                                                    <ul class="list">
                                                        <li data-value="1" class="option selected">1</li>
                                                        <li data-value="2" class="option">2</li>
                                                        <li data-value="3" class="option">3</li>
                                                        <li data-value="3" class="option">4</li>
                                                        <li data-value="3" class="option">5</li>
                                                        <li data-value="3" class="option">6</li>
                                                        <li data-value="3" class="option">7</li>
                                                        <li data-value="3" class="option">8</li>
                                                        <li data-value="3" class="option">9</li>
                                                        <li data-value="3" class="option">10</li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <!--/ End Form Bathrooms -->
                                        </div>
                                        <div class="col-lg-5 col-md-12 col-sm-12 py-1 pr-30 mr-5 sld">
                                            <!-- Price Fields -->
                                            <div class="main-search-field-2">
                                                <!-- Area Range -->
                                                <div class="range-slider">
                                                    <label>Area Size</label>
                                                    <div id="area-range-rent" data-min="0" data-max="1300" data-unit="sq ft" class="ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all">
                                                        <input type="text" class="first-slider-value" disabled="">
                                                        <input type="text" class="second-slider-value" disabled="">
                                                        <div class="ui-slider-range ui-widget-header ui-corner-all" style="left: 0%; width: 100%;"></div>
                                                        <a class="ui-slider-handle ui-state-default ui-corner-all" href="#" style="left: 0%;"></a>
                                                        <a class="ui-slider-handle ui-state-default ui-corner-all" href="#" style="left: 100%;"></a>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                </div>
                                                <br>
                                                <!-- Price Range -->
                                                <div class="range-slider">
                                                    <label>Price Range</label>
                                                    <div id="price-range-rent" data-min="0" data-max="600000" data-unit="AED " class="ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all">
                                                        <input type="text" class="first-slider-value" disabled="">
                                                        <input type="text" class="second-slider-value" disabled="">
                                                        <div class="ui-slider-range ui-widget-header ui-corner-all" style="left: 0%; width: 100%;"></div>
                                                        <a class="ui-slider-handle ui-state-default ui-corner-all" href="#" style="left: 0%;"></a>
                                                        <a class="ui-slider-handle ui-state-default ui-corner-all" href="#" style="left: 100%;"></a>
                                                    </div>
                                                    <div class="clearfix"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12 py-1 pr-30">
                                            <!-- Checkboxes -->
                                            <div class="checkboxes one-in-row margin-bottom-10 ch-1">
                                                <input id="check-16" type="checkbox" name="check">
                                                <label for="check-16">Air Conditioning</label>
                                                <input id="check-17" type="checkbox" name="check">
                                                <label for="check-17">Swimming Pool</label>
                                                <input id="check-18" type="checkbox" name="check">
                                                <label for="check-18">Central Heating</label>
                                                <input id="check-19" type="checkbox" name="check">
                                                <label for="check-19">Laundry Room</label>
                                                <input id="check-20" type="checkbox" name="check">
                                                <label for="check-20">Gym</label>
                                                <input id="check-21" type="checkbox" name="check">
                                                <label for="check-21">Alarm</label>
                                                <input id="check-22" type="checkbox" name="check">
                                                <label for="check-22">Window Covering</label>
                                            </div>
                                            <!-- Checkboxes / End -->
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12 py-1 pr-30">
                                            <!-- Checkboxes -->
                                            <div class="checkboxes one-in-row margin-bottom-10 ch-2">
                                                <input id="check-23" type="checkbox" name="check">
                                                <label for="check-23">WiFi</label>
                                                <input id="check-24" type="checkbox" name="check">
                                                <label for="check-24">TV Cable</label>
                                                <input id="check-25" type="checkbox" name="check">
                                                <label for="check-25">Dryer</label>
                                                <input id="check-26" type="checkbox" name="check">
                                                <label for="check-26">Microwave</label>
                                                <input id="check-27" type="checkbox" name="check">
                                                <label for="check-27">Washer</label>
                                                <input id="check-28" type="checkbox" name="check">
                                                <label for="check-28">Refrigerator</label>
                                                <input id="check-29" type="checkbox" name="check">
                                                <label for="check-29">Outdoor Shower</label>
                                            </div>
                                            <!-- Checkboxes / End -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                <!--/ End Search Form -->
                <section class="headings-2 pt-0">
                    <div class="pro-wrapper">
                        <div class="detail-wrapper-body">
                            <div class="listing-title-bar">
                                <div class="text-heading text-left">
                                    <p class="font-weight-bold mb-0 mt-3">{{$properties->total() ?? 0  }} Search results</p>
                                </div>
                            </div>
                        </div>
                        <div class="cod-pad single detail-wrapper mr-2 mt-0 d-flex justify-content-md-end align-items-center">
                            <div class="input-group border rounded input-group-lg w-auto mr-4">
                                <label class="input-group-text bg-transparent border-0 text-uppercase letter-spacing-093 pr-1 pl-3" for="inputGroupSelect01"><i class="fas fa-align-left fs-16 pr-2"></i>Sortby:</label>
                                <select class="form-control border-0 bg-transparent shadow-none p-0 selectpicker sortby" data-style="bg-transparent border-0 font-weight-600 btn-lg pl-0 pr-3" id="inputGroupSelect01" name="sortby">
                                    <option selected="">Recent</option>
                                    <option value="2">Price(low to high)</option>
                                    <option value="3">Price(high to low)</option>
                                </select>
                            </div>
                            <!-- <div class="sorting-options">
                                <a href="properties-full-list-1.html" class="change-view-btn lde"><i class="fa fa-th-list"></i></a>
                                <a href="#" class="change-view-btn active-view-btn"><i class="fa fa-th-large"></i></a>
                            </div> -->
                        </div>
                    </div>
                </section>
                <!-- Block heading end -->
                <div class="row featured portfolio-items">
                    @if($properties->total())
                    @foreach($properties as $prop)
                    <div class="item col-lg-4 col-md-6 col-xs-12 landscapes sale">
                        <div class="project-single" data-aos="fade-up">
                            <div class="project-inner project-head">
                                <div class="project-bottom">
                                    <h4><a href="{{url('detail')}}/{{$prop->slug}}">View Property</a><span class="category">{{$prop->category->name}}</span></h4>
                                </div>
                                <div class="homes">
                                    
                                    <a href="{{url('detail')}}/{{$prop->slug}}" class="homes-img">
                                        @if($prop->feature)
                                        <div class="homes-tag button alt featured">Featured</div>
                                        @endif
                                        <div class="homes-tag button alt sale">For {{$prop->type}}</div>
                                        <div class="homes-price">{{$prop->category->name}}</div>
                                        <img src="{{url('assets/images/property')}}/{{$prop->feature_image}}" alt="home-1" class="img-responsive property-img">
                                    </a>
                                </div>
                                <div class="button-effect">
                                    <!-- <a href="single-property-1.html" class="btn"><i class="fa fa-link"></i></a> -->
                                    <!-- <a href="https://www.youtube.com/watch?v=2xHQqYRcrx4" class="btn popup-video popup-youtube"><i class="fas fa-video"></i></a> -->
                                    <a href="javascript:void(0)" class="img-poppu btn"><i class="fa fa-photo"></i></a>
                                </div>
                            </div>
                           
                            <div class="homes-content">
                                
                                <h3><a href="{{url('detail')}}/{{$prop->slug}}">{{$prop->name ?? '' }}</a></h3>
                                <p class="homes-address mb-3">
                                    <a href="single-property-1.html">
                                        <i class="fa fa-map-marker"></i><span>{{$prop->location->name ?? '' }},{{$prop->region->name ?? '' }}</span>
                                    </a>
                                </p>
                               
                                <ul class="homes-list clearfix pb-3">
                                    <li class="the-icons">
                                        <i class="flaticon-bed mr-2" aria-hidden="true"></i>
                                        <span>{{$prop->bed}} Bedrooms</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-bathtub mr-2" aria-hidden="true"></i>
                                        <span>{{$prop->bath}} Bathrooms</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-square mr-2" aria-hidden="true"></i>
                                        <span>{{$prop->size}} sq ft</span>
                                    </li>
                                    <li class="the-icons">
                                        <i class="flaticon-car mr-2" aria-hidden="true"></i>
                                        <span>{{$prop->garage}} Garages</span>
                                    </li>
                                </ul>
                               
                                <div class="price-properties">
                                    <h3 class="title mt-3">
                                <a href="{{url('detail')}}/{{$prop->slug}}">AED  {{ number_format($prop->price, 0, '.', ',') }}</a>
                                </h3>
                                    <div class="compare">
                                        <!-- <a href="#" title="Compare">
                                            <i class="fas fa-exchange-alt"></i>
                                        </a> -->
                                        <div class="mobile-social-share btn-group share-group">
                                            <a data-toggle="dropdown" href="#" title="Share">
                                                <i class="fas fa-share-alt"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                    <li>
                        <a href="#" class="btn btn-twitter">
                            <i class="fa fa-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="btn btn-facebook">
                            <i class="fa fa-facebook"></i>
                        </a>
                    </li>                    
                    <li>
                        <a href="#" class="btn btn-linkedin">
                            <i class="fa fa-linkedin"></i>
                        </a>
                    </li>                   
                    <li>
                        <a class="btn btn-mail">
                            <i class="fa fa-envelope"></i>
                        </a>
                    </li>
                </ul>
                                        </div>
                                        <a href="javascript:void(0)" class="wishlists" title="wishlist" data-id="{{$prop->id}}">
                                            <i class="fa fa-heart-o"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="buttons-properties">
                                    <a  href="tel:{{$prop->user->contact_no ?? ''}}" target="_blank" class="btn btn-outline-primary">&nbsp;&nbsp;<i class="fa fa-phone"></i>&nbsp; Call&nbsp;&nbsp;</a>
                                    <a  href="mailto:{{$prop->user->email}}" target="_blank" class="btn btn-outline-secondary">&nbsp;<i class="fa fa-envelope"></i>&nbsp; Email&nbsp;</a>
                                    <a  href="https://wa.me/{{$prop->user->whatsapp_no}}" target="_blank" class="btn btn-outline-success"><i class="fa fa-whatsapp"></i>&nbsp; WhatsApp</a>
                                </div> 
                                   <div class="footer">
                                    <a href="{{url('agent')}}/{{md5($prop['user']['id'])}}">
                                        @if(!empty($prop->user->profile_image))
                                        <img src="{{url('assets/images/profile')}}/{{$prop->user->profile_image}}" width="40">
                                        @else
                                         <img src="{{url('assets/images/profile/profile.png')}}" width="40">
                                        @endif
                                         
                                    </a>
                                    <span>
                                <i class="fa fa-calendar"></i> {{timeAgo($prop->created_at)}}
                            </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                   
              
                </div>
                <nav aria-label="..." class="pt-3">
                {{ $properties->links('vendor.pagination.bootstrap-4') }}
                    <!-- <ul class="pagination grid-3">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul> -->
                </nav>
            </div>
        </section>

@endsection

@push('scripts')
      <script>
        $(function(){
            $(".dropdown-filter").on('click', function() {

                $(".explore__form-checkbox-list").toggleClass("filter-block");

                });
        });
      </script>
      <script>
        $(function(){
              $(document).on('click', '.home-btn-type', function(e){
              e.preventDefault();
                // Remove 'active' class from all buttons
                $('.home-btn-type').removeClass('active');
                
                // Add 'active' class to the clicked button
                $(this).addClass('active');
            });
            $(document).on('click', '.home-search-btn', function(e){
              e.preventDefault();
              let location = $('.property-locations').val();
              let category = $('.property-type').val();
              let keysearch = $('.property-keysearch').val();
              let  type = $('.home-btn-type.active').data('type');
             
              
              let form = `<form class="home-page-search-form" action="properties">
                  <input type="hidden" name="location" value="${location}">
                   <input type="hidden" name="p-type" value="${category}">
                    <input type="hidden" name="q" value="${keysearch}">
                     <input type="hidden" name="type" value="${type}">
              </form>
              `;
              $('body').append(form);
              $('body').find('.home-page-search-form').submit();
              //alert('test');
            });
            // $(document).on('click', '.home-search-btn', function(e){
            //   e.preventDefault();
            //   let location = $('.property-locations').val();
            //   let category = $('.property-type').val();
            //   let keysearch = $('.property-keysearch').val();
            //   let  type = $('.home-btn-type').val();
             
              
            //   let form = `<form class="home-page-search-form" action="properties">
            //       <input type="hidden" name="location" value="${location}">
            //        <input type="hidden" name="p-type" value="${category}">
            //         <input type="hidden" name="q" value="${keysearch}">
            //          <input type="hidden" name="type" value="${type}">
            //   </form>
            //   `;
            //   $('body').append(form);
            //   $('body').find('.home-page-search-form').submit();
            //   //alert('test');
            // });
        });
      </script>
@endpush