document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.tab-button');
  const sections = document.querySelectorAll('.content-section');

  buttons.forEach(button => {
    button.addEventListener('click', () => {
      const targetId = button.dataset.tab.trim(); // trim spaces

      sections.forEach(section => section.classList.remove('active'));
      buttons.forEach(btn => btn.classList.remove('active'));

      const sectionToShow = document.getElementById(targetId);
      if (sectionToShow) {
        sectionToShow.classList.add('active');
        button.classList.add('active');
      } else {
        console.warn(`Section not found: ${targetId}`);
      }
    });
  });

  const defaultTab = document.querySelector('.tab-button[data-tab="showing"]') || buttons[0];
  if (defaultTab) defaultTab.click();
});
