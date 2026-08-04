document.addEventListener("DOMContentLoaded", function () {
  const button = document.getElementById("wp-dev-tools-copy-report");

  if (!button) {
    return;
  }

  button.addEventListener("click", function () {
    const report = document.querySelector(".wp-dev-tools-report");

    if (!report) {
      return;
    }

    navigator.clipboard.writeText(report.innerText);

    button.innerText = "Copied!";

    setTimeout(function () {
      button.innerText = "Copy System Report";
    }, 2000);
  });
  const debugButton = document.getElementById("wp-dev-tools-copy-debug");

  if (debugButton) {
    debugButton.addEventListener("click", function () {
      const debugCode = debugButton.dataset.debug;

      navigator.clipboard.writeText(debugCode);

      debugButton.innerText = "Copied!";

      setTimeout(function () {
        debugButton.innerText = "Copy Debug Configuration";
      }, 2000);
    });
  }
});
