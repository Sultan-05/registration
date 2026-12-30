$(document).ready(function () {
  // 1. Entrance reveal animation
  $(".reveal").addClass("visible");

  // 2. Subtle 3D tilt on form card (only outside active typing controls)
  const $card = $("#tiltFormCard");
  if ($card.length) {
    $card.on("mousemove", function (e) {
      if ($(e.target).is("input, select, textarea, button, label")) {
        $card.css("transform", "perspective(1200px) rotateX(0deg) rotateY(0deg)");
        return;
      }
      const rect = this.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      const rx = ((y - rect.height / 2) / (rect.height / 2)) * -2.2;
      const ry = ((x - rect.width / 2) / (rect.width / 2)) * 2.2;
      $card.css("transform", "perspective(1200px) rotateX(" + rx.toFixed(2) + "deg) rotateY(" + ry.toFixed(2) + "deg)");
    });

    $card.on("mouseleave", function () {
      $card.css("transform", "perspective(1200px) rotateX(0deg) rotateY(0deg)");
    });
  }

  // 3. Auto-uppercase USN & digits-only phone
  $("#usn").on("input", function () {
    $(this).val($(this).val().toUpperCase().replace(/[^A-Z0-9]/g, ""));
  });

  $("#phone").on("input", function () {
    $(this).val($(this).val().replace(/\D/g, "").slice(0, 10));
  });

  // 4. Live character counter
  $("#comments").on("input", function () {
    $("#charCount").text($(this).val().length + " / 250");
  });

  function setError(id, msg) {
    $("#" + id).addClass("invalid");
    $("#err-" + id).text(msg).slideDown(150);
  }

  function clearError(id) {
    $("#" + id).removeClass("invalid");
    $("#err-" + id).text("").hide();
  }

  function clearAllErrors() {
    $(".invalid").removeClass("invalid");
    $(".field-error").text("").hide();
    $("#errorBanner").text("").hide();
  }

  $("input, select, textarea").on("input change", function () {
    const id = $(this).attr("id");
    if (id) clearError(id);
    if ($(this).attr("name") === "gender") $("#err-gender").hide();
    if ($(this).attr("name") === "mode") $("#err-mode").hide();
    if ($(this).attr("name") === "skills[]") $("#err-skills").hide();
    if (id === "declaration") $("#err-declaration").hide();
  });

  $("#resetBtn").on("click", function () {
    setTimeout(function () {
      clearAllErrors();
      $("#charCount").text("0 / 250");
    }, 10);
  });

  // 5. Client-side jQuery validation
  $("#registrationForm").on("submit", function (e) {
    clearAllErrors();
    let errorCount = 0;

    const fullName = $.trim($("#fullName").val());
    const usn = $.trim($("#usn").val());
    const email = $.trim($("#email").val());
    const phone = $.trim($("#phone").val());
    const dob = $.trim($("#dob").val());
    const gender = $('input[name="gender"]:checked').val();
    const college = $.trim($("#college").val());
    const branch = $.trim($("#branch").val());
    const semester = $.trim($("#semester").val());
    const track = $.trim($("#track").val());
    const mode = $('input[name="mode"]:checked').val();
    const skillsChecked = $('input[name="skills[]"]:checked').length;
    const address = $.trim($("#address").val());
    const declaration = $("#declaration").is(":checked");

    if (fullName.length < 3) {
      setError("fullName", "Enter your full name (at least 3 characters).");
      errorCount++;
    }

    if (!/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(usn)) {
      setError("usn", "Enter a valid 10-character VTU USN (e.g., 4PM25CS415).");
      errorCount++;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
      setError("email", "Enter a valid email address.");
      errorCount++;
    }

    if (!/^[6-9][0-9]{9}$/.test(phone)) {
      setError("phone", "Enter a valid 10-digit mobile number.");
      errorCount++;
    }

    if (!dob) {
      setError("dob", "Select your date of birth.");
      errorCount++;
    }

    if (!gender) {
      $("#err-gender").text("Select your gender.").slideDown(150);
      errorCount++;
    }

    if (college.length < 3) {
      setError("college", "Enter your college name.");
      errorCount++;
    }

    if (!branch) {
      setError("branch", "Select your branch.");
      errorCount++;
    }

    if (!semester) {
      setError("semester", "Select your semester.");
      errorCount++;
    }

    if (!track) {
      setError("track", "Select a workshop track.");
      errorCount++;
    }

    if (!mode) {
      $("#err-mode").text("Select an attendance mode.").slideDown(150);
      errorCount++;
    }

    if (skillsChecked === 0) {
      $("#err-skills").text("Select at least one skill.").slideDown(150);
      errorCount++;
    }

    if (address.length < 3) {
      setError("address", "Enter your address or city.");
      errorCount++;
    }

    if (!declaration) {
      $("#err-declaration").text("Confirm the declaration before submitting.").slideDown(150);
      errorCount++;
    }

    if (errorCount > 0) {
      e.preventDefault();
      $("#errorBanner")
        .text("Please fix the " + errorCount + " highlighted field(s) before submitting.")
        .slideDown(200);
      $("html, body").animate({ scrollTop: $("#errorBanner").offset().top - 24 }, 300);
    }
  });
});
