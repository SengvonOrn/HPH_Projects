document.getElementById("img").addEventListener("change", function (event) {
  const file = event.target.files[0];
  if (file) {
    const imgPreview = document.getElementById("preview");
    const objectURL = URL.createObjectURL(file);
    imgPreview.src = objectURL;
  }
});
