@extends('frontend.layout.app')

@section('title', 'Register')

@section('content')


<style>
.register-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 85vh;
    background: linear-gradient(135deg, #fdf9f7, #fff);
    padding: 40px 20px;
}
.register-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 450px;
    padding: 40px 35px;
    animation: fadeInUp 0.6s ease-in-out;
}
.register-card h2 {
    font-family: "Fontspring", sans-serif;
    color: #491c0a;
    text-align: center;
    font-size: 32px;
    margin-bottom: 10px;
}
.register-card p {
    text-align: center;
    color: #555;
    font-size: 15px;
    margin-bottom: 25px;
}
.register-card .form-group {
    position: relative;
    margin-bottom: 18px;
}
.register-card input {
    width: 100%;
    padding: 12px 45px 12px 15px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 15px;
    font-family: 'Poppins';
    transition: 0.3s ease;
}
.register-card input:focus {
    border-color: #491c0a;
    box-shadow: 0 0 8px rgba(73,28,10,0.1);
}
.register-card .form-group i.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #999;
    font-size: 18px;
}
.register-btn {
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
.register-btn:hover {
    background: #f08a24;
}
.register-footer {
    text-align: center;
    margin-top: 20px;
}
.register-footer a {
    color: #491c0a;
    font-weight: 500;
    text-decoration: none;
}
.register-footer a:hover {
    color: #f08a24;
}
.text-danger {
    font-size: 13px;
    margin-top: 3px;
}

/* Animation */
@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 480px) {
  .register-card {padding: 30px 20px;}
  .register-card h2 {font-size: 26px;}
}
</style>

<section class="register-wrapper">
  <div class="register-card">
    <h2>Create Account</h2>
    <p>Join us today — it’s fast and easy!</p>

    <form id="registerForm" method="POST" action="{{ route('register') }}">
      @csrf

      <div class="form-group">
        <input type="text" name="name" id="name" placeholder="Full Name">
        <div class="name_error text-danger"></div>
      </div>

      <div class="form-group">
        <input type="email" name="email" id="email" placeholder="Email Address">
        <div class="email_error text-danger"></div>
      </div>

      <div class="form-group">
        <input type="text" name="phone" id="phone" placeholder="Phone Number (10 digits)">
        <div class="phone_error text-danger"></div>
      </div>

      <div class="form-group">
        <input type="password" name="password" id="password" placeholder="Password (min 6 characters)">
        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        <div class="password_error text-danger"></div>
      </div>

      <div class="form-group">
        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password">
        <i class="fas fa-eye toggle-password" id="toggleConfirmPassword"></i>
        <div class="password_confirmation_error text-danger"></div>
      </div>

      <button type="submit" class="register-btn">Sign Up</button>

      <div class="register-footer mt-3">
        <span>Already have an account? <a href="{{ route('login') }}">Login</a></span>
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

$('#toggleConfirmPassword').on('click', function() {
  const input = $('#password_confirmation');
  const type = input.attr('type') === 'password' ? 'text' : 'password';
  input.attr('type', type);
  $(this).toggleClass('fa-eye fa-eye-slash');
});

$('#registerForm').on('submit', function(e) {
  e.preventDefault();
  $('.text-danger').text('');

  const name = $('#name').val().trim();
  const email = $('#email').val().trim();
  const phone = $('#phone').val().trim();
  const password = $('#password').val().trim();
  const confirmPassword = $('#password_confirmation').val().trim();

  let hasError = false;

  // Name validation
  if (name === '') {
    $('.name_error').text('Full name is required.');
    hasError = true;
  }

  // Email validation
  if (email === '') {
    $('.email_error').text('Email is required.');
    hasError = true;
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    $('.email_error').text('Enter a valid email address.');
    hasError = true;
  }

  // Phone validation (must be 10 digits, start with 5-9)
  if (phone === '') {
    $('.phone_error').text('Phone number is required.');
    hasError = true;
  } else if (!/^[5-9][0-9]{9}$/.test(phone)) {
    $('.phone_error').text('Enter a valid 10-digit phone number.');
    hasError = true;
  }

  // Password validation
  if (password === '') {
    $('.password_error').text('Password is required.');
    hasError = true;
  } else if (password.length < 6) {
    $('.password_error').text('Password must be at least 6 characters.');
    hasError = true;
  }

  // Confirm Password validation
  if (confirmPassword === '') {
    $('.password_confirmation_error').text('Please confirm your password.');
    hasError = true;
  } else if (password !== confirmPassword) {
    $('.password_confirmation_error').text('Passwords do not match.');
    hasError = true;
  }

  if (hasError) return;

  const formData = $(this).serialize();
  $('.register-btn').text('Creating...').prop('disabled', true);

  $.ajax({
    url: $(this).attr('action'),
    type: 'POST',
    data: formData,
    success: function(response) {
      Swal.fire({
        icon: 'success',
        title: 'Account created successfully!',
        text: response.message || 'Welcome aboard!',
        timer: 1500,
        showConfirmButton: false
      });
      setTimeout(() => location.reload(), 1600);
    },
    error: function(xhr) {
      $('.register-btn').text('Sign Up').prop('disabled', false);
      if (xhr.status === 422 && xhr.responseJSON?.errors) {
        $.each(xhr.responseJSON.errors, function(field, messages) {
          $('.' + field + '_error').text(messages[0]);
        });
      } else if (xhr.status === 409) {
        Swal.fire({
          icon: 'error',
          title: 'Email already exists',
          text: 'Try logging in instead.'
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Registration Failed',
          text: 'Please try again later.'
        });
      }
    }
  });
});
</script>
@endsection
