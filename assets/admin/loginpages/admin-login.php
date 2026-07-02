<!-- <form action="login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form> -->


<!-- <form action="login.php" method="POST">
  <input type="email" name="email" required>
  <input type="password" name="password" required>
  <button>Login</button>
</form>

<p>
  New user? <a href="signup.php">Create account</a>
</p> -->







<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Global Kushti Login</title>
  <link rel="apple-touch-icon" href="../images/globallogo.png">
  <link rel="shortcut icon" type="image/x-icon" href="../images/globallogo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    @import url("https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap");
    @import url("https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap");

    /* Basic Reset */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: oswald;
    }

    .signup-body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 0;
      /* remove extra scroll */
      background:
        linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)),
        url(../../images/background/signupbg.jpg);
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      text-transform: uppercase;
    }

    /* Signup Card */
    .signup-card {
      /* background: #4e0101cc; */
      /* max-width: 400px; */
      width: 100%;
      border-radius: 25px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
      padding: 20px 30px;
      backdrop-filter: blur(5px);
    }

    .signup-card h2 {
      /* text-align: center; */
      color: #cb4905;
      font-size: 30px;
      margin-bottom: 10px;
    }

    .signup-card p {
      /* text-align: center; */
      color: #fff;
      /* margin-bottom: 30px; */
      letter-spacing: 1px;
    }

    /* Form */
    .signup-card form {
      display: flex;
      flex-direction: column;
      /* gap: 20px; */
    }

    .signup-card label {
      font-size: 16px;
      color: #fff;
      margin-bottom: 5px;
      font-weight: 400;
      display: flex;
      gap: 10px;
      cursor: pointer;
      align-items: center;
      padding: 5px;
      letter-spacing: 1px;
    }

    .signup-card input {
      padding: 12px 15px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: all 0.3s ease;
      width: 100%;
      background: none;
      letter-spacing: 1px;
      color: #FFF;
    }

    .signup-card input:focus {
      border-color: #FBBF24;
      /* golden yellow */
      box-shadow: 0 0 5px #FBBF24;
      outline: none;
    }

    /* Submit Button */
    .signup-card button {
      background: #FBBF24;
      color: #fff;
      font-size: 20px;
      font-weight: 600;
      padding: 10px;
      border: none;
      border-radius: 100px;
      cursor: pointer;
      /* transition: all 0.3s ease; */
      transition: all 0.3s;
      width: 20%;
    }

    .signup-card button:hover {
      /* background: #F59E0B; */
      background: linear-gradient(135deg, #cb4905, #f2a65a, #8c2f00);
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgb(255 141 0 / 28%);
    }

    /* Login Link */
    .signup-card .login-link {
      text-align: center;
      margin-top: 15px;
      font-size: 17px;
      letter-spacing: 1px;
      margin-bottom: 0;
    }

    .signup-card .login-link a {
      color: #FBBF24;
      font-weight: 600;
      text-decoration: none;
    }

    .signup-card .login-link a:hover {
      text-decoration: underline;
    }

    /* Responsive */
    @media(max-width: 480px) {
      .signup-card {
        padding: 30px 20px;
      }
    }

    .signup-card img {
      /* width: 30%; */
      height: 70px;
    }
  </style>
</head>

<body class="signup-body">

  <!-- <div class="signup-card">
    <h2>Login</h2>
    <p>Join the Global Kushti community</p>

    <form action="dblogin.php" method="POST">


      <div>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>



      <button type="submit">Login</button>
    </form>

    <p class="login-link">New user? <a href="signup.php">Create account</a></p>
  </div> -->
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-6">
        <div class="signup-card">
          <div class="text-center">
            <img src="../../images/globalkusti.png" alt="">
          </div>

          <form id="loginForm" method="POST">
            <div class="row">
              <div class="col-12">
                <h2>Login</h2>
                <p>Join the Global Kushti community</p>
              </div>
              <div class="col-lg-12 mb-2">
                <div>
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" required>
                </div>
              </div>
              <div class="col-lg-12 mb-3">
                <div style="position: relative;">
                  <label>Password</label>
                  <input type="password" name="password" id="password" placeholder="Password">
                  <i class="fa-solid fa-eye-slash" onclick="togglePassword('password', this)" style="position:absolute; right:15px; bottom:17px; color:#fff; cursor:pointer;"></i>
                </div>

              </div>

              <div class="col-lg-12 mb-2">
                <div class="text-center">
                  <button type="submit">Login</button>
                </div>
              </div>
            </div>

          </form>
          <p id="msg" class="mb-0 mt-2"></p>
          <p class="login-link">
          <p class="login-link">New user? <a href="./admin-signup.php">Create account</a></p>
          </p>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  <script>
    function togglePassword(id, icon) {
      const input = document.getElementById(id);

      if (input.type === "password") {
        input.type = "text";
        icon.className = "fa-solid fa-eye";
      } else {
        input.type = "password";
        icon.className = "fa-solid fa-eye-slash";
      }
    }
  </script>

  <!-- <script>
    document.getElementById("loginForm").addEventListener("submit", function(e) {
      e.preventDefault();

      fetch("dblogin.php", {
          method: "POST",
          body: new FormData(this)
        })
        .then(res => res.text())
        .then(text => {
          console.log("RAW RESPONSE:", text); // 🔥 visible in Network & Console

          const data = JSON.parse(text);

          const msg = document.getElementById("msg");
          msg.innerText = data.msg;
          msg.style.color = data.status === "success" ? "green" : "red";

          if (data.status === "success") {
            setTimeout(() => {
              window.location.href = data.redirect;
            }, 1000);
          }
        })
        .catch(err => {
          console.error("JS ERROR:", err);
          document.getElementById("msg").innerText =
            "Server error. Check console.";
        });
    });
  </script> -->

  <!-- ✅ SCRIPT MUST BE AFTER FORM -->
  <!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
      const form = document.getElementById("loginForm");
      const msg = document.getElementById("msg");

      if (!form) {
        console.error("loginForm not found");
        return;
      }

      form.addEventListener("submit", function(e) {
        e.preventDefault(); // ⛔ stop page reload

        fetch("./adminlogin-db.php", {
            method: "POST",
            body: new FormData(form)
          })
          .then(res => res.text())
          .then(text => {
            console.log("RAW RESPONSE:", text);

            const data = JSON.parse(text);

            msg.innerText = data.msg;
            msg.style.color = data.status === "success" ? "green" : "red";

            if (data.status === "success") {
              setTimeout(() => {
                window.location.href = data.redirect;
              }, 1000);
            }
          })
          .catch(err => {
            console.error(err);
            msg.innerText = "Server error. Try again.";
            msg.style.color = "red";
          });
      });
    });
  </script> -->

  <script>
// document.getElementById("loginForm").addEventListener("submit", function(e){
//     e.preventDefault();

//     fetch("../adminlogin-db.php", {
//         method: "POST",
//         body: new FormData(this)
//     })
//     .then(res => res.json())
//     .then(data => {
//         document.getElementById("msg").innerText = data.msg;

//         if (data.status === "success") {
//             document.getElementById("msg").style.color = "green";
//             setTimeout(() => {
//                 window.location.href = data.redirect;
//             }, 1000);
//         }
//     });
// });

document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();

    fetch("../adminlogin-db.php", {
        method: "POST",
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        const msg = document.getElementById("msg");
        msg.innerText = data.msg;
        msg.style.color = data.status === "success" ? "green" : "red";

        if (data.status === "success") {
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 1000);
        }
    })
    .catch(() => {
        document.getElementById("msg").innerText = "Server error";
    });
});

</script>

</body>

</html>