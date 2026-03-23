/**
 * Appointment Booking Module JavaScript
 * Handles interactive features like confirmations, modals, and AJAX
 */

// Wait for DOM to be fully loaded
document.addEventListener("DOMContentLoaded", function () {
  // ============================================
  // 1. Confirm Dialog for Destructive Actions
  // ============================================
  const cancelButtons = document.querySelectorAll(
    ".cancel-booking-btn, .delete-slot-btn",
  );
  cancelButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      const message =
        this.getAttribute("data-confirm") ||
        "Are you sure you want to do this?";
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });

  // ============================================
  // 2. Date Range Picker Helper
  // ============================================
  const dateInputs = document.querySelectorAll('input[type="date"]');
  dateInputs.forEach((input) => {
    // Set min date to today for booking forms
    if (
      input.id === "booking-date" ||
      input.classList.contains("future-only")
    ) {
      const today = new Date().toISOString().split("T")[0];
      input.setAttribute("min", today);
    }
  });

  // ============================================
  // 3. Form Validation
  // ============================================
  const bookingForms = document.querySelectorAll(".booking-form");
  bookingForms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      const slotDate = this.querySelector('input[name="slot_date"]');
      const startTime = this.querySelector('input[name="start_time"]');
      const endTime = this.querySelector('input[name="end_time"]');

      if (slotDate && startTime && endTime) {
        if (startTime.value >= endTime.value) {
          e.preventDefault();
          alert("End time must be after start time");
          return false;
        }
      }
    });
  });

  // ============================================
  // 4. Filter Form Auto-Submit
  // ============================================
  const filterSelects = document.querySelectorAll(".filter-auto-submit");
  filterSelects.forEach((select) => {
    select.addEventListener("change", function () {
      this.closest("form").submit();
    });
  });

  // ============================================
  // 5. Date Navigation (Previous/Next)
  // ============================================
  const dateNavLinks = document.querySelectorAll(".date-nav");
  dateNavLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      const date = this.getAttribute("data-date");
      if (date) {
        const url = new URL(window.location.href);
        url.searchParams.set("date", date);
        window.location.href = url.toString();
      }
    });
  });

  // ============================================
  // 6. Quick Copy Booking Link (for admins)
  // ============================================
  const copyLinkButtons = document.querySelectorAll(".copy-booking-link");
  copyLinkButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const bookingId = this.getAttribute("data-booking-id");
      const link =
        window.location.origin +
        "/appointments/admin/bookings?booking=" +
        bookingId;

      // Copy to clipboard
      navigator.clipboard.writeText(link).then(() => {
        const originalText = this.innerHTML;
        this.innerHTML = "✓ Copied!";
        setTimeout(() => {
          this.innerHTML = originalText;
        }, 2000);
      });
    });
  });

  // ============================================
  // 7. Search Filter Debouncing (if search exists)
  // ============================================
  const searchInput = document.querySelector(".search-input");
  if (searchInput) {
    let timeout;
    searchInput.addEventListener("input", function () {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        this.closest("form").submit();
      }, 500);
    });
  }

  // ============================================
  // 8. Modal Functions (if using modals)
  // ============================================
  window.openModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.style.display = "flex";
      // Focus first input
      const firstInput = modal.querySelector("input, textarea, select");
      if (firstInput) firstInput.focus();
    }
  };

  window.closeModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
      modal.style.display = "none";
    }
  };

  // Close modal on Escape key
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      const openModals = document.querySelectorAll(
        '.c2-modal[style*="display: flex"]',
      );
      openModals.forEach((modal) => {
        modal.style.display = "none";
      });
    }
  });

  // Close modal when clicking outside
  document.addEventListener("click", function (e) {
    if (e.target.classList && e.target.classList.contains("c2-modal")) {
      e.target.style.display = "none";
    }
  });

  // ============================================
  // 9. Status Filter Badge Click
  // ============================================
  const statusBadges = document.querySelectorAll(".status-filter");
  statusBadges.forEach((badge) => {
    badge.addEventListener("click", function () {
      const status = this.getAttribute("data-status");
      if (status) {
        const url = new URL(window.location.href);
        url.searchParams.set("status", status);
        window.location.href = url.toString();
      }
    });
  });

  // ============================================
  // 10. Auto-refresh for schedule page (optional)
  // ============================================
  const scheduleContainer = document.querySelector(".schedule-container");
  if (
    scheduleContainer &&
    scheduleContainer.getAttribute("data-auto-refresh") === "true"
  ) {
    setInterval(() => {
      fetch(window.location.href, {
        headers: { "X-Requested-With": "XMLHttpRequest" },
      })
        .then((response) => response.text())
        .then((html) => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");
          const newSchedule = doc.querySelector(".schedule-container");
          if (newSchedule) {
            scheduleContainer.innerHTML = newSchedule.innerHTML;
          }
        });
    }, 30000); // Refresh every 30 seconds
  }

  // ============================================
  // 11. Tooltip Initialization
  // ============================================
  const tooltipElements = document.querySelectorAll("[data-tooltip]");
  tooltipElements.forEach((element) => {
    element.addEventListener("mouseenter", function (e) {
      const tooltip = document.createElement("div");
      tooltip.className = "custom-tooltip";
      tooltip.textContent = this.getAttribute("data-tooltip");
      document.body.appendChild(tooltip);

      const rect = this.getBoundingClientRect();
      tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + "px";
      tooltip.style.left =
        rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + "px";

      this.addEventListener("mouseleave", () => tooltip.remove());
    });
  });
});

// ============================================
// Helper Functions for AJAX (if needed)
// ============================================

/**
 * Generic AJAX POST request with CSRF protection
 */
function postJSON(url, data, callback) {
  const csrfToken =
    document.querySelector('input[name="csrf_token"]')?.value || "";

  fetch(url, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-Token": csrfToken,
    },
    body: JSON.stringify(data),
  })
    .then((response) => response.json())
    .then((data) => {
      if (callback) callback(null, data);
    })
    .catch((error) => {
      if (callback) callback(error, null);
    });
}

/**
 * Format date for display
 */
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

/**
 * Format time for display
 */
function formatTime(timeString) {
  return timeString.substring(0, 5);
}

/**
 * Get status badge class
 */
function getStatusClass(status) {
  const classes = {
    pending: "c2-badge-warning",
    approved: "c2-badge-success",
    rejected: "c2-badge-error",
    completed: "c2-badge-info",
    cancelled: "c2-badge-secondary",
  };
  return classes[status] || "c2-badge-secondary";
}

/**
 * Show notification (if using core notification system)
 */
function showNotification(message, type = "info") {
  const notification = document.createElement("div");
  notification.className = `c2-notification c2-notification-${type}`;
  notification.textContent = message;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.remove();
  }, 3000);
}
