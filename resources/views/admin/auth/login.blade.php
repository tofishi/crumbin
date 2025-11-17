@extends('admin.auth.layout.app')

@section('content')
  <style>
     input:-webkit-autofill{
        -webkit-text-fill-color:white !important;
      }
    .error {
        color: red;
        font-size: 14px;
        min-height: 20px; /* ✅ prevent layout jump */
        display: block;
        transition: all 0.3s ease-in-out;
    }

    .success {
        color: green;
        margin-top: 10px;
    }
    .card{
           background: rgba(0, 0, 0, 0.4);
    border: 1px solid white;
    border-radius: 40px;
    }
    .btn-primary{
      background:black;
      color:white;
       border-radius: 40px;
    padding: 12px;
    width: 70%  !important;
    }

    .btn-primary:hover{
background:   #C8191A
    }
 .mb-1{
     color: white;
    text-align: center;
    font-size: 35px;
    padding-bottom: 40px;

 }
 .form-control{
background:  #ffffff4f;
color:white !important;
    
    border-radius: 40px;
    padding: 8px;
    padding-left:30px !important
 }
 .form-control:focus{
color:white !important;
    border-radius: 40px;
    padding: 8px;
 }
 .form-label, .col-form-label {
    color: white;
}
.mb-6{
  margin-top:20px;
      display: flex;
    justify-content: center;

}
 
</style>
    <div class="container-xxl" style="background-image: url('admin/img/custome/back.jpg'); background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    height: 100vh;
    margin: 0; 
   
    ">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6">
          <!-- Login -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
                 <span class="app-brand-logo demo" style="">
          <img src="{{ asset('admin/img/logo/light-logo.png') }}" style="width:100%">
      </span>
              <div class="app-brand justify-content-center mb-6">
                <a href="" class="app-brand-link">                  
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-1">Login</h4>
              <!-- <p class="mb-6">Please sign-in to your account and start the adventure</p> -->

              <form id="login" class="mb-4"  method="POST">
                @csrf
                <div class=" form-control-validation">
                  <!-- <label for="email" class="form-label">Email or Username</label> -->
                  <input
                    type="text"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="Email ID"
                    autofocus />
                    <div class="error email_error"></div>
                </div>
                
                <div class=" form-password-toggle form-control-validation">
                  <!-- <label class="form-label" for="password">Password</label> -->
                  
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password" />
                      
                  
                  <div class="error password_error"></div>
                </div>
                
                <!-- <div class="my-8">
                  <div class="d-flex justify-content-between">
                    <div class="form-check mb-0 ms-2">
                      <input class="form-check-input" type="checkbox" id="remember-me" />
                      <label class="form-check-label" for="remember-me"> Remember Me </label>
                    </div>
                    <a href="auth-forgot-password-basic.html">
                      <p class="mb-0">Forgot Password?</p>
                    </a>
                  </div>
                </div> -->
                <div class="mb-6">
                  <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
                </div>
              </form>
              <div class="success" style="margin-top: 10px;"></div>
              </div>
            </div>
          </div>
          <!-- /Login -->
        </div>
      </div>
    </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@endsection
