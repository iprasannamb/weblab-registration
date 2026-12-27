$(function () {
  // Skip animations for people who turned them off in their system settings
  $.fx.off = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // Result page: fade the card in
  $("#result").hide().fadeIn(700);

  const $form = $("#registration-form");
  if (!$form.length) return;

  // Use our own messages instead of the browser's pop-ups.
  // Set here, not in the HTML, so the browser still checks the form if this script fails to load.
  $form.attr("novalidate", true);

  function valueOf(name) {
    return $("#" + name).val().trim();
  }

  function ageFrom(dob) {
    const [year, month, day] = dob.split("-").map(Number);
    const today = new Date();
    const thisMonth = today.getMonth() + 1;
    let age = today.getFullYear() - year;
    // Birthday has not come yet this year
    if (thisMonth < month || (thisMonth === month && today.getDate() < day)) age--;
    return age;
  }

  // One rule per field, in page order. Each returns an error message, or "" when the field is valid.
  const rules = {
    full_name: () => valueOf("full_name") ? "" : "Enter your full name.",
    email: () => {
      if (!valueOf("email")) return "Enter your email.";
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valueOf("email")) ? "" : "Use the format name@example.com.";
    },
    phone: () => /^[0-9]{10}$/.test(valueOf("phone")) ? "" : "Enter a 10-digit phone number.",
    dob: () => {
      if (!valueOf("dob")) return "Enter your date of birth.";
      const age = ageFrom(valueOf("dob"));
      if (age > 100) return "Check the year of birth.";
      return age >= 17 ? "" : "You must be at least 17 years old.";
    },
    gender: () => $("[name='gender']:checked").length ? "" : "Select your gender.",
    branch: () => valueOf("branch") ? "" : "Select your branch.",
    semester: () => valueOf("semester") ? "" : "Select your semester.",
    address: () => valueOf("address") ? "" : "Enter your address."
  };

  // Check one field, then show its red or green state. Returns true when valid.
  function validate(name) {
    const message = rules[name]();
    const $field = $("[data-field='" + name + "']");
    $field.toggleClass("invalid", message !== "").toggleClass("valid", message === "");
    $field.find("input, select, textarea").attr("aria-invalid", message !== "");
    $field.find(".error").text(message);
    return message === "";
  }

  function updateCounter() {
    $("#address-count").text($("#address").val().length);
  }

  // Live checks: while typing or choosing, and when leaving a box empty
  $form.on("input change", "input, select, textarea", function () {
    validate($(this).closest(".field").data("field"));
  });
  $form.on("focusout", "input.control, select, textarea", function () {
    validate($(this).closest(".field").data("field"));
  });

  $("#address").on("input", updateCounter);
  // Coming back from register.php, the browser may still be refilling the form, so count just after that
  $(window).on("pageshow", () => setTimeout(updateCounter));

  $form.on("submit", function (event) {
    const invalid = Object.keys(rules).filter((name) => !validate(name));
    if (!invalid.length) return;

    event.preventDefault();
    const $first = $("[data-field='" + invalid[0] + "']");
    $("html, body").animate({ scrollTop: $first.offset().top - 24 }, 400);
    $first.find("input, select, textarea")[0].focus({ preventScroll: true });
  });

  $form.on("reset", function () {
    $(".field").removeClass("valid invalid");
    $(".error").text("");
    $form.find("[aria-invalid]").removeAttr("aria-invalid");
    $("#address-count").text(0);
  });
});
