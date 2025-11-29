<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('backend/asset/css/main.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backend/asset/css/progress.css')}}">
    
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <title>Shurjo Mukhi Login Form</title>
  </head>
  <body>
    <section class="material-half-bg">
      <div class="cover"></div>
    </section>
    <section class="login-content">
      <div class="logo">
        <h1>Vali</h1>
      </div>
      <div class="login-box">
        <form class="login-form" action="index.html">
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>SIGN IN</h3>
          <div class="form-group">
            <label class="control-label">USER EMAIL</label>
            <input class="form-control" type="email" id="email" placeholder="Email" autofocus>
          </div>
          <div class="form-group">
            <label class="control-label">PASSWORD</label>
            <input class="form-control" type="password" id="password" placeholder="Password">
          </div>
          <div class="form-group">
            <div class="utility">
              <div class="animated-checkbox">
                <label>
                  <p class="semibold-text mb-2"><a href="{{url('/registration-page')}}" >Sign Up</a></p>
                </label>
              </div>
              <p class="semibold-text mb-2"><a href="{{url('/otp-send')}}" >Forgot Password ?</a></p>
            </div>
          </div>
          <div class="form-group btn-container">
            <button type="button" class="btn btn-primary btn-block" onclick="SubmitLogin()"><i class="fa fa-sign-in fa-lg fa-fw"></i>SIGN IN</button>
          </div>
        </form>
        <form class="forget-form" >
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-lock"></i>Forgot Password ?</h3>
          <div class="form-group">
            <label class="control-label">EMAIL</label>
            <input class="form-control" type="text" placeholder="Email">
          </div>
          <div class="form-group btn-container">
            <button class="btn btn-primary btn-block"><i class="fa fa-unlock fa-lg fa-fw"></i>RESET</button>
          </div>
          <div class="form-group mt-3">
            <p class="semibold-text mb-0"><a href="#" data-toggle="flip"><i class="fa fa-angle-left fa-fw"></i> Back to Login</a></p>
          </div>
        </form>
      </div>
    </section>
    <!-- Essential javascripts for application to work-->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script src="{{asset('backend/asset/js/jquery-3.2.1.min.js')}}"></script>
    <script src="{{asset('backend/asset/js/popper.min.js')}}"></script>
    <script src="{{asset('backend/asset/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('backend/asset/js/main.js')}}"></script>
    <script src="{{asset('backend/asset/js/loader.js')}}"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="{{asset('backend/asset/js/plugins/pace.min.js')}}"></script>
    
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    


{{-- Custom Javascript --}}

<script>
  async function SubmitLogin(event) {
  if (event) event.preventDefault();

  let email = document.getElementById('email').value;
  let password = document.getElementById('password').value;

  if (!email) {
    return Swal.fire({ icon: 'warning', title: 'Email Required', text: 'Please enter your email address.' });
  }
  if (!password) {
    return Swal.fire({ icon: 'warning', title: 'Password Required', text: 'Please enter your password.' });
  }

  try {
    let res = await axios.post("/user-login", { email, password });

    console.log('Login response:', res.data); // <-- add this once for debugging

    if (res.status === 200 && res.data.status === "success") {

      Swal.fire({
        icon: 'success',
        title: 'Login Successful',
        text: 'Redirecting to dashboard...',
        timer: 1500,
        showConfirmButton: false
      }).then(() => {
        window.location.href = '/dashboard-page';
      });

    } else {
      Swal.fire({ icon: 'error', title: 'Login Failed', text: res.data.message });
    }
  } catch (error) {
    let errorMessage = 'An unknown error occurred.';

    if (error.response) {
      errorMessage = error.response.data.message || error.response.data.error || errorMessage;
    } else {
      errorMessage = 'Network error or server is down.';
    }

    Swal.fire({
      icon: 'error',
      title: 'Login Error',
      text: errorMessage
    });
  }
}

</script>



  </body>
</html>