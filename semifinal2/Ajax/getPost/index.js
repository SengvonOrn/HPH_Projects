// $(document).ready(function () {
//   $("#button").click(function () {
//     $.get(
//       "text.txt", // url
//       function (data, status) {
//         $("#test").html(data);
//         alert(status);
//       }
//     );
//   });
// });
//===========================>
$(document).ready(function () {
  $("input").keyup(function () {
    var name = $("input").val();
    $.post(
      "suggestion.php",
      { suggestion: name }, // data object
      function (data, status) {
        // callback
        $("#test").html(data);
      }
    );
  });
});
