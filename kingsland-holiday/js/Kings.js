// Description: Custom JS file for Kings Theme
// Used in: All pages
// Author: jitendra ghodela
// Created: 26/11/2024
// make sure to add this file in the main js file
// Destinations
// section ens

// Add FAQ functionality with null check
if (document.getElementById("add-faq-btn")) {
  document.getElementById("add-faq-btn").addEventListener("click", function () {
    var faqRepeater = document.getElementById("faq-repeater");
    var newIndex = faqRepeater.children.length;
    var newFAQItem = `<div class="faq-item" style="margin-bottom: 10px;">
<input type="text" name="faqs[${newIndex}][question]" placeholder="Question" style="width: 48%; margin-right: 2%;" />
<input type="text" name="faqs[${newIndex}][answer]" placeholder="Answer" style="width: 48%;" />
</div>`;
    faqRepeater.insertAdjacentHTML("beforeend", newFAQItem);
  });
}

// Add new hotel item with null check
if (document.getElementById("add-hotel-btn")) {
  document.getElementById("add-hotel-btn").addEventListener("click", function () {
    var hotelsRepeater = document.getElementById("hotels-repeater");
    var newIndex = hotelsRepeater.children.length;
    var newHotelItem = `
    <div class="hotel-item" style="margin-bottom: 10px; display:flex; gap: 7px; align-items: stretch;">
      <div>
        <img src="" alt="Hotel Image" style="width: 150px; height: 150px; margin-top: 10px;">
        <div style="display:flex; justify-content: space-evenly;">
          <button type="button" class="upload-image-btn" data-target="hotels[${newIndex}][image]" style="width: 72px; height: 47px; padding:0;">Upload Image</button>
          <button type="button" class="remove-hotel-btn" style="width: 72px; height: 47px; padding:0;">Remove</button>
        </div>
      </div>
      <div style="display:inline">
        <input type="text" name="hotels[${newIndex}][name]" placeholder="Hotel Name" />
        <input type="text" name="hotels[${newIndex}][address]" placeholder="Hotel Address" />
        <p class="note">
          Note: Write city in 2nd Last
        </p>
      </div>
      <input type="hidden" name="hotels[${newIndex}][image]" value="" />
      <select name="hotels[${newIndex}][rating]" style="width: 20%; height:10%">
        <option value="1">1 Star</option>
        <option value="2">2 Stars</option>
        <option value="3">3 Stars</option>
        <option value="4">4 Stars</option>
        <option value="5">5 Stars</option>
      </select>
    </div>`;
    hotelsRepeater.insertAdjacentHTML("beforeend", newHotelItem);
  });
}

// Event delegation to handle removal of hotel items with null check
if (document.getElementById("hotels-repeater")) {
  document
    .getElementById("hotels-repeater")
    .addEventListener("click", function (e) {
      if (e.target && e.target.classList.contains("remove-hotel-btn")) {
        e.target.closest(".hotel-item").remove();
      }
    });
}// Media uploader for hotel images
document.addEventListener("click", function (e) {
  if (e.target && e.target.classList.contains("upload-image-btn")) {
    e.preventDefault();
    var targetInput = document.querySelector(
      'input[name="' + e.target.getAttribute("data-target") + '"]'
    );
    var targetImage = e.target.closest(".hotel-item").querySelector("img");
    var customUploader = wp
      .media({
        title: "Select Image",
        button: {
          text: "Use this image",
        },
        multiple: false,
      })
      .on("select", function () {
        var attachment = customUploader
          .state()
          .get("selection")
          .first()
          .toJSON();
        targetInput.value = attachment.url;
        targetImage.src = attachment.url;
      })
      .open();
  }
});

// inclusions or exclusions with null checks
if (document.getElementById("add-inclusion-btn")) {
  document
    .getElementById("add-inclusion-btn")
    .addEventListener("click", function () {
      var inclusionsRepeater = document.getElementById("inclusions-repeater");
      var newIndex = inclusionsRepeater.children.length;
      var newInclusionItem = `<div class="inclusion-item" style="margin-bottom: 10px;">
<input type="text" name="inclusions[${newIndex}]" style="width: 90%;" />
<button type="button" class="remove-inclusion-btn">Remove</button>
</div>`;
      inclusionsRepeater.insertAdjacentHTML("beforeend", newInclusionItem);
    });
}

// Event delegation to handle removal of inclusion items with null check
if (document.getElementById("inclusions-repeater")) {
  document
    .getElementById("inclusions-repeater")
    .addEventListener("click", function (e) {
      if (e.target && e.target.classList.contains("remove-inclusion-btn")) {
        e.target.parentElement.remove();
      }
    });
}

if (document.getElementById("add-exclusion-btn")) {
  document
    .getElementById("add-exclusion-btn")
    .addEventListener("click", function () {
      var exclusionsRepeater = document.getElementById("exclusions-repeater");
      var newIndex = exclusionsRepeater.children.length;
      var newExclusionItem = `<div class="exclusion-item" style="margin-bottom: 10px;">
<input type="text" name="exclusions[${newIndex}]" style="width: 90%;" />
<button type="button" class="remove-exclusion-btn">Remove</button>
</div>`;
      exclusionsRepeater.insertAdjacentHTML("beforeend", newExclusionItem);
    });
}

// Event delegation to handle removal of exclusion items with null check
if (document.getElementById("exclusions-repeater")) {
  document
    .getElementById("exclusions-repeater")
    .addEventListener("click", function (e) {
      if (e.target && e.target.classList.contains("remove-exclusion-btn")) {
        e.target.parentElement.remove();
      }
    });
}
// section ens
//

document.addEventListener("DOMContentLoaded", function () {
  // Get all sidebar links
  const tabLinks = document.querySelectorAll(".admon-css-tab-link");
  // Get all content sections
  const tabContents = document.querySelectorAll(".admon-css-tab-content");

  tabLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      // Remove active class from all links
      tabLinks.forEach((link) => link.classList.remove("active"));
      // Add active class to the clicked link
      this.classList.add("active");

      // Get the tab that corresponds to the clicked link
      const tabId = this.getAttribute("data-tab");

      // Hide all content sections
      tabContents.forEach((content) => content.classList.remove("active"));

      // Show the content that corresponds to the clicked link
      document.getElementById(tabId).classList.add("active");
    });
  });
});
// end section ens

function toggleFaq(element) {
  var answer = element.nextElementSibling;
  var arrow = element.querySelector(".arrow i");
  
  // Toggle active class on question
  element.classList.toggle("active");
  
  // Toggle active class on answer for smooth animation
  answer.classList.toggle("active");
  
  // Update arrow direction for visual feedback
  if (answer.classList.contains("active")) {
    if (arrow) {
      arrow.style.transform = "rotate(180deg)";
    }
  } else {
    if (arrow) {
      arrow.style.transform = "rotate(0deg)";
    }
  }
}
// header with null check
document.addEventListener("DOMContentLoaded", function () {
  var mobTabSticky = document.querySelector(".mob-tab-sticky");
  var header = document.querySelector("header"); // Adjust the selector to match your header element

  if (mobTabSticky && header) {
    window.addEventListener("scroll", function () {
      if (window.scrollY > header.offsetHeight || header.offsetHeight === 0) {
        mobTabSticky.style.position = "fixed";
        mobTabSticky.style.top = "0px";
      } else {
        mobTabSticky.style.position = "static";
      }
    });
  }
});

// contact from
// Show modal
function showContactForm() {
  var fromM = document.querySelector(".fromM");
  var modalOverlay = document.querySelector(".modal-overlay");
  if (fromM) fromM.classList.add("show-modal");
  if (modalOverlay) modalOverlay.classList.add("show-modal");
}

// Hide modal
function hideContactForm() {
  var fromM = document.querySelector(".fromM");
  var modalOverlay = document.querySelector(".modal-overlay");
  if (fromM) fromM.classList.remove("show-modal");
  if (modalOverlay) modalOverlay.classList.remove("show-modal");
}

// Event listeners with null checks
var closeBtn = document.querySelector(".close-btn");
var modalOverlay = document.querySelector(".modal-overlay");

if (closeBtn) {
  closeBtn.addEventListener("click", hideContactForm);
}

if (modalOverlay) {
  modalOverlay.addEventListener("click", hideContactForm);
}

jQuery(document).ready(function ($) {
  // Select All functionality
  $("#select_all_services").on("change", function () {
    var isChecked = $(this).prop("checked");
    $('input[name="services[]"]').prop("checked", isChecked);
  });

  // Update Select All when individual checkboxes change
  $('input[name="services[]"]').on("change", function () {
    var totalServices = $('input[name="services[]"]').length;
    var checkedServices = $('input[name="services[]"]:checked').length;
    $("#select_all_services").prop(
      "checked",
      totalServices === checkedServices
    );
  });
});
