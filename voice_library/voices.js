const grid = document.getElementById("voiceGrid");
const modal = document.getElementById("modal");

document.getElementById("openModal").onclick = () => modal.style.display = "flex";
document.querySelector(".close").onclick = () => modal.style.display = "none";

loadVoices();

function loadVoices() {
  fetch("upload_voice.php")
    .then(res => res.json())
    .then(data => {
      grid.innerHTML = "";
      data.forEach(v => {
        grid.innerHTML += `
          <div class="voice-card">
            <h3>${v.voice_name}</h3>
            <p>Gender: ${v.gender}</p>
            <audio controls src="../uploads/voices/${v.audio_file}"></audio>
          </div>
        `;
      });
    });
}

document.getElementById("uploadBtn").onclick = () => {
  const fd = new FormData();
  fd.append("name", voiceName.value);
  fd.append("gender", gender.value);
  fd.append("audio", audioFile.files[0]);

  fetch("upload_voice.php", {
    method: "POST",
    body: fd
  }).then(() => {
    modal.style.display = "none";
    loadVoices();
  });
};
