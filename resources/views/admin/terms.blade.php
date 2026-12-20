
@extends('admin.layouts.master-layouts')
@section('title', 'Term & Condition')

@section('content')
<style type="text/css">
  .error-msg{
    color:red;
    font-weight: 500;
  }
</style>
<style>
        #preview {
            width: 200px;
            height: 200px;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        img {
            max-width: 100%;
            max-height: 100%;
        }
    </style>
  <div style="display:flex;justify-content: space-between;">
  <h5>Term & Condition</h5>
  <!-- <a href="{{route('admin.amenity.list')}}" class="btn btn-primary">View Amenity</a> -->
  </div>

<hr>



<form class="form" id="add-amenity-form">
  @csrf




<!--   <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Email</label>
        <input type="text" name="email" id="fileInput" class="form-control"  placeholder="Email">
        <div id="preview">Image Preview</div>
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div> -->

    <div class="form-group">
    <div class="form-row">
      <div class="col error-parent">
        <label>Term & Condition</label>
        <textarea name="terms" id="about-us" class="form-control" placeholder="Term & Condition" rows="5">{{$term->terms ?? '' }}</textarea>
        <!-- <div id="preview">Image Preview</div> -->
        <div class="error-msg"></div>
      </div>
      
    </div>
  </div>




  <div class="form-group">
    <div class="form-row">
      <div class="col">
        <input type="submit" name="submit" value="Submit" class="btn btn-primary btn-submit">
      </div>
    </div>
  </div>
</form>
@endSection();
@push('custom-scripts')
   
   <script type="text/javascript">
    $(function(){

      $('#about-us').summernote({
        height:300
      });
      
      $(document).on('submit', '#add-amenity-form', function(e){
        e.preventDefault();
        var formData = new FormData(this);
      let _this = $(this);
        $.ajax({
          type:'POST',
          url : "{{route('admin.update-term')}}",
          data: formData,
        cache: false,
        contentType: false,
        processData: false,
          beforeSend:function(){
            $('.btn-submit').prop('disabled', true);
            $('.btn-submit').val('Please Wait...');
          },
          success:function(res){
            //Swal.fire(res.msg);
            if(res.status){
              Swal.fire({
              icon: "success",
              title: "Success",
              text: res.msg,
             // footer: '<a href="#">Why do I have this issue?</a>'
            });
              //$('#add-amenity-form')[0].reset();
            //$('#preview').html('Image Preview')
            }else{
              Swal.fire({
              icon: "error",
              title: "Oops...",
              text: res.msg,
             // footer: '<a href="#">Why do I have this issue?</a>'
            });
              if(res.errors){
                $.each(res.errors, function(name, error){
                console.log(name, error);
                _this.find(`[name="${name}"]`)
                .closest('.error-parent')
                .find('.error-msg').html(error[0]);
              });
              }
            }
          },
          complete:function(){
            $('.btn-submit').prop('disabled', false);
            $('.btn-submit').val('Submit');
          }
        }); 
      });

       $('#fileInput').on('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview').html('<img src="' + e.target.result + '" alt="Image Preview">');
                }
                reader.readAsDataURL(file);
            } else {
                $('#preview').html('Image Preview');
            }
        });
    });

   </script>
@endpush