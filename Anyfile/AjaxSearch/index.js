$(document).ready(function () {
  $("#live_search").keyup(function () {
    var input = $(this).val();
    if (input !== "") {
      $.ajax({
        url: "livesearch.php",
        type: "POST",
        data: { input: input }, // Adjusted to match PHP's expectation
        success: function (data) {
          $("#searchresult").html(data);
          $("#searchresult").css("display", "block");
        },
      });
    } else {
      $("#searchresult").html(data); // Clear results when input is empty
      $("#searchresult").css("display", "block");
    }
  });
});
