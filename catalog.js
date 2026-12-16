const cards = document.querySelectorAll(".course");
const countLabel = document.querySelector("#visible-count");
const toggleButton = document.querySelector("#toggle-text");
let textHidden = false;

function updateCount() {
  const titles = [];
  cards.forEach((card) => {
    if (!card.hidden) {
      titles.push(card.querySelector("h3").textContent);
    }
  });
  countLabel.textContent = `Видно курсов: ${titles.length} (${titles.join(", ")})`;
}

toggleButton.addEventListener("click", () => {
  textHidden = !textHidden;
  document.querySelectorAll(".course-text").forEach((text) => {
    text.hidden = textHidden;
  });
  if (textHidden) {
    toggleButton.textContent = "Развернуть описания";
  } else {
    toggleButton.textContent = "Свернуть описания";
  }
});

updateCount();
