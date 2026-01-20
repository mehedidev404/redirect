
/**
 * Custom Login/Registration Functionality
 * Add this code to your theme's functions.php or create a custom plugin
 */

// Enqueue custom script for login/register button handling
function custom_login_register_button_script() {
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        // Check if user is logged in via AJAX
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'check_user_login_status'
            },
            success: function(response) {
                if(response.success && response.data.logged_in) {
                    // User is logged in - hide the #log-re div
                    $('#log-re').hide();
                    
                    // Optional: Update buttons (if you want to show them with different text)
                    // $('#signin').text('My Account').attr('href', response.data.account_url);
                    // $('#Register').text('Dashboard').attr('href', response.data.account_url);
                } else {
                    // User is not logged in - show the #log-re div and set proper links
                    $('#log-re').show();
                    $('#signin').attr('href', response.data.login_url);
                    $('#Register').attr('href', response.data.register_url);
                }
            }
        });

        // Handle click events for both buttons (for logged-out users)
        $('#signin').on('click', function(e) {
            e.preventDefault();
            window.location.href = '<?php echo home_url('/login-page/'); ?>';
        });

        $('#Register').on('click', function(e) {
            e.preventDefault();
            window.location.href = '<?php echo home_url('/login-page/'); ?>'; // Change to your register page URL
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'custom_login_register_button_script');

// AJAX handler to check login status
function check_user_login_status_callback() {
    $response = array(
        'logged_in' => is_user_logged_in(),
        'login_url' => home_url('/login-page/'),
        'register_url' => home_url('/login-page/'), // Change to your register page URL if different
        'account_url' => home_url('/my-account/')
    );
    
    wp_send_json_success($response);
}
add_action('wp_ajax_check_user_login_status', 'check_user_login_status_callback');
add_action('wp_ajax_nopriv_check_user_login_status', 'check_user_login_status_callback');

// Redirect after successful login
function custom_redirect_after_login($redirect_to, $request, $user) {
    // Check if user login was successful
    if (isset($user->ID)) {
        return home_url('/my-account/'); // Redirect to my account page
    }
    return $redirect_to;
}
add_filter('login_redirect', 'custom_redirect_after_login', 10, 3);

// Redirect logged-in users away from login page
function redirect_logged_in_users_from_login() {
    // Check if user is on the login page and is already logged in
    if (is_page('login-page') && is_user_logged_in()) {
        wp_redirect(home_url('/my-account/'));
        exit;
    }
}
add_action('template_redirect', 'redirect_logged_in_users_from_login');

// Redirect after successful registration
function custom_redirect_after_registration($user_id) {
    // Redirect to my account page after registration
    wp_redirect(home_url('/my-account/'));
    exit;
}
add_action('eael/user/register', 'custom_redirect_after_registration', 10, 1);

// Alternative hook if the above doesn't work
function custom_registration_redirect() {
    if (isset($_POST['eael-register-submit'])) {
        add_filter('registration_redirect', function() {
            return home_url('/my-account/');
        });
    }
}
add_action('init', 'custom_registration_redirect');

// WordPress default registration redirect
add_filter('registration_redirect', function($redirect_to) {
    return home_url('/my-account/');
});

// Add initial CSS to hide #log-re by default (prevents flash of content)
function add_login_register_inline_css() {
    ?>
    <style type="text/css">
        #log-re {
            display: none; /* Hidden by default, JavaScript will show if needed */
        }
    </style>
    <?php
}
add_action('wp_head', 'add_login_register_inline_css');

// Ensure the buttons have correct attributes
function add_signin_button_attributes() {
    ?>
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        var signinBtn = document.getElementById('signin');
        var registerBtn = document.getElementById('Register');
        
        if(signinBtn) {
            signinBtn.style.cursor = 'pointer';
        }
        if(registerBtn) {
            registerBtn.style.cursor = 'pointer';
        }
    });
    </script>
    <?php
}
add_action('wp_head', 'add_signin_button_attributes');
?>
