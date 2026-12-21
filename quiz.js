// Wait until the HTML form is ready before accessing its elements.
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("oracleQuiz");
    const progress = document.getElementById("quizProgress");
    const label = document.getElementById("progressLabel");
    const total = form.querySelectorAll("fieldset").length;

    // Recalculate the number of answered questions whenever an answer changes.
    function updateProgress() {
        const answered = form.querySelectorAll('input[type="radio"]:checked').length;
        progress.value = answered;
        label.textContent = answered + " of " + total + " answered";
    }
    form.addEventListener("change", updateProgress);

    // Handle any answers restored by the browser's Back button.
    window.addEventListener("pageshow", updateProgress);
    updateProgress();
});
