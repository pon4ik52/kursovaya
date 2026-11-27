(function () {
    "use strict";

    const menuButton = document.querySelector(".menu-button");
    const navigation = document.querySelector(".navigation");

    menuButton?.addEventListener("click", function () {
        const isOpen = menuButton.getAttribute("aria-expanded") === "true";
        menuButton.setAttribute("aria-expanded", String(!isOpen));
        navigation.classList.toggle("is-open", !isOpen);
    });

    navigation?.querySelectorAll("a").forEach(function (link) {
        link.addEventListener("click", function () {
            menuButton?.setAttribute("aria-expanded", "false");
            navigation.classList.remove("is-open");
        });
    });

    const petTabs = document.querySelectorAll(".pet-tab");
    const breedImage = document.querySelector("#breed-image");
    const breedTitle = document.querySelector("#breed-title");
    const breedSubtitle = document.querySelector("#breed-subtitle");
    const priceLevels = document.querySelector("#price-levels");
    const smallPetNote = document.querySelector("#small-pet-note");

    petTabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            petTabs.forEach(function (item) {
                item.classList.remove("is-active");
                item.setAttribute("aria-selected", "false");
            });

            tab.classList.add("is-active");
            tab.setAttribute("aria-selected", "true");

            if (tab.dataset.pet === "small") {
                breedImage.src = "/assets/images/about-1.png";
                breedImage.alt = "Кошка после бережного ухода";
                breedTitle.textContent = "КОШКИ И КРОЛИКИ";
                breedSubtitle.textContent = "бережный уход";
                priceLevels.hidden = true;
                smallPetNote.hidden = false;
            } else {
                breedImage.src = "/assets/images/akita-inu.png";
                breedImage.alt = "Акита-ину";
                breedTitle.textContent = "АКИТА-ИНУ";
                breedSubtitle.textContent = "экспресс-линька";
                priceLevels.hidden = false;
                smallPetNote.hidden = true;
            }
        });
    });

    const searchInput = document.querySelector("#service-search");
    const serviceCards = Array.from(document.querySelectorAll(".service-card"));
    const noResults = document.querySelector("#no-results");

    searchInput?.addEventListener("input", function () {
        const query = searchInput.value.trim().toLocaleLowerCase("ru");
        let visibleCount = 0;

        serviceCards.forEach(function (card) {
            const searchableText = (card.dataset.search + " " + card.textContent).toLocaleLowerCase("ru");
            const matches = searchableText.includes(query);
            card.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        noResults.hidden = visibleCount > 0;
    });

    document.querySelectorAll(".specialist-card .button").forEach(function (button) {
        button.addEventListener("click", function () {
            const select = document.querySelector("#booking-breed");
            if (select && !select.value) {
                select.focus();
            }
        });
    });
})();