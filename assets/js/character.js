document.addEventListener("DOMContentLoaded", function() {

    document.querySelectorAll(".character-card")
        .forEach(function(card) {

            card.addEventListener("click", function() {

                document.getElementById("modalCharacter").innerHTML =
                    this.dataset.character;

                document.getElementById("modalRomaji").innerHTML =
                    this.dataset.romaji;

                document.getElementById("modalExample").innerHTML =
                    this.dataset.example || "-";

                document.getElementById("modalMeaning").innerHTML =
                    this.dataset.meaning || "-";

                new bootstrap.Modal(
                    document.getElementById("characterModal")
                ).show();

            });

        });

});