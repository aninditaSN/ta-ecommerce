const produkListEl = document.getElementById('produk-list');
const kategoriBtns = document.querySelectorAll('.kategori-btn');
const toast = document.getElementById('toast');
const searchInput = document.getElementById('searchProduk');

/* ================= HELPER ================= */

// helper img
function imgPath(imgField){
  if(!imgField) return 'img/default.png';
  return imgField.indexOf('/') !== -1 ? imgField : `img/${imgField}`;
}

// helper harga
function formatRupiah(value){
  return "Rp " + Number(value).toLocaleString("id-ID");
}

// toast
function showToast(message){
  toast.textContent = message;
  toast.classList.remove("hidden");
  setTimeout(()=> toast.classList.add("hidden"), 2000);
}

/* ================= STATE ================= */

let activeKategori = "Semua";

/* ================= RENDER ================= */

function renderProduk(data = produkData){
  produkListEl.innerHTML = "";

  if(data.length === 0){
    produkListEl.innerHTML = `
      <div class="col-span-full text-center text-gray-500">
        Produk tidak ditemukan.
      </div>`;
    return;
  }

  data.forEach((produk, index) => {
    const card = document.createElement('div');
    card.className =
      "bg-white shadow-lg rounded-xl overflow-hidden transform transition duration-500 opacity-0 scale-90";

    const img = document.createElement('img');
    img.src = imgPath(produk.img);
    img.alt = produk.nama || '';
    img.className = 'w-full h-48 object-cover';
    img.loading = 'lazy';

    const body = document.createElement('div');
    body.className = 'p-4';

    const title = document.createElement('h3');
    title.className = 'text-lg font-semibold text-pink-700';
    title.textContent = produk.nama || '';

    const price = document.createElement('p');
    price.className = 'text-gray-600';
    price.textContent = formatRupiah(produk.harga);

    const cat = document.createElement('p');
    cat.className = 'text-sm text-gray-500 mt-1';
    cat.textContent = produk.kategori || '';

    const stok = document.createElement('p');
    stok.className = 'text-sm text-gray-600 mt-1';
    stok.textContent = `Stok: ${produk.stok ?? 0}`;

    const actions = document.createElement('div');
    actions.className = 'mt-4 flex justify-between items-center';

    const btn = document.createElement('button');
    btn.className =
    'flex items-center space-x-1 px-3 py-2 rounded-lg text-white';

    btn.innerHTML = `<i class="bx bx-cart-add"></i><span>Tambah ke Keranjang</span>`;

    if(produk.stok <= 0){
    btn.classList.add('bg-gray-400','cursor-not-allowed');
    btn.disabled = true;
    }else{
    btn.classList.add('bg-pink-500','hover:bg-pink-600');
    btn.addEventListener('click', ()=> addToCart(produk.id));
    }


    const detail = document.createElement('a');
    detail.href = `detail.php?id=${produk.id}`;
    detail.className = 'text-pink-600 hover:underline';
    detail.textContent = 'Lihat Detail';

    actions.appendChild(btn);
    actions.appendChild(detail);

    body.appendChild(title);
    body.appendChild(price);
    body.appendChild(cat);
    body.appendChild(stok);
    body.appendChild(actions);

    card.appendChild(img);
    card.appendChild(body);
    produkListEl.appendChild(card);

    setTimeout(()=>{
      card.classList.remove("opacity-0","scale-90");
      card.classList.add("opacity-100","scale-100");
    },100*index);
  });
}

/* ================= FILTER ================= */

function applyFilter(){
  let filtered = produkData;

  // filter kategori
  if(activeKategori !== "Semua"){
    filtered = filtered.filter(p => p.kategori === activeKategori);
  }

  // filter search
  if(searchInput && searchInput.value.trim() !== ""){
    const keyword = searchInput.value.toLowerCase();
    filtered = filtered.filter(p =>
      p.nama.toLowerCase().includes(keyword)
    );
  }

  renderProduk(filtered);
}

/* ================= EVENT ================= */

// kategori klik
kategoriBtns.forEach(btn=>{
  btn.addEventListener("click",()=>{
    kategoriBtns.forEach(b=>{
      b.classList.toggle("bg-pink-500", b===btn);
      b.classList.toggle("text-white", b===btn);
      b.classList.toggle("bg-white", b!==btn);
      b.classList.toggle("text-pink-600", b!==btn);
    });
    activeKategori = btn.dataset.kategori;
    applyFilter();
  });
});

// search input
if(searchInput){
  searchInput.addEventListener("input", applyFilter);
}

/* ================= CART ================= */

async function addToCart(id, qty = 1){
  if (!isLoggedIn) {
    showToast("Silakan login terlebih dahulu.");
    window.location.href = "login.php";
    return;
  }

  try {
    const res = await fetch("tambah_keranjang.php", {
      method: "POST",
      credentials: "include",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ produk_id: id, qty })
    });

    const data = await res.json();
    if(data.success){
      showToast(data.message);
      document.getElementById("cart-count").textContent =
        data.total ?? data.cartCount ?? 0;
    }else{
      showToast(data.message || "Gagal menambahkan ke keranjang");
    }
  } catch(e){
    console.error(e);
    showToast("Terjadi kesalahan server");
  }
}

// badge awal
async function updateCartBadge(){
  const badge = document.getElementById("cart-count");
  if(!badge || !isLoggedIn) return;

  try{
    const res = await fetch("total_keranjang.php",{ credentials:"include" });
    const data = await res.json();
    badge.textContent = data.total ?? 0;
  }catch(e){
    badge.textContent = "0";
  }
}

/* ================= INIT ================= */

applyFilter();
updateCartBadge();
