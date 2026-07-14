const list = document.getElementById("historyList");

fetch("fetch_history.php")
  .then(res => {
    if (!res.ok) throw new Error("Unauthorized");
    return res.json();
  })
  .then(data => {
    if (data.length === 0) return;

    list.innerHTML = "";

    data.forEach(item => {
      list.innerHTML += `
        <div class="history-card">
          <div class="history-info">
            <h4>${item.voice_name}</h4>
            <p>${item.text_used}</p>
            <div class="history-meta">
              ${new Date(item.created_at).toLocaleString()}
            </div>
          </div>

          <!-- Audio loads ONLY on play -->
          <audio controls preload="none">
            <source src="../uploads/audio/${item.audio_file}" type="audio/mpeg">
          </audio>
        </div>
      `;
    });
  })
  .catch(() => {
    window.location.href = "../login.php";
  });
