const showSidebar = document.getElementById("show-sidebar");
const add_event_toggle = document.getElementById("add_event_toggle");
const hideMenu = document.getElementById("hideMenu");
const d_lg_none = document.querySelector(".d_lg_none");
const d_none = document.querySelector(".d-none");

d_lg_none.classList.add("d-lg-none");
showSidebar.addEventListener("click", () => {
  add_event_toggle.style.width = "500px";
  add_event_toggle.style.transition = "all 0.1s ease-in-out";
  d_lg_none.style.display = "none";
  d_none.classList.toggle("d-none");
});

hideMenu.addEventListener("click", () => {
  add_event_toggle.style.width = "0px";
  add_event_toggle.style.transition = "all 0.1s ease-in-out";
  d_lg_none.style.display = "flex";
  d_lg_none.classList.remove("d-lg-none");
  d_none.classList.add("d-none");
});

//=====================>
window.addEventListener("scroll", () => {
  var header = document.querySelector("header");
  header.classList.toggle("sticky", window.scrollY > 0);
});

///====================================>
const itemElement = document.querySelectorAll(".span-element");
const setColors = [
  "red",
  "black",
  "blue",
  "#6b82e2",
  "#c7ff87",
  "#5a8135",
  "rgba(254, 1, 157, 1)",
  "rgba(254, 251, 253, 1)",
];
function randomColor() {
  return setColors[Math.floor(Math.random() * setColors.length)];
}

let currentItem = 0;
let interval = setInterval(() => {
  itemElement.item(currentItem).style.animation = "wave 2s linear infinite";
  itemElement.item(currentItem).style.color = randomColor();
  currentItem++;
  if (currentItem >= itemElement.length) {
    currentItem = 0;
  }
}, 100);
