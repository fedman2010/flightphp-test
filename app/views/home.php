<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Test FlightPHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Test Application</span>
            <button id="logoutBtn" class="btn btn-outline-danger" style="display: none;">Logout</button>
            <button id="loginBtn" class="btn btn-outline-primary" style="display: none;">Login</button>
            <button id="registerBtn" class="btn btn-outline-primary" style="display: none;">Register</button>
        </div>
    </nav>
    <div class="container">
        <!-- register form -->
        <div id="registerContainer" class="row justify-content-center mt-5" style="display: none;">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Register</h3>
                        <form id="registerForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </form>
                        <div id="registerMsg" class="mt-3 text-center"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- profile view -->
        <div id="profileViewContainer" style="display:none;">
            <div class="row justify-content-center mt-5">
                <div class="col-md-5">
                    <div class="card shadow">
                        <div class="card-body">
                            <h3 class="card-title text-center mb-4">Profile</h3>
                            <div id="profileViewMsg" class="mt-3 text-center"></div>
                            <ul class="list-group mb-3">
                                <li class="list-group-item"><strong>Name:</strong> <span id="profileName"></span></li>
                                <li class="list-group-item"><strong>Email:</strong> <span id="profileEmail"></span></li>
                                <li class="list-group-item"><strong>Date of Birth:</strong> <span id="profileDob"></span></li>
                                <li class="list-group-item"><strong>Password:</strong> <span id="profilePassword"></span></li>
                            </ul>
                            <button type="button" id="updateBtn" class="btn btn-success w-100 mb-2">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- login view -->
        <div id="loginContainer" class="row justify-content-center mt-5" style="display: none;">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Login</h3>
                        <form id="loginForm">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <div id="loginMsg" class="mt-3 text-center"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- profile form -->
        <div id="profileContainer" class="row justify-content-center mt-5" style="display:none;">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <form id="profileForm">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 mb-2">Update</button>
                        </form>
                        <div id="profileMsg" class="mt-3 text-center"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="<?= Flight::request()->getBaseUrl() ?>/app.js"></script>
</body>

</html>