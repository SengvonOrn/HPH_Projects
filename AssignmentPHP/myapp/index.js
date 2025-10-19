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
/// ===============searching===========>
$(document).ready(function () {
  // Filter users as the user types in the input
  $("#live_search").keyup(function () {
    var input = $(this).val();
    $.ajax({
      url: "classSearch.php",
      type: "POST",
      data: { input: input },
      success: function (data) {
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
      url: "classSearch.php",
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
// ======================>
