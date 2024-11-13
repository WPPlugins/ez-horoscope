function adjustIframeHeight(event) {
    if (event.origin === "https://www.enneagramzoom.com") {
        var iframe = document.getElementById("syndicated-horoscope-iframe");
        if (iframe && event.data) {
            iframe.style.height = (parseInt(event.data) + 150) + "px";
        }
    }
}
window.addEventListener("message", adjustIframeHeight, false);
