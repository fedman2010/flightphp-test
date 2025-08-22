// page load
$(document).ready(function () {
    $.ajax({
        url: 'http://localhost:8000/api/users',
        type: 'GET',
        contentType: 'application/json',
        success: function (res) {
            $('#profileName').text(res.name);
            $('#profileEmail').text(res.email);
            $('#profileDob').text(res.date_of_birth);
            $('#profilePassword').text(res.password);
            // Show profile view
            showContainer('profileViewContainer');
        },
        error: function (xhr) {
            showContainer('registerContainer');
        }
    });
});

// register
$('#registerForm').on('submit', function (e) {
    e.preventDefault();
    $('#registerMsg').text('');
    $.ajax({
        url: 'http://localhost:8000/api/users/register',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            name: $('#registerForm [name="name"]').val(),
            email: $('#registerForm [name="email"]').val(),
            date_of_birth: $('#registerForm [name="dob"]').val(),
            password: $('#registerForm [name="password"]').val()
        }),
        success: function (res) {
            $('#profileName').text(res.name);
            $('#profileEmail').text(res.email);
            $('#profileDob').text(res.date_of_birth);
            $('#profilePassword').text(res.password);

            showContainer('profileViewContainer');

            $('#profileViewMsg').text('Registration successful! Welcome, ' + res.name);
        },
        error: function (xhr) {
            $('#registerMsg').text(xhr.responseJSON?.error || 'Registration failed');
        }
    });
});

// login
$('#loginForm').on('submit', function (e) {
    e.preventDefault();
    $('#loginMsg').text('');
    $.ajax({
        url: 'http://localhost:8000/api/users/login',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            email: $('#loginForm [name="email"]').val(),
            password: $('#loginForm [name="password"]').val()
        }),
        success: function (res) {
            $('#profileName').text(res.name);
            $('#profileEmail').text(res.email);
            $('#profileDob').text(res.date_of_birth);
            $('#profilePassword').text(res.password);

            showContainer('profileViewContainer');
        },
        error: function (xhr) {
            $('#loginMsg').text(xhr.responseJSON?.error || 'Login failed');
        }
    });
});

// show container by id
function showContainer(id) {
    $('#profileViewContainer, #loginContainer, #profileContainer, #registerContainer').hide();
    $('#profileMsg, #loginMsg, #registerMsg, #profileViewMsg').text('');
    $('#' + id).show();
    if (id === 'registerContainer') {
        $('#logoutBtn').hide();
        $('#loginBtn').show();
        $('#registerBtn').hide();
    } else {
        $('#logoutBtn').show();
        $('#loginBtn').hide();
        $('#registerBtn').hide();
    }

    if (id === 'loginContainer') {
        $('#logoutBtn').hide();
        $('#loginBtn').hide();
        $('#registerBtn').show();
    }
}

// Update profile
$('#profileForm').on('submit', function (e) {
    e.preventDefault();
    $('#profileMsg').text('');
    $.ajax({
        url: 'http://localhost:8000/api/users',
        type: 'PUT',
        contentType: 'application/json',
        data: JSON.stringify({
            name: $('#profileForm [name="name"]').val(),
            email: $('#profileForm [name="email"]').val(),
            date_of_birth: $('#profileForm [name="dob"]').val(),
            password: $('#profileForm [name="password"]').val()
        }),
        success: function (res) {
            $('#profileName').text(res.name);
            $('#profileEmail').text(res.email);
            $('#profileDob').text(res.date_of_birth);
            $('#profilePassword').text(res.password);

            showContainer('profileViewContainer');
        },
        error: function (xhr) {
            $('#profileMsg').text(xhr.responseJSON?.error || 'Update failed');
        }
    });
});

// Logout
$('#logoutBtn').on('click', function () {
    $.ajax({
        url: 'http://localhost:8000/api/users/logout',
        type: 'POST',
        success: function () {
            showContainer('loginContainer');
        },
        error: function (xhr) {
            $('#profileMsg').text(xhr.responseJSON?.error || 'Logout failed');
        }
    });
});

$('#loginBtn').on('click', function () {
    showContainer('loginContainer');
});

$('#registerBtn').on('click', function () {
    showContainer('registerContainer');
});

$('#updateBtn').on('click', function () {
    $('#profileForm [name="name"]').val($('#profileName').text());
    $('#profileForm [name="email"]').val($('#profileEmail').text());
    $('#profileForm [name="dob"]').val($('#profileDob').text());
    $('#profileForm [name="password"]').val('');
    showContainer('profileContainer');
});