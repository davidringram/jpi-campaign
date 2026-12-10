// public/js/analytics.js
(function () {
  const GTM_ID = "GTM-53MGNCC6"; 

  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    "gtm.start": new Date().getTime(),
    event: "gtm.js",
    campaign_name: "discountdown_to_christmas_2026",
    brand: "Jum-Pawn-It",
  });

  const gtmScript = document.createElement("script");
  gtmScript.async = true;
  gtmScript.src = "https://www.googletagmanager.com/gtm.js?id=" + encodeURIComponent(GTM_ID);

  const firstScript = document.getElementsByTagName("script")[0];
  if (firstScript && firstScript.parentNode) {
    firstScript.parentNode.insertBefore(gtmScript, firstScript);
  } else {
    document.head.appendChild(gtmScript);
  }

  // Helper to push structured marketing events into dataLayer
  window.jpiTrack = function (eventName, payload = {}) {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: eventName,
      campaign: "discountdown_2026",
      ...payload,
    });
  };
})();

// Capture UTMs & gclid on landing
const params = new URLSearchParams(window.location.search);
const utmKeys = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "gclid"];
const storedUtms = JSON.parse(sessionStorage.getItem("jpi_utms") || "{}");

utmKeys.forEach((key) => {
  if (params.get(key)) storedUtms[key] = params.get(key);
});
sessionStorage.setItem("jpi_utms", JSON.stringify(storedUtms));

// Include stored UTMs in every event push
window.jpiTrack = function (eventName, payload = {}) {
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: eventName,
    campaign: "discountdown_2026",
    ...storedUtms,
    ...payload,
  });
};