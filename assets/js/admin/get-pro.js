(() => {
  // resources/js/admin/get-pro.js
  document.addEventListener("click", function(e) {
    if (e.target.href && e.target.href.includes("page=digiflash-go-pro")) {
      e.preventDefault();
      window.open("https://digihold.click/digiflash-pro-btn", "_blank");
    }
  });
})();
