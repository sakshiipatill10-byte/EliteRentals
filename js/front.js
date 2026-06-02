// Sample locations data with cities, localities, and sublocalities
const locations = [
    { city: "Mumbai", locality: "Andheri", sublocality: "Andheri East" },
    { city: "Mumbai", locality: "Andheri", sublocality: "Andheri West" },
    { city: "Mumbai", locality: "Bandra", sublocality: "Bandra East" },
    { city: "Mumbai", locality: "Bandra", sublocality: "Bandra West" },
    { city: "Mumbai", locality: "Goregaon", sublocality: "Goregaon East" },
    { city: "Mumbai", locality: "Goregaon", sublocality: "Goregaon West" },
    { city: "Pune", locality: "Hinjewadi", sublocality: "Phase 1" },
    { city: "Pune", locality: "Hinjewadi", sublocality: "Phase 2" },
    { city: "Pune", locality: "Kothrud", sublocality: "Paud Road" },
    { city: "Pune", locality: "Kothrud", sublocality: "Karve Road" },
    { city: "Delhi", locality: "Rohini", sublocality: "Sector 7" },
    { city: "Delhi", locality: "Rohini", sublocality: "Sector 9" },
    { city: "Delhi", locality: "Dwarka", sublocality: "Sector 6" },
    { city: "Delhi", locality: "Dwarka", sublocality: "Sector 10" },
    { city: "Bangalore", locality: "Koramangala", sublocality: "5th Block" },
    { city: "Bangalore", locality: "Koramangala", sublocality: "6th Block" },
    { city: "Bangalore", locality: "Whitefield", sublocality: "ITPL" },
    { city: "Bangalore", locality: "Whitefield", sublocality: "Varthur" },
    { city: "Chennai", locality: "Adyar", sublocality: "Besant Nagar" },
    { city: "Chennai", locality: "T Nagar", sublocality: "Pondy Bazaar" }
];

// Function to filter search results
function searchLocations(query) {
    return locations.filter(location =>
        location.locality.toLowerCase().includes(query.toLowerCase()) ||
        location.sublocality.toLowerCase().includes(query.toLowerCase())
    );
}

// Event listener for search input
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("locationSearch");
    const resultsContainer = document.getElementById("searchResults");

    searchInput.addEventListener("input", function() {
        const query = searchInput.value;
        const results = searchLocations(query);

        resultsContainer.innerHTML = "";

        results.forEach(result => {
            const item = document.createElement("div");
            item.classList.add("search-result");
            item.textContent = `${result.locality}, ${result.sublocality}`;
            resultsContainer.appendChild(item);
        });
    });
});
