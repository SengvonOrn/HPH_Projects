$(document).ready(function () {
  // Filter users as the user types in the input
  $("#live_search").keyup(function () {
    var input = $(this).val();
    // alert(input);
    $.ajax({
      url: "searchData.php",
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
      url: "searchData.php",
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
