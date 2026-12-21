// Wait until the HTML document has finished loading.
$(document).ready(function () {
    // Hide the extra deity information when the page first loads.
    $(".deity-details").hide();

    // Set every button to show that its details are currently collapsed.
    $(".deity-toggle").attr("aria-expanded", "false").text("Reveal details");

    // Listen for a click on any of the deity buttons.
    $(".deity-toggle").on("click", function () {
        // Select the specific button that the visitor clicked.
        const button = $(this);

        // Find the details section linked to this button's aria-controls attribute.
        const details = $("#" + button.attr("aria-controls"));

        // Read the button's current expanded state.
        const expanded = button.attr("aria-expanded") === "true";

        if (expanded) {
            // Stop any previous animation and slide the details closed.
            details.stop(true, true).slideUp(250);

            // Update the button text and its accessibility state.
            button.attr("aria-expanded", "false").text("Reveal details");
        } else {
            // Stop any previous animation and slide the details open.
            details.stop(true, true).slideDown(250);

            // Update the button text and its accessibility state.
            button.attr("aria-expanded", "true").text("Hide details");
        }
    });
});
