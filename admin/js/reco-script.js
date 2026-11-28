const API_URL = ajax_var.resturl;
const API_URL_LICENSE = ajax_var.restlicenseurl;
const NONCE = ajax_var.nonce;

// Forms on the page: one for all media ("general") and one per public post type
const POSTTYPES = ["general", ...(ajax_var.posttypes || [])];

// Helper function to hide all tab content
function hideAllTabContent() {
  const tabContentElements = document.getElementsByClassName("tabcontent");
  for (let element of tabContentElements) {
    element.style.display = "none";
  }
}

// Helper function to deactivate all tab links
function deactivateAllTabLinks() {
  const tabLinkElements = document.getElementsByClassName("tablinks");
  for (let element of tabLinkElements) {
    element.className = element.className.replace(" active", "");
    const imgElement = element.querySelector("img");
    if (imgElement) {
      const imgSrc = imgElement.getAttribute("src");
      imgElement.setAttribute("src", imgSrc.replace("active", ""));
    }
  }
}

function openTab(evt, tabName, activePage = "openDefault") {
  hideAllTabContent();
  deactivateAllTabLinks();
  evt.stopPropagation();
  evt.preventDefault();
  document.getElementById(tabName).style.display = "block";

  const parent = document.getElementById(activePage);

  document.querySelectorAll("[id^='menu-item-']").forEach((child) => {
    child.classList.remove("active");
  });

  const child = document.getElementById("menu-item-" + tabName);
  parent && parent.classList.add("active");
  child && child.classList.add("active");

  const img = parent && parent.querySelector("img");
  if (img) {
    img.setAttribute("src", img.getAttribute("src").replace(".svg", "active.svg"));
  }
}

const RecoApi = {
  get(endpoint) {
    return fetch(endpoint, {
      method: "GET",
      headers: {
        Accept: "application/json",
        "X-WP-Nonce": NONCE,
      },
    })
      .then(this._handleError)
      .then(this._handleContentType)
      .catch(this._throwError);
  },

  post(endpoint, body) {
    return fetch(endpoint, {
      method: "POST",
      headers: {
        "content-type": "application/json",
        "X-WP-Nonce": NONCE,
      },
      body: body,
    })
      .then(this._handleError)
      .then(this._handleContentType)
      .catch(this._throwError);
  },

  _handleError(err) {
    if (!err.ok) throw new Error(err.statusText);
    return err;
  },

  _handleContentType(res) {
    const contentType = res.headers.get("content-type");
    if (contentType && contentType.includes("application/json")) {
      return res.json();
    }
    throw new Error("Expected JSON response.");
  },

  _throwError(err) {
    throw new Error(err);
  },
};

function formFor(postType) {
  return document.getElementById(`imageSettings-${postType}`);
}

function initializeRangeSlider(form) {
  const sliderEl = form.querySelector(".range-input");
  const sliderValue = form.querySelector(".value2");

  sliderEl?.addEventListener("input", (event) => {
    const tempSliderValue = event.target.value;
    sliderValue.textContent = tempSliderValue;
    const progress = (tempSliderValue / sliderEl.max) * 100;
    sliderEl.style.background = `linear-gradient(to right, #4272F9 ${progress}%, #ccc ${progress}%)`;
  });
}

function initializeColorPicker(form, $) {
  const picker = $(form).find(".bgcolor");
  const pickerView = form.querySelector(".bgcolorView");
  const pickerContainer = form.querySelector(".colorpickcontainer");
  const swatch = form.querySelector(".blokkie");
  if (!picker.length || !pickerView || typeof picker.wpColorPicker !== "function") {
    return;
  }

  picker.wpColorPicker({
    change: function () {
      const color = picker.iris("color");
      pickerView.value = color;
      swatch.setAttribute("style", `background-color: ${color} !important`);
    },
  });

  pickerView.addEventListener("focus", () => {
    picker.iris("toggle");
  });

  // Typing a color updates the swatch too
  pickerView.addEventListener("input", () => {
    swatch.setAttribute("style", `background-color: ${pickerView.value || "#FFFFFF"} !important`);
  });

  //Click outside of colorpicker to close, but allow click on pickerview
  document.addEventListener("click", (event) => {
    if (!pickerContainer.contains(event.target)) {
      picker.iris("hide");
    }
  });
}

function initializeResizeDimensions(form) {
  const resizeDimensions = form.querySelector(".resizeDimensions");
  const fields = [form.querySelector("input[name='width']"), form.querySelector("input[name='height']")];

  const toggle = () => {
    fields.forEach((el) => {
      ["cursor-not-allowed", "pointer-events-none", "opacity-40"].forEach((cls) =>
        el.classList.toggle(cls, !resizeDimensions.checked)
      );
    });
  };

  resizeDimensions.addEventListener("click", toggle);
  toggle();
}

// The post type switch exists twice: on the overview card and in the post type's form. Keep them in sync.
function initializePostTypeSwitches() {
  document.querySelectorAll("input[name='enablePostType'], input[name='enablePostTypeOverride']").forEach((input) => {
    input.addEventListener("change", () => {
      document
        .querySelectorAll(`input[data-posttype='${input.dataset.posttype}']`)
        .forEach((other) => (other.checked = input.checked));
    });
  });
}

//Collect the image settings of all forms
function fillandGetImageSettings() {
  const imageOptions = {};
  POSTTYPES.forEach((postType) => {
    const form = formFor(postType);
    if (!form) {
      return;
    }

    // General is always enabled
    const enabledInput = document.querySelector(`#enablePostType-${postType}`);
    const enabled = postType === "general" ? true : !!enabledInput?.checked;

    imageOptions[postType] = {
      enabled: enabled,
      width: form.querySelector("input[name='width']").value,
      height: form.querySelector("input[name='height']").value,
      convert: form.querySelector("select[name='convert']").value,
      enableResizeDimensions: form.querySelector("input[name='resizeDimensions']").checked,
      compression: form.querySelector(".range-input").value,
      method: form.querySelector("select[name='method']").value,
      background: form.querySelector(".bgcolorView").value,
    };
  });
  return imageOptions;
}

// Function to handle saving the settings form
function saveSettings() {
  const roleInputs = document.querySelectorAll(".role-to-ignore input");
  let roleCollection = Array.from(roleInputs)
    .filter((input) => input.checked)
    .map((input) => input.getAttribute("data-name"))
    .join(",");

  const enableResizeValue = document.querySelector(".enableresize input").checked ? 1 : 0;

  const data = JSON.stringify({
    ignoredroles: roleCollection,
    enableresize: enableResizeValue,
    imageoptions: [fillandGetImageSettings()],
  });

  RecoApi.post(API_URL, data)
    .then(() => location.reload())
    .catch((error) => console.error(error));
}

//Jquery for colorpicker
jQuery(document).ready(function ($) {
  document.getElementById("openDefault").click();

  POSTTYPES.forEach((postType) => {
    const form = formFor(postType);
    if (!form) {
      return;
    }
    initializeColorPicker(form, $);
    initializeRangeSlider(form);
    initializeResizeDimensions(form);
  });
  initializePostTypeSwitches();

  document.querySelectorAll(".reco-save").forEach((button) => {
    button.addEventListener("click", (event) => {
      event.preventDefault();
      saveSettings();
    });
  });
});
