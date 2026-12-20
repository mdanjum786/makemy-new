document.addEventListener("DOMContentLoaded", function () {
    const eventsContainer = document.getElementById("eventsContainer");

    // Sample events data (you can replace it with your data)
    const eventsData = [
        { name: "Lucknow Yogasana championship", date: "2023-01-15", image: "event1.jpeg" },
        { name: "Assam yogasana championship", date: "2023-02-20", image: "event2.jpeg" },
        { name: "MISS YOGA India Chmapionship", date: "2023-03-25", image: "event3.jpg" },
        { name: "yog meditation", date: "2023-03-25", image: "event3.jpg" },
    ];

    // Handle click event for each card
    function handleCardClick(event) {
        const eventName = event.currentTarget.dataset.name;
        const eventImage = event.currentTarget.dataset.image;
        const eventDate = event.currentTarget.dataset.date;

        // Store the selected event name and image in sessionStorage
        sessionStorage.setItem("selectedEventName", eventName);
        sessionStorage.setItem("selectedEventImage", eventImage);
        sessionStorage.setItem("selectedEventDate", eventDate);
        

        // Navigate to the registration page
        window.location.href = "registration.html";
    }

    // Create event cards
    eventsData.forEach((event) => {
        const card = document.createElement("div");
        card.classList.add("event-card");
        card.dataset.name = event.name;
        card.dataset.image = event.image;
        card.dataset.date = event.date;

        const cardContent = document.createElement("div");
        cardContent.classList.add("event-card-content");

        const image = document.createElement("img");
        image.src = event.image;
        image.alt = event.name;

        const eventName = document.createElement("h3");
        eventName.textContent = event.name;

        const eventDate = document.createElement("p");
        eventDate.textContent = `Date: ${event.date}`;

        cardContent.appendChild(image);
        cardContent.appendChild(eventName);
        cardContent.appendChild(eventDate);
        card.appendChild(cardContent);

        // Attach click event to each card
        card.addEventListener("click", handleCardClick);

        eventsContainer.appendChild(card);
    });
});