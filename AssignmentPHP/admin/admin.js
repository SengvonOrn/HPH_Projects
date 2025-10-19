document.getElementById("img").addEventListener("change", function (event) {
  const file = event.target.files[0];
  if (file) {
    const imgPreview = document.getElementById("preview");
    const objectURL = URL.createObjectURL(file);
    imgPreview.src = objectURL;
  }
});
//=================================>
const addItem = document.getElementById("addItem");
const ListItem = document.getElementById("ListItem");
const Order = document.getElementById("Order");
const btnClicks = document.querySelectorAll(".btnClick");
const toggle_input_one = document.querySelector(".toggle_input_one_search");
const toggle_input_two = document.querySelector(".toggle_input_two_search");

btnClicks.forEach((button) => {
  button.addEventListener("click", () => {
    const text = button.textContent.trim();

    // Reset animations and visibility classes
    addItem.classList.remove("show");
    ListItem.classList.remove("show");
    Order.classList.remove("show");

    toggle_input_one.classList.remove("show_input_one", "hid_input_two");
    toggle_input_two.classList.add("hid_input_two");

    if (text === "Add Item") {
      addItem.classList.add("show");
      addItem.style.transform = "translateY(0%)";
      ListItem.style.transform = "translateY(100%)";
      Order.style.transform = "translateY(200%)";
    } else if (text === "List Item") {
      toggle_input_one.classList.add("show_input_one");
      toggle_input_two.classList.add("hid_input_two");
      ListItem.classList.add("show");
      addItem.style.transform = "translateY(-100%)";
      ListItem.style.transform = "translateY(0%)";
      Order.style.transform = "translateY(100%)";
    } else if (text === "Order Item") {
      toggle_input_two.classList.remove("hid_input_two");
      toggle_input_one.classList.add("hid_input_two");
      Order.classList.add("show");
      addItem.style.transform = "translateY(-200%)";
      ListItem.style.transform = "translateY(-100%)";
      Order.style.transform = "translateY(0%)";
    }
  });
});

// ================================>
const hide = document.getElementById("toggle_sms");
const show = document.querySelector(".togglesms");

hide.addEventListener("click", () => {
  show.classList.toggle("smsShowing");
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
//===================Live Searchbar================>

$(document).ready(function () {
  // Filter users as the user types in the input
  $(".live_search").keyup(function () {
    var input = $(this).val();
    // alert(input);
    $.ajax({
      url: "classSearchProduct.php",
      type: "POST",
      data: { input: input },
      success: function (data) {
        $("#p_name").val(data.name);
        $("#searchresult").html(data);
        $("#searchresult").css("display", "block");
      },
      error: function () {
        $("#searchresult").html("<p>An error occurred. Please try again.</p>");
      },
    });
  });
  //===========>
  function fetchAllUsers() {
    $.ajax({
      url: "classSearchProduct.php",
      type: "POST",
      data: { input: "" }, // Send empty input to fetch all users
      success: function (data) {
        $("#searchresult").html(data);
        $("#searchresult").css("display", "block");
      },

      error: function () {
        $("#searchresult").html("<p>An error occurred. Please try again.</p>");
      },
    });
  }
  // Fetch all users on page load
  fetchAllUsers();
});

//======show loading===>
//===================Live Searchbar================>

$(document).ready(function () {
  // Filter users as the user types in the input
  $(".live_search_two").keyup(function () {
    var input = $(this).val();
    // alert(input);
    $.ajax({
      url: "searchAddress.php",
      type: "POST",
      data: { input: input },
      success: function (data) {
        $("#p_name").val(data.name);
        $("#searchresult_two").html(data);
        $("#searchresult_two").css("display", "block");
      },
      error: function () {
        $("#searchresult_two").html(
          "<p>An error occurred. Please try again.</p>"
        );
      },
    });
  });
  //===========>
  function fetchAllUsers() {
    $.ajax({
      url: "searchAddress.php",
      type: "POST",
      data: { input: "" }, // Send empty input to fetch all users
      success: function (data) {
        $("#searchresult_two").html(data);
        $("#searchresult_two").css("display", "block");
      },

      error: function () {
        $("#searchresult_two").html(
          "<p>An error occurred. Please try again.</p>"
        );
      },
    });
  }
  // Fetch all users on page load
  fetchAllUsers();
});

//======show loading===>

//==>
