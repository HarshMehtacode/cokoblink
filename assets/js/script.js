// ================= SEARCH =================
document.addEventListener("DOMContentLoaded", function(){

  const openBtn = document.getElementById("openSearch");
  const closeBtn = document.getElementById("closeSearch");
  const overlay = document.getElementById("searchOverlay");
  const input = document.getElementById("searchInput");
  const result = document.getElementById("liveResult");

  if(openBtn){
    openBtn.onclick = () => {
      overlay.style.display = "block";
      input.focus();
    };
  }

  if(closeBtn){
    closeBtn.onclick = () => {
      overlay.style.display = "none";
      result.style.display = "none";
      input.value = "";
    };
  }

  if(input){
    input.addEventListener("keyup", function(){

      let query = this.value.trim();

      if(query.length < 1){
        result.style.display = "none";
        return;
      }

      fetch("search-live.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "query=" + encodeURIComponent(query)
      })
      .then(res => res.text())
      .then(data => {
        result.innerHTML = data;
        result.style.display = "block";
      });

    });
  }

});

// ================= PRODUCT PAGE QTY =================
function productQtyChange(val){
  let qty = document.getElementById("qty");
  let formQty = document.getElementById("formQty");

  if(!qty || !formQty) return;

  let current = parseInt(qty.value) || 1;
  let newQty = current + val;

  if(newQty >= 1){
    qty.value = newQty;
    formQty.value = newQty;
  }
}

let qtyInput = document.getElementById("qty");
if(qtyInput){
  qtyInput.addEventListener("input", function(){
    let val = parseInt(this.value);
    if(isNaN(val) || val < 1){
      this.value = 1;
    }
    document.getElementById("formQty").value = this.value;
  });
}

// ================= COUPON =================
function applyCoupon(){
  let input = document.getElementById("couponCode");
  let msg = document.getElementById("successMsg");

  if(!input || !msg) return;

  let code = input.value.trim();

  fetch("apply_coupon.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "code=" + encodeURIComponent(code)
  })
  .then(res => res.text())
  .then(data => {

    if(data == "valid"){
      msg.innerHTML = " Coupon Applied!";
      msg.style.color = "gold";
    }else{
      msg.innerHTML = "Invalid Coupon";
      msg.style.color = "red";
    }

    msg.style.display = "block";

    setTimeout(() => {
      msg.style.display = "none";
    }, 3000);

  });
}
window.addEventListener("load", function () {
    let popup = document.getElementById("offerPopup");

    if (popup) {
        popup.style.display = "flex";
    }
});

function closePopup() {
    document.getElementById("offerPopup").style.display = "none";
}
// ================= PAYMENT =================
document.querySelectorAll("input[name='payment']").forEach(el => {
  el.addEventListener("change", function(){
    let upiBox = document.getElementById("upiBox");
    if(!upiBox) return;

    if(this.value == "upi"){
      upiBox.style.display = "block";
    }else{
      upiBox.style.display = "none";
    }
  });
});

// ================= HAMPER SYSTEM =================
let hamper = [];
let total = 0;

// ADD ITEM
function addItem(id, name, price, image){
  price = parseFloat(price);

  let found = hamper.find(item => item.id == id);

  if(found){
    found.qty += 1;
  }else{
    hamper.push({id, name, price, image, qty:1});
  }

  updateTotal();
  renderHamper();
}

// TOTAL
function updateTotal(){
  total = 0;
  hamper.forEach(item => {
    total += item.price * item.qty;
  });
}

// RENDER
function renderHamper(){
  let box = document.getElementById("selectedItems");

  if(!box) return;

  box.innerHTML = "";

  hamper.forEach((item, index) => {
    box.innerHTML += `
      <div class="hamper-item">
        <img src="${item.image}">
        
        <div style="flex:1;">
          <div>${item.name}</div>

          <div class="qty-box-mini">
            <button onclick="changeHamperQty(${index}, -1)">-</button>
            <span>${item.qty}</span>
            <button onclick="changeHamperQty(${index}, 1)">+</button>
          </div>
        </div>

        <div>₹${item.price * item.qty}</div>

        <span onclick="removeItem(${index})" style="cursor:pointer;">❌</span>
      </div>
    `;
  });

  document.getElementById("totalPrice").innerText = total;
}

// CHANGE QTY (RENAMED)
function changeHamperQty(index, change){
  hamper[index].qty += change;

  if(hamper[index].qty <= 0){
    hamper.splice(index,1);
  }

  updateTotal();
  renderHamper();
}

// REMOVE
function removeItem(index){
  hamper.splice(index,1);
  updateTotal();
  renderHamper();
}

// GO TO CART
function goToCart(){
  if(hamper.length === 0){
    alert("Select products first!");
    return;
  }

  fetch("add_hamper.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({hamper: hamper})
  })
  .then(res => res.text())
  .then(() => {
    window.location.href = "cart.php";
  });
}
function openProduct(id){
  window.location.href = "product.php?id=" + id;
}


/* === Faqs page mate nu code ======*/ 

let faq=document.querySelectorAll(".faq-item");

faq.forEach(item=>{

let question=item.querySelector(".faq-question");

question.addEventListener("click",()=>{

item.classList.toggle("active");

});

});
