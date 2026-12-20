  @extends('front.layouts.front-layouts')
  @section('content')


<div class="main-page-wrapper" style="position:relative">
	 
	<section class="dash_board pb-4 bg-light">
	    <div class="container">
	        <div class="row">
	            <div class="col-4"> 
	            	<!-- 
		=============================================
				Dashboard Aside Menu
		============================================== 
		-->
		@include('front.user.user-sidebar')
		</div>
		<!-- /.dash-aside-navbar -->
 <div class="col-8">
		<!-- 
		=============================================
			Dashboard Body
		============================================== 
		-->
		<div class="dashboard-body ">
			<div class="position-relative">
			 
				<div class="row d-flex pt-50 lg-pt-10">
					<div class="col-xl-12 col-lg-12 p-3 d-flex flex-column">
						 <div class="bg-white p-3 card-box border-20">
                   
                    <form action="#">
                        <div  class="user_pro d-flex justify-content-between align-items-center">
                             <div>
                                 <h4 class="dash-title-three mb-0">Edit &amp; Update</h4>
                              <a href="#" class="fw-500 text-primary chng-pass">Change Password</a>
                             </div>
                             <img src="https://makecarrier.maalaxmielectrical.com/assets/images/course/course-feature_image1749379545.png" width="150" height="150px">
                        </div>
                        <div class="row mb-4">
                            <div class="col-lg-6">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="">First Name</label>
                                    <input type="text" placeholder="Rashed">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-lg-6">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="">Last Name</label>
                                    <input type="text" placeholder="Kabir">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-12">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="">Email</label>
                                    <input type="email" placeholder="rshakbair365@gmal.com">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-12">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="">Phone Number</label>
                                    <input type="tel" placeholder="+810 321 889 021">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <!--<div class="col-12">-->
                            <!--    <div class="dash-input-wrapper mb-20">-->
                            <!--        <label for="">Password</label>-->
                            <!--        <input type="password">-->

                            <!--        <div class="info-text d-sm-flex align-items-center justify-content-between mt-5">-->
                            <!--            <p class="m0">Want to change the password? <a href="candidate-dashboard-settings(pass-change).html" class="fw-500">Click here</a></p>-->
                            <!--            <a href="candidate-dashboard-settings(pass-change).html" class="fw-500 chng-pass">Change Password</a>-->
                            <!--        </div>-->
                            <!--    </div>-->
                                <!-- /.dash-input-wrapper -->
                            <!--</div>-->
                        </div>

                        <div class="button-group d-inline-flex align-items-center mt-30">
                            <a href="#" class="dash-btn-two tran3s me-3 rounded-3">Save</a>
                            <a href="#" class="dash-cancel-btn tran3s">Cancel</a>
                        </div>	
                    </form>
                </div>
					</div>
					 
				</div>
			</div>
		</div>
		<!-- /.dashboard-body -->
	        </div>
	        </div>
	    </div>
	</section>
 
	</div> 

           
  @endsection
@push('scripts')
@endpush