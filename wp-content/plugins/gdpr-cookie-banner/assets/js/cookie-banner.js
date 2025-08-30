document.addEventListener("DOMContentLoaded", function () {
    if (document.cookie.split('; ').find(row => row.startsWith('cookie_consent='))) {
        return; // Si le cookie existe, ne fait rien
    }

    var cookieBanner = document.getElementById("cookie-banner");
    var acceptButton = document.getElementById("accept-cookies");

    if (cookieBanner && acceptButton) {
        acceptButton.addEventListener("click", function () {
            let analytics = document.getElementById("cookie-analytics").checked ? 1 : 0;
            let marketing = document.getElementById("cookie-marketing").checked ? 1 : 0;
            let social = document.getElementById("cookie-social").checked ? 1 : 0;

            fetch(cookieBannerData.ajaxUrl, {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    action: "save_cookie_consent",
                    nonce: cookieBannerData.nonce,
                    analytics: analytics,
                    marketing: marketing,
                    social: social
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cookieBanner.style.display = "none";
                }
            })
            .catch(error => console.error("Error:", error));
        });
    }
});
