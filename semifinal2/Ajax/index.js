$(document).ready(function () {
  $("#btn").click(function () {
    $("#test").load(
      "note.txt", // URL to load
      { name: "sengvun", lastname: "orn" }, // Data to send (via POST)
      function () {
        // Callback after load
        alert("Hi data!");
      }
    );
  });
});

//==========================>

$(document).ready(function () {
  var commandsCount = 2;
  $("#btn-more").click(function () {
    commandsCount += 2;
    $("#commands").load("load-commands.php", {
      commandNewCount: commandsCount,
    });
  });
});

//============================>

