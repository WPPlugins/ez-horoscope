function adjustIframeHeight(event) {
    if (event.origin === "https://www.enneagramzoom.com") {
        var iframe = document.getElementById("syndicated-horoscope-iframe");
        if (iframe && event.data) {
            console.log("Received height:", event.data); // Log the received height data
            var newHeight = parseInt(event.data) + 150; // Add 150 pixels to the received height
            console.log("Setting iframe height to:", newHeight + "px"); // Log the final height set for the iframe
            iframe.style.height = newHeight + "px"; // Set the new height for the iframe
        } else {
            if (!iframe) {
                console.error("Failed to find iframe with id 'syndicated-horoscope-iframe'.");
            }
            if (!event.data) {
                console.error("No data received with the message event.");
            }
        }
    } else {
        console.error("Message received from unauthorized origin:", event.origin);
    }
}
window.addEventListener("message", adjustIframeHeight, false);
