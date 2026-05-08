/**
 * Client-side form validation
 */

document.addEventListener("DOMContentLoaded", function () {
  const userForm = document.getElementById("userForm");

  if (userForm) {
    userForm.addEventListener("submit", function (e) {
      if (!validateForm(this)) {
        e.preventDefault();
      }
    });

    // Real-time validation
    const inputs = userForm.querySelectorAll("input");
    inputs.forEach((input) => {
      input.addEventListener("blur", function () {
        validateField(this);
      });

      input.addEventListener("input", function () {
        clearFieldError(this);
      });
    });
  }
});

/**
 * Validate entire form
 */
function validateForm(form) {
  let isValid = true;
  const fields = form.querySelectorAll("input");

  fields.forEach((field) => {
    if (!validateField(field)) {
      isValid = false;
    }
  });

  return isValid;
}

/**
 * Validate individual field
 */
function validateField(field) {
  const value = field.value.trim();
  const fieldName = field.name;
  let isValid = true;
  let errorMessage = "";

  // Skip validation for empty optional fields
  if (!value && !field.required) {
    clearFieldError(field);
    return true;
  }

  // Check required fields
  if (!value && field.required) {
    isValid = false;
    errorMessage = `${capitalizeFirstLetter(fieldName)} is required`;
  }

  // Field-specific validation
  if (isValid && value) {
    switch (fieldName) {
      case "name":
        if (!validateName(value)) {
          isValid = false;
          errorMessage =
            "Name must contain only letters, spaces, and hyphens (2-100 characters)";
        }
        break;

      case "email":
        if (!validateEmail(value)) {
          isValid = false;
          errorMessage = "Please enter a valid email address";
        }
        break;

      case "password":
        if (!validatePassword(value)) {
          isValid = false;
          errorMessage = "Password must be at least 6 characters";
        }
        break;

      case "birthdate":
        if (!validateBirthdate(value)) {
          isValid = false;
          errorMessage = "Please select a valid date";
        }
        break;

      case "phone":
        if (!validatePhone(value)) {
          isValid = false;
          errorMessage =
            "Phone must be 10-15 characters (digits, spaces, hyphens, +, parentheses)";
        }
        break;
    }
  }

  if (!isValid) {
    showFieldError(field, errorMessage);
  } else {
    clearFieldError(field);
  }

  return isValid;
}

/**
 * Validation functions using RegEx
 */

function validateName(name) {
  const regex = /^[a-zA-Z\s\-]{2,100}$/;
  return regex.test(name);
}

function validateEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(email);
}

function validatePassword(password) {
  return password.length >= 6;
}

function validateBirthdate(date) {
  const dateObj = new Date(date);
  const now = new Date();

  // Check if date is valid
  if (isNaN(dateObj.getTime())) {
    return false;
  }

  // Check if date is not in the future
  if (dateObj > now) {
    return false;
  }

  // Check if person is at least 1 year old
  if ((now - dateObj) / (1000 * 60 * 60 * 24 * 365.25) < 1) {
    return false;
  }

  return true;
}

function validatePhone(phone) {
  const regex = /^[\d\s\-\+\(\)]{10,15}$/;
  return regex.test(phone);
}

/**
 * UI Helper functions
 */

function showFieldError(field, message) {
  clearFieldError(field);

  field.classList.add("field-error");

  const errorDiv = document.createElement("div");
  errorDiv.className = "field-error-message";
  errorDiv.textContent = message;

  field.parentNode.insertBefore(errorDiv, field.nextSibling);
}

function clearFieldError(field) {
  field.classList.remove("field-error");

  const errorMessage = field.parentNode.querySelector(".field-error-message");
  if (errorMessage) {
    errorMessage.remove();
  }
}

function capitalizeFirstLetter(string) {
  return string.charAt(0).toUpperCase() + string.slice(1);
}

/**
 * XSS Prevention helper
 * Note: Primary XSS prevention is done server-side with htmlspecialchars()
 * This is additional client-side sanitization for display purposes
 */

function escapeHtml(unsafe) {
  const map = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;",
  };
  return unsafe.replace(/[&<>"']/g, (m) => map[m]);
}
