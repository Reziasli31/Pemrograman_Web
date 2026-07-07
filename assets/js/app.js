function showInfo() {
    alert('Tugas UAS: kembangkan template menjadi aplikasi web dengan CRUD satu tabel dan panel Public API.');
}
function loadAPI() {
  fetch("https://dummyjson.com/products")
    .then(res => res.json())
    .then(data => {
      let html = "<div class='grid-3'>";
      data.products.slice(0, 6).forEach(item => {
        html += `<div class='card'>
                  <img src='${item.thumbnail}' width='150'>
                  <h4>${item.title}</h4>
                  <p>Kategori: ${item.category}</p>
                  <p>Harga: $${item.price}</p>
                 </div>`;
      });
      html += "</div>";
      document.querySelector(".api-placeholder").innerHTML = html;
    })
    .catch(err => {
      document.querySelector(".api-placeholder").innerHTML = "Gagal memuat API: " + err;
    });
}

window.onload = loadAPI;
