
const container = document.getElementById("top-container");

const slidePosters = JSON.parse(container.dataset.slide);
    console.log(slidePosters); 
let index = 0;

function changeBackground() {
     container.style.backgroundImage = `url('uploads/${slidePosters[index]}')`;
    index = (index + 1) % slidePosters.length; // loop
}

changeBackground();

setInterval(changeBackground, 4000);


document.addEventListener("DOMContentLoaded", () => {
  const container = document.querySelector('.scroll-content');
  const leftArrow = document.querySelector('.scroll-indicator.left');
  const rightArrow = document.querySelector('.scroll-indicator.right');

  const scrollAmount = 250;

  leftArrow.addEventListener('click', () => {
    container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
  });
  rightArrow.addEventListener('click', () => {
    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
  });

  function updateArrows() {
    leftArrow.style.display = container.scrollLeft > 0 ? 'block' : 'none';
    rightArrow.style.display =
      container.scrollLeft + container.clientWidth < container.scrollWidth
        ? 'block'
        : 'none';
  }

  container.addEventListener('scroll', updateArrows);
  window.addEventListener('resize', updateArrows);

  updateArrows();
});

