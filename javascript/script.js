// On récupère le formulaire du quiz (il n'existe que sur quiz.php)
const form = document.getElementById("formQuiz");

if (form) {
    form.addEventListener("submit", function (event) {
        const questions = form.querySelectorAll("fieldset");
        const reponses = form.querySelectorAll("input[type=radio]:checked");

        // Si une question n'a pas de réponse on bloque l'envoi
        if (reponses.length < questions.length) {
            event.preventDefault();
            alert("Réponds à toutes les questions avant de valider !");
        }
    });  
}