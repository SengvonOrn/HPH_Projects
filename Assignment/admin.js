document.getElementById("img").addEventListener("change", function (event) {
  const file = event.target.files[0];
  if (file) {
    const imgPreview = document.getElementById("preview");
    const objectURL = URL.createObjectURL(file);
    imgPreview.src = objectURL;
  }
});

const addItem = document.getElementById("addItem");
const ListItem = document.getElementById("ListItem");
const Order = document.getElementById("Order");
const btnClicks = document.querySelectorAll(".btnClick");
btnClicks.forEach((button) => {
  button.addEventListener("click", () => {
    const text = button.textContent.trim();

    // Reset animations
    addItem.classList.remove("show");
    ListItem.classList.remove("show");
    Order.classList.remove("show");

    // Apply animations based on the button clicked
    if (text === "Add Item") {
      addItem.classList.add("show");
      addItem.style.transform = "translateY(0%)";
      ListItem.style.transform = "translateY(100%)";
      Order.style.transform = "translateY(200%)";
    } else if (text === "List Item") {
      ListItem.classList.add("show");
      addItem.style.transform = "translateY(-100%)";
      ListItem.style.transform = "translateY(0%)";
      Order.style.transform = "translateY(100%)";
    } else if (text === "Order Item") {
      Order.classList.add("show");
      addItem.style.transform = "translateY(-200%)";
      ListItem.style.transform = "translateY(-100%)";
      Order.style.transform = "translateY(0%)";
    }
  });
});

//==================================>
const sibarshow = document.getElementById("toggle-sibar");
const asideBar = document.querySelector(".asideBar");

sibarshow.addEventListener("click", () => {
  asideBar.style.animation = "sidebarAnimationsIn 0.5s ease-in-out";
  asideBar.classList.remove("asideBartoggle");
});
const hideAsibar = document.getElementById("hideAsibar");
hideAsibar.addEventListener("click", () => {
  asideBar.style.animation = "sidebarAnimationsOut 0.5s ease-in-out";
  asideBar.classList.add("asideBartoggle");
});
