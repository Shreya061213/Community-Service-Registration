/**
 * script.js - client-side validation (runs in the browser).
 * Plain JavaScript holds the validation rules; jQuery handles events and updates the page.
 * submit.php checks the same rules again, because browser checks can be bypassed.
 */

/* ---------- 1. Validation rules (JavaScript) ----------
   Each rule receives the value and returns an error message, or "" if the value is valid. */
var rules = {
    full_name: function (v) {
        if (v === "") return "Please enter your full name.";
        if (!/^[\p{L}\p{M} .'-]{3,60}$/u.test(v)) return "Use 3 to 60 letters. Spaces, . ' - are allowed.";
        return "";
    },
    email: function (v) {
        if (v === "") return "Please enter your email address.";
        if (!/^[A-Za-z0-9._%+-]+@([A-Za-z0-9-]+\.)+[A-Za-z]{2,}$/.test(v)) return "Enter a valid email, like name@example.com.";
        return "";
    },
    phone: function (v) {
        if (v === "") return "Please enter your phone number.";
        if (!/^[0-9]{10}$/.test(v)) return "Phone number must be exactly 10 digits.";
        return "";
    },
    age: function (v) {
        if (v === "") return "Please enter your age.";
        if (!/^[0-9]+$/.test(v) || Number(v) < 15 || Number(v) > 80) return "Age must be a whole number from 15 to 80.";
        return "";
    },
    gender: function (v) {
        return v === "" ? "Please select your gender." : "";
    },
    college: function (v) {
        if (v === "") return "Please enter your college or institution.";
        if (v.length < 2) return "The name is too short.";
        return "";
    },
    event: function (v) {
        return v === "" ? "Please choose an event." : "";
    },
    preferred_date: function (v) {
        var input = document.getElementById("preferred_date");
        if (v === "") return "Please choose a date.";
        // Dates in YYYY-MM-DD form can be compared as text.
        if (v < input.min) return "The date cannot be in the past.";
        if (v > input.max) return "Choose a date within the next year.";
        return "";
    },
    skills: function (v) {
        return v === "" ? "Please mention at least one skill or interest." : "";
    },
    reason: function (v) {
        if (v === "") return "Please tell us why you want to volunteer.";
        if (v.length < 10) return "Please write at least 10 characters.";
        return "";
    },
    terms: function (v) {
        return v === "" ? "You must accept the Terms and Conditions." : "";
    }
};

/* ---------- 2. Form handling (jQuery) ---------- */
$(function () {
    var $form = $("#registrationForm");

    // Read the current value of a field. Radio buttons and checkboxes need ":checked".
    function getValue(name) {
        var $field = $form.find('[name="' + name + '"]');
        if ($field.is(":radio, :checkbox")) {
            return $field.filter(":checked").val() || "";
        }
        return $.trim($field.val());
    }

    // Validate one field and show or clear its message. Returns true when valid.
    function validateField(name) {
        var message = rules[name](getValue(name));
        var $field = $form.find('[name="' + name + '"]');
        $("#" + name + "_error").text(message);
        $field.closest(".field").toggleClass("invalid", message !== "");
        $field.attr("aria-invalid", message !== "");
        return message === "";
    }

    // Character counter for the textarea.
    function updateCounter() {
        $("#charCount").text($("#reason").val().length);
    }
    $("#reason").on("input", updateCounter);
    updateCounter();

    // Check a field when the user leaves it or changes it.
    $form.on("blur", "input, select, textarea", function () {
        if (!$(this).is(":radio, :checkbox") && $(this).val() !== "") {
            validateField(this.name);
        }
    });
    $form.on("input change", "input, select, textarea", function () {
        // While typing, only re-check fields that are already showing an error.
        if ($(this).closest(".field").hasClass("invalid")) {
            validateField(this.name);
            if ($form.find(".invalid").length === 0) $("#formAlert").prop("hidden", true);
        }
    });

    // On submit: validate everything and stop the submission if anything is wrong.
    $form.on("submit", function (e) {
        var errorCount = 0;
        $.each(rules, function (name) {
            if (!validateField(name)) errorCount++;
        });

        if (errorCount > 0) {
            e.preventDefault();   // the data is NOT sent to PHP
            $("#formAlert")
                .text("Please correct " + errorCount + (errorCount === 1 ? " field" : " fields") + " marked below.")
                .prop("hidden", false);
            var $first = $form.find(".invalid").first();
            $("html, body").animate({ scrollTop: $first.offset().top - 20 }, 300);
            $first.find("input, select, textarea").first().trigger("focus");
            return;
        }

        // All valid: the browser now POSTs the form to submit.php.
        $("#submitBtn").prop("disabled", true).text("Submitting...");
    });

    // Re-enable the button if the user returns with the browser's Back button.
    $(window).on("pageshow", function () {
        $("#submitBtn").prop("disabled", false).text("Submit Registration");
    });
});
