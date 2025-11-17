@extends('frontend.layout.app')

@section('title', 'Login')

@section('content')


<style>
.login-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 85vh;
    background: linear-gradient(135deg, #fdf9f7, #fff);
    padding: 40px 20px;
}
.login-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 420px;
    padding: 40px 35px;
    animation: fadeInUp 0.6s ease-in-out;
    position: relative;
}
.login-card h2 {
    font-family: "Fontspring", sans-serif;
    color: #491c0a;
    text-align: center;
    font-size: 32px;
    margin-bottom: 15px;
}
.login-card p {
    text-align: center;
    color: #555;
    font-size: 15px;
    margin-bottom: 30px;
}
.login-card .form-group {
    position: relative;
    margin-bottom: 20px;
}
.login-card input {
    width: 100%;
    padding: 12px 45px 12px 15px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 15px;
    font-family: 'Poppins';
    transition: 0.3s ease;
}
.login-card input:focus {
    border-color: #491c0a;
    box-shadow: 0 0 8px rgba(73,28,10,0.1);
}
.login-card .form-group i.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #999;
    font-size: 18px;
}
.login-btn {
    width: 100%;
    background: #491c0a;
    color: #fff;
    font-size: 16px;
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-family: 'Poppins';
    cursor: pointer;
    transition: all 0.3s ease;
}
.login-btn:hover {
    background: #f08a24;
}
.login-footer {
    text-align: center;
    margin-top: 20px;
}
.login-footer a {
    color: #491c0a;
    font-weight: 500;
    text-decoration: none;
}
.login-footer a:hover {
    color: #f08a24;
}

/* Animation */
@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 480px) {
  .login-card {padding: 30px 20px;}
  .login-card h2 {font-size: 26px;}
}
</style>

<section class="login-wrapper">
  <div class="login-card">
    <h2>Welcome Back</h2>
    <p>Login to your account to continue</p>

    <form id="loginForm" method="POST" action="{{ url('login') }}">
      @csrf

      <div class="form-group">
        <input type="email" name="email" id="email" placeholder="Email Address">
        <div class="email_error text-danger small mt-1"></div>
      </div>

      <div class="form-group">
        <input type="password" name="password" id="password" placeholder="Password">
        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        <div class="password_error text-danger small mt-1"></div>
      </div>

      <button type="submit" class="login-btn">Login</button>

      <div class="login-footer mt-3">
        <a href="{{ url('password.request') }}">Forgot Password?</a> <br>
        <span>Don't have an account? <a href="{{ url('register') }}">Register</a></span>
      </div>
    </form>
  </div>
</section>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#togglePassword').on('click', function() {
  const input = $('#password');
  const type = input.attr('type') === 'password' ? 'text' : 'password';
  input.attr('type', type);
  $(this).toggleClass('fa-eye fa-eye-slash');
});

$('#loginForm').on('submit', function(e) {
  e.preventDefault();
  $('.text-danger').text(''); // clear old errors

  const email = $('#email').val().trim();
  const password = $('#password').val().trim();
  let hasError = false;

  // Email validation
  if (email === '') {
    $('.email_error').text('Email is required.');
    hasError = true;
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    $('.email_error').text('Enter a valid email address.');
    hasError = true;
  }

  // Password validation
  if (password === '') {
    $('.password_error').text('Password is required.');
    hasError = true;
  }

  if (hasError) return;

  const formData = $(this).serialize();
  $('.login-btn').text('Logging in...').prop('disabled', true);

  $.ajax({
    url: $(this).attr('action'),
    type: 'POST',
    data: formData,
    success: function(response) {
      Swal.fire({
        icon: 'success',
        title: 'Welcome back!',
        text: response.message || 'Login successful.',
        timer: 1500,
        showConfirmButton: false
      });
      setTimeout(() => location.reload(), 1600);
    },
    error: function(xhr) {
      $('.login-btn').text('Login').prop('disabled', false);
      if (xhr.status === 401 || xhr.status === 422) {
        Swal.fire({
          icon: 'error',
          title: 'Invalid email or password',
          text: 'Please try again.'
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Login Failed',
          text: 'Something went wrong. Please try again later.'
        });
      }
    }
  });
});
</script>
@endsection
