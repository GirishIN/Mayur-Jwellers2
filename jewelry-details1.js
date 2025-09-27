/* Updated jewelry details functionality
document.addEventListener("DOMContentLoaded", () => {
    const jewelryData = {
        name: "मिनी गठण",
        description: "सुंदर पारंपरिक मिनी गठण, उत्कृष्ट डिझाइनसह.",
        price: "₹5000",
        size: "मध्यम",
        image: "images/mini-gathan.jpg"
    };

    document.getElementById("jewelry-name").textContent = jewelryData.name;
    document.getElementById("jewelry-description").textContent = jewelryData.description;
    document.getElementById("jewelry-price").textContent = jewelryData.price;
    document.getElementById("jewelry-size").textContent = jewelryData.size;
    document.getElementById("jewelry-image").src = jewelryData.image;
});
*/
const jewelryData = [
    {
        name: "मिनी गठण",
        description: "सुंदर पारंपरिक मिनी गठण, उत्कृष्ट डिझाइनसह.",
        price: "₹5000",
        size: "मध्यम",
        image: "images/mini-gathan.jpg"
    },
    {
        name: "झुबे",
        description: "सोनेरी झुबे, पारंपरिक आणि सुंदर.",
        price: "₹3500",
        size: "लहान",
        image: "images/jhumka.jpg"
    },
    {
        name: "बाजूबंद",
        description: "नवीन डिझाइनचे बाजूबंद, सुंदर कोरिव काम.",
        price: "₹7000",
        size: "मोठा",
        image: "images/bajuband.jpg"
    }
];
document.addEventListener("DOMContentLoaded", () => {
    const jewelryContainer = document.querySelector(".grid-container");

    jewelryData.forEach((item) => {
        const jewelryCard = document.createElement("div");
        jewelryCard.classList.add("jewelry-card");

        jewelryCard.innerHTML = `
            <img src="${item.image}" alt="${item.name}">
            <h3>${item.name}</h3>
            <p>${item.description}</p>
            <p><strong>किंमत:</strong> ${item.price}</p>
            <p><strong>आकार:</strong> ${item.size}</p>
        `;

        jewelryContainer.appendChild(jewelryCard);
    });
});
