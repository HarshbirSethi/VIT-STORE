// Simple script for confirmation and UI feedback
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".confirm-delete").forEach(btn => {
    btn.addEventListener("click", e => {
      if (!confirm("Are you sure you want to delete this item?")) {
        e.preventDefault();
      }
    });
  });

  const msg = document.querySelector(".note");
  if (msg) {
    setTimeout(() => msg.style.display = "none", 4000);
  }
});
