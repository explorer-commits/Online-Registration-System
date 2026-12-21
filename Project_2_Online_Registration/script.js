/* ==========================================================================
   Online Application and Registration System
   Client-side validation & interactivity with jQuery + JavaScript
   ========================================================================== */

$(document).ready(function () {
  var $form = $("#registrationForm");
  var $clientAlert = $("#clientAlert");
  var $clientAlertMsg = $("#clientAlertMsg");

  function setError(inputSelector, errorSelector, message) {
    $(inputSelector).addClass("is-invalid");
    $(errorSelector).text(message);
  }

  function clearError(inputSelector, errorSelector) {
    $(inputSelector).removeClass("is-invalid");
    $(errorSelector).text("");
  }

  function validateForm() {
    var valid = true;
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var mobileRegex = /^[0-9]{10}$/;

    $form.find(".is-invalid").removeClass("is-invalid");
    $form.find(".error-msg").text("");
    $clientAlert.addClass("hidden");

    // Full Name
    var fullName = $.trim($("#full_name").val());
    if (fullName.length < 2) {
      setError("#full_name", "#err_full_name", "Please enter your full name (at least 2 characters).");
      valid = false;
    }

    // Date of Birth
    var dobVal = $("#dob").val();
    if (!dobVal) {
      setError("#dob", "#err_dob", "Please select your date of birth.");
      valid = false;
    } else {
      var dobDate = new Date(dobVal + "T00:00:00");
      var today = new Date();
      today.setHours(0, 0, 0, 0);
      if (isNaN(dobDate.getTime()) || dobDate >= today) {
        setError("#dob", "#err_dob", "Date of birth must be a valid date in the past.");
        valid = false;
      }
    }

    // Gender
    if (!$('input[name="gender"]:checked').length) {
      $("#err_gender").text("Please select your gender.");
      valid = false;
    }

    // Email Address
    var emailVal = $.trim($("#email").val());
    if (!emailRegex.test(emailVal)) {
      setError("#email", "#err_email", "Please enter a valid email address.");
      valid = false;
    }

    // Mobile Number
    var mobileVal = $.trim($("#mobile").val());
    if (!mobileRegex.test(mobileVal)) {
      setError("#mobile", "#err_mobile", "Please enter a valid 10-digit mobile number.");
      valid = false;
    }

    // Course / Department
    if (!$("#course").val()) {
      setError("#course", "#err_course", "Please select a course / department.");
      valid = false;
    }

    // Educational Qualification
    if (!$("#qualification").val()) {
      setError("#qualification", "#err_qualification", "Please select your educational qualification.");
      valid = false;
    }

    // Residential Address
    var addressVal = $.trim($("#address").val());
    if (addressVal.length < 5) {
      setError("#address", "#err_address", "Please enter your residential address (at least 5 characters).");
      valid = false;
    }

    // Password
    var passwordVal = $("#password").val();
    if (passwordVal.length < 6) {
      setError("#password", "#err_password", "Password must be at least 6 characters long.");
      valid = false;
    }

    // Confirm Password
    var confirmVal = $("#confirm_password").val();
    if (confirmVal === "" || confirmVal !== passwordVal) {
      setError("#confirm_password", "#err_confirm_password", "Password and Confirm Password do not match.");
      valid = false;
    }

    return valid;
  }

  if ($form.length) {
    $form.on("submit", function (event) {
      if (!validateForm()) {
        event.preventDefault();
        $clientAlertMsg.text("Please fix the highlighted validation errors before submitting.");
        $clientAlert.removeClass("hidden");

        var $firstInvalid = $form.find(".is-invalid").first();
        if ($firstInvalid.length) {
          $("html, body").animate({ scrollTop: $clientAlert.offset().top - 20 }, 300);
          $firstInvalid.focus();
        }
      }
    });

    $form.find("input, select, textarea").on("input change", function () {
      var id = $(this).attr("id");
      if (id) {
        clearError("#" + id, "#err_" + id);
      }
      if ($(this).attr("name") === "gender") {
        $("#err_gender").text("");
      }
    });

    $("#mobile").on("input", function () {
      this.value = this.value.replace(/[^0-9]/g, "");
    });

    $("#resetBtn").on("click", function () {
      setTimeout(function () {
        $form.find(".is-invalid").removeClass("is-invalid");
        $form.find(".error-msg").text("");
        $clientAlert.addClass("hidden");
      }, 0);
    });
  }

  // Show / Hide Password toggle
  $(".toggle-pw").on("click", function () {
    var target = $(this).data("target");
    var $field = $(target);
    if ($field.attr("type") === "password") {
      $field.attr("type", "text");
      $(this).text("Hide");
    } else {
      $field.attr("type", "password");
      $(this).text("Show");
    }
  });

  // Print Confirmation
  $("#printBtn").on("click", function () {
    window.print();
  });
});
