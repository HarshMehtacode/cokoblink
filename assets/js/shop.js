document.addEventListener("DOMContentLoaded", function () {

  const buttons = document.querySelectorAll(".filter-btn");
  const products = document.querySelectorAll(".product-card");

  buttons.forEach(btn => {
    btn.addEventListener("click", () => {

      let category = btn.getAttribute("data-filter");

      products.forEach(product => {
        if(product.getAttribute("data-category") === category){
          product.style.display = "block";
        } else {
          product.style.display = "none";
        }
      });

      // active class
      buttons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

    });
  });

});
let category = btn.getAttribute("data-filter");

products.forEach(product => {
  if(product.getAttribute("data-category") === category){
    product.style.display = "block";
  } else {
    product.style.display = "none";
  }
});
filterProducts("dragee");

let found = false;

products.forEach(product => {
  if(product.getAttribute("data-category") === category){
    product.style.display = "block";
    found = true;
  } else {
    product.style.display = "none";
  }
});

if(!found){
  document.getElementById("productArea").innerHTML = "<p style='text-align:center'>No products found</p>";
}
