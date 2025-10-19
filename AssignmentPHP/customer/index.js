const toggle_aside = document.getElementById("show_aside");
const hide_aside = document.getElementById("hideSide");
const toggle = document.querySelector("#togglebar");
toggle_aside.addEventListener("click", () => {
  toggle.classList.remove("togglebar");
  toggle.style.animation = "sidebarAnimationsIn 0.5s ease-in-out";
});
hide_aside.addEventListener("click", () => {
  toggle.classList.add("togglebar");
  toggle.style.animation = "sidebarAnimationsOut 0.5s ease-in-out";
});
// Slider============>
const img = document.querySelectorAll("article >  img");
const btn_left = document.querySelector(".btn_next");
const btn_right = document.querySelector(".btn_after");
const allDote = document.querySelectorAll(".box");

btn_left.addEventListener("click", left_Slide);
let counter = 0;
function left_Slide() {
  img[counter].style.animation = "sliderOut 0.5s forwards";
  if (counter >= img.length - 1) {
    counter = 0;
  } else {
    counter++;
  }
  img[counter].style.animation = "sliderInt 0.5s forwards";
  AutoDote();
}
btn_right.addEventListener("click", right_Slide);
function right_Slide() {
  img[counter].style.animation = "slider_threeOut 0.5s forwards";
  if (counter == 0) {
    counter = img.length - 1;
  } else {
    counter--;
  }
  img[counter].style.animation = "slider_threeInt 0.5s forwards";
  AutoDote();
}
// Autto Slider ==================================>
function AutoSilder() {
  interval = setInterval(() => {
    right_Slide();
    AutoDote();
  }, 2000);
}
AutoSilder();
//Hover Clear Interval ==>
const contenerSlder = document.querySelector("article");
contenerSlder.addEventListener("mouseover", () => {
  clearInterval(interval);
});
// mouseleave ==>
contenerSlder.addEventListener("mouseleave", () => {
  AutoSilder();
});
//=========Alldote===============>
function AutoDote() {
  for (let i = 0; i < allDote.length; i++) {
    allDote[i].className = allDote[i].className.replace("active", "");
  }
  allDote[counter].className += " active";
}
// ===========Dote Click Events=================>
allDote.forEach(function (dot) {
  dot.addEventListener("click", function (event) {
    event.currentTarget.classList.add("active");
    const dotIndex = event.currentTarget.getAttribute("attr");
    if (dotIndex > counter) {
      img[counter].style.animation = "sliderOut 0.5s forwards";
      counter = dotIndex;
      img[counter].style.animation = "sliderInt 0.5s forwards";
    } else if (dotIndex == counter) {
      return;
    } else {
      img[counter].style.animation = "slider_threeOut 0.5s forwards";
      counter = dotIndex;
      img[counter].style.animation = "slider_threeInt 0.5s forwards";
    }
    AutoDote();
  });
});
// ======================btn========================================>

function updateQuantity(change, productId) {
  const qtySpan = document.getElementById(`order_qty_${productId}`);
  const qtyInput = document.getElementById(`hidden_order_qty_${productId}`);
  const minusButton = document.querySelector(
    `[data-product-id="${productId}"]`
  );

  let currentQty = parseInt(qtySpan.textContent);
  currentQty += change;
  if (minusButton) {
    minusButton.classList.add("generatBtnOrder");
  }

  if (currentQty <= 0) {
    if (minusButton) {
      minusButton.classList.remove("generatBtnOrder");
    }
  }

  // Update visible quantity and hidden input value
  qtySpan.textContent = currentQty;
  qtyInput.value = currentQty;
}

// ============Live Searching=================>

$(document).ready(function () {
  $("#live_search").keyup(function () {
    var input = $(this).val();
    $.ajax({
      url: "module/classsSearchProduct.php", // if in a subdirectory
      type: "POST",
      data: { input: input },
      success: function (data) {
        $("#searchresult").html(data);
        $("#searchresult").css("display", "flex");
      },
      error: function () {
        $("#searchresult").html("<p>An error occurred. Please try again.</p>");
      },
    });
  });
  // ===>
  function fetchSearchProduct() {
    $.ajax({
      url: "module/classsSearchProduct.php",
      type: "POST",
      data: { input: "" },
      success: function (data) {
        $("#searchresult").html(data);
        $("#searchresult").css("display", "flex");
      },
      error: function () {
        $("#searchresultt").html("<p>An error occurred. Please try again.</p>");
      },
    });
  }
  fetchSearchProduct();
});
//======================>
const checks = document.querySelectorAll(".mycheck");
const toggles = document.querySelector(".showing");
const hideme = document.querySelector(".hideme");

checks.forEach((check) => {
  check.addEventListener("click", () => {
    toggles.classList.add("active");
  });
});

hideme.addEventListener("click", () => {
  toggles.classList.remove("active");
});
// =========
const checks_profile = document.querySelectorAll(".mycheck_profile");
const toggles_profile = document.querySelector(".showing_ptofile");
const hideme_profile = document.querySelector(".hideme_profile");
checks_profile.forEach((check) => {
  check.addEventListener("click", () => {
    toggles_profile.classList.add("active");
    console.log(toggles_profile);
  });
});
hideme_profile.addEventListener("click", () => {
  toggles_profile.classList.remove("active");
});
console.log(hideme_profile);
