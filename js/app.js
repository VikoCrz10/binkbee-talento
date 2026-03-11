const searchInput = document.getElementById("searchInput");
const cards = document.querySelectorAll(".card");
const filterButtons = document.querySelectorAll(".filters button");

searchInput.addEventListener("keyup", () => {
  let value = searchInput.value.toLowerCase();

  cards.forEach((card) => {
    let name = card.dataset.name ;

    card.style.display = name.includes(value) ? "block" : "none";
  });
});

filterButtons.forEach((button) => {
  button.addEventListener("click", () => {
    let filter = button.dataset.filter;

    cards.forEach((card) => {
      let category = card.dataset.category;

      if (filter === "Todos" || category === filter) {
        card.style.display = "block";
      } else {
        card.style.display = "none";
      }
    });
  });
});

const favorites = JSON.parse(localStorage.getItem("favorites")) || [];

document.querySelectorAll(".favorite").forEach((btn) => {
  let id = btn.dataset.id;

  if (favorites.includes(id)) {
    btn.style.color = "red";
  }

  btn.addEventListener("click", () => {
    if (favorites.includes(id)) {
      favorites.splice(favorites.indexOf(id), 1);
      btn.style.color = "black";
    } else {
      favorites.push(id);
      btn.style.color = "red";
    }

    localStorage.setItem("favorites", JSON.stringify(favorites));
  });
});
