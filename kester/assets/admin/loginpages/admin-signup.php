<?php
session_start(); // optional, safe
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Kushti AdminSignup</title>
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

        .signup-card select {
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

        .signup-card select option {
            background-color: transparent;
            color: #000;
        }
    </style>
</head>

<body class="signup-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="signup-card">
                    <div class="text-center">
                        <img src="../../images/globalkusti.png" alt="">
                    </div>
                    <form action="../adminsignup-db.php" method="POST">
                        <div class="row">
                            <div class="col-12">
                                <h2>Sign Up</h2>
                                <p>Join the Global Kushti community</p>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <div>
                                    <label>Full Name</label>
                                    <input type="text" name="full_name" placeholder="Full Name" required>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <div>
                                    <label>Email</label>
                                    <input type="email" name="email" placeholder="Email" required>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <div>
                                    <label for="">Mobile No</label>
                                    <input type="text" name="mobile" placeholder="Mobile Number" required>
                                </div>
                            </div>
                           
                            <div class="col-lg-6 mb-2">
                                <div>
                                    <label for="country">Country</label>
                                    <select name="country" id="country" required>
                                        <option value="">Select Country</option>
                                        <option value="India">India</option>
                                        <option value="United States">United States</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Australia">Australia</option>
                                        <!-- Add more countries as needed -->
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6 mb-2">
                                <div style="position: relative;">
                                    <label>Password</label>
                                    <input type="password" name="password" id="password" placeholder="Password">
                                    <i class="fa-solid fa-eye-slash" onclick="togglePassword('password', this)" style="position:absolute; right:15px; bottom:17px; color:#fff; cursor:pointer;"></i>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
                                <div style="position: relative;">
                                    <label>Confirm Password</label>
                                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                                    <i class="fa-solid fa-eye-slash" onclick="togglePassword('confirm_password', this)" style="position:absolute; right:15px; bottom:17px; color:#fff; cursor:pointer;"></i>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-2">
    <div>
        <label>Admin Role</label>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option>
            <option value="super_admin">Super Admin</option>
            <option value="master_admin">Master Admin</option>
        </select>
    </div>
</div>

                            <div class="col-lg-12">

                                <label>
                                    <input type="checkbox" name="terms" required="" style="width: 18px; height: 18px; flex-shrink: 0;">
                                    I accept Terms & Conditions
                                </label>
                            </div>
                            <div class="col-lg-12">
                                <div class="text-center">
                                    <button type="submit">Signup</button>
                                </div>
                            </div>
                        </div>
                        <div id="msg" style="color:red; margin-bottom:10px;"></div>

                    </form>

                    <p class="login-link">
                        Already have an account? <a href="./admin-login.php">Login</a>
                    </p>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script>
        document.querySelector("form").addEventListener("submit", function(e) {
            e.preventDefault();

            fetch("../adminsignup-db.php", {
                    method: "POST",
                    body: new FormData(this)
                })
                .then(async res => {
                    const text = await res.text(); // read raw response
                    console.log("RAW RESPONSE:", text);

                    return JSON.parse(text); // manual parse
                })
                .then(data => {
                    document.getElementById("msg").innerText = data.msg;

                    if (data.status === "success") {
                        document.getElementById("msg").style.color = "green";
                        setTimeout(() => {
                            window.location.href = "admin-login.php";
                        }, 1200);
                    }
                })
                .catch(err => {
                    console.error("JS ERROR:", err);
                    document.getElementById("msg").innerText =
                        "Server returned invalid response (check console)";
                });
        });
    </script>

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



</body>

</html>