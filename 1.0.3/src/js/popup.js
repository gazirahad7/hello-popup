import "../css/popup.css";
import "../css/presets.css";


 document?.addEventListener("DOMContentLoaded",  () =>{


  const popup = document.getElementById("hp-modal");
  if (!popup || !HelloPopupData?.enabled) return;

 // console.log("HelloPopupData:", HelloPopupData);

  const currentPageId = Number (HelloPopupData?.current_page_id); 
const selectedPages = (HelloPopupData?.selected_pages || []).map(Number);

if (!selectedPages.includes(currentPageId)) return; 
  

  const delay = parseInt(popup.getAttribute("data-delay") || HelloPopupData?.delay || 1500);
  const expiryHours = parseInt(HelloPopupData.popup_expiry ?? 24, 10);
  const expiryMs = expiryHours * 60 * 60 * 1000;
  const dismissalKey = "helloPopupClosedAt";
  let openingTimer;

  const showPopup = () => {
    clearTimeout(openingTimer);
    popup.classList.add("hp-show");
  };

  const closePopup = () => {
    clearTimeout(openingTimer);
    popup.classList.remove("hp-show");
    if (expiryMs > 0) {
      localStorage.setItem(dismissalKey, Date.now().toString());
    }
  };

  if (HelloPopupData.auto_show === "1") {
    const lastClosed = expiryMs > 0 ? Number(localStorage.getItem(dismissalKey)) : 0;
    if (!lastClosed || Date.now() - lastClosed >= expiryMs) {
      openingTimer = setTimeout(showPopup, delay);
    }
  }

  // Manual trigger (skip expiry check)
  document.querySelectorAll(".hp-show-popup-btn").forEach((btn) => {
    btn?.addEventListener("click", () => {
      showPopup();
    });
  });

  // Close handlers
  popup.querySelector(".hp-close")?.addEventListener("click", closePopup);
  popup.querySelector(".hp-overlay")?.addEventListener("click", closePopup);

});



  

