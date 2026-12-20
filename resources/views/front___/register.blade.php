@auth
<script type="text/javascript">
  window.location.href = "{{url('dashboard')}}"
</script>
@endauth
  @extends('front.layouts.front-layouts')

  @section('content')
  <style type="text/css">
      .error, .error-msg{
        color:red;
        font-size:14px;
      }

  </style>

  <section class="course-sign-form-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="course-sign-in">
                    <div class="sign-form">
                        <div class="bd-section-title-wrapper">
                            <h2 class="sign-form-title">Join Us Today!</h2>
                            <p class="sign-desc">Create your account and step into a world filled with
                                endless possibilities.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="sign-form-wrapper">
                    <div class="sign-form-logo">
                        <a href="{{url('/')}}"><img src="{{asset('/')}}assets/front/images/logo.png" alt="logo"></a>
                    </div>
                    <h3 class="sign-in-title">Sign Up</h3>
                    <p class="subtitle">Join us by creating a free account</p>
                    <form action="" method="POST" class="register-form">
                        @csrf
                        <div class="form-input-box error-parent">
                            <div class="form-input-title">
                                <label for="name">Full Name<span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input type="text" id="name" name="name" placeholder="Full Name">
                            </div>
                            <div class="error-msg"></div>
                        </div>
                        <div class="form-input-box error-parent">
                            <div class="form-input-title">
                                <label for="emailAddress">Email Address <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input type="email" id="emailAddress" name="email" placeholder="Email Address">
                            </div>
                            <div class="error-msg"></div>
                        </div>
                           <div class="form-input-box error-parent">
                            <div class="form-input-title">
                                <label for="username">Username <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input type="text" id="username" name="username" placeholder="Username">
                            </div>
                            <div class="error-msg"></div>
                        </div>
                        <div class="form-input-box error-parent">
                            <div class="form-input-title">
                                <label for="password">Password <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input type="password" id="password" name="password" placeholder="Your Password">
                            </div>
                            <div class="error-msg"></div>
                        </div>
                           <div class="form-input-box error-parent">
                            <div class="form-input-title">
                                <label for="confirm_password">Confirm Password <span>*</span></label>
                            </div>
                            <div class="form-input">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                            </div>
                            <div class="error-msg"></div>
                        </div>
                      <!--   <div class="sign-option">
                            <div class="checkout-option">
                                <input id="rememberMe" type="checkbox">
                                <label for="rememberMe">Remember me</label>
                            </div>
                            <div class="sign-forgot">
                                <a href="forgot.html" class="sign-link">Forgot Password?</a>
                            </div>
                        </div> -->
                        <div class="">
                            <input type="submit" name="submit" value="Sign Up" class="sign-btn">
                           <!--  <a href="login.php">Sign Up</a> -->
                        </div>
                        <div class="res-msg"></div>
                    </form>
                    <!-- <div class="bd-alter-sign">
                        <button><span class="btn-icon"><i class="fa-brands fa-facebook"></i></span>Facebook</button>
                        <button><span class="btn-icon"><i class="fa-brands fa-google"></i></span>Google</button>
                    </div> -->
                    <div class="bd-sign-up-label">
                       Already have an account?<a href="{{url('login')}}" class="sign-link"> Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
  @endsection
  @push('scripts')
  <script type="text/javascript">
   $(function() {

      $.validator.addMethod("lettersonly", function (value, element) {
        return this.optional(element) || /^[a-zA-Z ]+$/i.test(value);
    }, "Letters only please");
    $.validator.addMethod("passwordFormatCheck", function (value, element) {
        return this.optional(element) || /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9a-zA-Z].{7,16}$/i.test(value);
    }, "Passwords are 8-16 characters with uppercase letters, lowercase letters and at least one number.");
    $.validator.addMethod("alphanumericTest", function (b, a) {
        return this.optional(a) || (b.match(/([a-zA-Z])/) && b.match(/([0-9])/))
    }, "Enter Mix characters with uppercase letters, lowercase letters");
    $.validator.addMethod("noSpace", function (b, a) {
        return b.indexOf(" ") < 0 && b !== ""
    }, "Enter without any spaces .");

    $.validator.addMethod("ispwdsplchar", function (b, a) {
        return this.optional(a) || /[A-Za-z0-9!@#$%^&*()_]{8,14}$/.test(b)
    }, "Enter Mix characters with uppercase letters, lowercase letters and special characters");
    $.validator.addMethod("isSpecialChars", function (b, a) {
        return this.optional(a) || /^[0-9a-zA-Z- ,_@.#&\/-\\s]+$/.test(b)
    }, "Special Characters are not allowed");

    $.validator.addMethod('ContainsAtLeastOneDigit', function (value) {
        return /[0-9]/.test(value);
    }, 'At least one digit.');
    $.validator.addMethod('ContainsAtLeastOnesymbole', function (value) {
        return /[$@$!%*?&]/.test(value);
    }, 'Your password must contain at least one special characters.');

    $.validator.addMethod('ContainsAtLeastOneCapitalLetter', function (value) {
        return /[A-Z]/.test(value);
    }, 'Your password must contain at least one capital letter.');
    $.validator.addMethod('ContainsAtLeastOnesmallLetter', function (value) {
        return /[a-z]/.test(value);
    }, 'Your password must contain at least one small letter.');
    $.validator.addMethod("emailFormat", function (b, a) {
        return this.optional(a) || /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z]{2,4}$/.test(b)
    }, "This E-Mail id has Invalid Format.");

    $.validator.addMethod("greaterThanEqualToDate", function (value, element, params) {
        if (!/Invalid|NaN/.test(new Date(value))) {
            return new Date(value) >= new Date($(params).val());
        }
        return isNaN(value) && isNaN($(params).val()) || (Number(value) >= Number($(params).val()));
    }, "Must be greater or equal to Today's Date.");

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.register-form').validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true ,
                remote: {
                    url: "{{route('front.validateEmail')}}",
                    type: "get",
                    data: {
                        email: function() {
                            return $("#email").val();
                        }
                    }
                }
            },
            username: {
                required: true,
                noSpace:true,
                remote: {
                    url: "{{route('front.validateUsername')}}",
                    type: "get",
                    data: {
                        username: function() {
                            return $("#username").val();
                        }
                    }
                }
            },
            password: {
                required: true,
                noSpace:true
            },
            confirm_password: {
                equalTo: '#password'
            },
            terms: {
                required: true
            }
        },
        messages: {
            username: {
                remote: "Username already in use."
            }
        },
        submitHandler: function(form) {
            var _this = $(form); // Capture the form context
            var form_data = _this.serialize(); // Serialize form data

            $.ajax({
                type: 'POST',
                url: "{{route('front.userRegister')}}",
                data: form_data,
                beforeSend: function() {
                    _this.find('[type="submit"]').prop('disabled', true);
                    _this.find('.loading').show();
                },
                success: function(response) {
                    console.log('Response:', response);
                    if (response.status) {
                        $('.res-msg').html(`<span class="success">${response.msg}</span>`);
                        _this[0].reset();
                    }
                    let errors = response.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            _this.find(`[name="${key}"]`).closest('.error-parent').find('.error-msg').text(value[0]);
                        });
                    }
                },
                complete: function() {
                    _this.find('[type="submit"]').prop('disabled', false);
                    _this.find('.loading').hide();
                }
            });
            return false; // Prevent default form submission
        }
    });
});

  </script>
  @endpush