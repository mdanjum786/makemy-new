
@extends('front.layouts.front-layouts')

@section('content')

<link rel="stylesheet" id="color33" href="{{asset('assets/front')}}/css/default.css">
<!--<section class="headings">-->
<!--            <div class="text-heading text-center">-->
<!--                <div class="container">-->
<!--                    <h1>Contact Us</h1>-->
<!--                    <h2><a href="{{url('/')}}">Home </a> &nbsp;/&nbsp; Contact Us</h2>-->
<!--                </div>-->
<!--            </div>-->
<!--        </section>-->


          
        <div class="breadcumb-area two d-flex">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-12">
				<div class="breadcumb-content text-center">
					<div class="breadcumb-title">
						<h4>Contact Us</h4>
					</div>
					<ul>
						<li><a href="{{url('/')}}">Home <span><i class="fa-solid fa-arrow-right-long"></i></span></a></li>
						<li>/ <a href="{{url('/')}}">Home </a> &nbsp;/&nbsp; Contact Us</li>
					</ul>
				</div>
			</div>
		</div>
		<div class="bread-shape">
			<img src="{{asset('/')}}assets/front/images/inner-img/book-hand.png" alt="book">
		</div>
		<div class="bread-dot2">
			<img src="{{asset('/')}}assets/front/images/inner-img/bread-dot.png" alt="dot">
		</div>
	</div>
</div>

        <section class="contact-us py-5">
            <div class="container">
                
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        
                        <form id="contactform" class="contact-form p-3 card" name="contactform" method="post" novalidate="novalidate">
                            <h3 class="mb-4">Contact Us</h3>
                            <div id="success " class="successform d-none">
                                <p class="alert alert-success font-weight-bold" role="alert">Your message was sent successfully!</p>
                            </div>
                            <div id="error" class="errorform mb-3">
                                <p>Something went wrong, try refreshing and submitting the form again.</p>
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" required="" class="form-control input-custom input-full" name="name" placeholder="First Name" aria-required="true">
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" required="" class="form-control input-custom input-full" name="lastname" placeholder="Last Name" aria-required="true">
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" class="form-control input-custom input-full" name="email" placeholder="Email">
                            </div>
                            <div class="form-group mb-3">
                                <textarea class="form-control textarea-custom input-full" id="ccomment" name="message" required="" rows="8" placeholder="Message" aria-required="true"></textarea>
                            </div>
                            <button type="submit" id="submit-contact" class="btn btn-primary btn-lg">Submit</button>
                        </form>
                    </div>
                    <div class="col-lg-4 col-md-12 bgc">
                        <div class="call-info mb-3">
                            <h3>Contact Details</h3>
                            <p class="mb-5">Please find below contact details and contact us today!</p>
                            <ul>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                                        <p class="in-p">{{$config_data->address}}</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-phone" aria-hidden="true"></i>
                                        <p class="in-p">{{$config_data->phone_no}}</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="info">
                                        <i class="fa fa-envelope" aria-hidden="true"></i>
                                        <p class="in-p ti">{{$config_data->email}}</p>
                                    </div>
                                </li>
                             <!--    <li>
                                    <div class="info cll">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        <p class="in-p ti">8:00 a.m - 9:00 p.m</p>
                                    </div>
                                </li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection

@push('scripts')


@endpush