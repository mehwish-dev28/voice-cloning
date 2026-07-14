// LOAD ACCOUNT INFO
fetch("api/account.php")
  .then(r => r.json())
  .then(data => {
    document.querySelector(".account-name").textContent = data.name;
    document.querySelector(".account-email").textContent = data.email;
    document.querySelector(".account-plan").textContent = data.plan;
    document.querySelector(".account-expiry").textContent =
      data.days_left !== null
        ? `${data.days_left} days remaining`
        : "No expiry";
  });

// LOAD SESSIONS
fetch("api/sessions.php")
  .then(r => r.json())
  .then(data => {
    document.querySelector(".session-count").textContent =
      `${data.count} device(s) logged in`;
  });

// CHANGE PASSWORD
document.getElementById("changePasswordForm").addEventListener("submit", e => {
  e.preventDefault();

  const current = document.getElementById("currentPass").value;
  const next = document.getElementById("newPass").value;
  const confirm = document.getElementById("confirmPass").value;

  if (next !== confirm) {
    alert("Passwords do not match");
    return;
  }

  fetch("api/change_password.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ current, new: next })
  })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        alert("Password updated successfully");
      } else {
        alert(res.error);
      }
    });
});
